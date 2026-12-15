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
use block_oksigeniaaravo\local\doorview;

/**
 * Tests of the timed access door.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniaaravo\local\door
 * @covers     \block_oksigeniaaravo\local\doorview
 */
final class door_test extends \advanced_testcase {
    /** @var \stdClass A person of the provider. */
    private $daniel;

    /** @var \stdClass Another one. */
    private $ana;

    /** @var \stdClass Somebody of the client who operates the door. */
    private $manager;

    /** @var int The role the accounts get while the door is open. */
    private $roleid;

    /**
     * Two accounts of the provider, not suspended by anybody yet, their role, and a manager of the client.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $this->daniel = $generator->create_user(['username' => 'prov.daniel', 'firstname' => 'Daniel', 'lastname' => 'Ferrer']);
        $this->ana = $generator->create_user(['username' => 'prov.ana', 'firstname' => 'Ana', 'lastname' => 'Soler']);
        $this->roleid = $generator->create_role();
        $this->manager = $generator->create_user();
        $role = $generator->create_role();
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $role, \context_system::instance());
        role_assign($role, $this->manager->id, \context_system::instance());
        set_config('dooraccounts', 'prov.daniel, prov.ana', 'block_oksigeniaaravo');
        set_config('doorrole', $this->roleid, 'block_oksigeniaaravo');
    }

    /**
     * Whether an account is usable right now.
     *
     * @param \stdClass $account The account.
     * @return bool
     */
    private function is_usable(\stdClass $account): bool {
        global $DB;
        return !$DB->get_field('user', 'suspended', ['id' => $account->id])
            && $DB->record_exists('role_assignments', ['userid' => $account->id, 'roleid' => $this->roleid]);
    }

    /**
     * Without accounts there is no door.
     */
    public function test_no_accounts_no_door(): void {
        set_config('dooraccounts', '', 'block_oksigeniaaravo');
        $this->assertFalse(door::enabled());
        $this->assertFalse(doorview::door(false, (int) $this->manager->id));
        $this->expectException(\moodle_exception::class);
        door::open('requested', 'x', 2, 0);
    }

    /**
     * A site administrator is never an account of the door: suspending them could leave the site with nobody to run it.
     */
    public function test_an_administrator_is_never_suspended(): void {
        global $DB;
        set_config('dooraccounts', 'admin', 'block_oksigeniaaravo');
        $this->assertFalse(door::enabled());
        door::tick();
        $this->assertEquals(0, $DB->get_field('user', 'suspended', ['username' => 'admin']));
    }

    /**
     * A name of the setting that the door does not close is said, open or closed; and with none left, the door does not
     * vanish for whoever could open it.
     */
    public function test_names_left_out_are_said(): void {
        set_config('dooraccounts', 'prov.daniel, admin, nadie.existe', 'block_oksigeniaaravo');
        $this->setUser($this->manager);
        door::tick();
        $closed = doorview::door(false, (int) $this->manager->id);
        $this->assertCount(2, $closed['warnings']);
        $this->assertStringContainsString('admin', $closed['warnings'][0]);
        // A name written wrong leaves the account it means as it was: the card never says that all of them are suspended.
        $this->assertStringContainsString('nadie.existe', $closed['warnings'][1]);
        $this->assertEquals(0, \core_user::get_user($this->ana->id)->suspended);
        $this->assertNotEquals(get_string('doornobody', 'block_oksigeniaaravo', doorview::provider()), $closed['nobody']);
        $this->assertEquals(['admin' => ['admin'], 'missing' => ['nadie.existe']], door::left_out());
        door::open('requested', 'Algo', 1, (int) $this->manager->id);
        $this->assertCount(2, doorview::door(false, (int) $this->manager->id)['warnings']);

        set_config('dooraccounts', 'admin', 'block_oksigeniaaravo');
        $this->assertFalse(door::enabled());
        $this->assertStringContainsString('admin', doorview::broken_setup((int) $this->manager->id));
        $this->assertSame('', doorview::broken_setup((int) $this->getDataGenerator()->create_user()->id));
        set_config('dooraccounts', '', 'block_oksigeniaaravo');
        $this->assertSame('', doorview::broken_setup((int) $this->manager->id));
    }

    /**
     * The page of the visits names the account that work from the server is logged under only when that account (the main
     * administrator, as the command line and the cron run) cannot sign in; otherwise it is somebody's account.
     */
    public function test_the_server_account_is_named(): void {
        global $DB;
        $this->assertNull(door::server_account());
        $scope = doorview::page((int) $this->manager->id)['scope'];
        $this->assertSame(get_string('doorscope', 'block_oksigeniaaravo'), $scope);
        $admin = get_admin();
        $DB->update_record('user', (object) [
            'id' => $admin->id,
            'auth' => 'nologin',
            'firstname' => 'Proveedor',
            'lastname' => '(servidor)',
        ]);
        $this->assertSame('Proveedor (servidor)', door::server_account());
        $scope = doorview::page((int) $this->manager->id)['scope'];
        $server = get_string('doorscopeserver', 'block_oksigeniaaravo', 'Proveedor (servidor)');
        $this->assertStringContainsString($server, $scope);
    }

    /**
     * A closed door is really closed: accounts that nobody suspended, or brought back by hand, are suspended.
     */
    public function test_a_closed_door_is_closed(): void {
        global $DB;
        door::tick();
        $this->assertEquals(1, $DB->get_field('user', 'suspended', ['id' => $this->daniel->id]));
        $this->assertEquals(1, $DB->get_field('user', 'suspended', ['id' => $this->ana->id]));
        $DB->set_field('user', 'suspended', 0, ['id' => $this->ana->id]);
        door::tick();
        $this->assertEquals(1, $DB->get_field('user', 'suspended', ['id' => $this->ana->id]));
        $this->assertEquals(0, $DB->get_field('user', 'suspended', ['id' => $this->manager->id]));
    }

    /**
     * Opening brings the accounts and their role; closing takes everything away.
     */
    public function test_open_and_close(): void {
        global $DB;
        door::tick();
        $this->assertFalse($this->is_usable($this->daniel));
        $id = door::open('requested', 'Instalar un complemento', 2, (int) $this->manager->id);
        $this->assertTrue($this->is_usable($this->daniel));
        $this->assertTrue($this->is_usable($this->ana));
        $this->assertEquals($id, door::current()->id);
        $this->assertEquals(door::current()->openedat + 2 * HOURSECS, door::current()->closesat);
        door::close($id, 'client');
        $this->assertFalse($this->is_usable($this->daniel));
        $this->assertEquals(0, $DB->count_records('role_assignments', ['roleid' => $this->roleid]));
        $this->assertNull(door::current());
        $this->assertEquals('client', $DB->get_field(door::TABLE, 'closedhow', ['id' => $id]));
    }

    /**
     * The product signs what it delivers: every notice of the door ends with it, and so does the page of the visits.
     */
    public function test_the_signature(): void {
        global $OUTPUT;
        $sink = $this->redirectMessages();
        $id = door::open('requested', 'Instalar un complemento', 2, (int) $this->manager->id);
        door::close($id, 'client');
        $mine = array_filter($sink->get_messages(), function ($message): bool {
            return $message->component === 'block_oksigeniaaravo';
        });
        $this->assertNotEmpty($mine);
        foreach ($mine as $message) {
            $this->assertStringEndsWith(get_string('creditline', 'block_oksigeniaaravo'), $message->fullmessage);
        }
        $html = $OUTPUT->render_from_template('block_oksigeniaaravo/visits', doorview::page((int) $this->manager->id));
        $this->assertStringContainsString('<a class="btn aravo-more aravo-credit" href="https://oksigenia.com">'
            . get_string('credit', 'block_oksigeniaaravo') . '</a>', $html);
    }

    /**
     * Only one door at a time, and only what it accepts; with no reason, the name of the kind.
     */
    public function test_requests(): void {
        $bad = [['requested', 'x', 3], ['whatever', 'x', 2], ['emergency', ' ', 2]];
        foreach ($bad as [$kind, $reason, $hours]) {
            try {
                door::open($kind, $reason, $hours, 0);
                $this->fail('It should have been refused.');
            } catch (\moodle_exception $e) {
                $this->assertEquals('doorbadrequest', $e->errorcode);
            }
        }
        door::open('requested', '  ', 1, (int) $this->manager->id);
        $this->assertEquals(get_string('doorkind_requested', 'block_oksigeniaaravo'), door::current()->reason);
        $this->expectException(\moodle_exception::class);
        door::open('requested', 'Dos', 1, 0);
    }

    /**
     * The clock closes what is over, and leaves the service keys as they are: Moodle deletes an expired one for good.
     */
    public function test_the_clock(): void {
        global $DB;
        $token = $this->make_token();
        $until = $DB->get_field('external_tokens', 'validuntil', ['id' => $token]);
        door::tick();
        $id = door::open('requested', 'Algo', 1, 0);
        door::tick(time() + HOURSECS - 60);
        $this->assertNotNull(door::current());
        door::tick(time() + HOURSECS + 1);
        $this->assertNull(door::current());
        $this->assertFalse($this->is_usable($this->daniel));
        $this->assertEquals('timer', $DB->get_field(door::TABLE, 'closedhow', ['id' => $id]));
        $this->assertEquals($until, $DB->get_field('external_tokens', 'validuntil', ['id' => $token]));
    }

    /**
     * Without the scheduled tasks, the account's next page closes the door and sends it out.
     */
    public function test_the_clock_without_cron(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/blocks/oksigeniaaravo/lib.php');
        $id = door::open('requested', 'Algo', 1, 0);
        $this->setUser($this->daniel);
        block_oksigeniaaravo_after_require_login();
        $this->assertNotNull(door::current());
        $DB->set_field(door::TABLE, 'closesat', time() - 1, ['id' => $id]);
        try {
            block_oksigeniaaravo_after_require_login();
            $this->fail('It should have been sent out.');
        } catch (\moodle_exception $e) {
            $this->assertEquals('doorclosed', $e->errorcode);
        }
        $this->assertNull(door::current());
        $this->assertFalse($this->is_usable($this->daniel));
        // Anybody else is let through.
        $this->setUser($this->manager);
        block_oksigeniaaravo_after_require_login();
    }

    /**
     * The same with a function of the web services; with the door open, the function runs and who came in is written down.
     */
    public function test_the_web_services(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/blocks/oksigeniaaravo/lib.php');
        $id = door::open('requested', 'Algo', 1, 0);
        $this->assertFalse(doorview::door(false, (int) $this->manager->id)['hascome']);
        $this->setUser($this->ana);
        $this->assertFalse(block_oksigeniaaravo_override_webservice_execution((object) ['name' => 'x'], []));
        $this->assertTrue(doorview::door(false, (int) $this->manager->id)['hascome']);
        $DB->set_field(door::TABLE, 'closesat', time() - 1, ['id' => $id]);
        try {
            block_oksigeniaaravo_override_webservice_execution((object) ['name' => 'x'], []);
            $this->fail('It should have been refused.');
        } catch (\moodle_exception $e) {
            $this->assertEquals('doorclosed', $e->errorcode);
        }
        $this->assertNull(door::current());
        $this->assertStringContainsString('Ana', $DB->get_field(door::TABLE, 'summary', ['id' => $id]));
        $this->setUser($this->manager);
        $this->assertFalse(block_oksigeniaaravo_override_webservice_execution((object) ['name' => 'x'], []));
    }

    /**
     * Logging in is coming in, even if the account opens no page afterwards.
     */
    public function test_logging_in_is_coming_in(): void {
        door::open('requested', 'Algo', 1, 0);
        $this->setUser($this->daniel);
        \core\event\user_loggedin::create(['userid' => $this->daniel->id, 'objectid' => $this->daniel->id,
            'other' => ['username' => 'prov.daniel']])->trigger();
        $context = doorview::door(false, (int) $this->manager->id);
        $this->assertTrue($context['hascome']);
        $this->assertStringContainsString('Daniel', $context['who']);
    }

    /**
     * An administrator looking as an account of the provider is not the account coming in.
     */
    public function test_logged_in_as(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/oksigeniaaravo/lib.php');
        $this->setAdminUser();
        door::open('requested', 'Algo', 1, 0);
        \core\session\manager::loginas($this->daniel->id, \context_system::instance(), false);
        block_oksigeniaaravo_after_require_login();
        $this->assertFalse(doorview::door(false, (int) $this->manager->id)['hascome']);
    }

    /**
     * A planned visit opens by itself on its day and the client is told; it can be moved, never to the past; and one that
     * nobody could open in its time is missed, never opened late.
     */
    public function test_planned_visits(): void {
        global $DB;
        $id = door::schedule(time() + DAYSECS, 'La revisión de noviembre', 2, 0);
        $when = time() + 2 * DAYSECS;
        door::reschedule($id, $when);
        door::tick($when - 60);
        $this->assertNull(door::current());
        $sink = $this->redirectMessages();
        door::tick($when + 10);
        $to = array_column($sink->get_messages(), 'useridto');
        $this->assertContains((string) $this->manager->id, array_map('strval', $to));
        $this->assertNotContains((string) $this->daniel->id, array_map('strval', $to));
        $this->assertEquals($id, door::current()->id);
        $this->assertCount(0, door::planned());
        door::tick($when + 3 * HOURSECS);
        $this->assertEquals('timer', $DB->get_field(door::TABLE, 'closedhow', ['id' => $id]));

        $late = door::schedule(time() + HOURSECS, '', 1, 0);
        door::tick(time() + 5 * HOURSECS);
        $this->assertEquals('missed', $DB->get_field(door::TABLE, 'closedhow', ['id' => $late]));
        $this->expectException(\moodle_exception::class);
        door::schedule(time() - 60, 'La revisión', 2, 0);
    }

    /**
     * The server agrees a visit with a time in the site's timezone (cli/door.php --plan); anything else is not a time.
     */
    public function test_a_time_for_the_server(): void {
        $this->setTimezone('Atlantic/Canary');
        $this->assertSame(make_timestamp(2026, 12, 15, 9, 0), door::parse_time('2026-12-15 09:00'));
        $this->assertSame(make_timestamp(2026, 12, 15, 9, 0), door::parse_time(' 2026-12-15 09:00 '));
        foreach (['2026-12-15', '15/12/2026 09:00', '2026-02-30 09:00', '2026-12-15 25:00', 'mañana', ''] as $text) {
            $this->assertSame(0, door::parse_time($text), $text);
        }
    }

    /**
     * An emergency is written down as one, and the client is told at once, with the reason.
     */
    public function test_emergency(): void {
        $sink = $this->redirectMessages();
        door::open('emergency', 'Nadie puede entrar', 1, 0);
        $mine = array_filter($sink->get_messages(), function ($message): bool {
            return (int) $message->useridto === (int) $this->manager->id;
        });
        $this->assertCount(1, $mine);
        $this->assertStringContainsString('Nadie puede entrar', reset($mine)->fullmessage);
        $this->assertEquals(get_string('doornotice_subject', 'block_oksigeniaaravo'), reset($mine)->subject);
        // Its button says where it leads.
        $this->assertEquals(
            get_string('doorvisitslink', 'block_oksigeniaaravo', doorview::provider()),
            reset($mine)->contexturlname
        );
        // It is written in the language of whoever receives it, and whoever opens keeps theirs.
        $this->assertEquals('en', current_language());
        $context = doorview::door(false, (int) $this->manager->id);
        $this->assertEquals('emergency', $context['state']);
    }

    /**
     * When it closes, the client gets the visit with its mark, the one the site shows; the provider's accounts, nothing.
     */
    public function test_the_mark_goes_out(): void {
        global $DB;
        $id = door::open('requested', 'Instalar un complemento', 1, (int) $this->manager->id);
        door::let_in((int) $this->ana->id);
        $DB->set_field('user', 'timezone', 'Pacific/Auckland', ['id' => $this->manager->id]);
        $sink = $this->redirectMessages();
        door::close($id, 'client');
        $messages = $sink->get_messages();
        $to = array_map('intval', array_column($messages, 'useridto'));
        $this->assertNotContains((int) $this->ana->id, $to);
        $this->assertNotContains((int) $this->daniel->id, $to);
        $mine = $messages[array_search((int) $this->manager->id, $to, true)];
        $this->assertEquals('doorsealed', $mine->eventtype);
        $visit = $DB->get_record(door::TABLE, ['id' => $id]);
        $this->assertNotEmpty($visit->hash);
        $this->assertStringContainsString($visit->hash, $mine->fullmessage);
        $this->assertStringContainsString('Instalar un complemento', $mine->fullmessage);
        $this->assertStringContainsString('Ana', $mine->fullmessage);
        // At the time of whoever receives it, whoever closed the door.
        $this->assertStringContainsString(userdate($visit->closedat, '', 'Pacific/Auckland'), $mine->fullmessage);
        // Once, however many times the clock looks at it.
        $sink->clear();
        door::tick(time() + DAYSECS);
        $this->assertCount(0, $sink->get_messages());
    }

    /**
     * Every visit agreed is shown, the soonest first, each with its own form.
     */
    public function test_several_planned_visits(): void {
        $this->setUser($this->manager);
        $second = door::schedule(time() + 5 * DAYSECS, 'La segunda', 1, 0);
        $first = door::schedule(time() + 2 * DAYSECS, 'La primera', 2, 0);
        $context = doorview::door(false, (int) $this->manager->id);
        $this->assertCount(2, $context['nexts']);
        $this->assertStringContainsString('La primera', $context['nexts'][0]['text']);
        $this->assertSame($first, $context['nexts'][0]['change']['id']);
        $this->assertSame($second, $context['nexts'][1]['change']['id']);
        $this->assertSame($context['nexts'][0]['day'], $context['next']['day']);
    }

    /**
     * A visit that was agreed and never opened is on the page and in the download, counts for nothing and has no seal.
     */
    public function test_missed_visits(): void {
        $id = door::open('requested', 'La que hubo', 1, (int) $this->manager->id);
        door::close($id, 'client');
        $when = time() + HOURSECS;
        door::schedule($when, 'La que no', 1, 0);
        door::tick($when + 2 * HOURSECS);
        $page = doorview::page((int) $this->manager->id);
        $rows = array_merge(...array_column($page['months'], 'visits'));
        $this->assertEquals(['La que no', 'La que hubo'], array_column($rows, 'reason'));
        // The card says it too: the last one agreed is not the last one that happened.
        $last = doorview::door(false, (int) $this->manager->id)['last'];
        $this->assertStringContainsString('La que no', $last);
        $this->assertStringContainsString('La que hubo', $last);
        $this->assertTrue($rows[0]['ismissed']);
        $this->assertFalse($rows[0]['seal']);
        $this->assertEquals(1, $rows[1]['seal']['number']);
        $this->assertTrue($page['chain']['whole']);
        $export = doorview::export_rows();
        $this->assertSame('', $export[0]['opened']);
        $this->assertNotSame('', $export[0]['agreed']);
        $this->assertSame('', $export[1]['agreed']);
    }

    /**
     * The thread goes from each sealed visit to the one sealed before it, past a missed one in between, and from nothing else.
     */
    public function test_thread(): void {
        $this->redirectMessages();
        $start = time() + DAYSECS;
        foreach ([0, 4, 8, 12] as $i => $hour) {
            $when = $start + $hour * HOURSECS;
            door::schedule($when, 'Visita ' . $i, 1, 0);
            if ($i !== 1 && $i !== 3) {
                door::tick($when);
            }
            door::tick($when + 2 * HOURSECS);
        }
        $page = doorview::page((int) $this->manager->id);
        $rows = array_merge(...array_column($page['months'], 'visits'));
        $this->assertSame(['Visita 3', 'Visita 2', 'Visita 1', 'Visita 0'], array_column($rows, 'reason'));
        $this->assertSame([true, false, true, false], array_column($rows, 'ismissed'));
        $this->assertSame([false, true, true, false], array_column($rows, 'thread'));
    }

    /**
     * Only the client operates the door: never an account of the provider, even with the capability.
     */
    public function test_who_operates(): void {
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $this->roleid, \context_system::instance());
        door::open('requested', 'Algo', 1, 0);
        $this->assertTrue(has_capability('block/oksigeniaaravo:door', \context_system::instance(), $this->daniel->id));
        $this->assertFalse(door::can_operate((int) $this->daniel->id));
        $this->assertTrue(door::can_operate((int) $this->manager->id));
        $this->assertFalse(door::can_operate((int) $this->getDataGenerator()->create_user()->id));
        $this->setUser($this->daniel);
        $this->assertFalse(doorview::door(false, (int) $this->daniel->id)['close']);
    }

    /**
     * An open door is not somebody inside, and who came in is the person.
     */
    public function test_who_came_in(): void {
        global $DB;
        $this->setUser($this->manager);
        $id = door::open('requested', 'Algo', 1, (int) $this->manager->id);
        $context = doorview::door(false, (int) $this->manager->id);
        $this->assertFalse($context['hascome']);
        $this->assertEquals(get_string('dooropen', 'block_oksigeniaaravo'), $context['title']);
        $this->assertTrue(door::let_in((int) $this->ana->id));
        $context = doorview::door(false, (int) $this->manager->id);
        $this->assertTrue($context['hascome']);
        $this->assertStringContainsString('Ana', $context['who']);
        $this->assertStringNotContainsString('Daniel', $context['who']);
        door::close($id, 'client');
        $summary = json_decode($DB->get_field(door::TABLE, 'summary', ['id' => $id]), true);
        $this->assertCount(1, $summary['people']);
        $this->assertStringContainsString('Ana', $summary['people'][0]);
    }

    /**
     * What was done comes from the site's own log.
     */
    public function test_activity(): void {
        $this->preventResetByRollback();
        set_config('enabled_stores', 'logstore_standard', 'tool_log');
        set_config('buffersize', 0, 'logstore_standard');
        get_log_manager(true);
        $id = door::open('requested', 'Algo', 1, 0);
        $this->setUser($this->daniel);
        \core\event\course_viewed::create(['context' => \context_course::instance(SITEID)])->trigger();
        $this->setAdminUser();
        door::close($id, 'client', time() + 1);
        $page = doorview::page((int) $this->manager->id);
        $visit = $page['months'][0]['visits'][0];
        $this->assertNotEmpty($visit['did']['actions']);
        $this->assertStringContainsString('Daniel', $visit['who']);
    }

    /**
     * With the logs off, what was done is not known, and that is what is said.
     */
    public function test_unknown_activity(): void {
        set_config('enabled_stores', '', 'tool_log');
        get_log_manager(true);
        $id = door::open('requested', 'Algo', 1, 0);
        door::let_in((int) $this->ana->id);
        door::close($id, 'client');
        $visit = doorview::page((int) $this->manager->id)['months'][0]['visits'][0];
        $this->assertEquals(get_string('doorunknown', 'block_oksigeniaaravo'), $visit['nothing']);
    }

    /**
     * A visit changed on its own afterwards does not match its seal, and it is known which one.
     */
    public function test_the_seals(): void {
        global $DB;
        $ids = [];
        foreach (['Uno', 'Dos', 'Tres'] as $reason) {
            $ids[] = $id = door::open('requested', $reason, 1, (int) $this->manager->id);
            door::close($id, 'client');
        }
        $this->assertEquals([], door::broken());
        // Taking a name off, as a privacy request does, is not tampering.
        $DB->set_field(door::TABLE, 'openedby', 0, ['id' => $ids[0]]);
        $this->assertEquals([], door::broken());
        $DB->set_field(door::TABLE, 'reason', 'Otra cosa', ['id' => $ids[1]]);
        $this->assertEquals([2], door::broken());
        $page = doorview::page((int) $this->manager->id);
        $this->assertFalse($page['chain']['whole']);
    }

    /**
     * A service key of one of the accounts.
     *
     * @return int
     */
    private function make_token(): int {
        global $DB;
        $service = $DB->insert_record('external_services', (object) ['name' => 'x', 'enabled' => 1, 'restrictedusers' => 0,
            'downloadfiles' => 0, 'uploadfiles' => 0, 'timecreated' => time()]);
        return (int) $DB->insert_record('external_tokens', (object) ['token' => random_string(32), 'tokentype' => 0,
            'userid' => $this->daniel->id, 'externalserviceid' => $service, 'contextid' => SYSCONTEXTID,
            'creatorid' => $this->daniel->id, 'validuntil' => time() + DAYSECS, 'timecreated' => time(),
            'privatetoken' => random_string(64)]);
    }
}
