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
 * The monthly review, set once: each month the next visit is planned by itself, and the client sees it coming and can move
 * it. The week is first, second, third, fourth or last; the day, in English; the time, the site's. Without --reason, each
 * visit says «Review of» and its month. --monthly=off takes the rule away, with the visit it had planned.
 *
 *   php blocks/oksigeniaaravo/cli/door.php --monthly="first tuesday 10:00" --hours=2 [--reason="..."]
 *   php blocks/oksigeniaaravo/cli/door.php --monthly=off
 *
 * The server writes down here each entry of the provider's people to it, as a visit of its own that does not open the door:
 *
 *   php blocks/oksigeniaaravo/cli/door.php --server-open --ref=<session> --at=<unix time> --from=<IP> --key=SHA256:...
 *       [--who=<username>] [--command="..."] [--queued]
 *   php blocks/oksigeniaaravo/cli/door.php --server-reason --ref=<session> --reason="..."
 *   php blocks/oksigeniaaravo/cli/door.php --server-close --ref=<session> --at=<unix time> [--lost] [--queued]
 *
 * --ref is the server's own id of the session: asked twice, the same order does nothing the second time. --at is the
 * server's time of the entry or the exit; --queued, that it comes late because the site was down; --lost, that the session
 * was cut and --at is the last time known. The reason is taken only while the entry goes on.
 * They exit with 0 when it is written down, now or before; with 2 when it is refused for good (asked again, it would be
 * refused again); with anything else when it could not be written down now, and it can be asked again later.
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
    ['plan' => '', 'monthly' => '', 'open' => false, 'close' => false, 'status' => false, 'reason' => '', 'hours' => 2,
        'help' => false, 'server-open' => false, 'server-reason' => false, 'server-close' => false, 'ref' => '', 'at' => '',
        'from' => '', 'key' => '', 'who' => '', 'command' => '', 'queued' => false, 'lost' => false],
    ['h' => 'help']
);
if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)), 2);
}
$server = $options['server-open'] || $options['server-reason'] || $options['server-close'];
$asked = $options['plan'] !== '' || $options['monthly'] !== '' || $options['open'] || $options['close'] || $options['status']
    || $server;
if ($options['help'] || !$asked) {
    cli_writeln('Options: --plan="YYYY-MM-DD HH:MM" [--reason="..."] [--hours=1|2|4], '
        . '--monthly="first|second|third|fourth|last <day> HH:MM" [--reason="..."] [--hours=1|2|4] or --monthly=off, '
        . '--open --reason="..." [--hours=1|2|4], '
        . '--close, --status; and, from the server, --server-open --ref --at --from --key [--who] [--command] [--queued], '
        . '--server-reason --ref --reason, --server-close --ref --at [--lost] [--queued]');
    exit(0);
}
if ($server) {
    $at = (string) $options['at'];
    $at = preg_match('/^[0-9]{1,12}$/', $at) ? (int) $at : 0;
    try {
        if ($options['server-open']) {
            $id = door::server_open(
                (string) $options['ref'],
                $at,
                (string) $options['from'],
                (string) $options['key'],
                (string) $options['who'],
                (string) $options['command'],
                (bool) $options['queued']
            );
            cli_writeln('Written down: entry ' . $id . '.');
        } else if ($options['server-reason']) {
            door::server_reason((string) $options['ref'], (string) $options['reason']);
            cli_writeln('Reason written down.');
        } else {
            door::server_close((string) $options['ref'], $at, (bool) $options['lost'], (bool) $options['queued']);
            cli_writeln('Ended and sealed.');
        }
    } catch (moodle_exception $e) {
        if ($e->errorcode === 'doorserverrefused') {
            cli_problem('Refused for good: ' . $e->a);
            exit(2);
        }
        cli_problem('Not written down now: ' . $e->getMessage());
        exit(1);
    } catch (Throwable $e) {
        cli_problem('Not written down now: ' . $e->getMessage());
        exit(1);
    }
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
} else if ($options['monthly'] !== '') {
    if ($options['monthly'] === 'off') {
        door::set_monthly(null);
        cli_writeln('No monthly visit.');
    } else {
        $rule = door::parse_monthly((string) $options['monthly']);
        if (!$rule) {
            cli_error('The rule of --monthly is the week (first, second, third, fourth or last), the day in English and the '
                . 'site\'s time, as "first tuesday 10:00".');
        }
        $id = door::set_monthly($rule, (int) $options['hours'], (string) $options['reason']);
        $next = $id ? $DB->get_record('block_oksigeniaaravo_door', ['id' => $id]) : null;
        cli_writeln('Every month: ' . implode(' ', $rule) . ', ' . $options['hours'] . ' h.'
            . ($next ? ' Agreed: visit ' . $next->id . ', ' . userdate($next->scheduledat) . '.' : ''));
    }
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
    $rule = door::monthly();
    if ($rule) {
        cli_writeln('Every month: ' . $rule['week'] . ' ' . $rule['weekday'] . ' ' . $rule['time'] . ', ' . $rule['hours'] . ' h.');
    }
    foreach (door::planned() as $visit) {
        cli_writeln('Agreed: visit ' . $visit->id . ', ' . userdate($visit->scheduledat) . ', ' . $visit->hours . ' h.');
    }
}
