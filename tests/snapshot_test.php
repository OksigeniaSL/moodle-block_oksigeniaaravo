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

namespace block_oksigeniaaravo;

use block_oksigeniaaravo\local\minutes;
use block_oksigeniaaravo\local\presenter;
use block_oksigeniaaravo\local\snapshot;

/**
 * Tests for reading a central snapshot and showing it.
 *
 * @package    block_oksigeniaaravo
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniaaravo\local\snapshot
 * @covers     \block_oksigeniaaravo\local\minutes
 * @covers     \block_oksigeniaaravo\local\presenter
 */
#[\PHPUnit\Framework\Attributes\CoversClass(snapshot::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(minutes::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(presenter::class)]
final class snapshot_test extends \advanced_testcase {
    /**
     * An example snapshot, like the one the central sends.
     *
     * @return array
     */
    private function example(): array {
        return [
            'schema' => 'aravo.snapshot.v1',
            'generated_at' => '2026-11-04T09:12:00+00:00',
            'client' => ['provider' => 'Oksigenia support', 'plan' => 'aula',
                'limits' => ['active_users' => 200, 'disk_gb' => 15]],
            'bag' => [
                'has_bag' => true,
                'balance_minutes' => 225,
                'purchased_minutes' => 600,
                'used_minutes' => 375,
                'low_threshold_minutes' => 120,
                'items' => [
                    ['id' => 'bag-1', 'purchased_on' => '2026-10-28', 'minutes' => 600,
                        'expires_on' => '2027-10-28', 'remaining_minutes' => 225, 'reference' => 'F-1'],
                ],
            ],
            'interventions' => ['month' => '2026-11', 'allowed' => 1, 'used' => 0,
                'max_minutes_each' => 30, 'items' => []],
            'entries' => [
                ['id' => 'e-1', 'date' => '2026-11-04', 'description' => 'Added 12 users', 'minutes' => 30,
                    'type' => 'included', 'included_minutes' => 30, 'bag_minutes' => 0,
                    'out_of_bag_minutes' => 0, 'reference' => null],
            ],
            'monthly_summary' => [
                ['month' => '2026-11', 'interventions_allowed' => 1, 'interventions_used' => 0,
                    'bag_minutes' => 0, 'out_of_bag_minutes' => 0, 'maintenance_minutes' => 60],
            ],
            'links' => ['central_admin' => 'https://example.com/clients/demo'],
        ];
    }

    public function test_minutes_turn_into_a_readable_duration(): void {
        $this->assertEquals("3\u{00A0}h\u{00A0}45\u{00A0}min", minutes::format(225));
        $this->assertEquals("2\u{00A0}h", minutes::format(120));
        $this->assertEquals("45\u{00A0}min", minutes::format(45));
        $this->assertEquals("0\u{00A0}min", minutes::format(0));
        $this->assertEquals("0\u{00A0}min", minutes::format(-10));
    }

    public function test_the_snapshot_reads_the_central_data(): void {
        $snap = new snapshot($this->example());
        $this->assertTrue($snap->has_bag());
        $this->assertEquals('Oksigenia support', $snap->provider());
        $this->assertEquals('aula', $snap->plan());
        $bag = $snap->bag();
        $this->assertEquals(225, $bag['remaining']);
        $this->assertEquals(600, $bag['purchased']);
        $this->assertCount(1, $bag['items']);
        $this->assertCount(1, $snap->entries());
        $this->assertEquals('included', $snap->entries()[0]['type']);
        $this->assertCount(1, $snap->monthly_summary());
        $this->assertEquals('https://example.com/clients/demo', $snap->central_admin_url());
    }

    public function test_the_balance_never_goes_negative(): void {
        $data = $this->example();
        $data['bag']['balance_minutes'] = -30;
        $snap = new snapshot($data);
        $this->assertEquals(0, $snap->bag()['remaining']);
    }

    public function test_without_a_bag_the_month_and_what_is_included_stay(): void {
        global $OUTPUT;
        $data = $this->example();
        $data['bag'] = ['has_bag' => false];
        $snap = new snapshot($data);
        $this->assertFalse($snap->has_bag());
        $meta = (object) ['status' => 'ok', 'fetchedat' => time()];
        $contexts = [presenter::card($snap, $meta), presenter::page($snap, $meta, false)];
        foreach ($contexts as $context) {
            $this->assertArrayNotHasKey('bag', $context);
            $this->assertTrue($context['bagsection']);
            $html = $OUTPUT->render_from_template('block_oksigeniaaravo/bag', $context);
            $this->assertStringContainsString('aravo-bag-none', $html);
            // The month's interventions, as the last row of what is included, and no column of facts.
            $this->assertFalse($context['bagfacts']);
            $this->assertStringContainsString($context['intervention']['shortlabel'], $html);
            $this->assertStringContainsString($context['intervention']['text'], $html);
            $this->assertStringNotContainsString('aravo-bag-facts', $html);
            $this->assertStringNotContainsString('aravo-ring', $html);
            $this->assertStringNotContainsString(get_string('includednotbag', 'block_oksigeniaaravo'), $html);
        }
        $this->assertTrue(presenter::card($snap, (object) ['status' => 'ok', 'fetchedat' => time()])['hasrecent']);
        // Nothing of the month either: no section at all.
        $data['interventions'] = ['month' => '2026-11', 'allowed' => 0, 'used' => 0, 'items' => []];
        $data['entries'] = [];
        $context = presenter::card(new snapshot($data), (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayNotHasKey('gifts', $context);
        $this->assertFalse($context['bagsection']);
        $this->assertSame('', trim($OUTPUT->render_from_template('block_oksigeniaaravo/bag', $context)));
    }

    /**
     * The card and the register end with the product's signature, linked to the maker's site.
     */
    public function test_the_signature(): void {
        global $OUTPUT;
        $snap = new snapshot($this->example());
        $meta = (object) ['status' => 'ok', 'fetchedat' => time()];
        $credit = '<a class="btn aravo-more aravo-credit" href="https://oksigenia.com">'
            . get_string('credit', 'block_oksigeniaaravo') . '</a>';
        $card = $OUTPUT->render_from_template('block_oksigeniaaravo/content', presenter::card($snap, $meta));
        $this->assertStringContainsString($credit, $card);
        $register = $OUTPUT->render_from_template('block_oksigeniaaravo/register', presenter::page($snap, $meta, false));
        $this->assertStringContainsString($credit, $register);
    }

    public function test_the_card_shows_the_bag_and_the_intervention(): void {
        $snap = new snapshot($this->example());
        $context = presenter::card($snap, (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayHasKey('bag', $context);
        $this->assertEquals("3\u{00A0}h\u{00A0}45\u{00A0}min", $context['bag']['remaining']);
        $this->assertEquals("3\u{00A0}h", $context['bag']['remainingmain']);
        $this->assertEquals("45\u{00A0}min", $context['bag']['remainingrest']);
        $this->assertEquals('ok', $context['bag']['state']);
        $this->assertEquals(38, $context['bag']['percent']);
        $this->assertFalse($context['bag']['low']);
        $this->assertArrayHasKey('intervention', $context);
        $this->assertNotEmpty($context['intervention']['text']);
        $this->assertNotEmpty($context['intervention']['pips']);
        $this->assertFalse($context['failed']);
        // The one included entry (30 min) shows as the "at no cost" card.
        $this->assertArrayHasKey('gifts', $context);
        $this->assertEquals("30\u{00A0}min", $context['gifts']['included']['total']);
    }

    public function test_the_gifts_card_separates_included_from_courtesy(): void {
        $data = $this->example();
        // A maintenance entry (free, counts as included work) and a discretionary courtesy entry (free, shown apart).
        $data['entries'][] = ['id' => 'e-2', 'date' => '2026-11-02', 'description' => 'Weekly update', 'minutes' => 30,
            'type' => 'maintenance', 'included_minutes' => 0, 'bag_minutes' => 0, 'out_of_bag_minutes' => 0,
            'reference' => null];
        $data['entries'][] = ['id' => 'e-3', 'date' => '2026-11-03', 'description' => 'A gift hour for the team',
            'minutes' => 60, 'type' => 'courtesy', 'included_minutes' => 0, 'bag_minutes' => 0,
            'out_of_bag_minutes' => 0, 'reference' => null];
        $context = presenter::card(new snapshot($data), (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayHasKey('gifts', $context);
        // Included = 30 min intervention + 30 min maintenance; the courtesy is not counted here.
        $this->assertEquals("1\u{00A0}h", $context['gifts']['included']['total']);
        $this->assertTrue($context['gifts']['included']['hasparts']);
        $this->assertCount(2, $context['gifts']['included']['parts']);
        // Courtesy shown apart, with its latest description, and both cards present.
        $this->assertArrayHasKey('courtesy', $context['gifts']);
        $this->assertEquals("1\u{00A0}h", $context['gifts']['courtesy']['total']);
        $this->assertEquals('A gift hour for the team', $context['gifts']['courtesy']['latest']);
        $this->assertTrue($context['gifts']['two']);
    }

    public function test_the_register_page_goes_by_month_with_the_day_the_central_wrote(): void {
        $this->resetAfterTest();
        // The server in Madrid and the viewer in Bogotá: midnight in Madrid is still the day before in Bogotá.
        $this->setTimezone('Europe/Madrid', 'Europe/Madrid');
        $this->setUser($this->getDataGenerator()->create_user(['timezone' => 'America/Bogota']));
        $data = $this->example();
        $data['entries'] = [
            ['id' => 'e-1', 'date' => '2026-11-01', 'description' => 'Added 12 users', 'minutes' => 45,
                'type' => 'included', 'included_minutes' => 30, 'bag_minutes' => 15, 'out_of_bag_minutes' => 0],
            ['id' => 'e-2', 'date' => '2026-10-31', 'description' => 'Weekly update', 'minutes' => 30,
                'type' => 'maintenance', 'included_minutes' => 0, 'bag_minutes' => 0, 'out_of_bag_minutes' => 0],
            ['id' => 'e-3', 'date' => '2026-10-30', 'description' => 'Payroll link', 'minutes' => 90,
                'type' => 'out_of_bag', 'included_minutes' => 0, 'bag_minutes' => 0, 'out_of_bag_minutes' => 90],
        ];
        $data['monthly_summary'] = [
            ['month' => '2026-11', 'interventions_allowed' => 1, 'interventions_used' => 1, 'bag_minutes' => 15,
                'out_of_bag_minutes' => 0, 'maintenance_minutes' => 0, 'courtesy_minutes' => 0],
            ['month' => '2026-10', 'interventions_allowed' => 1, 'interventions_used' => 0, 'bag_minutes' => 0,
                'out_of_bag_minutes' => 90, 'maintenance_minutes' => 30, 'courtesy_minutes' => 60],
        ];
        $context = presenter::page(new snapshot($data), (object) ['status' => 'ok', 'fetchedat' => time()], false);

        // Each month's bar counts every work of it, the included intervention too: the same total as the work log.
        [$nov, $oct] = $context['months'];
        $this->assertEquals("45\u{00A0}min", $nov['total']);
        $this->assertEquals("3\u{00A0}h", $oct['total']);
        $kinds = array_column($nov['parts'], 'share', 'kind');
        // From what costs nothing to what is charged; no courtesy named in a month without one.
        $this->assertEquals(['maintenance', 'included', 'bag', 'outofbag'], array_keys($kinds));
        // One scale for all the months: the longest (October, 180 min) fills its line.
        $this->assertEquals(round(30 / 180 * 100, 2), $kinds['included']);
        $this->assertEquals(100.0, array_sum(array_column($oct['parts'], 'share')));
        // The courtesy is named only in the month that had one.
        $this->assertContains('courtesy', array_column($oct['parts'], 'kind'));
        $this->assertNotContains('courtesy', array_column($nov['parts'], 'kind'));
        $this->assertEquals([['used' => true]], $nov['pips']);

        // The work log by month, each work on the day the central wrote, wherever the viewer is.
        $this->assertCount(2, $context['groups']);
        [$novlog, $octlog] = $context['groups'];
        $this->assertCount(1, $novlog['entries']);
        $this->assertEquals('1', $novlog['entries'][0]['day']);
        $this->assertEquals('Sun', $novlog['entries'][0]['weekday']);
        $this->assertCount(2, $octlog['entries']);
        $this->assertEquals('31', $octlog['entries'][0]['day']);
        $this->assertStringContainsString("2\u{00A0}h", $octlog['total']);
        $this->assertEquals($nov['month'], $novlog['month']);
    }

    public function test_the_card_has_a_compact_summary_line(): void {
        $snap = new snapshot($this->example());
        $context = presenter::card($snap, (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayHasKey('summaryline', $context);
        // It leads with the bag balance and names this month's interventions.
        $this->assertStringContainsString("3\u{00A0}h\u{00A0}45\u{00A0}min", $context['summaryline']);
        $this->assertStringContainsString(', ', $context['summaryline']);
        // What it counts and the month it counts, the month the card unfolds to; in lower case after the separator.
        $this->assertMatchesRegularExpression('/, interventions for [A-Z][a-z]+: \d+ of \d+$/', $context['summaryline']);
    }

    public function test_the_summary_line_falls_back_without_a_bag_or_interventions(): void {
        $data = $this->example();
        $data['bag'] = ['has_bag' => false];
        $data['interventions'] = ['month' => '2026-11', 'allowed' => 0, 'used' => 0, 'items' => []];
        $snap = new snapshot($data);
        $context = presenter::card($snap, (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertNotEmpty($context['summaryline']);
    }

    public function test_the_card_shows_plan_usage_only_when_measured(): void {
        $snap = new snapshot($this->example());
        // No usage measured yet: no section.
        $plain = presenter::card($snap, (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayNotHasKey('usage', $plain);
        // Measured: two bars (users and disk), users at 120 of 200 = 60%.
        $meta = (object) ['status' => 'ok', 'fetchedat' => time(), 'usageat' => time(),
            'activeusers' => 120, 'diskmb' => 3277];
        $context = presenter::card($snap, $meta);
        $this->assertArrayHasKey('usage', $context);
        $this->assertCount(2, $context['usage']['rows']);
        $this->assertEquals(60, $context['usage']['rows'][0]['percent']);
    }

    public function test_a_central_notice_is_shown_when_present(): void {
        // No notice: nothing in the context.
        $plain = presenter::card(new snapshot($this->example()), (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayNotHasKey('notice', $plain);
        // With a notice: the label and text come through for the template.
        $data = $this->example();
        $data['notice'] = ['label' => 'Sample', 'text' => 'Sample data.'];
        $context = presenter::card(new snapshot($data), (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayHasKey('notice', $context);
        $this->assertEquals('Sample', $context['notice']['label']);
        $this->assertEquals('Sample data.', $context['notice']['text']);
        // An empty text is treated as no notice.
        $data['notice'] = ['label' => 'Sample', 'text' => '   '];
        $empty = presenter::card(new snapshot($data), (object) ['status' => 'ok', 'fetchedat' => time()]);
        $this->assertArrayNotHasKey('notice', $empty);
    }

    public function test_the_download_name_keeps_the_leading_zero_of_the_day(): void {
        // Midday UTC on 2 November 2026 is the 2nd in any timezone from UTC-11 to UTC+11.
        $this->assertEquals('aravo-20261102', presenter::export_filename(gmmktime(12, 0, 0, 11, 2, 2026)));
        $this->assertEquals('aravo-20261125', presenter::export_filename(gmmktime(12, 0, 0, 11, 25, 2026)));
    }

    public function test_a_failed_read_is_flagged_when_there_is_a_previous_copy(): void {
        $snap = new snapshot($this->example());
        $context = presenter::card($snap, (object) ['status' => 'http500', 'fetchedat' => time()]);
        $this->assertTrue($context['failed']);
    }
}
