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

namespace block_oksigeniaaravo\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy for block_oksigeniaaravo. It shows a local copy of the support data that the external central registry of
 * Oksigenia holds, with no personal data of the site's users; and the record of the visits of the timed access door,
 * which says who of the provider came in and who of the site opened the door. And the suggestions people made, pinned or
 * asked in the block's pages («Sugerencias», of the common kit).
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describes where the data comes from and what the door keeps.
     *
     * @param collection $collection The collection to add to.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('central_registry', [
            'site' => 'privacy:metadata:central_registry:site',
        ], 'privacy:metadata:central_registry');
        $collection->add_database_table('block_oksigeniaaravo_door', [
            'openedby' => 'privacy:metadata:door:openedby',
            'reason' => 'privacy:metadata:door:reason',
            'openedat' => 'privacy:metadata:door:openedat',
            'summary' => 'privacy:metadata:door:summary',
            'ref' => 'privacy:metadata:door:ref',
        ], 'privacy:metadata:door');
        suggestions::metadata($collection);
        return $collection;
    }

    /**
     * The contexts with data of a user: the system, if they opened the door or made, pinned or asked a suggestion.
     *
     * @param int $userid The user.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        global $DB;
        $list = new contextlist();
        if ($DB->record_exists('block_oksigeniaaravo_door', ['openedby' => $userid]) || suggestions::has_data($userid)) {
            $list->add_system_context();
        }
        return $list;
    }

    /**
     * The users with data in a context.
     *
     * @param userlist $userlist The list to fill.
     * @return void
     */
    public static function get_users_in_context(userlist $userlist): void {
        if ($userlist->get_context()->contextlevel !== CONTEXT_SYSTEM) {
            return;
        }
        $userlist->add_from_sql('openedby', "SELECT DISTINCT openedby FROM {block_oksigeniaaravo_door} WHERE openedby > 0", []);
        suggestions::add_users($userlist);
    }

    /**
     * Exports the visits of a user, and their suggestions.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     * @return void
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;
        $userid = (int) $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_SYSTEM) {
                continue;
            }
            $visits = $DB->get_records_select(
                'block_oksigeniaaravo_door',
                'openedby = :o',
                ['o' => $userid],
                'timecreated ASC'
            );
            $data = [];
            foreach ($visits as $visit) {
                $data[] = [
                    'kind' => $visit->kind,
                    'reason' => $visit->reason,
                    'openedat' => $visit->openedat ? \core_privacy\local\request\transform::datetime($visit->openedat) : '',
                    'closedat' => $visit->closedat ? \core_privacy\local\request\transform::datetime($visit->closedat) : '',
                ];
            }
            if ($data) {
                writer::with_context($context)->export_data(
                    [get_string('door', 'block_oksigeniaaravo')],
                    (object) ['visits' => $data]
                );
            }
            suggestions::export($userid);
        }
    }

    /**
     * For everyone: the suggestions go; the record of who came in is kept.
     *
     * @param \context $context The context.
     * @return void
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        if ($context->contextlevel == CONTEXT_SYSTEM) {
            suggestions::delete_all();
        }
    }

    /**
     * Takes a user's name off the visits: the visit stays, for the site's own security record. Their suggestions go.
     *
     * @param approved_contextlist $contextlist The approved contexts.
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;
        $userid = (int) $contextlist->get_user()->id;
        $DB->set_field('block_oksigeniaaravo_door', 'openedby', 0, ['openedby' => $userid]);
        suggestions::delete_users([$userid]);
    }

    /**
     * Same for several users.
     *
     * @param approved_userlist $userlist The approved users.
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;
        foreach ($userlist->get_userids() as $userid) {
            $DB->set_field('block_oksigeniaaravo_door', 'openedby', 0, ['openedby' => (int) $userid]);
        }
        suggestions::delete_users(array_map('intval', $userlist->get_userids()));
    }
}
