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
 * The timed access door: the provider's accounts in this site (one per person), suspended until someone opens the door,
 * with their role only while it is open, and a record of each visit.
 *
 * The site is the client's: the client opens the door, or it opens by itself on the day agreed for the review. In an
 * emergency the provider opens it from the server, and the client is told at once.
 *
 * Each closed visit carries the hash of the one before it. That shows a visit changed on its own afterwards; it does not
 * prove that nobody touched anything: whoever has the database can make the whole chain again, or take the last visit
 * away. What they cannot change is the message with the visit and its hash that the client gets when it closes. Nor does
 * the door stop a provider with a wide role from making another account while it is open: that is seen in what the visit
 * did.
 *
 * The server can write down its own entries too: each time someone of the provider comes into it, it is a visit of the kind
 * «server», open while the session lasts and sealed in the same chain when it ends. Those visits only say: they do not open or
 * close the accounts, and they can go on while the door is open, or alongside each other.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class door {
    /** @var string The visits. */
    const TABLE = 'block_oksigeniaaravo_door';

    /** @var string[] Why a door is opened. */
    const KINDS = ['requested', 'review', 'other', 'emergency'];

    /** @var int[] How many hours it can be opened for. */
    const HOURS = [1, 2, 4];

    /** @var int Events read at most to summarise a visit. */
    const MAXEVENTS = 2000;

    /** @var string The kind of an entry to the server. */
    const SERVER = 'server';

    /** @var int How far ahead of this site's clock the server's can be, in seconds. */
    const SKEW = 300;

    /** @var int The longest command written down for an entry to the server without a terminal. */
    const MAXCOMMAND = 1000;

    /** @var string What the ref of a visit planned by the monthly rule starts with, before its month (YYYY-MM). */
    const MONTH = 'month:';

    /** @var string[] The weeks of the month a monthly visit can fall on. */
    const WEEKS = ['first', 'second', 'third', 'fourth', 'last'];

    /** @var string[] The days of the week, in the words of PHP's relative dates. */
    const WEEKDAYS = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    /**
     * The provider's accounts, by id. Site administrators never count: the door suspends its accounts, and suspending
     * an administrator could leave the site with nobody to run it.
     *
     * @return \stdClass[]
     */
    public static function accounts(): array {
        return array_filter(self::named(), static function ($account): bool {
            return !self::is_out($account);
        });
    }

    /**
     * The usernames of the setting.
     *
     * @return string[]
     */
    private static function names(): array {
        $names = preg_split('/[\s,;]+/', (string) get_config('block_oksigeniaaravo', 'dooraccounts'), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_unique(array_map('core_text::strtolower', $names)));
    }

    /**
     * The users of the setting that exist, by id.
     *
     * @return \stdClass[]
     */
    private static function named(): array {
        global $DB;
        $names = self::names();
        if (!$names) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal($names);
        return $DB->get_records_select('user', "username $insql AND deleted = 0", $params, 'id ASC');
    }

    /**
     * Whether the door leaves an account alone.
     *
     * @param \stdClass $account The account.
     * @return bool
     */
    private static function is_out(\stdClass $account): bool {
        return is_siteadmin($account->id) || isguestuser($account->id);
    }

    /**
     * The account that work done from the server is logged under, when it cannot sign in: the main administrator, the one
     * command-line scripts and the cron run as, with the «nologin» authentication. Null when it can sign in, since then
     * it is somebody's account and not only the server's.
     *
     * @return string|null Its full name
     */
    public static function server_account(): ?string {
        // Read again: get_admin() keeps the record of its first call.
        $admin = get_admin();
        $admin = $admin ? \core_user::get_user($admin->id) : false;
        if (!$admin || $admin->auth !== 'nologin') {
            return null;
        }
        return fullname($admin);
    }

    /**
     * The names of the setting that the door does not close: those of site administrators (or the guest), and those that are
     * nobody's. What the screen says of the accounts is not true of them, so it has to be said.
     *
     * @return array[] admin and missing, the usernames
     */
    public static function left_out(): array {
        $named = self::named();
        $out = array_filter($named, static function ($account): bool {
            return self::is_out($account);
        });
        return [
            'admin' => array_values(array_column($out, 'username')),
            'missing' => array_values(array_diff(self::names(), array_column($named, 'username'))),
        ];
    }

    /**
     * Whether the door is set up in this site.
     *
     * @return bool
     */
    public static function enabled(): bool {
        return (bool) self::accounts();
    }

    /**
     * Whether a user may open and close the door: the client's people with the capability, never a provider's account,
     * even while its role lets it see more.
     *
     * @param int $userid The user.
     * @return bool
     */
    public static function can_operate(int $userid): bool {
        $accounts = self::accounts();
        if (!$accounts || isset($accounts[$userid])) {
            return false;
        }
        return has_capability('block/oksigeniaaravo:door', \context_system::instance(), $userid);
    }

    /**
     * The visit going on now, or null if the door is closed.
     *
     * @return \stdClass|null
     */
    public static function current(): ?\stdClass {
        global $DB;
        $rows = $DB->get_records_select(
            self::TABLE,
            'openedat > 0 AND closedat = 0 AND kind <> :server',
            ['server' => self::SERVER],
            'id DESC',
            '*',
            0,
            1
        );
        return $rows ? reset($rows) : null;
    }

    /**
     * The entries to the server going on now, the oldest first.
     *
     * @return \stdClass[]
     */
    public static function in_server(): array {
        global $DB;
        return $DB->get_records_select(
            self::TABLE,
            'kind = :server AND closedat = 0',
            ['server' => self::SERVER],
            'openedat ASC, id ASC'
        );
    }

    /**
     * The visits agreed for later, soonest first.
     *
     * @return \stdClass[]
     */
    public static function planned(): array {
        global $DB;
        return $DB->get_records_select(
            self::TABLE,
            'openedat = 0 AND closedat = 0 AND scheduledat > 0',
            [],
            'scheduledat ASC'
        );
    }

    /**
     * The visits that happened, or are happening, newest first.
     *
     * @param int $limit How many, 0 for all.
     * @param bool $server Whether the entries to the server count.
     * @return \stdClass[]
     */
    public static function history(int $limit = 0, bool $server = true): array {
        global $DB;
        if ($server) {
            return $DB->get_records_select(self::TABLE, 'openedat > 0', [], 'openedat DESC, id DESC', '*', 0, $limit);
        }
        return $DB->get_records_select(
            self::TABLE,
            'openedat > 0 AND kind <> :server',
            ['server' => self::SERVER],
            'openedat DESC, id DESC',
            '*',
            0,
            $limit
        );
    }

    /**
     * The agreed visits that nobody could open in their time.
     *
     * @return \stdClass[]
     */
    public static function missed(): array {
        global $DB;
        return $DB->get_records(self::TABLE, ['closedhow' => 'missed'], 'scheduledat DESC, id DESC');
    }

    /**
     * Opens the door now.
     *
     * @param string $kind Why, one of KINDS.
     * @param string $reason What for, in the client's or the provider's words; empty for the name of the kind.
     * @param int $hours For how long.
     * @param int $openedby Who opens it, or 0 for the server.
     * @return int The visit's id.
     */
    public static function open(string $kind, string $reason, int $hours, int $openedby): int {
        $reason = self::check($kind, $reason, $hours);
        $lock = self::lock();
        try {
            if (self::current()) {
                throw new \moodle_exception('dooralreadyopen', 'block_oksigeniaaravo');
            }
            return self::begin((object) ['kind' => $kind, 'reason' => $reason, 'hours' => $hours, 'openedby' => $openedby,
                'scheduledat' => 0], time());
        } finally {
            $lock->release();
        }
    }

    /**
     * Closes the door: no session, no role, and the accounts suspended, so no service key works. What was done is written
     * down.
     *
     * @param int $id The visit.
     * @param string $how How it closed: timer, client or provider.
     * @param int|null $now The time, for tests.
     * @return void
     */
    public static function close(int $id, string $how, ?int $now = null): void {
        $lock = self::lock();
        try {
            self::finish($id, $how, $now ?? time());
        } finally {
            $lock->release();
        }
    }

    /**
     * Agrees a visit for later, such as the day of the monthly review.
     *
     * @param int $when When it opens, as a Unix time.
     * @param string $reason What for; empty for the name of the kind.
     * @param int $hours For how long.
     * @param int $userid Who agrees it, or 0 for the provider.
     * @return int The visit's id.
     */
    public static function schedule(int $when, string $reason, int $hours, int $userid): int {
        global $DB;
        $reason = self::check('review', $reason, $hours);
        if ($when <= time()) {
            throw new \moodle_exception('doorpast', 'block_oksigeniaaravo');
        }
        return (int) $DB->insert_record(self::TABLE, (object) ['kind' => 'review', 'reason' => $reason, 'hours' => $hours,
            'openedby' => $userid, 'scheduledat' => $when, 'closedhow' => '', 'timecreated' => time()]);
    }

    /**
     * A time written as YYYY-MM-DD HH:MM in the site's timezone, as a Unix time; 0 when it is not one.
     *
     * @param string $text The time.
     * @return int
     */
    public static function parse_time(string $text): int {
        $time = \DateTime::createFromFormat('!Y-m-d H:i', trim($text), \core_date::get_server_timezone_object());
        if (!$time || $time->format('Y-m-d H:i') !== trim($text)) {
            return 0;
        }
        return $time->getTimestamp();
    }

    /**
     * Moves a planned visit to another time.
     *
     * @param int $id The visit.
     * @param int $when The new time.
     * @return void
     */
    public static function reschedule(int $id, int $when): void {
        global $DB;
        if ($when <= time()) {
            throw new \moodle_exception('doorpast', 'block_oksigeniaaravo');
        }
        $lock = self::lock();
        try {
            $visit = $DB->get_record(self::TABLE, ['id' => $id, 'openedat' => 0, 'closedat' => 0], '*', MUST_EXIST);
            $DB->set_field(self::TABLE, 'scheduledat', $when, ['id' => $visit->id]);
        } finally {
            $lock->release();
        }
    }

    /**
     * The rule of the monthly visit, or null when there is none: the week of the month and the day it falls on, its time
     * in the site's timezone, for how long and what for (empty: «Review of» and the month).
     *
     * @return array|null week, weekday, time, hours and reason
     */
    public static function monthly(): ?array {
        $rule = self::parse_monthly((string) get_config('block_oksigeniaaravo', 'doormonthly'));
        if (!$rule) {
            return null;
        }
        $hours = (int) get_config('block_oksigeniaaravo', 'doormonthlyhours');
        $rule['hours'] = in_array($hours, self::HOURS, true) ? $hours : 2;
        $rule['reason'] = (string) get_config('block_oksigeniaaravo', 'doormonthlyreason');
        return $rule;
    }

    /**
     * A rule written as «first tuesday 10:00»: the week of the month (first to fourth, or last), the day of the week and the
     * time of the site.
     *
     * @param string $text The rule.
     * @return array|null week, weekday and time; null when it is not one.
     */
    public static function parse_monthly(string $text): ?array {
        $text = \core_text::strtolower(trim(preg_replace('/\s+/', ' ', $text)));
        $weeks = implode('|', self::WEEKS);
        $days = implode('|', self::WEEKDAYS);
        if (!preg_match('/^(' . $weeks . ') (' . $days . ') ([01][0-9]|2[0-3]):([0-5][0-9])$/', $text, $m)) {
            return null;
        }
        return ['week' => $m[1], 'weekday' => $m[2], 'time' => $m[3] . ':' . $m[4]];
    }

    /**
     * Sets the rule of the monthly visit, or takes it away with null. The visit that the old rule planned and that has not
     * opened goes with it, and the new rule plans the next one at once.
     *
     * @param array|null $rule week, weekday and time, as parse_monthly() gives them; null for none.
     * @param int $hours For how long each visit opens.
     * @param string $reason What for; empty for «Review of» and the month.
     * @return int|null The visit planned now, or null.
     */
    public static function set_monthly(?array $rule, int $hours = 2, string $reason = ''): ?int {
        global $DB;
        if ($rule !== null && !in_array($hours, self::HOURS, true)) {
            throw new \moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
        }
        $lock = self::lock();
        try {
            if ($rule === null) {
                foreach (['doormonthly', 'doormonthlyhours', 'doormonthlyreason'] as $name) {
                    unset_config($name, 'block_oksigeniaaravo');
                }
            } else {
                set_config('doormonthly', $rule['week'] . ' ' . $rule['weekday'] . ' ' . $rule['time'], 'block_oksigeniaaravo');
                set_config('doormonthlyhours', $hours, 'block_oksigeniaaravo');
                set_config('doormonthlyreason', \core_text::substr(trim($reason), 0, 255), 'block_oksigeniaaravo');
            }
            $DB->delete_records_select(
                self::TABLE,
                "openedat = 0 AND closedat = 0 AND kind = 'review' AND " . $DB->sql_like('ref', ':ref'),
                ['ref' => self::MONTH . '%']
            );
        } finally {
            $lock->release();
        }
        return self::plan_month();
    }

    /**
     * When the visit of a month falls by a rule.
     *
     * @param array $rule week, weekday and time.
     * @param int $year The year.
     * @param int $month The month, 1 to 12.
     * @return int A Unix time.
     */
    public static function month_time(array $rule, int $year, int $month): int {
        $date = new \DateTime(sprintf('%04d-%02d-01', $year, $month), \core_date::get_server_timezone_object());
        $date->modify($rule['week'] . ' ' . $rule['weekday'] . ' of this month');
        [$hour, $minute] = explode(':', $rule['time']);
        $date->setTime((int) $hour, (int) $minute);
        return $date->getTimestamp();
    }

    /**
     * Plans the next visit of the monthly rule, when there is a rule and none of its visits is waiting: this month's, if it
     * is still ahead and was never planned, or else next month's. One at a time, so that the client sees it coming and can
     * move it, and the next appears once this one has opened or been missed. Nobody has to plan the review month by month.
     *
     * @param int|null $now The time, for tests.
     * @return int|null The visit planned now, or null.
     */
    public static function plan_month(?int $now = null): ?int {
        global $DB;
        $rule = self::monthly();
        if (!$rule || !self::enabled()) {
            return null;
        }
        $now = $now ?? time();
        $lock = self::lock();
        try {
            $waiting = $DB->record_exists_select(
                self::TABLE,
                "openedat = 0 AND closedat = 0 AND kind = 'review' AND " . $DB->sql_like('ref', ':ref'),
                ['ref' => self::MONTH . '%']
            );
            if ($waiting) {
                return null;
            }
            $today = new \DateTime('@' . $now);
            $today->setTimezone(\core_date::get_server_timezone_object());
            $first = (int) $today->format('Y') * 12 + (int) $today->format('n') - 1;
            foreach ([$first, $first + 1] as $index) {
                $year = intdiv($index, 12);
                $month = $index % 12 + 1;
                $ref = self::MONTH . sprintf('%04d-%02d', $year, $month);
                $when = self::month_time($rule, $year, $month);
                if ($when <= $now || $DB->record_exists(self::TABLE, ['ref' => $ref, 'kind' => 'review'])) {
                    continue;
                }
                $reason = $rule['reason'] !== '' ? $rule['reason'] : get_string(
                    'doormonthreason',
                    'block_oksigeniaaravo',
                    userdate($when, '%B', \core_date::get_server_timezone(), false)
                );
                return (int) $DB->insert_record(self::TABLE, (object) ['kind' => 'review', 'reason' => $reason,
                    'hours' => $rule['hours'], 'openedby' => 0, 'scheduledat' => $when, 'closedhow' => '', 'timecreated' => $now,
                    'ref' => $ref]);
            }
            return null;
        } finally {
            $lock->release();
        }
    }

    /**
     * What the clock does: closes the visit whose time is up, opens the planned one that is due, and makes sure that a
     * closed door is really closed (an account nobody suspended, or that somebody brought back by hand).
     *
     * @param int|null $now The time, for tests.
     * @return void
     */
    public static function tick(?int $now = null): void {
        global $DB;
        $now = $now ?? time();
        if (!self::needs_clock($now)) {
            return;
        }
        $lock = self::lock();
        try {
            $current = self::current();
            if ($current && $current->closesat <= $now) {
                self::finish((int) $current->id, 'timer', $now);
                $current = null;
            }
            foreach (self::planned() as $visit) {
                if ($visit->scheduledat > $now || $current) {
                    break;
                }
                if (!self::enabled() || $visit->scheduledat + $visit->hours * HOURSECS <= $now) {
                    // Nobody could open it in its time: written down as missed, never opened late.
                    $DB->update_record(self::TABLE, (object) ['id' => $visit->id, 'closedat' => $now, 'closedhow' => 'missed']);
                    continue;
                }
                $current = $DB->get_record(self::TABLE, ['id' => self::begin($visit, $now)]);
            }
            if (!$current) {
                self::shut(array_keys(self::accounts()));
            }
        } finally {
            $lock->release();
        }
    }

    /**
     * Whether the clock has anything to do, so a page is not held by the lock for nothing.
     *
     * @param int $now The time.
     * @return bool
     */
    private static function needs_clock(int $now): bool {
        $current = self::current();
        if ($current) {
            return $current->closesat <= $now;
        }
        foreach (self::accounts() as $account) {
            if (!$account->suspended) {
                return true;
            }
        }
        foreach (self::planned() as $visit) {
            return $visit->scheduledat <= $now;
        }
        return false;
    }

    /**
     * Whether a username is one of the provider's accounts, with no query: it is asked in every page of every user.
     *
     * @param string $username The username.
     * @return bool
     */
    public static function is_account(string $username): bool {
        return $username !== '' && in_array($username, self::names(), true);
    }

    /**
     * An account of the provider is about to open a page or run a function of the web services: with the door open, that it
     * has come in is written down; with its time up, the door closes there and then, whether or not cron runs.
     *
     * @param int $userid The account.
     * @return bool Whether it may go on.
     */
    public static function let_in(int $userid): bool {
        global $DB;
        if (!isset(self::accounts()[$userid])) {
            return true;
        }
        self::tick();
        $visit = self::current();
        if (!$visit) {
            return false;
        }
        if (!in_array($userid, self::people($visit), true)) {
            $lock = self::lock();
            try {
                $visit = $DB->get_record(self::TABLE, ['id' => $visit->id], '*', MUST_EXIST);
                $people = array_unique(array_merge(self::people($visit), [$userid]));
                if (!$visit->closedat) {
                    $DB->set_field(self::TABLE, 'people', implode(',', $people), ['id' => $visit->id]);
                }
            } finally {
                $lock->release();
            }
        }
        return true;
    }

    /**
     * Somebody logs in: if it is an account of the provider, that it has come in is written down there and then.
     *
     * @param \core\event\user_loggedin $event The login.
     * @return void
     */
    public static function logged_in(\core\event\user_loggedin $event): void {
        if (self::is_account((string) ($event->other['username'] ?? ''))) {
            self::let_in((int) $event->userid);
        }
    }

    /**
     * The accounts that have come in during a visit.
     *
     * @param \stdClass $visit The visit.
     * @return int[]
     */
    private static function people(\stdClass $visit): array {
        return array_map('intval', array_filter(explode(',', (string) $visit->people)));
    }

    /**
     * Who of the provider's accounts has come in since the door opened.
     *
     * @param \stdClass $visit The visit.
     * @return \stdClass[] The accounts, by id.
     */
    public static function came_in(\stdClass $visit): array {
        return array_intersect_key(self::accounts(), array_flip(self::people($visit)));
    }

    /**
     * The numbers of the closed visits that do not match their seal: their facts changed, or the visit before them is
     * not the one they carry.
     *
     * @return int[]
     */
    public static function broken(): array {
        global $DB;
        $broken = [];
        $prev = '';
        $expected = 0;
        foreach ($DB->get_records_select(self::TABLE, 'seq > 0', [], 'seq ASC') as $visit) {
            $expected++;
            if ((int) $visit->seq !== $expected || $visit->prevhash !== $prev || $visit->hash !== self::hash_of($visit)) {
                $broken[] = (int) $visit->seq;
                $expected = (int) $visit->seq;
            }
            $prev = $visit->hash;
        }
        return $broken;
    }

    /**
     * Opens the door for real and writes the visit down. Inside the lock.
     *
     * @param \stdClass $visit What to open: a planned visit, or a new one without id.
     * @param int $now The time.
     * @return int
     */
    private static function begin(\stdClass $visit, int $now): int {
        global $DB;
        $accounts = self::accounts();
        if (!$accounts) {
            throw new \moodle_exception('doornoaccount', 'block_oksigeniaaravo');
        }
        $row = (object) ['kind' => $visit->kind, 'reason' => $visit->reason, 'hours' => (int) $visit->hours,
            'openedby' => (int) $visit->openedby, 'scheduledat' => (int) $visit->scheduledat, 'openedat' => $now,
            'closesat' => $now + $visit->hours * HOURSECS, 'closedhow' => '', 'people' => ''];
        if (!empty($visit->id)) {
            $row->id = (int) $visit->id;
            $DB->update_record(self::TABLE, $row);
        } else {
            $row->timecreated = $now;
            $row->id = (int) $DB->insert_record(self::TABLE, $row);
        }
        $roleid = (int) get_config('block_oksigeniaaravo', 'doorrole');
        $context = \context_system::instance();
        foreach ($accounts as $account) {
            self::suspend((int) $account->id, 0);
            if ($roleid) {
                role_assign($roleid, $account->id, $context->id, 'block_oksigeniaaravo', $row->id);
            }
        }
        $visit = $DB->get_record(self::TABLE, ['id' => $row->id], '*', MUST_EXIST);
        \block_oksigeniaaravo\event\door_opened::create_from_visit($visit)->trigger();
        if ($visit->kind === 'emergency' || $visit->scheduledat) {
            doorpost::opened($visit);
        }
        return $row->id;
    }

    /**
     * Closes a visit and seals it. Inside the lock.
     *
     * @param int $id The visit.
     * @param string $how How.
     * @param int $now The time.
     * @return void
     */
    private static function finish(int $id, string $how, int $now): void {
        global $DB;
        $visit = $DB->get_record(self::TABLE, ['id' => $id], '*', MUST_EXIST);
        if (!$visit->openedat || $visit->closedat) {
            return;
        }
        $accounts = self::accounts();
        $came = array_keys(self::came_in($visit));
        self::shut(array_keys($accounts));
        $visit->closedat = $now;
        $visit->closedhow = $how;
        $visit->summary = json_encode(self::activity($accounts, $came, (int) $visit->openedat, $now));
        self::seal($visit);
    }

    /**
     * Seals a visit that has just closed, at the end of the chain, and says so. Inside the lock.
     *
     * @param \stdClass $visit The visit, with its closing written in.
     * @return void
     */
    private static function seal(\stdClass $visit): void {
        global $DB;
        $last = $DB->get_records_select(self::TABLE, 'seq > 0', [], 'seq DESC', 'id, seq, hash', 0, 1);
        $last = $last ? reset($last) : null;
        $visit->seq = $last ? (int) $last->seq + 1 : 1;
        $visit->prevhash = $last ? $last->hash : '';
        $visit->hash = self::hash_of($visit);
        $DB->update_record(self::TABLE, $visit);
        \block_oksigeniaaravo\event\door_closed::create_from_visit($visit)->trigger();
        doorpost::closed($visit);
    }

    /**
     * Someone has come into the server: the entry is written down there and then, and the client's people are told. Asked
     * again with the same session, it does nothing.
     *
     * @param string $ref The server's id of the session.
     * @param int $at When, by the server's clock.
     * @param string $from The address it came from.
     * @param string $key The fingerprint of the key it came in with, as SHA256:...
     * @param string $who The username of the person whose key it is, or empty when the key is nobody's of the provider.
     * @param string $command What it ran, when it came in without a terminal; empty with one.
     * @param bool $queued Whether it is written down late, because the site was down.
     * @return int The entry's id.
     */
    public static function server_open(
        string $ref,
        int $at,
        string $from,
        string $key,
        string $who,
        string $command,
        bool $queued
    ): int {
        global $DB, $CFG;
        self::check_ref($ref);
        self::check_at($at);
        if (!filter_var($from, FILTER_VALIDATE_IP)) {
            self::refuse('--from is not an IP address');
        }
        if (!preg_match('~^SHA256:[A-Za-z0-9+/]{43}$~', $key)) {
            self::refuse('--key is not a SHA256 fingerprint');
        }
        if ($who !== '' && (\core_text::strlen($who) > 100 || \core_user::clean_field($who, 'username') !== $who)) {
            self::refuse('--who is not a username');
        }
        $command = \core_text::substr(self::one_line($command), 0, self::MAXCOMMAND);
        $lock = self::lock();
        try {
            $entry = self::server_entry($ref);
            if ($entry) {
                return (int) $entry->id;
            }
            $name = '';
            if ($who !== '') {
                $user = $DB->get_record('user', ['username' => $who, 'mnethostid' => $CFG->mnet_localhost_id, 'deleted' => 0]);
                $name = $user ? fullname($user) : $who;
            }
            $summary = ['server' => true, 'who' => $who, 'people' => $name === '' ? [] : [$name], 'key' => $key,
                'from' => $from, 'command' => $command, 'queued' => ['open' => $queued, 'close' => false],
                'total' => 0, 'actions' => [], 'known' => true];
            $id = (int) $DB->insert_record(self::TABLE, (object) ['kind' => self::SERVER, 'reason' => '', 'hours' => 0,
                'openedby' => 0, 'scheduledat' => 0, 'openedat' => $at, 'closesat' => 0, 'closedat' => 0, 'closedhow' => '',
                'people' => '', 'summary' => json_encode($summary), 'seq' => 0, 'ref' => $ref, 'timecreated' => time()]);
            $entry = $DB->get_record(self::TABLE, ['id' => $id], '*', MUST_EXIST);
            \block_oksigeniaaravo\event\door_opened::create_from_visit($entry)->trigger();
            doorpost::server_opened($entry);
            return $id;
        } finally {
            $lock->release();
        }
    }

    /**
     * What an entry to the server is for, as the person answered once inside. Only while it goes on: once it ends it is
     * sealed.
     *
     * @param string $ref The server's id of the session.
     * @param string $reason What for.
     * @return void
     */
    public static function server_reason(string $ref, string $reason): void {
        global $DB;
        self::check_ref($ref);
        $reason = \core_text::substr(self::one_line($reason), 0, 255);
        if ($reason === '') {
            self::refuse('--reason is empty');
        }
        $lock = self::lock();
        try {
            $entry = self::server_entry($ref);
            if (!$entry) {
                self::refuse('no entry to the server with --ref=' . $ref);
            }
            if ($entry->reason === $reason) {
                return;
            }
            if ($entry->closedat) {
                self::refuse('the entry has ended and is sealed');
            }
            $DB->set_field(self::TABLE, 'reason', $reason, ['id' => $entry->id]);
        } finally {
            $lock->release();
        }
    }

    /**
     * Someone has left the server: the entry ends, is sealed and goes out to the client's people. Asked again, it does
     * nothing.
     *
     * @param string $ref The server's id of the session.
     * @param int $at When, by the server's clock.
     * @param bool $lost Whether the session was cut and the server only knows about when it ended.
     * @param bool $queued Whether it is written down late, because the site was down.
     * @return void
     */
    public static function server_close(string $ref, int $at, bool $lost, bool $queued): void {
        self::check_ref($ref);
        self::check_at($at);
        $lock = self::lock();
        try {
            $entry = self::server_entry($ref);
            if (!$entry) {
                self::refuse('no entry to the server with --ref=' . $ref);
            }
            if ($entry->closedat) {
                return;
            }
            if ($at < $entry->openedat) {
                self::refuse('--at is before the entry began');
            }
            $summary = json_decode((string) $entry->summary, true);
            $summary['queued']['close'] = $queued;
            $entry->summary = json_encode($summary);
            $entry->closedat = $at;
            $entry->closedhow = $lost ? 'lost' : 'server';
            self::seal($entry);
        } finally {
            $lock->release();
        }
    }

    /**
     * An entry to the server by its session.
     *
     * @param string $ref The server's id of the session.
     * @return \stdClass|null
     */
    private static function server_entry(string $ref): ?\stdClass {
        global $DB;
        $rows = $DB->get_records(self::TABLE, ['ref' => $ref, 'kind' => self::SERVER], 'id ASC', '*', 0, 1);
        return $rows ? reset($rows) : null;
    }

    /**
     * Checks the server's id of a session.
     *
     * @param string $ref The id.
     * @return void
     */
    private static function check_ref(string $ref): void {
        if (!preg_match('/^[A-Za-z0-9._:-]{1,64}$/', $ref)) {
            self::refuse('--ref is not 1 to 64 of A-Z a-z 0-9 . _ : -');
        }
    }

    /**
     * Checks a time given by the server.
     *
     * @param int $at The time.
     * @return void
     */
    private static function check_at(int $at): void {
        if ($at <= 0 || $at > time() + self::SKEW) {
            self::refuse('--at is not a time up to now');
        }
    }

    /**
     * A text from the server on one line, without control characters; empty if it is not UTF-8.
     *
     * @param string $text The text.
     * @return string
     */
    private static function one_line(string $text): string {
        return trim((string) preg_replace('/[[:cntrl:]]+/u', ' ', $text));
    }

    /**
     * Refuses what the server asks, for good: asked again, it would be refused again.
     *
     * @param string $why Why, for the server's own log.
     * @return void
     * @throws \moodle_exception Always.
     */
    private static function refuse(string $why): void {
        throw new \moodle_exception('doorserverrefused', 'block_oksigeniaaravo', '', $why);
    }

    /**
     * Takes everything away from the accounts: role, sessions, keys of the feeds, and the account itself.
     *
     * @param int[] $userids The accounts.
     * @return void
     */
    private static function shut(array $userids): void {
        global $DB;
        foreach ($userids as $userid) {
            role_unassign_all(['userid' => $userid, 'component' => 'block_oksigeniaaravo']);
            // The keys of the web services stay as they are: a suspended account cannot use them, and Moodle deletes for good
            // an expired one as soon as somebody tries it, so the next visit would have none. Those of the feeds go.
            $DB->delete_records('user_private_key', ['userid' => $userid]);
            if (!$DB->get_field('user', 'suspended', ['id' => $userid])) {
                self::suspend($userid, 1);
            }
            // Moodle 4.1 to 4.4 call it kill_user_sessions; the later branches, destroy_user_sessions.
            if (method_exists('\core\session\manager', 'destroy_user_sessions')) {
                \core\session\manager::destroy_user_sessions($userid);
            } else {
                \core\session\manager::kill_user_sessions($userid);
            }
        }
    }

    /**
     * Suspends an account or brings it back.
     *
     * @param int $userid The account.
     * @param int $suspended 1 or 0.
     * @return void
     */
    private static function suspend(int $userid, int $suspended): void {
        global $CFG;
        $change = (object) ['id' => $userid, 'suspended' => $suspended];
        // Since Moodle 5.3 the user API is in the class; before, in user/lib.php.
        if (method_exists('\core\user', 'update_user')) {
            \core\user::update_user($change, false, true);
            return;
        }
        require_once($CFG->dirroot . '/user/lib.php');
        \user_update_user($change, false, true);
    }

    /**
     * What the provider did in a visit, from the site's own log: who came in, and which actions, the most frequent first.
     *
     * @param \stdClass[] $accounts The provider's accounts.
     * @param int[] $came The accounts that came in, by the site's marks.
     * @param int $from When it opened.
     * @param int $to When it closed.
     * @return array
     */
    public static function activity(array $accounts, array $came, int $from, int $to): array {
        global $DB;
        $counts = [];
        $total = 0;
        $readers = get_log_manager()->get_readers('\core\log\sql_reader');
        $reader = $readers ? reset($readers) : null;
        if ($reader && $accounts) {
            [$insql, $params] = $DB->get_in_or_equal(array_keys($accounts), SQL_PARAMS_NAMED);
            $select = "userid $insql AND timecreated >= :from AND timecreated <= :to";
            $params += ['from' => $from, 'to' => $to];
            $total = $reader->get_events_select_count($select, $params);
            foreach ($reader->get_events_select($select, $params, 'timecreated ASC', 0, self::MAXEVENTS) as $event) {
                $name = $event->get_name();
                $counts[$name] = ($counts[$name] ?? 0) + 1;
                if (!in_array((int) $event->userid, $came)) {
                    $came[] = (int) $event->userid;
                }
            }
        }
        arsort($counts);
        $actions = [];
        foreach (array_slice($counts, 0, 8, true) as $name => $count) {
            $actions[] = ['name' => $name, 'count' => $count];
        }
        $people = [];
        foreach ($came as $userid) {
            $people[] = fullname($accounts[$userid]);
        }
        // With no log to read, what was done is not known: never "nothing".
        return ['total' => $total, 'actions' => $actions, 'people' => $people, 'known' => (bool) $reader];
    }

    /**
     * The hash of a visit: its facts and the hash of the visit before it. Who of the client opened it is left out, so a
     * privacy request that takes a name off the record does not look like tampering.
     *
     * @param \stdClass $visit The visit.
     * @return string
     */
    private static function hash_of(\stdClass $visit): string {
        $facts = [];
        $fields = ['seq', 'kind', 'reason', 'hours', 'scheduledat', 'openedat', 'closesat', 'closedat', 'closedhow', 'summary',
            'prevhash'];
        foreach ($fields as $field) {
            $facts[$field] = (string) $visit->$field;
        }
        return hash('sha256', json_encode($facts));
    }

    /**
     * One at a time: two requests can never move the door together.
     *
     * @return \core\lock\lock
     */
    private static function lock(): \core\lock\lock {
        $lock = \core\lock\lock_config::get_lock_factory('block_oksigeniaaravo_door')->get_lock('door', 10);
        if (!$lock) {
            throw new \moodle_exception('doorbusy', 'block_oksigeniaaravo');
        }
        return $lock;
    }

    /**
     * Checks what comes from a form or the command line.
     *
     * @param string $kind Why.
     * @param string $reason What for.
     * @param int $hours For how long.
     * @return string The reason, or the name of the kind if there is none.
     */
    private static function check(string $kind, string $reason, int $hours): string {
        if (!in_array($kind, self::KINDS, true) || !in_array($hours, self::HOURS, true)) {
            throw new \moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
        }
        $reason = \core_text::substr(trim($reason), 0, 255);
        if ($reason === '' && $kind === 'emergency') {
            throw new \moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
        }
        return $reason === '' ? get_string('doorkind_' . $kind, 'block_oksigeniaaravo') : $reason;
    }
}
