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
 * Tests of the entries to the server, written down as visits of the access door.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniaaravo\local\door
 * @covers     \block_oksigeniaaravo\local\doorview
 * @covers     \block_oksigeniaaravo\local\doorpost
 */
final class door_server_test extends \advanced_testcase {
    /** @var string The fingerprint of Daniel's key. */
    const KEY = 'SHA256:arnx6499M4j0+dWG9m6Z/VQIDfLERvDlhmiwnAihbdA';

    /** @var \stdClass A person of the provider. */
    private $daniel;

    /** @var \stdClass Somebody of the client who operates the door. */
    private $manager;

    /** @var int The role the accounts get while the door is open. */
    private $roleid;

    /**
     * Two accounts of the provider, their role, and a manager of the client.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $this->daniel = $generator->create_user(['username' => 'prov.daniel', 'firstname' => 'Daniel', 'lastname' => 'Ferrer']);
        $generator->create_user(['username' => 'prov.ana', 'firstname' => 'Ana', 'lastname' => 'Soler']);
        $this->roleid = $generator->create_role();
        $this->manager = $generator->create_user();
        $role = $generator->create_role();
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $role, \context_system::instance());
        assign_capability('block/oksigeniaaravo:view', CAP_ALLOW, $role, \context_system::instance());
        role_assign($role, $this->manager->id, \context_system::instance());
        set_config('dooraccounts', 'prov.daniel, prov.ana', 'block_oksigeniaaravo');
        set_config('doorrole', $this->roleid, 'block_oksigeniaaravo');
        door::tick();
    }

    /**
     * The messages that went to the client's manager.
     *
     * @param \phpunit_message_sink $sink The messages.
     * @return \stdClass[]
     */
    private function to_manager(\phpunit_message_sink $sink): array {
        return array_values(array_filter($sink->get_messages(), function ($message): bool {
            return (int) $message->useridto === (int) $this->manager->id;
        }));
    }

    /**
     * Whether a call is refused for good, as the server's queue needs to know.
     *
     * @param callable $call The call.
     * @return bool
     */
    private function refused(callable $call): bool {
        try {
            $call();
        } catch (\moodle_exception $e) {
            return $e->errorcode === 'doorserverrefused';
        }
        return false;
    }

    /**
     * An entry to the server says so, and nothing else: the door stays closed and the accounts suspended.
     */
    public function test_an_entry_does_not_open_the_door(): void {
        global $DB;
        $sink = $this->redirectMessages();
        $at = time() - 60;
        door::server_open('20261202T213000Z-100', $at, '203.0.113.7', self::KEY, 'prov.daniel', '', false);
        $this->assertNull(door::current());
        door::tick();
        $this->assertEquals(1, $DB->get_field('user', 'suspended', ['id' => $this->daniel->id]));
        $this->assertFalse($DB->record_exists('role_assignments', ['userid' => $this->daniel->id, 'roleid' => $this->roleid]));
        $this->assertCount(1, door::in_server());
        // The client's people are told at once, and the provider's accounts are not.
        $mine = $this->to_manager($sink);
        $this->assertCount(1, $mine);
        $this->assertEquals('doornotice', $mine[0]->eventtype);
        $this->assertStringContainsString('Daniel Ferrer', $mine[0]->fullmessage);
        $this->assertStringContainsString('203.0.113.7', $mine[0]->fullmessage);
        $to = array_map('intval', array_column($sink->get_messages(), 'useridto'));
        $this->assertNotContains((int) $this->daniel->id, $to);
        // The card says who is in the server, with the door closed.
        $card = doorview::door(false, (int) $this->manager->id);
        $this->assertEquals('closed', $card['state']);
        $this->assertCount(1, $card['server']);
        $this->assertStringContainsString('Daniel Ferrer', $card['server'][0]);
    }

    /**
     * Nobody gets a notice where it cannot be read: the server's account, with «nologin», or a suspended one.
     */
    public function test_no_notice_where_nobody_reads(): void {
        global $DB;
        $admin = get_admin();
        $DB->set_field('user', 'auth', 'nologin', ['id' => $admin->id]);
        $other = $this->getDataGenerator()->create_user(['suspended' => 1]);
        role_assign(
            $DB->get_field('role_assignments', 'roleid', ['userid' => $this->manager->id], IGNORE_MULTIPLE),
            $other->id,
            \context_system::instance()
        );
        $sink = $this->redirectMessages();
        door::server_open('r40', time() - 60, '203.0.113.7', self::KEY, 'prov.daniel', '', false);
        $to = array_map('intval', array_column($sink->get_messages(), 'useridto'));
        $this->assertEquals([(int) $this->manager->id], $to);
    }

    /**
     * The server may ask twice for the same thing: it is written down once, and told once.
     */
    public function test_it_is_written_once(): void {
        global $DB;
        $sink = $this->redirectMessages();
        $ref = '20261202T213000Z-101';
        $first = door::server_open($ref, time() - 120, '203.0.113.7', self::KEY, 'prov.daniel', '', false);
        $again = door::server_open($ref, time() - 120, '203.0.113.7', self::KEY, 'prov.daniel', '', false);
        $this->assertEquals($first, $again);
        $this->assertEquals(1, $DB->count_records(door::TABLE, ['ref' => $ref]));
        door::server_reason($ref, 'Mirar la copia de anoche');
        door::server_reason($ref, 'Mirar la copia de anoche');
        door::server_close($ref, time() - 30, false, false);
        door::server_close($ref, time() - 30, false, false);
        $this->assertCount(2, $this->to_manager($sink));
        $this->assertEquals(1, $DB->get_field(door::TABLE, 'seq', ['ref' => $ref]));
    }

    /**
     * When it ends it is sealed in the chain, and the mark goes out with what it was for and the key.
     */
    public function test_it_ends_sealed(): void {
        global $DB;
        $ref = '20261202T213000Z-102';
        $id = door::server_open($ref, time() - 600, '2001:db8::7', self::KEY, 'prov.daniel', '', false);
        door::server_reason($ref, 'Mirar la copia de anoche');
        $sink = $this->redirectMessages();
        door::server_close($ref, time() - 60, false, false);
        $entry = $DB->get_record(door::TABLE, ['id' => $id]);
        $this->assertEquals('server', $entry->closedhow);
        $this->assertEquals(1, (int) $entry->seq);
        $this->assertNotEmpty($entry->hash);
        $this->assertEquals([], door::broken());
        $this->assertCount(0, door::in_server());
        $mine = $this->to_manager($sink);
        $this->assertCount(1, $mine);
        $this->assertEquals('doorsealed', $mine[0]->eventtype);
        foreach ([$entry->hash, 'Mirar la copia de anoche', self::KEY, '2001:db8::7', 'Daniel Ferrer'] as $text) {
            $this->assertStringContainsString($text, $mine[0]->fullmessage);
        }
        // Once sealed, what it was for does not change.
        $this->assertTrue($this->refused(function () use ($ref): void {
            door::server_reason($ref, 'Otra cosa');
        }));
        // Changing what the server wrote down shows, as with any visit.
        $summary = json_decode($entry->summary, true);
        $summary['from'] = '198.51.100.1';
        $DB->set_field(door::TABLE, 'summary', json_encode($summary), ['id' => $id]);
        $this->assertEquals([1], door::broken());
    }

    /**
     * The door and the server go on side by side, and share the chain in the order they end.
     */
    public function test_alongside_the_door(): void {
        global $DB;
        $visit = door::open('requested', 'Instalar un complemento', 1, (int) $this->manager->id);
        door::server_open('20261202T213000Z-103', time() - 30, '203.0.113.7', self::KEY, 'prov.daniel', '', false);
        door::server_open('20261202T213000Z-104', time() - 20, '203.0.113.8', self::KEY, 'prov.daniel', '', false);
        $this->assertEquals($visit, door::current()->id);
        $this->assertCount(2, door::in_server());
        door::close($visit, 'client');
        $this->assertCount(2, door::in_server());
        // The clock does not end an entry to the server, however late it is.
        door::tick(time() + 2 * DAYSECS);
        $this->assertCount(2, door::in_server());
        door::server_close('20261202T213000Z-104', time(), false, false);
        door::server_close('20261202T213000Z-103', time(), false, false);
        $seqs = $DB->get_records_menu(door::TABLE, null, 'seq ASC', 'id, seq');
        $this->assertEquals([1, 2, 3], array_values(array_map('intval', $seqs)));
        $this->assertEquals([], door::broken());
        // The card's last visit is the door's, not the server's.
        $card = doorview::door(false, (int) $this->manager->id);
        $this->assertStringContainsString('Instalar un complemento', $card['last']);
        $this->assertEquals([], $card['server']);
    }

    /**
     * What is wrong is refused for good: asked again, it would be refused again.
     */
    public function test_refusals(): void {
        $now = time();
        $calls = [
            'a reference with spaces' => function () use ($now): void {
                door::server_open('a b', $now, '203.0.113.7', self::KEY, '', '', false);
            },
            'no time' => function (): void {
                door::server_open('r1', 0, '203.0.113.7', self::KEY, '', '', false);
            },
            'a time ahead' => function () use ($now): void {
                door::server_open('r1', $now + HOURSECS, '203.0.113.7', self::KEY, '', '', false);
            },
            'no address' => function () use ($now): void {
                door::server_open('r1', $now, 'here', self::KEY, '', '', false);
            },
            'no fingerprint' => function () use ($now): void {
                door::server_open('r1', $now, '203.0.113.7', 'ssh-ed25519 AAAA', '', '', false);
            },
            'no username' => function () use ($now): void {
                door::server_open('r1', $now, '203.0.113.7', self::KEY, 'Daniel Ferrer', '', false);
            },
            'a reason for nothing' => function (): void {
                door::server_reason('r2', 'Algo');
            },
            'an empty reason' => function () use ($now): void {
                door::server_open('r3', $now - 60, '203.0.113.7', self::KEY, '', '', false);
                door::server_reason('r3', "  \t ");
            },
            'the end of nothing' => function () use ($now): void {
                door::server_close('r2', $now, false, false);
            },
            'an end before the start' => function () use ($now): void {
                door::server_open('r4', $now - 60, '203.0.113.7', self::KEY, '', '', false);
                door::server_close('r4', $now - 120, false, false);
            },
        ];
        foreach ($calls as $name => $call) {
            $this->assertTrue($this->refused($call), $name);
        }
    }

    /**
     * A key that is nobody's of the provider is said as such, and someone not yet in the site, by the username.
     */
    public function test_who(): void {
        global $DB;
        $sink = $this->redirectMessages();
        $id = door::server_open('r10', time() - 60, '203.0.113.7', self::KEY, '', '', false);
        $summary = json_decode($DB->get_field(door::TABLE, 'summary', ['id' => $id]), true);
        $this->assertEquals([], $summary['people']);
        $this->assertStringContainsString(self::KEY, $this->to_manager($sink)[0]->fullmessage);
        $this->assertEquals(get_string(
            'doorserverbykeyless',
            'block_oksigeniaaravo',
            (object) ['key' => self::KEY, 'from' => '203.0.113.7']
        ), doorview::server_by($summary));
        $this->assertEquals(get_string(
            'doorserverbykeylessend',
            'block_oksigeniaaravo',
            (object) ['key' => 'AihbdA', 'from' => '203.0.113.7']
        ), doorview::server_by($summary, true));
        $id = door::server_open('r11', time() - 60, '203.0.113.7', self::KEY, 'nueva.persona', '', false);
        $summary = json_decode($DB->get_field(door::TABLE, 'summary', ['id' => $id]), true);
        $this->assertEquals(['nueva.persona'], $summary['people']);
    }

    /**
     * An entry written down with the site down says so; a session that was cut, that its end is approximate.
     */
    public function test_queued_and_lost(): void {
        $sink = $this->redirectMessages();
        // One time for both ends: two calls could fall in different seconds and make it 1 h 1 min.
        $then = time() - DAYSECS;
        door::server_open('r20', $then, '203.0.113.7', self::KEY, 'prov.daniel', '', true);
        $this->assertStringContainsString(
            get_string('doornotice_serverqueued', 'block_oksigeniaaravo'),
            $this->to_manager($sink)[0]->fullmessage
        );
        door::server_close('r20', $then + HOURSECS, true, true);
        $month = doorview::page((int) $this->manager->id)['months'][0];
        // The month says the entries to the server apart, never as the door open.
        $this->assertEquals(get_string('doormonthserverone', 'block_oksigeniaaravo', local\minutes::format(60)), $month['total']);
        $rows = $month['visits'];
        $this->assertCount(1, $rows);
        $this->assertTrue($rows[0]['isserver']);
        $this->assertTrue($rows[0]['islost']);
        $this->assertEquals(get_string('doorhow_lost', 'block_oksigeniaaravo'), $rows[0]['howtext']);
        $this->assertEquals(get_string('doorserverqueued_both', 'block_oksigeniaaravo'), $rows[0]['nothing']);
        $this->assertEquals(get_string('doorservernoreason', 'block_oksigeniaaravo'), $rows[0]['reason']);
        // No reason is said quieter than a reason; the key, by how it ends, and whole in the seal.
        $this->assertTrue($rows[0]['noreason']);
        $this->assertFalse($rows[0]['iskeyless']);
        $this->assertStringContainsString('AihbdA', $rows[0]['who']);
        $this->assertStringNotContainsString(self::KEY, $rows[0]['who']);
        $this->assertEquals(self::KEY, $rows[0]['seal']['key']);
    }

    /**
     * The download has the server's facts in their own columns.
     */
    public function test_download(): void {
        door::server_open('r30', time() - 600, '203.0.113.7', self::KEY, 'prov.daniel', 'rsync -a plantilla/ /srv', false);
        door::server_close('r30', time() - 300, false, false);
        $rows = doorview::export_rows();
        $this->assertCount(1, $rows);
        $this->assertEquals('203.0.113.7', $rows[0]['from']);
        $this->assertEquals(self::KEY, $rows[0]['key']);
        $this->assertEquals('rsync -a plantilla/ /srv', $rows[0]['command']);
        $this->assertEquals('Daniel Ferrer', $rows[0]['people']);
        $this->assertEquals('', $rows[0]['actions']);
        $this->assertNotEmpty($rows[0]['hash']);
    }

    /**
     * What the door covers is said as the setting says.
     */
    public function test_scope(): void {
        $this->assertEquals(
            get_string('doorscopeshort', 'block_oksigeniaaravo'),
            doorview::door(false, (int) $this->manager->id)['scope']
        );
        set_config('serverentries', 1, 'block_oksigeniaaravo');
        $this->assertEquals(
            get_string('doorscopeshortserver', 'block_oksigeniaaravo'),
            doorview::door(false, (int) $this->manager->id)['scope']
        );
        $this->assertStringStartsWith(
            get_string('doorscopewithserver', 'block_oksigeniaaravo'),
            doorview::page((int) $this->manager->id)['scope']
        );
    }
}
