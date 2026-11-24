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
 * The timed access door: the provider's account in this site, suspended until someone opens the door, with its role
 * only while it is open, and a record of each visit that nobody can quietly rewrite (each one carries the hash of the
 * one before it).
 *
 * The site is the client's: the client opens the door, or the day agreed for the review opens it by itself. In an
 * emergency the provider opens it from the server, and the client is told at once.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class door {
    /** @var string The visits. */
    const TABLE = 'block_oksigeniaaravo_door';

    /** @var string[] Why a door is opened. */
    const KINDS = ['requested', 'review', 'emergency', 'other'];

    /** @var int[] How many hours it can be opened for. */
    const HOURS = [1, 2, 4];

    /** @var int Events read at most to summarise a visit. */
    const MAXEVENTS = 2000;

    /**
     * The provider's account, or null if it is not set up (then there is no door at all).
     *
     * @return \stdClass|null
     */
    public static function account(): ?\stdClass {
        global $DB;
        $username = trim((string) get_config('block_oksigeniaaravo', 'dooraccount'));
        if ($username === '') {
            return null;
        }
        return $DB->get_record('user', ['username' => $username, 'deleted' => 0]) ?: null;
    }

    /**
     * Whether the door is set up in this site.
     *
     * @return bool
     */
    public static function enabled(): bool {
        return self::account() !== null;
    }

    /**
     * Whether a user may open and close the door: the client's people with the capability, never the provider's account,
     * even while its role lets it see more.
     *
     * @param int $userid The user.
     * @return bool
     */
    public static function can_operate(int $userid): bool {
        $account = self::account();
        if (!$account || (int) $account->id === $userid) {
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
        $rows = $DB->get_records_select(self::TABLE, 'openedat > 0 AND closedat = 0', [], 'id DESC', '*', 0, 1);
        return $rows ? reset($rows) : null;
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
     * Past visits, newest first.
     *
     * @param int $limit How many.
     * @param int $offset From which.
     * @return \stdClass[]
     */
    public static function history(int $limit = 50, int $offset = 0): array {
        global $DB;
        return $DB->get_records_select(self::TABLE, 'openedat > 0', [], 'openedat DESC, id DESC', '*', $offset, $limit);
    }

    /**
     * Opens the door now.
     *
     * @param string $kind Why, one of KINDS.
     * @param string $reason What for, in the client's or the provider's words.
     * @param int $hours For how long.
     * @param int $openedby Who opens it, or 0 for the scheduler and the server.
     * @return int The visit's id.
     */
    public static function open(string $kind, string $reason, int $hours, int $openedby): int {
        self::validate($kind, $reason, $hours);
        $account = self::account();
        if (!$account) {
            throw new \moodle_exception('doornoaccount', 'block_oksigeniaaravo');
        }
        $lock = self::lock();
        try {
            if (self::current()) {
                throw new \moodle_exception('dooralreadyopen', 'block_oksigeniaaravo');
            }
            return self::begin($account, $kind, $reason, $hours, $openedby, null);
        } finally {
            $lock->release();
        }
    }

    /**
     * Closes the door: no session, no role, no service token, and the account suspended.
     *
     * @param int $id The visit.
     * @param string $how How it closed: timer, client or provider.
     * @return void
     */
    public static function close(int $id, string $how): void {
        global $DB;
        $lock = self::lock();
        try {
            $visit = $DB->get_record(self::TABLE, ['id' => $id], '*', MUST_EXIST);
            if (!$visit->openedat || $visit->closedat) {
                return;
            }
            $now = time();
            self::shut($visit);
            $visit->closedat = $now;
            $visit->closedhow = $how;
            $visit->summary = json_encode(self::activity((int) $visit->userid, (int) $visit->openedat, $now));
            [$visit->seq, $visit->prevhash] = self::chain_end();
            $visit->hash = self::hash_of($visit);
            $DB->update_record(self::TABLE, $visit);
        } finally {
            $lock->release();
        }
        \block_oksigeniaaravo\event\door_closed::create_from_visit($visit)->trigger();
    }

    /**
     * Agrees a visit for later, such as the day of the monthly review.
     *
     * @param int $when When it opens, as a Unix time.
     * @param string $reason What for.
     * @param int $hours For how long.
     * @param int $userid Who agrees it, or 0 for the provider.
     * @return int The visit's id.
     */
    public static function schedule(int $when, string $reason, int $hours, int $userid): int {
        global $DB;
        self::validate('review', $reason, $hours);
        if (!self::enabled()) {
            throw new \moodle_exception('doornoaccount', 'block_oksigeniaaravo');
        }
        if ($when <= time()) {
            throw new \moodle_exception('doorpast', 'block_oksigeniaaravo');
        }
        return (int) $DB->insert_record(self::TABLE, (object) [
            'userid' => (int) self::account()->id,
            'kind' => 'review',
            'reason' => $reason,
            'hours' => $hours,
            'openedby' => $userid,
            'scheduledat' => $when,
            'openedat' => 0,
            'closesat' => 0,
            'closedat' => 0,
            'closedhow' => '',
            'summary' => '',
            'seq' => 0,
            'prevhash' => '',
            'hash' => '',
            'timecreated' => time(),
        ]);
    }

    /**
     * Moves a planned visit to another day.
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
        $visit = $DB->get_record(self::TABLE, ['id' => $id, 'openedat' => 0, 'closedat' => 0], '*', MUST_EXIST);
        $visit->scheduledat = $when;
        $DB->update_record(self::TABLE, $visit);
    }

    /**
     * Gives up a planned visit.
     *
     * @param int $id The visit.
     * @return void
     */
    public static function cancel(int $id): void {
        global $DB;
        $visit = $DB->get_record(self::TABLE, ['id' => $id, 'openedat' => 0, 'closedat' => 0], '*', MUST_EXIST);
        $visit->closedat = time();
        $visit->closedhow = 'cancelled';
        $DB->update_record(self::TABLE, $visit);
    }

    /**
     * What the clock does: closes the visits whose time is up and opens the planned ones that are due.
     *
     * @param int|null $now The time, for tests.
     * @return void
     */
    public static function tick(?int $now = null): void {
        global $DB;
        $now = $now ?? time();
        $current = self::current();
        if ($current && $current->closesat <= $now) {
            self::close((int) $current->id, 'timer');
            $current = null;
        }
        $account = self::account();
        foreach (self::planned() as $visit) {
            if ($visit->scheduledat > $now) {
                break;
            }
            if ($current || !$account || $visit->scheduledat + $visit->hours * HOURSECS <= $now) {
                if (!$current) {
                    // Nobody could open it in time: written down as missed, never opened late.
                    $DB->update_record(self::TABLE, (object) ['id' => $visit->id, 'closedat' => $now,
                        'closedhow' => 'missed']);
                }
                continue;
            }
            $lock = self::lock();
            try {
                $current = $DB->get_record(self::TABLE, ['id' => self::begin(
                    $account,
                    $visit->kind,
                    $visit->reason,
                    (int) $visit->hours,
                    (int) $visit->openedby,
                    $visit
                )]);
            } finally {
                $lock->release();
            }
        }
    }

    /**
     * Whether the chain of closed visits is whole: each one's hash is right and points to the one before.
     *
     * @return bool
     */
    public static function chain_is_whole(): bool {
        global $DB;
        $prev = '';
        $seq = 0;
        foreach ($DB->get_records_select(self::TABLE, 'seq > 0', [], 'seq ASC') as $visit) {
            $seq++;
            if ((int) $visit->seq !== $seq || $visit->prevhash !== $prev || $visit->hash !== self::hash_of($visit)) {
                return false;
            }
            $prev = $visit->hash;
        }
        return true;
    }

    /**
     * Opens the door for real and writes the visit down.
     *
     * @param \stdClass $account The provider's account.
     * @param string $kind Why.
     * @param string $reason What for.
     * @param int $hours For how long.
     * @param int $openedby Who, or 0.
     * @param \stdClass|null $planned The planned visit, if it was one.
     * @return int
     */
    private static function begin(
        \stdClass $account,
        string $kind,
        string $reason,
        int $hours,
        int $openedby,
        ?\stdClass $planned
    ): int {
        global $DB;
        $now = time();
        $data = (object) [
            'userid' => (int) $account->id,
            'kind' => $kind,
            'reason' => $reason,
            'hours' => $hours,
            'openedby' => $openedby,
            'openedat' => $now,
            'closesat' => $now + $hours * HOURSECS,
            'closedat' => 0,
            'closedhow' => '',
            'summary' => '',
            'seq' => 0,
            'prevhash' => '',
            'hash' => '',
        ];
        if ($planned) {
            $data->id = (int) $planned->id;
            $data->scheduledat = (int) $planned->scheduledat;
            $DB->update_record(self::TABLE, $data);
            $id = (int) $planned->id;
        } else {
            $data->scheduledat = 0;
            $data->timecreated = $now;
            $id = (int) $DB->insert_record(self::TABLE, $data);
        }
        self::unlock_account($account, $id);
        \block_oksigeniaaravo\event\door_opened::create_from_visit($DB->get_record(self::TABLE, ['id' => $id]))->trigger();
        if ($kind === 'emergency' || $planned) {
            self::tell_the_client($DB->get_record(self::TABLE, ['id' => $id]));
        }
        return $id;
    }

    /**
     * Makes the provider's account usable while the door is open: not suspended, and with its role in the site.
     *
     * @param \stdClass $account The account.
     * @param int $visitid The visit, for the role assignment.
     * @return void
     */
    private static function unlock_account(\stdClass $account, int $visitid): void {
        self::update_account((int) $account->id, 0);
        $roleid = (int) get_config('block_oksigeniaaravo', 'doorrole');
        if ($roleid) {
            role_assign($roleid, $account->id, \context_system::instance()->id, 'block_oksigeniaaravo', $visitid);
        }
    }

    /**
     * Takes everything away: role, sessions, service tokens and the account itself.
     *
     * @param \stdClass $visit The visit.
     * @return void
     */
    private static function shut(\stdClass $visit): void {
        global $DB;
        $userid = (int) $visit->userid;
        role_unassign_all(['userid' => $userid, 'component' => 'block_oksigeniaaravo']);
        // Moodle 4.1 names it kill_user_sessions; later branches, destroy_user_sessions.
        if (method_exists('\core\session\manager', 'destroy_user_sessions')) {
            \core\session\manager::destroy_user_sessions($userid);
        } else {
            \core\session\manager::kill_user_sessions($userid);
        }
        $DB->set_field_select('external_tokens', 'validuntil', time() - 1, 'userid = ?', [$userid]);
        self::update_account($userid, 1);
    }

    /**
     * Suspends or brings back the provider's account.
     *
     * @param int $userid The account.
     * @param int $suspended Whether it is suspended, 0 or 1.
     * @return void
     */
    private static function update_account(int $userid, int $suspended): void {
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
     * What the provider did in a visit, from the site's own log: how many actions and which, the most frequent first.
     *
     * @param int $userid The provider's account.
     * @param int $from When it opened.
     * @param int $to When it closed.
     * @return array
     */
    public static function activity(int $userid, int $from, int $to): array {
        $counts = [];
        $total = 0;
        $readers = get_log_manager()->get_readers('\core\log\sql_reader');
        $reader = reset($readers);
        if ($reader) {
            $events = $reader->get_events_select(
                'userid = :userid AND timecreated >= :from AND timecreated <= :to',
                ['userid' => $userid, 'from' => $from, 'to' => $to],
                'timecreated ASC',
                0,
                self::MAXEVENTS
            );
            foreach ($events as $event) {
                $name = $event->get_name();
                $counts[$name] = ($counts[$name] ?? 0) + 1;
                $total++;
            }
        }
        arsort($counts);
        $actions = [];
        foreach (array_slice($counts, 0, 8, true) as $name => $count) {
            $actions[] = ['name' => $name, 'count' => $count];
        }
        return ['total' => $total, 'actions' => $actions];
    }

    /**
     * The hash of a visit: its facts and the hash of the visit before it. Who opened it is left out, so a privacy request
     * that takes a person's name off the record does not look like tampering.
     *
     * @param \stdClass $visit The visit.
     * @return string
     */
    private static function hash_of(\stdClass $visit): string {
        $facts = [];
        foreach (
            ['id', 'seq', 'userid', 'kind', 'reason', 'hours', 'scheduledat', 'openedat', 'closesat', 'closedat',
                'closedhow', 'summary', 'prevhash'] as $field
        ) {
            $facts[$field] = (string) $visit->$field;
        }
        return hash('sha256', json_encode($facts));
    }

    /**
     * The next number in the chain of closed visits and the hash it has to carry. The order is the one they closed in,
     * not the order they were agreed in.
     *
     * @return array [the number, the hash of the visit before it, or empty if it is the first]
     */
    private static function chain_end(): array {
        global $DB;
        $rows = $DB->get_records_select(self::TABLE, 'seq > 0', [], 'seq DESC', 'id, seq, hash', 0, 1);
        $last = $rows ? reset($rows) : null;
        return $last ? [(int) $last->seq + 1, $last->hash] : [1, ''];
    }

    /**
     * Tells the client's people that the door is open, at once.
     *
     * @param \stdClass $visit The visit.
     * @return void
     */
    private static function tell_the_client(\stdClass $visit): void {
        foreach (get_users_by_capability(\context_system::instance(), 'block/oksigeniaaravo:door') as $user) {
            if ((int) $user->id === (int) $visit->userid) {
                continue;
            }
            $message = new \core\message\message();
            $message->component = 'block_oksigeniaaravo';
            $message->name = 'doornotice';
            $message->userfrom = \core_user::get_noreply_user();
            $message->userto = $user;
            $message->subject = get_string('doornotice_subject', 'block_oksigeniaaravo');
            $message->fullmessage = get_string(
                $visit->kind === 'emergency' ? 'doornotice_emergency' : 'doornotice_review',
                'block_oksigeniaaravo',
                (object) ['reason' => $visit->reason, 'until' => userdate($visit->closesat)]
            );
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = '';
            $message->smallmessage = $message->subject;
            $message->notification = 1;
            message_send($message);
        }
    }

    /**
     * One at a time: two requests can never open the door together.
     *
     * @return \core\lock\lock
     */
    private static function lock(): \core\lock\lock {
        $factory = \core\lock\lock_config::get_lock_factory('block_oksigeniaaravo_door');
        $lock = $factory->get_lock('door', 10);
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
     * @return void
     */
    private static function validate(string $kind, string $reason, int $hours): void {
        if (!in_array($kind, self::KINDS, true) || !in_array($hours, self::HOURS, true) || trim($reason) === '') {
            throw new \moodle_exception('doorbadrequest', 'block_oksigeniaaravo');
        }
    }
}
