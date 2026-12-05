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
 * Library functions for block_oksigeniaaravo.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The door of the support hours in «Your work», the dashboard block of the Oksigenia plugins (block_oksigeniatembiapo,
 * contract version 2): what is left in the bag and this week's work (or this month's interventions), and an alert when
 * the bag is used up or a plan limit is reached.
 *
 * @param int $userid The person.
 * @return array[] Its door; none when the person may not see the support hours or no data has arrived yet.
 */
function block_oksigeniaaravo_oksigenia_work(int $userid): array {
    return \block_oksigeniaaravo\local\work::for_user($userid);
}

/**
 * The access door in every page of the provider's accounts: that they came in is written down, and when the time is up the
 * door closes there and then, and they are sent out, whether or not the scheduled tasks run on time.
 *
 * @return void
 */
function block_oksigeniaaravo_after_require_login(): void {
    global $USER;
    if (empty($USER->username) || !\block_oksigeniaaravo\local\door::is_account($USER->username)) {
        return;
    }
    // An administrator looking as that account is not the account coming in.
    if (\core\session\manager::is_loggedinas()) {
        return;
    }
    if (!\block_oksigeniaaravo\local\door::let_in((int) $USER->id)) {
        require_logout();
        throw new \moodle_exception('doorclosed', 'block_oksigeniaaravo', new \moodle_url('/'));
    }
}

/**
 * The same in every function of the web services, before it runs.
 *
 * @param stdClass $function The function.
 * @param array $params Its parameters.
 * @return bool False, so that the function runs as it is.
 */
function block_oksigeniaaravo_override_webservice_execution($function, $params) {
    global $USER;
    if (empty($USER->username) || !\block_oksigeniaaravo\local\door::is_account($USER->username)) {
        return false;
    }
    if (!\core\session\manager::is_loggedinas() && !\block_oksigeniaaravo\local\door::let_in((int) $USER->id)) {
        throw new \moodle_exception('doorclosed', 'block_oksigeniaaravo');
    }
    return false;
}

/**
 * Serves the picture of a suggestion, only to whoever reads them.
 *
 * @param stdClass $course The course.
 * @param stdClass|null $cm The course module.
 * @param context $context The context.
 * @param string $filearea The file area.
 * @param array $args The id of the suggestion and the name of the file.
 * @param bool $forcedownload Whether to force the download.
 * @param array $options More options for send_stored_file().
 * @return bool False when the file is not served.
 */
function block_oksigeniaaravo_pluginfile(
    $course,
    $cm,
    $context,
    $filearea,
    $args,
    $forcedownload,
    array $options = []
) {
    global $USER;
    $proposals = \block_oksigeniaaravo\local\proposals::class;
    if ($context->contextlevel != CONTEXT_SYSTEM || $filearea !== $proposals::AREA) {
        return false;
    }
    require_login();
    if (!$proposals::can_read_id((int)$USER->id, (int)$args[0])) {
        return false;
    }
    $itemid = (int)array_shift($args);
    $file = get_file_storage()->get_file(
        $context->id,
        'block_oksigeniaaravo',
        $filearea,
        $itemid,
        '/',
        array_pop($args)
    );
    if (!$file || $file->is_directory()) {
        return false;
    }
    send_stored_file($file, 0, 0, $forcedownload, ['cacheability' => 'private'] + $options);
}

/**
 * The help of each piece with a name (its data-oks-anchor), for «No entiendo algo» of the common kit: whoever rounds a
 * piece they do not understand gets this first.
 *
 * @return array[] The name of the piece => titulo and cadena
 */
function block_oksigeniaaravo_oks_ayudas(): array {
    $c = 'block_oksigeniaaravo';
    $titles = [
        'hours.bag' => 'bagtitle',
        'hours.interventions' => 'interventionstitle',
        'hours.included' => 'includedtitle',
        'hours.courtesy' => 'courtesytitle',
        'hours.usage' => 'usagetitle',
        'hours.recent' => 'recenttitle',
        'hours.months' => 'summarytitle',
        'hours.register' => 'worktitle',
        'hours.download' => 'downloadregister',
        'door.state' => 'door',
        'door.next' => null,
        'door.open' => 'dooropenit',
        'door.server' => null,
        'visits.list' => null,
        'visits.chain' => null,
        'visits.seal' => null,
        'visits.download' => null,
    ];
    $helps = [];
    foreach ($titles as $piece => $title) {
        $helps[$piece] = ['cadena' => 'help:' . $piece];
        if ($title) {
            $helps[$piece]['titulo'] = get_string($title, $c);
        }
    }
    return $helps;
}
