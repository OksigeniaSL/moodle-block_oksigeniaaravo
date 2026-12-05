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

namespace block_oksigeniaaravo\task;

use block_oksigeniaaravo\local\door;

/**
 * The clock of the access door: closes the visits whose time is up, opens the planned ones and plans the next visit of the
 * monthly rule.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class door_tick extends \core\task\scheduled_task {
    /**
     * The task name shown in the admin pages.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('task_door', 'block_oksigeniaaravo');
    }

    /**
     * Runs the clock.
     *
     * @return void
     */
    public function execute(): void {
        if (door::enabled()) {
            door::tick();
            door::plan_month();
        }
    }
}
