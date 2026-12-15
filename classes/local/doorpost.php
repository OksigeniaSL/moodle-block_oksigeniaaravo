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
 * What the client's people are told of the access door: that it opened by itself or in an emergency, or that someone has
 * come into the server, and, each time a visit ends, what it was and its mark. The mark then is outside the site, in their own mail: the chain of the site
 * can be made again by whoever has its database, and what they already received cannot.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class doorpost {
    /**
     * The door is open.
     *
     * @param \stdClass $visit The visit.
     * @return void
     */
    public static function opened(\stdClass $visit): void {
        self::send('doornotice', static function (\stdClass $user) use ($visit): array {
            $text = get_string(
                $visit->kind === 'emergency' ? 'doornotice_emergency' : 'doornotice_review',
                'block_oksigeniaaravo',
                (object) ['reason' => $visit->reason, 'until' => self::time((int) $visit->closesat, $user)]
            );
            return [get_string('doornotice_subject', 'block_oksigeniaaravo'), $text];
        });
    }

    /**
     * Someone has come into the server.
     *
     * @param \stdClass $visit The entry.
     * @return void
     */
    public static function server_opened(\stdClass $visit): void {
        self::send('doornotice', static function (\stdClass $user) use ($visit): array {
            $summary = json_decode((string) $visit->summary, true);
            $text = get_string('doornotice_server', 'block_oksigeniaaravo', (object) [
                'who' => doorview::server_who($summary, true),
                'time' => self::time((int) $visit->openedat, $user),
                'from' => $summary['from'],
            ]);
            if ($summary['command'] !== '') {
                $text .= ' ' . get_string('doornotice_servercommand', 'block_oksigeniaaravo', $summary['command']);
            }
            if ($summary['queued']['open']) {
                $text .= ' ' . get_string('doornotice_serverqueued', 'block_oksigeniaaravo');
            }
            $text .= ' ' . get_string('doornotice_serverafter', 'block_oksigeniaaravo');
            return [get_string('doornotice_serversubject', 'block_oksigeniaaravo'), $text];
        });
    }

    /**
     * The door has closed, or someone has left the server: the visit and its mark.
     *
     * @param \stdClass $visit The visit, sealed.
     * @return void
     */
    public static function closed(\stdClass $visit): void {
        if ($visit->kind === door::SERVER) {
            self::server_closed($visit);
            return;
        }
        self::send('doorsealed', static function (\stdClass $user) use ($visit): array {
            $summary = json_decode((string) $visit->summary, true);
            $facts = (object) [
                'number' => (int) $visit->seq,
                'reason' => $visit->reason,
                'opened' => self::time((int) $visit->openedat, $user),
                'closed' => self::time((int) $visit->closedat, $user),
                'how' => doorview::how($visit),
                'who' => $summary['people'] ? implode(', ', $summary['people'])
                    : get_string('doornobodycame', 'block_oksigeniaaravo'),
                'actions' => $summary['known'] ? $summary['total'] : get_string('doorunknown', 'block_oksigeniaaravo'),
                'hash' => $visit->hash,
            ];
            return [get_string('doorsealed_subject', 'block_oksigeniaaravo', $facts->number),
                get_string('doorsealed', 'block_oksigeniaaravo', $facts)];
        });
    }

    /**
     * Someone has left the server: the entry and its mark.
     *
     * @param \stdClass $visit The entry, sealed.
     * @return void
     */
    private static function server_closed(\stdClass $visit): void {
        self::send('doorsealed', static function (\stdClass $user) use ($visit): array {
            $summary = json_decode((string) $visit->summary, true);
            $facts = (object) [
                'number' => (int) $visit->seq,
                'reason' => doorview::server_what($visit, $summary),
                'who' => doorview::server_by($summary),
                'opened' => self::time((int) $visit->openedat, $user),
                'closed' => self::time((int) $visit->closedat, $user),
                'how' => doorview::how($visit),
                'hash' => $visit->hash,
            ];
            $text = get_string('doorsealed_server', 'block_oksigeniaaravo', $facts);
            if ($summary['queued']['open'] || $summary['queued']['close']) {
                $text .= "\n\n" . doorview::server_queued($summary);
            }
            $text .= "\n\n" . get_string('doorsealed_keep', 'block_oksigeniaaravo');
            return [get_string('doorsealed_serversubject', 'block_oksigeniaaravo', $facts->number), $text];
        });
    }

    /**
     * Whether somebody can sign in to read a notice.
     *
     * @param \stdClass $user The user, with as many fields as the query that found them brought.
     * @return bool
     */
    private static function can_read(\stdClass $user): bool {
        if (!isset($user->auth, $user->suspended, $user->deleted)) {
            $user = \core_user::get_user($user->id);
        }
        return $user && $user->auth !== 'nologin' && !$user->suspended && !$user->deleted;
    }

    /**
     * A time where whoever receives it is, and not where whoever opened or closed the door is.
     *
     * @param int $time The time.
     * @param \stdClass $user Whoever receives it.
     * @return string
     */
    private static function time(int $time, \stdClass $user): string {
        return userdate($time, '', \core_date::get_user_timezone($user));
    }

    /**
     * Sends a notice to each of the client's people who operate the door, and to the site's administrators; never to an
     * account of the provider that the door closes, nor to one that nobody can sign in with: the server's, with the «nologin»
     * authentication, or a suspended one. Their notices would pile up where nobody reads them.
     *
     * @param string $name The message provider.
     * @param callable $write Given a user, the subject and the text, in the current language.
     * @return void
     */
    private static function send(string $name, callable $write): void {
        $accounts = door::accounts();
        $people = get_users_by_capability(\context_system::instance(), 'block/oksigeniaaravo:door') + get_admins();
        foreach ($people as $user) {
            if (isset($accounts[$user->id]) || !self::can_read($user)) {
                continue;
            }
            // In the language of whoever receives it.
            $language = force_current_language($user->lang);
            $message = new \core\message\message();
            $message->component = 'block_oksigeniaaravo';
            $message->name = $name;
            $message->userfrom = \core_user::get_noreply_user();
            $message->userto = $user;
            [$message->subject, $message->fullmessage] = $write($user);
            // The product's signature, always, as the last line.
            $message->fullmessage .= "\n\n" . get_string('creditline', 'block_oksigeniaaravo');
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = '';
            $message->smallmessage = $message->subject;
            $message->notification = 1;
            $message->contexturl = (new \moodle_url('/blocks/oksigeniaaravo/visits.php'))->out(false);
            // Shown as a button, also in the app: it says where it leads, and without quotes.
            $message->contexturlname = get_string('doorvisitslink', 'block_oksigeniaaravo', doorview::provider());
            force_current_language($language);
            message_send($message);
        }
    }
}
