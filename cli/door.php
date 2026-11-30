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
 * The provider's access door from the server. Agrees a visit for later, such as the monthly review, which the client sees
 * coming on the card and can move, and which opens and closes by itself; and, for emergencies, opens or closes it now:
 * the opening is written down as an emergency, with its reason, and the client's people are told at once.
 *
 *   php blocks/oksigeniaaravo/cli/door.php --plan="2026-12-15 09:00" --reason="The December review" --hours=2
 *   php blocks/oksigeniaaravo/cli/door.php --open --reason="The site does not let anyone in" --hours=2
 *   php blocks/oksigeniaaravo/cli/door.php --close
 *   php blocks/oksigeniaaravo/cli/door.php --status
 *
 * The time of --plan is the site's, as YYYY-MM-DD HH:MM.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

use block_oksigeniaaravo\local\door;

[$options, $unrecognized] = cli_get_params(
    ['plan' => '', 'open' => false, 'close' => false, 'status' => false, 'reason' => '', 'hours' => 2, 'help' => false],
    ['h' => 'help']
);
if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}
if ($options['help'] || ($options['plan'] === '' && !$options['open'] && !$options['close'] && !$options['status'])) {
    cli_writeln('Options: --plan="YYYY-MM-DD HH:MM" [--reason="..."] [--hours=1|2|4], --open --reason="..." [--hours=1|2|4], '
        . '--close, --status');
    exit(0);
}
$current = door::current();
if ($options['plan'] !== '') {
    $when = door::parse_time((string) $options['plan']);
    if (!$when) {
        cli_error('The time of --plan is the site\'s, as YYYY-MM-DD HH:MM.');
    }
    $id = door::schedule($when, (string) $options['reason'], (int) $options['hours'], 0);
    cli_writeln('Agreed: visit ' . $id . ', ' . userdate($when) . '.');
} else if ($options['open']) {
    $id = door::open('emergency', (string) $options['reason'], (int) $options['hours'], 0);
    cli_writeln('Open: visit ' . $id . '.');
} else if ($options['close']) {
    if ($current) {
        door::close((int) $current->id, 'provider');
        cli_writeln('Closed.');
    } else {
        cli_writeln('It was closed already.');
    }
} else {
    cli_writeln($current ? 'Open until ' . userdate($current->closesat) . '.' : 'Closed.');
    foreach (door::planned() as $visit) {
        cli_writeln('Agreed: visit ' . $visit->id . ', ' . userdate($visit->scheduledat) . ', ' . $visit->hours . ' h.');
    }
}
