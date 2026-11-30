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
 * Builds what the block and the register page show, from a snapshot and the local copy's metadata. All the text and the
 * dates go through the language pack here, so the snapshot stays a plain reader of the central's data.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class presenter {
    /**
     * The template context for the block card: the bag, this month's intervention and the last three works.
     *
     * @param snapshot $snap The snapshot to show.
     * @param \stdClass $meta The local copy's metadata (status, fetchedat).
     * @return array
     */
    public static function card(snapshot $snap, \stdClass $meta): array {
        $context = [
            'subtitle' => get_string('subtitle', 'block_oksigeniaaravo'),
            'brand' => self::brand($snap),
            'updated' => self::updated($meta),
            'failed' => self::failed($meta),
            'registerurl' => (new \moodle_url('/blocks/oksigeniaaravo/index.php'))->out(false),
        ];
        $notice = $snap->notice();
        if ($notice !== null) {
            $context['notice'] = $notice;
        }
        if ($snap->has_bag()) {
            $context['bag'] = self::bag($snap->bag());
        }
        $intervention = self::intervention_card($snap->interventions());
        if ($intervention !== null) {
            $context['intervention'] = $intervention;
        }
        $usage = self::usage($snap->limits(), $meta);
        if ($usage !== null) {
            $context['usage'] = $usage;
        }
        $gifts = self::gifts($snap);
        if ($gifts !== null) {
            $context['gifts'] = $gifts;
        }
        $context = self::bag_section($context);
        $recent = [];
        foreach (array_slice($snap->entries(), 0, 3) as $entry) {
            $recent[] = self::entry_row($entry);
        }
        $context['hasrecent'] = !empty($recent);
        if ($recent) {
            $context['recent'] = $recent;
        }
        $context['summaryline'] = self::summary_line($snap);
        return $context;
    }

    /**
     * Whether the top section is drawn, and its facts: with a bag, the ring and its facts; without one (a client of the
     * hosting who has not bought hours), still this month's included interventions and what is included at no cost; the
     * interventions then go into the card of what is included, as its last row.
     *
     * @param array $context The context with bag, intervention and gifts, as there are.
     * @return array The same, with bagsection and bagfacts
     */
    private static function bag_section(array $context): array {
        $context['bagsection'] = isset($context['bag']) || isset($context['intervention']) || isset($context['gifts']);
        $inincluded = !isset($context['bag']) && isset($context['intervention']) && isset($context['gifts']['included']);
        $context['bagfacts'] = isset($context['bag']) || (isset($context['intervention']) && !$inincluded);
        if ($inincluded) {
            $context['gifts']['included']['monthinterventions'] = $context['intervention'];
        }
        return $context;
    }

    /**
     * The compact one-line summary shown when the card is collapsed (bag balance and this month's interventions).
     *
     * @param snapshot $snap The snapshot to summarise.
     * @return string
     */
    private static function summary_line(snapshot $snap): string {
        $parts = [];
        if ($snap->has_bag()) {
            $parts[] = get_string('summarybag', 'block_oksigeniaaravo', minutes::format($snap->bag()['remaining']));
        }
        $in = $snap->interventions();
        if ((int) $in['allowed'] > 0) {
            $a = ['used' => (int) $in['used'], 'allowed' => (int) $in['allowed'], 'month' => self::month_only($in['month'])];
            // After the bag and the list separator it goes on in lower case.
            $parts[] = get_string($parts ? 'summarymonthnext' : 'summarymonth', 'block_oksigeniaaravo', $a);
        }
        if (!$parts) {
            return get_string('summarydefault', 'block_oksigeniaaravo');
        }
        return implode(get_string('listsep', 'langconfig') . ' ', $parts);
    }

    /**
     * What the door of the support hours says in «Your work» (block_oksigeniatembiapo): one line of the state with
     * figures, and the alerts of what needs the management's attention (a used-up bag, a plan limit reached). An alert
     * is only a real state, never an «all fine».
     *
     * @param snapshot $snap The snapshot.
     * @param \stdClass $meta The local copy's metadata, with the measured plan usage.
     * @param int $now The time to count this week from; now when 0.
     * @return array With 'status' (may be empty) and 'alerts' (each with 'text' and 'level').
     */
    public static function door(snapshot $snap, \stdClass $meta, int $now = 0): array {
        $parts = [];
        $alerts = [];
        if ($snap->has_bag()) {
            $bag = self::bag($snap->bag());
            $key = $bag['state'] === 'low' ? 'doorbaglow' : 'summarybag';
            $parts[] = get_string($key, 'block_oksigeniaaravo', $bag['remaining']);
            if ($bag['state'] === 'empty') {
                $alerts[] = ['text' => get_string('alertbagempty', 'block_oksigeniaaravo'), 'level' => 'today'];
            }
        }
        $week = self::week_count($snap, $now > 0 ? $now : time());
        if ($week > 0) {
            $parts[] = $week === 1 ? get_string('doorweekone', 'block_oksigeniaaravo')
                : get_string('doorweek', 'block_oksigeniaaravo', $week);
        }
        $in = $snap->interventions();
        if ((int) $in['allowed'] > 0) {
            $a = ['used' => (int) $in['used'], 'allowed' => (int) $in['allowed'], 'month' => self::month_only($in['month'])];
            $parts[] = get_string('doormonth', 'block_oksigeniaaravo', $a);
        }
        // Two figures at most, like every door, so the line fits a narrow door and a phone: the bag first, then this
        // week's work (a sign that the service is alive) and, failing either, this month's interventions.
        $parts = array_slice($parts, 0, 2);
        $usage = self::usage($snap->limits(), $meta);
        foreach (($usage['rows'] ?? []) as $row) {
            if ($row['state'] === 'full') {
                $alerts[] = ['text' => get_string('alertlimit' . $row['kind'], 'block_oksigeniaaravo', $row['text']),
                    'level' => 'today'];
            }
        }
        return ['status' => implode(get_string('listsep', 'langconfig') . ' ', $parts), 'alerts' => $alerts];
    }

    /**
     * How many works the register holds for this week so far, from the first day of the week of the person's calendar
     * to today, in their time zone: a sign that the service is alive, added up and without names.
     *
     * @param snapshot $snap The snapshot.
     * @param int $now The current time.
     * @return int
     */
    private static function week_count(snapshot $snap, int $now): int {
        $today = new \DateTime('@' . $now);
        $today->setTimezone(\core_date::get_user_timezone_object());
        $first = (int) \core_calendar\type_factory::get_calendar_instance()->get_starting_weekday();
        $back = ((int) $today->format('w') - $first + 7) % 7;
        $to = $today->format('Y-m-d');
        $from = $today->modify('-' . $back . ' days')->format('Y-m-d');
        $count = 0;
        foreach ($snap->entries() as $entry) {
            $day = substr($entry['date'], 0, 10);
            if ($day >= $from && $day <= $to) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * What the block and the register say before the first data arrives: what will show there and when and, for a site
     * administrator, what is missing (the central address) or why the last read did not work.
     *
     * @param \stdClass|null $meta The local copy's metadata, or null when nothing was ever read.
     * @param bool $isadmin Whether the person is a site administrator.
     * @return array The template context of the empty card.
     */
    public static function empty_state(?\stdClass $meta, bool $isadmin): array {
        $state = ['empty' => true, 'message' => get_string('nodatayet', 'block_oksigeniaaravo')];
        if (!$isadmin) {
            return $state;
        }
        if (trim((string) get_config('block_oksigeniaaravo', 'centralendpoint')) === '') {
            $state['adminhint'] = get_string('nodatayetsetup', 'block_oksigeniaaravo');
            $settings = new \moodle_url('/admin/settings.php', ['section' => 'blocksettingoksigeniaaravo']);
            $state['adminurl'] = $settings->out(false);
            $state['adminlink'] = get_string('nodatayetsettings', 'block_oksigeniaaravo');
        } else if ($meta && (string) ($meta->status ?? '') !== '' && (string) $meta->status !== 'ok') {
            $state['adminhint'] = get_string('nodatayetfailed', 'block_oksigeniaaravo', (string) $meta->status);
        }
        return $state;
    }

    /**
     * The register page, in the card's own language: the bag as the card draws it (the ring,
     * the pips, what is included at no cost), the plan usage as half-moon gauges, each month as a bar of where its time
     * went, and the work log by month, every work with its day, its time and how it counts.
     *
     * @param snapshot $snap The snapshot to show.
     * @param \stdClass $meta The store row (for the update time and any failure).
     * @param bool $showadminlink Whether to show the link to the central administration.
     * @return array
     */
    public static function page(snapshot $snap, \stdClass $meta, bool $showadminlink): array {
        $context = [
            'brand' => self::brand($snap),
            'updated' => self::updated($meta),
            'failed' => self::failed($meta),
        ];
        $notice = $snap->notice();
        if ($notice !== null) {
            $context['notice'] = $notice;
        }
        if ($snap->has_bag()) {
            $context['bag'] = self::bag($snap->bag());
        }
        $intervention = self::intervention_card($snap->interventions());
        if ($intervention !== null) {
            $context['intervention'] = $intervention;
        }
        $usage = self::usage($snap->limits(), $meta);
        if ($usage !== null) {
            $context['usage'] = $usage;
        }
        $gifts = self::gifts($snap);
        if ($gifts !== null) {
            $context['gifts'] = $gifts;
        }
        $context = self::bag_section($context);
        $months = self::months($snap->monthly_summary(), $snap->entries());
        $context['hasmonths'] = !empty($months);
        if ($months) {
            $context['months'] = $months;
        }
        $groups = self::log_groups($snap->entries());
        $context['hasentries'] = !empty($groups);
        if ($groups) {
            $context['groups'] = $groups;
        }
        $adminurl = $snap->central_admin_url();
        if ($showadminlink && $adminurl !== '') {
            $context['centraladminurl'] = $adminurl;
        }
        return $context;
    }

    /**
     * Each month as a bar of where its time went: first what costs nothing (the plan's maintenance, the included
     * interventions and, in a month that had one, the courtesy), then the bag and out of the bag, so the bar reads
     * from the free to the charged, as the card's «included at no cost» reads maintenance before interventions. The
     * parts add up to every work of the month, the same total the work log gives it. The summary has no field for the
     * included minutes, so they come from the entries, which cover the same window. The bars share one scale (the
     * longest month fills its line), so the months compare at a glance; the figures say each part.
     *
     * @param array $summary The snapshot's monthly summary, newest first.
     * @param array $entries The snapshot's entries, for the included minutes of each month.
     * @return array
     */
    private static function months(array $summary, array $entries): array {
        $included = [];
        foreach ($entries as $entry) {
            $ts = self::day_ts((string) $entry['date']);
            if ($ts) {
                $key = userdate($ts, '%Y-%m');
                $included[$key] = ($included[$key] ?? 0) + max(0, (int) $entry['included']);
            }
        }
        $labels = [
            'included' => get_string('partinterventions', 'block_oksigeniaaravo'),
            'bag' => get_string('colbag', 'block_oksigeniaaravo'),
            'outofbag' => get_string('coloutofbag', 'block_oksigeniaaravo'),
            'maintenance' => get_string('colmaintenance', 'block_oksigeniaaravo'),
            'courtesy' => get_string('courtesytitle', 'block_oksigeniaaravo'),
        ];
        $rows = [];
        $most = 0;
        foreach ($summary as $row) {
            $minutes = [
                'maintenance' => (int) $row['maintenanceminutes'],
                'included' => $included[$row['month']] ?? 0,
                'courtesy' => (int) $row['courtesyminutes'],
                'bag' => (int) $row['bagminutes'],
                'outofbag' => (int) $row['outofbagminutes'],
            ];
            $minutes = array_map(function (int $m): int {
                return max(0, $m);
            }, $minutes);
            $rows[] = [$row, $minutes];
            $most = max($most, array_sum($minutes));
        }
        $months = [];
        foreach ($rows as [$row, $minutes]) {
            $parts = [];
            foreach ($minutes as $kind => $value) {
                if ($kind === 'courtesy' && $value === 0) {
                    // A courtesy is a gift now and then: a month without one does not name it.
                    continue;
                }
                $parts[] = [
                    'kind' => $kind,
                    'label' => $labels[$kind],
                    'text' => minutes::format($value),
                    'none' => $value === 0,
                    // The share of the longest month, for the width of this part of the bar.
                    'share' => $most > 0 ? round($value / $most * 100, 2) : 0,
                ];
            }
            $total = array_sum($minutes);
            $pips = [];
            for ($i = 0; $i < (int) $row['allowed']; $i++) {
                $pips[] = ['used' => $i < (int) $row['used']];
            }
            $months[] = [
                'month' => self::month_name($row['month']),
                'total' => minutes::format($total),
                'hasbar' => $total > 0,
                'parts' => $parts,
                'hasinterventions' => (int) $row['allowed'] > 0,
                'interventions' => get_string('nofn', 'block_oksigeniaaravo', ['a' => $row['used'], 'b' => $row['allowed']]),
                'pips' => $pips,
            ];
        }
        return $months;
    }

    /**
     * The work log by month, newest first: each month with its total, and each work with its day (the weekday and the
     * number, the month is the group's), its whole description, its time and how it counts.
     *
     * @param array $entries The snapshot's entries, newest first.
     * @return array
     */
    private static function log_groups(array $entries): array {
        $groups = [];
        foreach ($entries as $entry) {
            $ts = self::day_ts((string) $entry['date']);
            $key = $ts ? userdate($ts, '%Y-%m') : '';
            if (!isset($groups[$key])) {
                $groups[$key] = ['month' => $key !== '' ? self::month_name($key) : '', 'minutes' => 0, 'entries' => []];
            }
            $groups[$key]['minutes'] += max(0, (int) $entry['minutes']);
            $row = self::entry_row($entry);
            $row['day'] = $ts ? userdate($ts, '%d', 99, true) : '';
            $row['weekday'] = $ts ? userdate($ts, '%a') : '';
            $groups[$key]['entries'][] = $row;
        }
        $out = [];
        foreach ($groups as $group) {
            $group['total'] = get_string('monthtotal', 'block_oksigeniaaravo', minutes::format($group['minutes']));
            unset($group['minutes']);
            $out[] = $group;
        }
        return $out;
    }

    /**
     * The flat rows for the CSV and Excel download, newest first.
     *
     * @param snapshot $snap The snapshot to export.
     * @return array
     */
    public static function export_rows(snapshot $snap): array {
        $rows = [];
        foreach ($snap->entries() as $entry) {
            $ts = self::day_ts((string) $entry['date']);
            $rows[] = [
                'date' => $ts ? userdate($ts, get_string('strftimedate', 'langconfig')) : $entry['date'],
                'description' => $entry['description'],
                'minutes' => $entry['minutes'],
                'type' => self::type_label($entry['type']),
                'included' => $entry['included'],
                'bag' => $entry['bag'],
                'outofbag' => $entry['outofbag'],
                'reference' => $entry['reference'],
            ];
        }
        return $rows;
    }

    /**
     * The file name for the download, with the date as a sortable yyyymmdd.
     *
     * The day keeps its leading zero: userdate() drops it by default ($fixday), which made «aravo-2026112»
     * from the 1st to the 9th of each month.
     *
     * @param int $time The moment of the download.
     * @return string
     */
    public static function export_filename(int $time): string {
        return 'aravo-' . userdate($time, '%Y%m%d', 99, false);
    }

    /**
     * The column headings for the download, in the site language.
     *
     * @return array
     */
    public static function export_columns(): array {
        return [
            'date' => get_string('coldate', 'block_oksigeniaaravo'),
            'description' => get_string('coldescription', 'block_oksigeniaaravo'),
            'minutes' => get_string('colminutes', 'block_oksigeniaaravo'),
            'type' => get_string('coltype', 'block_oksigeniaaravo'),
            'included' => get_string('colincluded', 'block_oksigeniaaravo'),
            'bag' => get_string('colbag', 'block_oksigeniaaravo'),
            'outofbag' => get_string('coloutofbag', 'block_oksigeniaaravo'),
            'reference' => get_string('colreference', 'block_oksigeniaaravo'),
        ];
    }

    /**
     * The brand to show small at the foot: from the snapshot, then the setting, else an empty string.
     *
     * @param snapshot $snap The snapshot.
     * @return string
     */
    private static function brand(snapshot $snap): string {
        $name = $snap->provider();
        if ($name === '') {
            $name = trim((string) get_config('block_oksigeniaaravo', 'provider'));
        }
        return $name;
    }

    /**
     * The "Updated on … at …" line, or an empty string if nothing has ever been read.
     *
     * @param \stdClass $meta The local copy's metadata.
     * @return string
     */
    private static function updated(\stdClass $meta): string {
        $fetchedat = (int) ($meta->fetchedat ?? 0);
        if ($fetchedat <= 0) {
            return '';
        }
        return get_string('updatedat', 'block_oksigeniaaravo', [
            'date' => userdate($fetchedat, get_string('strftimedate', 'langconfig')),
            'time' => userdate($fetchedat, get_string('strftimetime', 'langconfig')),
        ]);
    }

    /**
     * Whether the last read failed although there is a previous copy to show.
     *
     * @param \stdClass $meta The local copy's metadata.
     * @return bool
     */
    private static function failed(\stdClass $meta): bool {
        return ($meta->status ?? '') !== 'ok' && (int) ($meta->fetchedat ?? 0) > 0;
    }

    /**
     * The bag section: the figure and the bar both show what is left, a caption that says the same, and the colour and
     * a word for the state (never colour alone).
     *
     * @param array $bag The bag from the snapshot.
     * @return array
     */
    private static function bag(array $bag): array {
        $remaining = $bag['remaining'];
        $purchased = $bag['purchased'];
        $percent = $purchased > 0 ? (int) round($remaining / $purchased * 100) : 0;
        $percent = max(0, min(100, $percent));
        if ($remaining <= 0) {
            $state = 'empty';
        } else if (
            ($bag['threshold'] > 0 && $remaining <= $bag['threshold'])
                || ($bag['threshold'] <= 0 && $percent < 20)
        ) {
            $state = 'low';
        } else {
            $state = 'ok';
        }
        $line = get_string('bagline', 'block_oksigeniaaravo', [
            'remaining' => minutes::format($remaining),
            'purchased' => minutes::format($purchased),
            'used' => minutes::format($bag['used']),
        ]);
        $words = ['empty' => 'bagstatusempty', 'low' => 'bagstatuslow'];
        $split = self::split_duration($remaining);
        return [
            // Shared by the block card (the ring) and the register page (the figure and the bar).
            'remaining' => minutes::format($remaining),
            'line' => $line,
            'percent' => $percent,
            'low' => $state !== 'ok',
            'statusword' => isset($words[$state]) ? get_string($words[$state], 'block_oksigeniaaravo') : '',
            // The register page colours by class; the block card by state word.
            'numberclass' => $state === 'empty' ? 'text-danger' : '',
            'barclass' => $state === 'empty' ? 'bg-danger' : ($state === 'low' ? 'bg-warning' : ''),
            'state' => $state,
            // The block card splits the balance to fit the ring centre, and names the purchased total.
            'remainingmain' => $split['main'],
            'remainingrest' => $split['rest'],
            'of' => get_string('bagof', 'block_oksigeniaaravo', minutes::format($purchased)),
        ];
    }

    /**
     * A duration split for the ring centre: the main figure ("3 h", or "8 h", or "30 min") and an optional rest
     * ("30 min" when there are both hours and minutes).
     *
     * @param int $minutes The duration in minutes.
     * @return array With 'main' and 'rest' (the latter may be empty).
     */
    private static function split_duration(int $minutes): array {
        $minutes = max(0, $minutes);
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;
        if ($hours > 0 && $mins > 0) {
            return [
                'main' => get_string('durationh', 'block_oksigeniaaravo', ['h' => $hours]),
                'rest' => get_string('durationm', 'block_oksigeniaaravo', ['m' => $mins]),
            ];
        }
        if ($hours > 0) {
            return ['main' => get_string('durationh', 'block_oksigeniaaravo', ['h' => $hours]), 'rest' => ''];
        }
        return ['main' => get_string('durationm', 'block_oksigeniaaravo', ['m' => $mins]), 'rest' => ''];
    }

    /**
     * The plan usage section: a bar for active users and one for disk, each against its limit, coloured by how close
     * it is. Null when there are no limits or the usage has not been measured yet.
     *
     * @param array|null $limits The plan limits from the snapshot.
     * @param \stdClass $meta The local copy's metadata, with the measured usage.
     * @return array|null
     */
    private static function usage(?array $limits, \stdClass $meta): ?array {
        if ($limits === null || (int) ($meta->usageat ?? 0) <= 0) {
            return null;
        }
        $rows = [];
        if ($limits['active_users'] > 0) {
            $used = (int) ($meta->activeusers ?? 0);
            $rows[] = self::usage_row(
                get_string('usageusers', 'block_oksigeniaaravo'),
                get_string('usageusersof', 'block_oksigeniaaravo', ['used' => $used, 'limit' => $limits['active_users']]),
                $used,
                $limits['active_users']
            ) + ['kind' => 'users'];
        }
        if ($limits['disk_gb'] > 0) {
            $usedgb = (int) ($meta->diskmb ?? 0) / 1024;
            $rows[] = self::usage_row(
                get_string('usagedisk', 'block_oksigeniaaravo'),
                get_string('usagediskof', 'block_oksigeniaaravo', [
                    'used' => format_float($usedgb, 1),
                    'limit' => format_float($limits['disk_gb'], 0),
                ]),
                $usedgb,
                $limits['disk_gb']
            ) + ['kind' => 'disk'];
        }
        return $rows ? ['rows' => $rows] : null;
    }

    /**
     * The "at no cost" card(s) for the block: the contract's included work (interventions, the welcome allowance and
     * plan maintenance) as the headline, and, when there is any, the discretionary courtesy shown apart. Null when
     * there is nothing free to show.
     *
     * @param snapshot $snap The snapshot.
     * @return array|null
     */
    private static function gifts(snapshot $snap): ?array {
        $interventionmin = 0;
        $maintenancemin = 0;
        $monthmin = 0;
        $incoldest = 0;
        $courtesymin = 0;
        $couoldest = 0;
        $courtesylatest = '';
        $currentmonth = (string) $snap->interventions()['month'];
        foreach ($snap->entries() as $entry) {
            $ts = self::day_ts((string) $entry['date']);
            if ($entry['type'] === 'courtesy') {
                // Discretionary: it counts as free and never touches the bag; shown apart from the contract.
                $courtesymin += (int) $entry['minutes'];
                if ($ts > 0 && ($couoldest === 0 || $ts < $couoldest)) {
                    $couoldest = $ts;
                }
                if ($courtesylatest === '') {
                    // Entries come newest first, so the first courtesy seen is the latest.
                    $courtesylatest = (string) $entry['description'];
                }
                continue;
            }
            $interventionmin += (int) $entry['included'];
            if ($entry['type'] === 'maintenance') {
                $maintenancemin += (int) $entry['minutes'];
            }
            if ($currentmonth !== '' && strpos((string) $entry['date'], $currentmonth) === 0) {
                $monthmin += (int) $entry['included'] + ($entry['type'] === 'maintenance' ? (int) $entry['minutes'] : 0);
            }
            if ($ts > 0 && ($incoldest === 0 || $ts < $incoldest)) {
                $incoldest = $ts;
            }
        }
        $gifts = [];
        if ($courtesymin > 0) {
            $courtesy = ['total' => minutes::format($courtesymin), 'period' => self::since($couoldest)];
            if ($courtesylatest !== '') {
                $courtesy['latest'] = $courtesylatest;
            }
            $gifts['courtesy'] = $courtesy;
        }
        $includedtotal = $interventionmin + $maintenancemin;
        if ($includedtotal > 0) {
            $parts = [];
            if ($maintenancemin > 0) {
                $parts[] = ['label' => self::type_label('maintenance'), 'text' => minutes::format($maintenancemin),
                    'minutes' => $maintenancemin, 'kind' => 'maintenance'];
            }
            if ($interventionmin > 0) {
                $parts[] = ['label' => get_string('interventionstitle', 'block_oksigeniaaravo'),
                    'text' => minutes::format($interventionmin), 'minutes' => $interventionmin, 'kind' => 'intervention'];
            }
            $included = ['total' => minutes::format($includedtotal), 'period' => self::since($incoldest),
                'hasparts' => count($parts) >= 2, 'parts' => $parts];
            if ($monthmin > 0) {
                $included['month'] = minutes::format($monthmin);
                $included['monthlabel'] = get_string('includedmonth', 'block_oksigeniaaravo', self::month_only($currentmonth));
            }
            $gifts['included'] = $included;
        }
        if (!$gifts) {
            return null;
        }
        $gifts['two'] = isset($gifts['courtesy']) && isset($gifts['included']);
        return $gifts;
    }

    /**
     * A "Since <date>" line in words, for the period a figure accumulates over.
     *
     * @param int $ts The start as a Unix time (0 gives an empty string).
     * @return string
     */
    private static function since(int $ts): string {
        if ($ts <= 0) {
            return '';
        }
        $date = userdate($ts, get_string('strftimedate', 'langconfig'));
        return get_string('includedsince', 'block_oksigeniaaravo', $date);
    }

    /**
     * The support time done at no cost over the window: the minutes of the included interventions (and the first-month
     * welcome allowance, which are included entries) plus the plan maintenance, none of which discount the bag.
     *
     * @param snapshot $snap The snapshot.
     * @return int
     */
    private static function included_total(snapshot $snap): int {
        $total = 0;
        foreach ($snap->entries() as $entry) {
            $total += $entry['included'];
            if ($entry['type'] === 'maintenance') {
                $total += $entry['minutes'];
            }
        }
        return $total;
    }

    /**
     * One usage bar: its label, the "used of limit" text, the percentage and the colour by how close it is.
     *
     * @param string $label The row label.
     * @param string $text The "used of limit" text.
     * @param float $used What is used.
     * @param float $limit The limit.
     * @return array
     */
    private static function usage_row(string $label, string $text, float $used, float $limit): array {
        $percent = $limit > 0 ? (int) round($used / $limit * 100) : 0;
        $percent = max(0, min(100, $percent));
        $over = $used >= $limit;
        $warn = !$over && $percent >= 80;
        return [
            'label' => $label,
            'text' => $text,
            'percent' => $percent,
            // The register page colours its bar by class; the block card's gauge by state, with the figure as text.
            'barclass' => $over ? 'bg-danger' : ($warn ? 'bg-warning' : ''),
            'state' => $over ? 'full' : ($warn ? 'warn' : ''),
            'percenttext' => get_string('percentformat', 'block_oksigeniaaravo', $percent),
        ];
    }

    /**
     * One work row for the templates: the readable date, the duration, the kind of work and a coloured dot for it.
     *
     * @param array $entry The entry from the snapshot.
     * @return array
     */
    private static function entry_row(array $entry): array {
        $ts = self::day_ts((string) $entry['date']);
        return [
            'date' => $ts ? userdate($ts, get_string('strftimedate', 'langconfig')) : $entry['date'],
            'description' => $entry['description'],
            'minutes' => minutes::format($entry['minutes']),
            'type' => self::type_label($entry['type']),
            'typedot' => self::type_dot($entry['type']),
        ];
    }

    /**
     * A work's day as a timestamp at midday in the viewer's timezone, so the day, the weekday and the month shown are
     * the ones the central wrote, wherever the viewer is (midnight in the server's timezone could show the day before).
     * Anything that is not a plain day falls back to strtotime(); 0 when empty or unreadable.
     *
     * @param string $date The date as the snapshot gives it (YYYY-MM-DD).
     * @return int
     */
    private static function day_ts(string $date): int {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts)) {
            return make_timestamp((int) $parts[1], (int) $parts[2], (int) $parts[3], 12);
        }
        return $date === '' ? 0 : (int) strtotime($date);
    }

    /**
     * The label for a kind of work, or the raw code if there is no string for it.
     *
     * @param string $type The type code.
     * @return string
     */
    private static function type_label(string $type): string {
        $key = 'type_' . $type;
        return get_string_manager()->string_exists($key, 'block_oksigeniaaravo')
            ? get_string($key, 'block_oksigeniaaravo') : $type;
    }

    /**
     * A text colour utility for the dot next to a kind of work. The utilities exist from Moodle 4.1 to 5.3; the label
     * text carries the meaning, the dot is only a hint.
     *
     * @param string $type The type code.
     * @return string
     */
    private static function type_dot(string $type): string {
        $dots = [
            'included' => 'text-success',
            'bag' => 'text-primary',
            'out_of_bag' => 'text-danger',
            'maintenance' => 'text-secondary',
            'courtesy' => 'text-info',
        ];
        return $dots[$type] ?? 'text-secondary';
    }

    /**
     * This month's included interventions for the block card: the month label, the "n of m" text, and a pip per
     * intervention, filled if already used. Null when the plan has none.
     *
     * @param array $in This month's interventions from the snapshot.
     * @return array|null
     */
    private static function intervention_card(array $in): ?array {
        if ($in['allowed'] <= 0) {
            return null;
        }
        $used = max(0, min($in['used'], $in['allowed']));
        $pips = [];
        for ($i = 0; $i < $in['allowed']; $i++) {
            $pips[] = ['used' => $i < $used];
        }
        return [
            'label' => get_string('interventionmonth', 'block_oksigeniaaravo', self::month_name($in['month'])),
            'shortlabel' => get_string('interventionmonth', 'block_oksigeniaaravo', self::month_only($in['month'])),
            'text' => get_string('nofn', 'block_oksigeniaaravo', ['a' => $in['used'], 'b' => $in['allowed']]),
            'pips' => $pips,
        ];
    }

    /**
     * The name of a month from a YYYY-MM string, without its year («octubre»), or the string itself if it is not one.
     *
     * @param string $month The month as YYYY-MM.
     * @return string
     */
    private static function month_only(string $month): string {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $month, $parts)) {
            return $month;
        }
        return userdate(make_timestamp((int) $parts[1], (int) $parts[2], 1), '%B');
    }

    /**
     * A month name with its year from a YYYY-MM string, or the string itself if it is not one.
     *
     * @param string $month The month as YYYY-MM.
     * @return string
     */
    private static function month_name(string $month): string {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $month, $parts)) {
            return $month;
        }
        $ts = make_timestamp((int) $parts[1], (int) $parts[2], 1);
        return userdate($ts, get_string('monthyearformat', 'block_oksigeniaaravo'));
    }
}
