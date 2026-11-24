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
 * What the client's people are told of the access door: that it opened by itself or in an emergency, and, each time it
 * closes, what the visit was and its mark. The mark then is outside the site, in their own mail: the chain of the site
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
     * The door has closed: the visit and its mark.
     *
     * @param \stdClass $visit The visit, sealed.
     * @return void
     */
    public static function closed(\stdClass $visit): void {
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
     * account of the provider that the door closes.
     *
     * @param string $name The message provider.
     * @param callable $write Given a user, the subject and the text, in the current language.
     * @return void
     */
    private static function send(string $name, callable $write): void {
        $accounts = door::accounts();
        $people = get_users_by_capability(\context_system::instance(), 'block/oksigeniaaravo:door') + get_admins();
        foreach ($people as $user) {
            if (isset($accounts[$user->id])) {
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
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = '';
            $message->smallmessage = $message->subject;
            $message->notification = 1;
            $message->contexturl = (new \moodle_url('/blocks/oksigeniaaravo/visits.php'))->out(false);
            $message->contexturlname = get_string('doorvisits', 'block_oksigeniaaravo');
            force_current_language($language);
            message_send($message);
        }
    }
}
