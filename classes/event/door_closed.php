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

namespace block_oksigeniaaravo\event;

/**
 * The provider's access door was closed, written in the site's log.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class door_closed extends \core\event\base {
    /**
     * Makes the event of a visit.
     *
     * @param \stdClass $visit The visit.
     * @return \core\event\base
     */
    public static function create_from_visit(\stdClass $visit): \core\event\base {
        return self::create([
            'context' => \context_system::instance(),
            'objectid' => (int) $visit->id,
            'relateduserid' => (int) $visit->userid,
            'other' => ['kind' => $visit->kind, 'reason' => $visit->reason, 'closedhow' => $visit->closedhow],
        ]);
    }

    /**
     * The kind of event.
     *
     * @return void
     */
    protected function init(): void {
        $this->data['crud'] = 'u';
        $this->data['edulevel'] = self::LEVEL_OTHER;
        $this->data['objecttable'] = 'block_oksigeniaaravo_door';
    }

    /**
     * The event's name.
     *
     * @return string
     */
    public static function get_name(): string {
        return get_string('event_door_closed', 'block_oksigeniaaravo');
    }

    /**
     * What happened, for the log.
     *
     * @return string
     */
    public function get_description(): string {
        return "The provider's access door was closed (visit {$this->objectid}, {$this->other['kind']}).";
    }
}
