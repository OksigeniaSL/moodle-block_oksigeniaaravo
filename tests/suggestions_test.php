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
use block_oksigeniaaravo\local\notes;
use block_oksigeniaaravo\local\proposals;
use block_oksigeniaaravo\privacy\provider;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\writer;

/**
 * «Sugerencias» and «No entiendo algo» of the common kit in the card, the register and the page of the visits: the help of
 * each named piece, the button, the tables and what is kept of a person.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniaaravo\privacy\provider
 * @covers     \block_oksigeniaaravo\privacy\suggestions
 */
final class suggestions_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Every piece named in the templates has its help, and every help is for a piece that is there.
     */
    public function test_every_named_piece_has_its_help(): void {
        global $CFG;
        $c = 'block_oksigeniaaravo';
        $named = [];
        foreach (glob($CFG->dirroot . '/blocks/oksigeniaaravo/templates/*.mustache') as $file) {
            preg_match_all('/data-oks-anchor="([^"]+)"/', file_get_contents($file), $found);
            $named = array_merge($named, $found[1]);
        }
        $helps = component_callback($c, 'oks_ayudas', [], []);
        sort($named);
        $pieces = array_keys($helps);
        sort($pieces);
        $this->assertSame($named, $pieces);
        foreach ($pieces as $piece) {
            $this->assertTrue(notes::named($piece), $piece);
            $this->assertGreaterThan(60, \core_text::strlen(get_string('help:' . $piece, $c)), $piece);
        }
        $help = notes::help($c, 'hours.bag');
        $this->assertSame(get_string('bagtitle', $c), $help['title']);
        $this->assertSame(get_string('help:hours.bag', $c), $help['text']);
        $this->assertNull(notes::help($c, 'hours.nothinghere'));
    }

    /**
     * The button is there for whoever may propose, and the kit's tables are installed.
     */
    public function test_the_button_and_the_tables(): void {
        global $DB;
        $this->setAdminUser();
        $html = proposals::button('block_oksigeniaaravo', 'Support hours', 'aravo-suggest');
        $this->assertStringContainsString('data-marandu-proposal="block_oksigeniaaravo"', $html);
        $this->assertStringContainsString('data-service="block_oksigeniaaravo_proposal_send"', $html);
        $this->assertTrue(has_capability('block/oksigeniaaravo:proposals', \context_system::instance()));
        $this->setGuestUser();
        $this->assertSame('', proposals::button('block_oksigeniaaravo', 'Support hours'));
        $dbman = $DB->get_manager();
        foreach (['proposal', 'note', 'help'] as $table) {
            $this->assertTrue($dbman->table_exists('block_oksigeniaaravo_' . $table), $table);
        }
    }

    /**
     * What someone proposed is exported and forgotten; the visits of the door they opened stay, without their name.
     */
    public function test_what_someone_proposed_is_exported_and_forgotten(): void {
        global $DB;
        $c = 'block_oksigeniaaravo';
        $person = $this->getDataGenerator()->create_user();
        $now = time();
        $DB->insert_record(proposals::TABLE, (object) ['userid' => $person->id, 'component' => $c, 'screen' => 'Support hours',
            'body' => 'That the register could be read by week', 'status' => 'new', 'kind' => 'idea', 'timecreated' => $now,
            'timemodified' => $now]);
        $visit = $DB->insert_record(door::TABLE, (object) ['kind' => 'requested', 'reason' => 'An update', 'hours' => 1,
            'openedby' => $person->id, 'closedhow' => '', 'timecreated' => $now]);
        $system = \context_system::instance();
        $this->assertSame([(int) $system->id], array_map('intval', provider::get_contexts_for_userid((int) $person->id)
            ->get_contextids()));
        $approved = new approved_contextlist($person, $c, [$system->id]);
        provider::export_user_data($approved);
        $data = writer::with_context($system)->get_data([get_string('pluginname', $c), get_string('proposal:button', $c)]);
        $this->assertSame('That the register could be read by week', $data->proposals[0]['text']);
        provider::delete_data_for_user($approved);
        $this->assertFalse($DB->record_exists(proposals::TABLE, ['userid' => $person->id]));
        $this->assertEquals(0, $DB->get_field(door::TABLE, 'openedby', ['id' => $visit]));
    }
}
