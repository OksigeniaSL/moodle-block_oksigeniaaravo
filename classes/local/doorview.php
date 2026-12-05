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

namespace block_oksigeniaaravo\local;

/**
 * What the access door shows: in the card, and on the page of the visits.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class doorview {
    /** @var int[] The hours of the day a planned visit can be moved to. */
    const DAYHOURS = [9, 12, 16];

    /** @var int How many working days are offered to move a planned visit to. */
    const DAYS = 6;

    /**
     * The provider's name.
     *
     * @return string
     */
    public static function provider(): string {
        $snap = snapshot::from_store();
        $name = $snap ? $snap->provider() : '';
        $name = $name !== '' ? $name : trim((string) get_config('block_oksigeniaaravo', 'provider'));
        return $name !== '' ? $name : get_string('doorprovider', 'block_oksigeniaaravo');
    }

    /**
     * The context of the door template.
     *
     * @param bool $onpage Whether it goes on the page of the visits (true) or in the card (false).
     * @param int $userid Who looks.
     * @return array|false False if the site has no door.
     */
    public static function door(bool $onpage, int $userid) {
        global $SESSION;
        if (!door::enabled()) {
            return false;
        }
        $visit = door::current();
        $operates = door::can_operate($userid);
        $context = [
            'onpage' => $onpage,
            'isopen' => (bool) $visit,
            'isemergency' => $visit && $visit->kind === 'emergency',
            'hascome' => false,
            'just' => '',
            'next' => false,
            'nexts' => [],
            'several' => false,
            'open' => false,
            'close' => false,
            'last' => '',
            'warnings' => self::warnings(),
            'server' => self::server_now(),
            'scope' => $onpage ? '' : get_string(
                self::with_server() ? 'doorscopeshortserver' : 'doorscopeshort',
                'block_oksigeniaaravo'
            ),
            'visitsurl' => $onpage ? '' : (new \moodle_url('/blocks/oksigeniaaravo/visits.php'))->out(false),
        ];
        if ($visit) {
            $context['state'] = $context['isemergency'] ? 'emergency' : 'open';
            return array_merge($context, self::open_part($visit, $operates));
        }
        $context['state'] = 'closed';
        $context['title'] = get_string('doorclosed', 'block_oksigeniaaravo');
        $nobody = $context['warnings'] ? 'doornobodyelse' : 'doornobody';
        $context['nobody'] = get_string($nobody, 'block_oksigeniaaravo', self::provider());
        if (!empty($SESSION->block_oksigeniaaravo_justclosed)) {
            $context['just'] = get_string('doorjustclosed', 'block_oksigeniaaravo');
            unset($SESSION->block_oksigeniaaravo_justclosed);
        }
        $context['last'] = self::last_line();
        foreach (door::planned() as $visit) {
            $context['nexts'][] = self::next_part($visit, $operates);
        }
        if ($context['nexts']) {
            $first = $context['nexts'][0];
            $context['next'] = ['weekday' => $first['weekday'], 'day' => $first['day']];
            $context['several'] = count($context['nexts']) > 1;
        }
        if ($operates) {
            $context['open'] = self::opener();
        }
        return $context;
    }

    /**
     * The names of the setting that this door does not close, each said: those of site administrators, and those that are
     * nobody's, since the account meant by a name written wrong goes on as it was.
     *
     * @return string[]
     */
    private static function warnings(): array {
        $warnings = [];
        foreach (['admin' => 'doornotclosed', 'missing' => 'doornotfound'] as $why => $text) {
            foreach (door::left_out()[$why] as $name) {
                $warnings[] = get_string($text, 'block_oksigeniaaravo', $name);
            }
        }
        return $warnings;
    }

    /**
     * With accounts in the setting and none that the door can close, there is no door to draw, and whoever could open it has
     * to know: the reason, or empty when there is nothing to say.
     *
     * @param int $userid Who looks.
     * @return string
     */
    public static function broken_setup(int $userid): string {
        $out = door::left_out();
        if (door::enabled() || (!$out['admin'] && !$out['missing'])) {
            return '';
        }
        if (!has_capability('block/oksigeniaaravo:door', \context_system::instance(), $userid)) {
            return '';
        }
        $names = implode(', ', array_merge($out['admin'], $out['missing']));
        return get_string('doorbroken', 'block_oksigeniaaravo', $names);
    }

    /**
     * What an open door shows.
     *
     * @param \stdClass $visit The visit.
     * @param bool $operates Whether who looks may close it.
     * @return array
     */
    private static function open_part(\stdClass $visit, bool $operates): array {
        $now = time();
        $total = max(1, (int) $visit->closesat - (int) $visit->openedat);
        $left = max(0, (int) $visit->closesat - $now);
        $came = door::came_in($visit);
        $provider = self::provider();
        return [
            'hascome' => (bool) $came,
            'title' => $came ? get_string('doorinside', 'block_oksigeniaaravo', $provider)
                : get_string('dooropen', 'block_oksigeniaaravo'),
            'what' => $visit->reason,
            'who' => $came ? implode(', ', array_map('fullname', $came))
                : get_string('doornotyet', 'block_oksigeniaaravo'),
            'opened' => self::opened($visit, true),
            'left' => minutes::format((int) ceil($left / MINSECS)),
            'percent' => round(100 * $left / $total, 2),
            'closes' => get_string('doorcloses', 'block_oksigeniaaravo', self::clock((int) $visit->closesat)),
            'until' => (int) $visit->closesat,
            'now' => $now,
            'total' => $total,
            'format' => [
                'hm' => get_string('durationhm', 'block_oksigeniaaravo', ['h' => 'H', 'm' => 'M']),
                'h' => get_string('durationh', 'block_oksigeniaaravo', ['h' => 'H']),
                'm' => get_string('durationm', 'block_oksigeniaaravo', ['m' => 'M']),
                's' => get_string('doorseconds', 'block_oksigeniaaravo', 'S'),
            ],
            'closing' => get_string('doorclosing', 'block_oksigeniaaravo'),
            'close' => $operates ? ['action' => self::action(), 'sesskey' => sesskey(), 'id' => (int) $visit->id] : false,
        ];
    }

    /**
     * The visit agreed for later.
     *
     * @param \stdClass $visit The visit.
     * @param bool $operates Whether who looks may move it.
     * @return array
     */
    private static function next_part(\stdClass $visit, bool $operates): array {
        $when = (int) $visit->scheduledat;
        $change = false;
        if ($operates) {
            $days = [];
            $checked = userdate($when, '%Y-%m-%d', 99, false);
            // From two days before the one agreed, never before tomorrow, and only working days.
            $day = max(strtotime('tomorrow'), $when - 2 * DAYSECS);
            while (count($days) < self::DAYS) {
                if ((int) userdate($day, '%u', 99, false) < 6) {
                    $value = userdate($day, '%Y-%m-%d', 99, false);
                    $days[] = ['value' => $value, 'weekday' => userdate($day, '%a'), 'day' => userdate($day, '%d'),
                        'month' => userdate($day, '%b'), 'checked' => $value === $checked];
                }
                $day += DAYSECS;
            }
            $agreed = (int) userdate($when, '%H%M', 99, false);
            $hours = array_map(static function (int $hour) use ($agreed): array {
                return ['value' => $hour, 'name' => sprintf('%02d:00', $hour),
                    'until' => $agreed === $hour * 100 ? get_string('doorhournow', 'block_oksigeniaaravo') : ''];
            }, self::DAYHOURS);
            $change = ['action' => self::action(), 'sesskey' => sesskey(), 'id' => (int) $visit->id, 'days' => $days,
                'hours' => $hours];
        }
        $text = get_string('doornext', 'block_oksigeniaaravo', (object) [
            'day' => self::day($when), 'time' => self::clock($when), 'reason' => $visit->reason,
            'until' => self::clock($when + $visit->hours * HOURSECS),
        ]);
        // A visit of the monthly rule says, under it, that it comes back every month; and beside «Change the day», what
        // changing it does.
        $repeat = '';
        $rule = door::monthly();
        if ($rule && strpos((string) $visit->ref, door::MONTH) === 0) {
            $repeat = self::monthly_line($rule, $when);
        }
        if ($change) {
            $change['hint'] = $repeat !== '' ? get_string('doormonthlyone', 'block_oksigeniaaravo') : '';
        }
        return [
            'weekday' => userdate($when, '%a'),
            'day' => userdate($when, '%d'),
            'text' => $text,
            'repeat' => $repeat,
            'change' => $change,
        ];
    }

    /**
     * That a visit comes back every month, and when: its time, as the person's clock says it.
     *
     * @param array $rule The monthly rule.
     * @param int $when One of its visits.
     * @return string
     */
    public static function monthly_line(array $rule, int $when): string {
        $c = 'block_oksigeniaaravo';
        return get_string('doormonthly', $c, (object) [
            'week' => get_string('doorweek_' . $rule['week'], $c),
            'weekday' => get_string('doorweekday_' . $rule['weekday'], $c),
            'time' => self::clock($when),
        ]);
    }

    /**
     * The form that opens the door.
     *
     * @return array
     */
    private static function opener(): array {
        $kinds = [];
        foreach (['requested', 'review', 'other'] as $kind) {
            $kinds[] = ['value' => $kind, 'name' => get_string('doorkind_' . $kind, 'block_oksigeniaaravo')];
        }
        $hours = [];
        foreach (door::HOURS as $hour) {
            $hours[] = ['value' => $hour, 'name' => minutes::format($hour * 60),
                'until' => get_string('dooruntil', 'block_oksigeniaaravo', self::clock(time() + $hour * HOURSECS))];
        }
        return ['action' => self::action(), 'sesskey' => sesskey(), 'kinds' => $kinds, 'hours' => $hours];
    }

    /**
     * The line of the last visit, or empty; and before it, that the one agreed afterwards did not open.
     *
     * @return string
     */
    private static function last_line(): string {
        $visits = door::history(1, false);
        $visit = $visits ? reset($visits) : null;
        $missed = door::missed();
        $missed = $missed ? reset($missed) : null;
        $lines = [];
        if ($missed && (!$visit || $missed->scheduledat > $visit->openedat)) {
            $lines[] = get_string('doorlastmissed', 'block_oksigeniaaravo', (object) [
                'day' => self::day((int) $missed->scheduledat), 'time' => self::clock((int) $missed->scheduledat),
                'reason' => $missed->reason]);
        }
        if ($visit && $visit->closedat) {
            $lines[] = self::last_visit($visit);
        }
        return implode(' ', $lines);
    }

    /**
     * What is said of the last visit.
     *
     * @param \stdClass $visit The visit.
     * @return string
     */
    private static function last_visit(\stdClass $visit): string {
        return get_string('doorlast', 'block_oksigeniaaravo', (object) [
            'day' => self::day((int) $visit->openedat), 'reason' => $visit->reason, 'spent' => self::spent($visit),
            'how' => self::how($visit),
        ]);
    }

    /**
     * The context of the page of the visits.
     *
     * @param int $userid Who looks.
     * @return array
     */
    public static function page(int $userid): array {
        $broken = door::broken();
        $visits = self::visits();
        $months = [];
        $closed = 0;
        foreach ($visits as $visit) {
            $when = self::when($visit);
            $key = userdate($when, '%Y-%m', 99, false);
            if (!isset($months[$key])) {
                $months[$key] = ['name' => userdate($when, get_string('monthyearformat', 'block_oksigeniaaravo')),
                    'minutes' => 0, 'happened' => 0, 'server' => 0, 'serverminutes' => 0, 'visits' => []];
            }
            if ($visit->closedhow === 'missed') {
                $months[$key]['visits'][] = self::missed_row($visit);
                continue;
            }
            $closed += $visit->closedat ? 1 : 0;
            // The door open and the server entered are said apart: an entry to the server does not open the door.
            if ($visit->kind === door::SERVER) {
                $months[$key]['server']++;
                $months[$key]['serverminutes'] += self::minutes_open($visit);
            } else {
                $months[$key]['happened']++;
                $months[$key]['minutes'] += self::minutes_open($visit);
            }
            $months[$key]['visits'][] = self::visit_row($visit, $broken);
        }
        $older = $closed;
        $list = [];
        $tied = false;
        foreach ($months as $month) {
            // The thread: from each sealed visit to the one sealed before it, past any missed in between.
            foreach ($month['visits'] as $i => $row) {
                if (!$row['ismissed']) {
                    $older -= $row['seal'] ? 1 : 0;
                    $tied = $row['seal'] && !$row['isbroken'];
                }
                $month['visits'][$i]['thread'] = $tied && $older > 0;
            }
            $totals = [];
            foreach (['happened' => ['minutes', 'doormonth'], 'server' => ['serverminutes', 'doormonthserver']] as $count => $what) {
                [$minutes, $string] = $what;
                $n = $month[$count];
                $spent = minutes::format($month[$minutes]);
                if ($n === 1) {
                    $totals[] = get_string($string . 'one', 'block_oksigeniaaravo', $spent);
                } else if ($n) {
                    $totals[] = get_string($string . 'total', 'block_oksigeniaaravo', (object) ['n' => $n, 'spent' => $spent]);
                }
            }
            $list[] = ['name' => $month['name'], 'visits' => $month['visits'], 'total' => implode('; ', $totals)];
        }
        $chain = false;
        if ($broken) {
            $chain = ['whole' => false, 'text' => get_string('doorchainbroken', 'block_oksigeniaaravo', implode(', ', $broken))];
        } else if ($closed === 1) {
            $chain = ['whole' => true, 'text' => get_string('doorchainone', 'block_oksigeniaaravo')];
        } else if ($closed) {
            $chain = ['whole' => true, 'text' => get_string('doorchainwhole', 'block_oksigeniaaravo', $closed)];
        }
        return ['door' => self::door(true, $userid), 'doorbroken' => self::broken_setup($userid), 'chain' => $chain,
            'months' => $list, 'downloads' => [],
            'empty' => $visits ? '' : get_string('doorempty', 'block_oksigeniaaravo'),
            'scope' => self::scope(),
            'registerurl' => (new \moodle_url('/blocks/oksigeniaaravo/index.php'))->out(false)];
    }

    /**
     * What this door covers, and whose name the work done from the server goes under in the logs when that account cannot
     * sign in.
     *
     * @return string
     */
    private static function scope(): string {
        $scope = get_string(self::with_server() ? 'doorscopewithserver' : 'doorscope', 'block_oksigeniaaravo');
        $server = door::server_account();
        return $server === null ? $scope : $scope . ' ' . get_string('doorscopeserver', 'block_oksigeniaaravo', $server);
    }

    /**
     * The visits that happened, are happening or were missed, newest first.
     *
     * @return \stdClass[]
     */
    private static function visits(): array {
        $visits = array_merge(door::history(), door::missed());
        usort($visits, static function (\stdClass $a, \stdClass $b): int {
            return [self::when($b), $b->id] <=> [self::when($a), $a->id];
        });
        return $visits;
    }

    /**
     * When a visit happened or, if it was missed, when it was agreed for.
     *
     * @param \stdClass $visit The visit.
     * @return int
     */
    private static function when(\stdClass $visit): int {
        return (int) ($visit->openedat ?: $visit->scheduledat);
    }

    /**
     * On the page, a visit that was agreed and that nobody could open in its time.
     *
     * @param \stdClass $visit The visit.
     * @return array
     */
    private static function missed_row(\stdClass $visit): array {
        $when = (int) $visit->scheduledat;
        return [
            'weekday' => userdate($when, '%a'),
            'day' => userdate($when, '%d'),
            'date' => userdate($when, get_string('strftimedate', 'langconfig')),
            'ismissed' => true,
            'isnow' => false,
            'isserver' => false,
            'isemergency' => false,
            'isbroken' => false,
            'reason' => $visit->reason,
            'noreason' => false,
            'iskeyless' => false,
            'did' => false,
            'nothing' => get_string('doormissed', 'block_oksigeniaaravo', (object) [
                'from' => self::clock($when), 'to' => self::clock($when + $visit->hours * HOURSECS)]),
            'work' => false,
            'seal' => false,
        ];
    }

    /**
     * A visit on its page.
     *
     * @param \stdClass $visit The visit.
     * @param int[] $broken The numbers of the visits that do not match their seal.
     * @return array
     */
    private static function visit_row(\stdClass $visit, array $broken): array {
        if ($visit->kind === door::SERVER) {
            return self::server_row($visit, $broken);
        }
        $end = (int) ($visit->closedat ?: $visit->closesat);
        $summary = json_decode((string) $visit->summary, true) ?: ['total' => 0, 'actions' => [], 'people' => []];
        $isnow = !$visit->closedat;
        if ($isnow) {
            $summary['people'] = array_values(array_map('fullname', door::came_in($visit)));
        }
        $planned = max(1, $visit->hours * HOURSECS);
        $lived = (int) ($visit->closedat ?: time()) - (int) $visit->openedat;
        $did = false;
        if (!$isnow && $summary['total']) {
            $did = ['total' => $summary['total'] === 1 ? get_string('doordoneone', 'block_oksigeniaaravo')
                : get_string('doordone', 'block_oksigeniaaravo', $summary['total']), 'actions' => $summary['actions']];
        }
        $nothing = ($summary['known'] ?? true) ? 'doornothing' : 'doorunknown';
        $nobody = get_string($isnow ? 'doornotyet' : 'doornobodycame', 'block_oksigeniaaravo');
        return [
            'weekday' => userdate($visit->openedat, '%a'),
            'day' => userdate($visit->openedat, '%d'),
            'date' => userdate($visit->openedat, get_string('strftimedate', 'langconfig')),
            'ismissed' => false,
            'isnow' => $isnow,
            'isserver' => false,
            'isemergency' => $visit->kind === 'emergency',
            'isbroken' => in_array((int) $visit->seq, $broken, true),
            'kind' => get_string('doorkind_' . $visit->kind, 'block_oksigeniaaravo'),
            'reason' => $visit->reason,
            'noreason' => false,
            'iskeyless' => false,
            'who' => $summary['people'] ? implode(', ', $summary['people']) : $nobody,
            'opened' => self::opened($visit, $isnow),
            'times' => get_string('doortimes', 'block_oksigeniaaravo', (object) [
                'from' => self::clock((int) $visit->openedat), 'to' => self::clock($end)]),
            'spent' => get_string('doorspent', 'block_oksigeniaaravo', (object) [
                'spent' => self::spent($visit), 'planned' => minutes::format($visit->hours * 60)]),
            'percent' => min(100, (int) round(100 * $lived / $planned)),
            'istimer' => $visit->closedhow === 'timer',
            'isclient' => $visit->closedhow === 'client',
            'isprovider' => $visit->closedhow === 'provider',
            'howtext' => $isnow ? '' : self::how($visit),
            'did' => $did,
            'nothing' => !$isnow && !$did && $summary['people'] ? get_string($nothing, 'block_oksigeniaaravo') : '',
            'work' => false,
            'seal' => $visit->seq ? ['number' => (int) $visit->seq, 'hash' => $visit->hash, 'prev' => $visit->prevhash,
                'short' => substr($visit->hash, 0, 4) . ' ' . substr($visit->hash, 4, 4), 'key' => ''] : false,
        ];
    }

    /**
     * The visits as rows, to download them.
     *
     * @return array[]
     */
    public static function export_rows(): array {
        $rows = [];
        $format = get_string('strftimedatetimeshort', 'langconfig');
        foreach (self::visits() as $visit) {
            $happened = $visit->closedhow !== 'missed';
            $server = $visit->kind === door::SERVER;
            $summary = json_decode((string) $visit->summary, true) ?: ['total' => 0, 'people' => []];
            $rows[] = [
                'agreed' => $visit->scheduledat ? userdate($visit->scheduledat, $format) : '',
                'opened' => $happened ? userdate($visit->openedat, $format) : '',
                'closed' => $happened && $visit->closedat ? userdate($visit->closedat, $format) : '',
                'kind' => get_string('doorkind_' . $visit->kind, 'block_oksigeniaaravo'),
                'reason' => $server ? self::server_what($visit, $summary) : $visit->reason,
                'people' => implode(', ', $summary['people']),
                'openedby' => $happened && !$server ? self::opened($visit, false) : '',
                'how' => $visit->closedat ? self::how($visit) : '',
                'actions' => $happened && !$server && ($summary['known'] ?? true) ? (int) $summary['total'] : '',
                'from' => $server ? $summary['from'] : '',
                'key' => $server ? $summary['key'] : '',
                'command' => $server ? $summary['command'] : '',
                'queued' => $server && ($summary['queued']['open'] || $summary['queued']['close'])
                    ? self::server_queued($summary) : '',
                'hash' => (string) $visit->hash,
            ];
        }
        return $rows;
    }

    /**
     * Whether the server writes its entries down here, as the setting says.
     *
     * @return bool
     */
    private static function with_server(): bool {
        return (bool) get_config('block_oksigeniaaravo', 'serverentries');
    }

    /**
     * In the card, who is in the server now: one line each.
     *
     * @return string[]
     */
    private static function server_now(): array {
        $lines = [];
        foreach (door::in_server() as $entry) {
            $summary = json_decode((string) $entry->summary, true);
            $facts = (object) ['who' => self::server_who($summary), 'time' => self::clock((int) $entry->openedat),
                'reason' => $entry->reason, 'command' => $summary['command']];
            $text = 'doorservernowwhy';
            if ($entry->reason !== '') {
                $text = 'doorservernow';
            } else if ($summary['command'] !== '') {
                $text = 'doorservernowcommand';
            }
            $lines[] = get_string($text, 'block_oksigeniaaravo', $facts);
        }
        return $lines;
    }

    /**
     * Who came into the server, as the subject of a sentence: the person, or a key that is nobody's of the provider.
     *
     * @param array $summary The entry's facts.
     * @param bool $withkey Whether a key with no name is said with its fingerprint.
     * @return string
     */
    public static function server_who(array $summary, bool $withkey = false): string {
        if ($summary['people']) {
            return implode(', ', $summary['people']);
        }
        return $withkey ? get_string('doorserverkeylesskey', 'block_oksigeniaaravo', $summary['key'])
            : get_string('doorserverkeyless', 'block_oksigeniaaravo');
    }

    /**
     * Who came into the server, with which key and from where.
     *
     * @param array $summary The entry's facts.
     * @param bool $end Whether the key is said by how it ends (on the page, where the seal carries it whole).
     * @return string
     */
    public static function server_by(array $summary, bool $end = false): string {
        $facts = (object) ['name' => implode(', ', $summary['people']), 'from' => $summary['from'],
            'key' => $end ? substr($summary['key'], -6) : $summary['key']];
        $text = ($summary['people'] ? 'doorserverby' : 'doorserverbykeyless') . ($end ? 'end' : '');
        return get_string($text, 'block_oksigeniaaravo', $facts);
    }

    /**
     * What an entry to the server was for: the reason given, the command it ran without a terminal, or that there is none.
     *
     * @param \stdClass $visit The entry.
     * @param array $summary Its facts.
     * @return string
     */
    public static function server_what(\stdClass $visit, array $summary): string {
        if ($visit->reason !== '') {
            return $visit->reason;
        }
        if ($summary['command'] !== '') {
            return get_string('doorservercommand', 'block_oksigeniaaravo', $summary['command']);
        }
        return get_string($visit->closedat ? 'doorservernoreason' : 'doorservernoreasonyet', 'block_oksigeniaaravo');
    }

    /**
     * That an entry to the server was written down late, because the site was down.
     *
     * @param array $summary The entry's facts.
     * @return string Empty if it was not.
     */
    public static function server_queued(array $summary): string {
        $open = !empty($summary['queued']['open']);
        $close = !empty($summary['queued']['close']);
        if (!$open && !$close) {
            return '';
        }
        return get_string('doorserverqueued_' . ($open && $close ? 'both' : ($open ? 'open' : 'close')), 'block_oksigeniaaravo');
    }

    /**
     * An entry to the server on the page of the visits.
     *
     * @param \stdClass $visit The entry.
     * @param int[] $broken The numbers of the visits that do not match their seal.
     * @return array
     */
    private static function server_row(\stdClass $visit, array $broken): array {
        $summary = json_decode((string) $visit->summary, true);
        $isnow = !$visit->closedat;
        $from = self::clock((int) $visit->openedat);
        return [
            'weekday' => userdate($visit->openedat, '%a'),
            'day' => userdate($visit->openedat, '%d'),
            'date' => userdate($visit->openedat, get_string('strftimedate', 'langconfig')),
            'ismissed' => false,
            'isnow' => $isnow,
            'isserver' => true,
            'isemergency' => false,
            'isbroken' => in_array((int) $visit->seq, $broken, true),
            'kind' => get_string('doorkind_server', 'block_oksigeniaaravo'),
            'reason' => self::server_what($visit, $summary),
            'noreason' => $visit->reason === '' && $summary['command'] === '',
            'iskeyless' => !$summary['people'],
            'who' => self::server_by($summary, true),
            'opened' => '',
            'times' => $isnow ? get_string('doortimesfrom', 'block_oksigeniaaravo', $from)
                : get_string('doortimes', 'block_oksigeniaaravo', (object) ['from' => $from,
                    'to' => self::clock((int) $visit->closedat)]),
            'spent' => self::spent($visit),
            'percent' => 0,
            'istimer' => false,
            'isclient' => false,
            'isprovider' => $visit->closedhow === 'server',
            'islost' => $visit->closedhow === 'lost',
            'howtext' => $isnow ? '' : self::how($visit),
            'did' => false,
            'nothing' => self::server_queued($summary),
            'work' => false,
            'seal' => $visit->seq ? ['number' => (int) $visit->seq, 'hash' => $visit->hash, 'prev' => $visit->prevhash,
                'short' => substr($visit->hash, 0, 4) . ' ' . substr($visit->hash, 4, 4), 'key' => $summary['key']] : false,
        ];
    }

    /**
     * Who opened the door.
     *
     * @param \stdClass $visit The visit.
     * @param bool $since Whether it says since when.
     * @return string
     */
    private static function opened(\stdClass $visit, bool $since): string {
        $time = self::clock((int) $visit->openedat);
        $suffix = $since ? '' : 'past';
        if ($visit->kind === 'emergency' && !$visit->openedby) {
            return get_string('dooropenedserver' . $suffix, 'block_oksigeniaaravo', (object) ['time' => $time,
                'provider' => self::provider()]);
        }
        if ($visit->scheduledat) {
            return get_string('dooropenedplan' . $suffix, 'block_oksigeniaaravo', $time);
        }
        $user = $visit->openedby ? \core_user::get_user($visit->openedby) : null;
        $name = $user ? fullname($user) : get_string('doorsomeone', 'block_oksigeniaaravo');
        return get_string('dooropenedby' . $suffix, 'block_oksigeniaaravo', (object) ['time' => $time, 'name' => $name]);
    }

    /**
     * How a visit closed.
     *
     * @param \stdClass $visit The visit.
     * @return string
     */
    public static function how(\stdClass $visit): string {
        return get_string('doorhow_' . $visit->closedhow, 'block_oksigeniaaravo', self::provider());
    }

    /**
     * How long a visit took so far, a minute at least.
     *
     * @param \stdClass $visit The visit.
     * @return string
     */
    private static function spent(\stdClass $visit): string {
        return minutes::format(self::minutes_open($visit));
    }

    /**
     * The minutes a visit took so far, one at least.
     *
     * @param \stdClass $visit The visit.
     * @return int
     */
    private static function minutes_open(\stdClass $visit): int {
        return (int) max(1, ceil(((int) ($visit->closedat ?: time()) - (int) $visit->openedat) / MINSECS));
    }

    /**
     * A time of day.
     *
     * @param int $time The time.
     * @return string
     */
    private static function clock(int $time): string {
        return userdate($time, get_string('strftimetime24', 'langconfig'));
    }

    /**
     * A day, with its weekday.
     *
     * @param int $time The time.
     * @return string
     */
    private static function day(int $time): string {
        return userdate($time, get_string('doordayformat', 'block_oksigeniaaravo'));
    }

    /**
     * Where the forms go.
     *
     * @return string
     */
    private static function action(): string {
        return (new \moodle_url('/blocks/oksigeniaaravo/door.php'))->out(false);
    }
}
