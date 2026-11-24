<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace block_oksigeniaaravo;

use block_oksigeniaaravo\local\door;

/**
 * Tests of the timed access door.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniaaravo\local\door
 */
final class door_test extends \advanced_testcase {
    /** @var \stdClass The provider's account. */
    private $account;

    /** @var int The role the account gets while the door is open. */
    private $roleid;

    /**
     * A provider's account, suspended, and the role it gets.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->account = $this->getDataGenerator()->create_user(['username' => 'oksigenia', 'suspended' => 1]);
        $this->roleid = $this->getDataGenerator()->create_role();
        set_config('dooraccount', 'oksigenia', 'block_oksigeniaaravo');
        set_config('doorrole', $this->roleid, 'block_oksigeniaaravo');
    }

    /**
     * Whether the account is usable right now.
     *
     * @return bool
     */
    private function is_usable(): bool {
        global $DB;
        $user = $DB->get_record('user', ['id' => $this->account->id]);
        $hasrole = $DB->record_exists('role_assignments', ['userid' => $this->account->id, 'roleid' => $this->roleid]);
        return !$user->suspended && $hasrole;
    }

    /**
     * Without an account there is no door.
     */
    public function test_no_account_no_door(): void {
        set_config('dooraccount', '', 'block_oksigeniaaravo');
        $this->assertFalse(door::enabled());
        $this->expectException(\moodle_exception::class);
        door::open('requested', 'x', 2, 0);
    }

    /**
     * Opening unlocks the account and its role, with the time to close.
     */
    public function test_open_and_close(): void {
        global $DB;
        $this->assertFalse($this->is_usable());
        $id = door::open('requested', 'Instalar un complemento', 2, 5);
        $this->assertTrue($this->is_usable());
        $visit = door::current();
        $this->assertEquals($id, $visit->id);
        $this->assertEquals($visit->openedat + 2 * HOURSECS, $visit->closesat);
        $this->assertEquals(5, $visit->openedby);

        door::close($id, 'client');
        $this->assertFalse($this->is_usable());
        $this->assertNull(door::current());
        $visit = $DB->get_record(door::TABLE, ['id' => $id]);
        $this->assertEquals('client', $visit->closedhow);
        $this->assertGreaterThan(0, $visit->closedat);
    }

    /**
     * Only one door at a time.
     */
    public function test_only_one_open(): void {
        door::open('requested', 'Uno', 1, 0);
        $this->expectException(\moodle_exception::class);
        door::open('requested', 'Dos', 1, 0);
    }

    /**
     * Bad requests are refused.
     */
    public function test_bad_requests(): void {
        foreach ([['requested', 'x', 3], ['whatever', 'x', 2], ['requested', ' ', 2]] as [$kind, $reason, $hours]) {
            try {
                door::open($kind, $reason, $hours, 0);
                $this->fail('It should have been refused.');
            } catch (\moodle_exception $e) {
                $this->assertEquals('doorbadrequest', $e->errorcode);
            }
        }
    }

    /**
     * The clock closes what is over, and takes the sessions and service tokens away.
     */
    public function test_the_clock_closes(): void {
        global $DB;
        $id = door::open('requested', 'Urgente', 1, 0);
        $token = $this->make_token();
        door::tick(time() + HOURSECS + 1);
        $this->assertNull(door::current());
        $this->assertFalse($this->is_usable());
        $visit = $DB->get_record(door::TABLE, ['id' => $id]);
        $this->assertEquals('timer', $visit->closedhow);
        $this->assertLessThan(time(), (int) $DB->get_field('external_tokens', 'validuntil', ['id' => $token]));
    }

    /**
     * A planned visit opens by itself on its day, and the client's people are told.
     */
    public function test_planned_visit(): void {
        global $DB;
        $manager = $this->getDataGenerator()->create_user();
        $role = $this->getDataGenerator()->create_role();
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $role, \context_system::instance());
        role_assign($role, $manager->id, \context_system::instance());
        accesslib_clear_all_caches_for_unit_testing();

        $when = time() + DAYSECS;
        $id = door::schedule($when, 'La revisión de noviembre', 2, 0);
        $this->assertCount(1, door::planned());
        door::tick($when - 60);
        $this->assertNull(door::current());

        $sink = $this->redirectMessages();
        door::tick($when + 10);
        $messages = $sink->get_messages();
        $sink->close();
        $this->assertEquals($id, door::current()->id);
        $this->assertTrue($this->is_usable());
        $this->assertNotEmpty($messages);
        $this->assertEquals('doornotice', $messages[0]->eventtype);
        $this->assertCount(0, door::planned());

        door::tick($when + 10 + 3 * HOURSECS);
        $this->assertEquals('timer', $DB->get_field(door::TABLE, 'closedhow', ['id' => $id]));
    }

    /**
     * A planned visit that nobody could open in time is written down as missed, and never opened late.
     */
    public function test_planned_visit_missed(): void {
        global $DB;
        $when = time() + HOURSECS;
        $id = door::schedule($when, 'La revisión', 1, 0);
        door::tick($when + 2 * HOURSECS);
        $this->assertNull(door::current());
        $this->assertEquals('missed', $DB->get_field(door::TABLE, 'closedhow', ['id' => $id]));
    }

    /**
     * Planned visits can be moved or given up, never to the past.
     */
    public function test_reschedule_and_cancel(): void {
        $id = door::schedule(time() + DAYSECS, 'La revisión', 2, 0);
        door::reschedule($id, time() + 2 * DAYSECS);
        $this->assertCount(1, door::planned());
        door::cancel($id);
        $this->assertCount(0, door::planned());
        $this->expectException(\moodle_exception::class);
        door::schedule(time() - 60, 'La revisión', 2, 0);
    }

    /**
     * An emergency is written down as one and the client's people are told at once.
     */
    public function test_emergency_tells_the_client(): void {
        $role = $this->getDataGenerator()->create_role();
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $role, \context_system::instance());
        $manager = $this->getDataGenerator()->create_user();
        role_assign($role, $manager->id, \context_system::instance());
        accesslib_clear_all_caches_for_unit_testing();
        $sink = $this->redirectMessages();
        $id = door::open('emergency', 'Nadie puede entrar', 1, 0);
        $messages = $sink->get_messages();
        $sink->close();
        $this->assertCount(1, $messages);
        $this->assertEquals($manager->id, $messages[0]->useridto);
        $this->assertStringContainsString('Nadie puede entrar', $messages[0]->fullmessage);
        door::close($id, 'provider');
    }

    /**
     * Only the client's people operate the door: never the provider's account, even with the capability.
     */
    public function test_who_operates(): void {
        $role = $this->getDataGenerator()->create_role();
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $role, \context_system::instance());
        $manager = $this->getDataGenerator()->create_user();
        role_assign($role, $manager->id, \context_system::instance());
        $student = $this->getDataGenerator()->create_user();
        role_assign($role, $this->account->id, \context_system::instance());
        accesslib_clear_all_caches_for_unit_testing();
        $this->assertTrue(door::can_operate((int) $manager->id));
        $this->assertFalse(door::can_operate((int) $student->id));
        $this->assertFalse(door::can_operate((int) $this->account->id));
    }

    /**
     * Each closed visit carries the hash of the one before it: changing a past one breaks the chain.
     */
    public function test_the_chain_of_visits(): void {
        global $DB;
        $first = door::open('requested', 'Uno', 1, 0);
        door::close($first, 'client');
        $second = door::open('requested', 'Dos', 1, 0);
        door::close($second, 'client');
        $this->assertTrue(door::chain_is_whole());
        $this->assertEquals(
            $DB->get_field(door::TABLE, 'hash', ['id' => $first]),
            $DB->get_field(door::TABLE, 'prevhash', ['id' => $second])
        );
        $DB->set_field(door::TABLE, 'reason', 'Otra cosa', ['id' => $first]);
        $this->assertFalse(door::chain_is_whole());
    }

    /**
     * What the account did in the visit comes from the site's own log.
     */
    public function test_activity(): void {
        $this->preventResetByRollback();
        $this->enable_log();
        $id = door::open('requested', 'Algo', 1, 0);
        $from = time() - 5;
        $this->setUser($this->account);
        \core\event\user_loggedin::create(['userid' => $this->account->id, 'objectid' => $this->account->id,
            'other' => ['username' => 'oksigenia']])->trigger();
        $summary = door::activity((int) $this->account->id, $from, time() + 5);
        $this->assertGreaterThanOrEqual(1, $summary['total']);
        $this->assertNotEmpty($summary['actions']);
        $this->setAdminUser();
        door::close($id, 'client');
    }

    /**
     * Turns the standard log on, so events can be read back.
     */
    private function enable_log(): void {
        set_config('enabled_stores', 'logstore_standard', 'tool_log');
        set_config('buffersize', 0, 'logstore_standard');
        get_log_manager(true);
    }

    /**
     * A web service token of the account.
     *
     * @return int
     */
    private function make_token(): int {
        global $DB;
        $service = (object) ['name' => 'x', 'enabled' => 1, 'restrictedusers' => 0, 'downloadfiles' => 0, 'uploadfiles' => 0,
            'timecreated' => time()];
        $serviceid = $DB->insert_record('external_services', $service);
        return (int) $DB->insert_record('external_tokens', (object) [
            'token' => random_string(32), 'tokentype' => EXTERNAL_TOKEN_PERMANENT, 'userid' => $this->account->id,
            'externalserviceid' => $serviceid, 'contextid' => \context_system::instance()->id, 'creatorid' => $this->account->id,
            'validuntil' => time() + DAYSECS, 'timecreated' => time(), 'privatetoken' => random_string(64),
        ]);
    }
}
