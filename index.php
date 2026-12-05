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
 * The full register of support work: the per-month summary, the list of works and the CSV/Excel download. Read only.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');

use block_oksigeniaaravo\local\presenter;
use block_oksigeniaaravo\local\proposals;
use block_oksigeniaaravo\local\refresher;
use block_oksigeniaaravo\local\snapshot;
use block_oksigeniaaravo\local\store;

require_login();
$context = context_system::instance();
require_capability('block/oksigeniaaravo:view', $context);

$dataformat = optional_param('dataformat', '', PARAM_ALPHA);
if ($dataformat !== '') {
    // A read-only export of the same data the page already shows, so no sesskey is needed, like other Moodle tables.
    $snap = snapshot::from_store();
    $rows = $snap ? presenter::export_rows($snap) : [];
    $columns = presenter::export_columns();
    $keys = array_keys($columns);
    \core\dataformat::download_data(
        presenter::export_filename(time()),
        $dataformat,
        $columns,
        new ArrayIterator($rows),
        function ($row) use ($keys) {
            $out = [];
            foreach ($keys as $key) {
                $out[] = $row[$key] ?? '';
            }
            return $out;
        }
    );
    die;
}

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/blocks/oksigeniaaravo/index.php'));
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('registertitle', 'block_oksigeniaaravo'));
$PAGE->set_heading(get_string('registertitle', 'block_oksigeniaaravo'));

refresher::refresh_if_stale();

// «Sugerencias», of the common kit, in the row of the heading.
$suggest = proposals::button('block_oksigeniaaravo', get_string('registertitle', 'block_oksigeniaaravo'));
if ($suggest !== '') {
    $PAGE->add_header_action($suggest);
}
echo $OUTPUT->header();
$meta = store::get();
$snap = snapshot::from_row($meta);
if (!$snap) {
    $empty = presenter::empty_state($meta, is_siteadmin());
    $message = s($empty['message']);
    if (!empty($empty['adminhint'])) {
        $hint = s($empty['adminhint']);
        if (!empty($empty['adminurl'])) {
            $hint .= ' ' . html_writer::link($empty['adminurl'], s($empty['adminlink']));
        }
        $message .= html_writer::tag('p', $hint, ['class' => 'mb-0 mt-2']);
    }
    echo $OUTPUT->notification($message, 'info');
} else {
    $data = presenter::page($snap, $meta, is_siteadmin());
    if (!empty($data['hasentries'])) {
        // The download as plain links, no select and no script: CSV and Excel, the two a
        // manager works with, when the site has them on; if it has neither, whatever formats it has on, so the
        // download never goes missing.
        $short = ['csv' => 'CSV', 'excel' => 'Excel', 'ods' => 'ODS', 'json' => 'JSON', 'html' => 'HTML', 'pdf' => 'PDF'];
        $enabled = [];
        foreach (core_plugin_manager::instance()->get_plugins_of_type('dataformat') as $name => $plugin) {
            if ($plugin->is_enabled()) {
                $enabled[] = $name;
            }
        }
        $chosen = array_values(array_intersect(['csv', 'excel'], $enabled)) ?: $enabled;
        $data['downloads'] = [];
        foreach ($chosen as $name) {
            $data['downloads'][] = [
                'url' => (new moodle_url('/blocks/oksigeniaaravo/index.php', ['dataformat' => $name]))->out(false),
                'name' => $short[$name] ?? get_string('dataformat', 'dataformat_' . $name),
            ];
        }
    }
    echo $OUTPUT->render_from_template('block_oksigeniaaravo/register', $data);
}
echo $OUTPUT->footer();
