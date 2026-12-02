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
 * Behat steps for block_oksigeniaaravo.
 *
 * @package    block_oksigeniaaravo
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

/**
 * Steps to set up block_oksigeniaaravo for Behat.
 *
 * @package    block_oksigeniaaravo
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_block_oksigeniaaravo extends behat_base {
    /**
     * Stores a snapshot in the local copy, as if it had been read from the central, so the block has something to show.
     *
     * @Given a support hours snapshot is stored
     * @return void
     */
    public function a_support_hours_snapshot_is_stored(): void {
        global $DB;
        $payload = json_encode([
            'schema' => 'aravo.snapshot.v1',
            'generated_at' => '2026-11-04T09:12:00+00:00',
            'client' => ['provider' => 'Oksigenia support', 'plan' => 'centro'],
            'bag' => [
                'has_bag' => true,
                'balance_minutes' => 210,
                'purchased_minutes' => 600,
                'used_minutes' => 390,
                'low_threshold_minutes' => 120,
                'items' => [],
            ],
            'interventions' => ['month' => '2026-11', 'allowed' => 2, 'used' => 1, 'max_minutes_each' => 30,
                'items' => []],
            'entries' => [
                ['id' => 'e-1', 'date' => '2026-11-04', 'description' => 'Added 12 users', 'minutes' => 30,
                    'type' => 'bag', 'included_minutes' => 0, 'bag_minutes' => 30, 'out_of_bag_minutes' => 0,
                    'reference' => null],
            ],
            'monthly_summary' => [
                ['month' => '2026-11', 'interventions_allowed' => 2, 'interventions_used' => 1, 'bag_minutes' => 30,
                    'out_of_bag_minutes' => 0, 'maintenance_minutes' => 0],
            ],
        ]);
        $now = time();
        $DB->delete_records('block_oksigeniaaravo_snap');
        $DB->insert_record('block_oksigeniaaravo_snap', (object) [
            'payload' => $payload,
            'generatedat' => $now,
            'fetchedat' => $now,
            'attemptedat' => $now,
            'status' => 'ok',
            'httpstatus' => 200,
        ]);
    }

    /**
     * Goes to the support hours register page.
     *
     * @When I am on the support hours register page
     * @return void
     */
    public function i_am_on_the_support_hours_register_page(): void {
        $this->getSession()->visit($this->locate_path('/blocks/oksigeniaaravo/index.php'));
    }

    /**
     * Goes to the page of the visits through the access door.
     *
     * @When I go to the visits through the access door
     * @return void
     */
    public function i_go_to_the_visits_through_the_access_door(): void {
        $this->getSession()->visit($this->locate_path('/blocks/oksigeniaaravo/visits.php'));
    }

    /**
     * Opens the access door, as the site's administrator.
     *
     * @Given the access door is open for :hours hours
     * @param string $hours For how long.
     * @return void
     */
    public function the_access_door_is_open(string $hours): void {
        \block_oksigeniaaravo\local\door::open('requested', 'Install a plugin', (int) $hours, (int) get_admin()->id);
    }

    /**
     * Someone of the provider comes into the server two minutes ago and says what for, as the server writes it down.
     *
     * @Given :username has come into the server for :reason
     * @param string $username Whose key it is.
     * @param string $reason What for.
     * @return void
     */
    public function has_come_into_the_server(string $username, string $reason): void {
        $ref = 'behat-' . $username;
        \block_oksigeniaaravo\local\door::server_open(
            $ref,
            time() - 2 * MINSECS,
            '203.0.113.7',
            'SHA256:arnx6499M4j0+dWG9m6Z/VQIDfLERvDlhmiwnAihbdA',
            $username,
            '',
            false
        );
        \block_oksigeniaaravo\local\door::server_reason($ref, $reason);
    }

    /**
     * Someone of the provider leaves the server.
     *
     * @Given :username has left the server
     * @param string $username Whose key it is.
     * @return void
     */
    public function has_left_the_server(string $username): void {
        \block_oksigeniaaravo\local\door::server_close('behat-' . $username, time(), false, false);
    }
}
