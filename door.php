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

/**
 * Opens and closes the access door, and moves a planned visit: the forms of the door come here.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');

use block_oksigeniaaravo\local\door;
use block_oksigeniaaravo\local\doorview;

require_login();
$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/blocks/oksigeniaaravo/door.php'));
require_sesskey();
require_capability('block/oksigeniaaravo:door', context_system::instance());
if (!door::can_operate((int) $USER->id) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    throw new moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
}

door::tick();
$id = optional_param('id', 0, PARAM_INT);
if (optional_param('close', 0, PARAM_BOOL)) {
    door::close($id, 'client');
    $SESSION->block_oksigeniaaravo_justclosed = 1;
} else if (optional_param('day', '', PARAM_RAW) !== '') {
    $day = required_param('day', PARAM_RAW);
    $hour = required_param('hour', PARAM_INT);
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $day, $m) || !in_array($hour, doorview::DAYHOURS, true)) {
        throw new moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
    }
    door::reschedule($id, make_timestamp((int) $m[1], (int) $m[2], (int) $m[3], $hour));
} else {
    $kind = required_param('kind', PARAM_ALPHA);
    if ($kind === 'emergency') {
        throw new moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
    }
    $reason = optional_param('reason', '', PARAM_TEXT);
    door::open($kind, $reason, required_param('hours', PARAM_INT), (int) $USER->id);
}
redirect(get_local_referer(false) ?: new moodle_url('/my/'));
