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
 * The visits through the access door.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');

use block_oksigeniaaravo\local\door;
use block_oksigeniaaravo\local\doorview;
use block_oksigeniaaravo\local\proposals;

require_login();
$context = context_system::instance();
require_capability('block/oksigeniaaravo:view', $context);
door::tick();

$dataformat = optional_param('dataformat', '', PARAM_ALPHA);
if ($dataformat !== '') {
    $columns = [];
    $names = ['agreed', 'opened', 'closed', 'kind', 'reason', 'people', 'openedby', 'how', 'actions', 'from', 'key', 'command',
        'queued', 'hash'];
    foreach ($names as $name) {
        $columns[$name] = get_string('doorcol_' . $name, 'block_oksigeniaaravo');
    }
    $filename = 'aravo-' . get_string('doorfile', 'block_oksigeniaaravo') . '-' . date('Ymd');
    \core\dataformat::download_data($filename, $dataformat, $columns, new ArrayIterator(doorview::export_rows()));
    die;
}

$title = get_string('doorvisitstitle', 'block_oksigeniaaravo', doorview::provider());
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/blocks/oksigeniaaravo/visits.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$data = doorview::page((int) $USER->id);
if ($data['months']) {
    foreach (['csv' => 'CSV', 'excel' => 'Excel'] as $name => $label) {
        $plugin = core_plugin_manager::instance()->get_plugin_info('dataformat_' . $name);
        if ($plugin && $plugin->is_enabled()) {
            $url = new moodle_url('/blocks/oksigeniaaravo/visits.php', ['dataformat' => $name]);
            $data['downloads'][] = ['url' => $url->out(false), 'name' => $label];
        }
    }
}
// «Sugerencias», of the common kit, in the row of the heading.
$suggest = proposals::button('block_oksigeniaaravo', $title);
if ($suggest !== '') {
    $PAGE->add_header_action($suggest);
}
echo $OUTPUT->header();
echo $OUTPUT->render_from_template('block_oksigeniaaravo/visits', $data);
echo $OUTPUT->footer();
