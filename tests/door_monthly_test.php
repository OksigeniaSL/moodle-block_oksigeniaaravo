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

use block_oksigeniaaravo\local\door;
use block_oksigeniaaravo\local\doorview;

/**
 * Tests of the monthly visit of the access door: set once, it plans itself month by month.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_oksigeniaaravo\local\door
 * @covers     \block_oksigeniaaravo\local\doorview
 */
final class door_monthly_test extends \advanced_testcase {
    /** @var \stdClass Somebody of the client who operates the door. */
    private $manager;

    /**
     * An account of the provider, its role, a manager of the client, and the site's clock in the Canaries, where the clocks
     * change on the last Sunday of March.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setTimezone('Atlantic/Canary', 'Atlantic/Canary');
        $generator = $this->getDataGenerator();
        $generator->create_user(['username' => 'prov.daniel']);
        $this->manager = $generator->create_user();
        $role = $generator->create_role();
        assign_capability('block/oksigeniaaravo:door', CAP_ALLOW, $role, \context_system::instance());
        role_assign($role, $this->manager->id, \context_system::instance());
        set_config('dooraccounts', 'prov.daniel', 'block_oksigeniaaravo');
        set_config('doorrole', $generator->create_role(), 'block_oksigeniaaravo');
    }

    /**
     * A time of the site's clock.
     *
     * @param string $text As YYYY-MM-DD HH:MM.
     * @return int
     */
    private function clock(string $text): int {
        return door::parse_time($text);
    }

    /**
     * The rule, set as the command line sets it, without planning anything yet.
     *
     * @param string $rule The rule.
     * @param string $reason What for.
     */
    private function rule(string $rule, string $reason = ''): void {
        set_config('doormonthly', $rule, 'block_oksigeniaaravo');
        set_config('doormonthlyhours', 2, 'block_oksigeniaaravo');
        set_config('doormonthlyreason', $reason, 'block_oksigeniaaravo');
    }

    /**
     * The waiting visits of the rule.
     *
     * @return \stdClass[]
     */
    private function waiting(): array {
        return array_values(array_filter(door::planned(), static function (\stdClass $visit): bool {
            return strpos((string) $visit->ref, door::MONTH) === 0;
        }));
    }

    /**
     * A rule is the week, the day and the time, in any case and spacing; anything else is not one.
     */
    public function test_the_rule(): void {
        $first = ['week' => 'first', 'weekday' => 'tuesday', 'time' => '10:00'];
        $this->assertSame($first, door::parse_monthly(' First  Tuesday 10:00 '));
        $this->assertSame(['week' => 'last', 'weekday' => 'friday', 'time' => '09:30'], door::parse_monthly('last friday 09:30'));
        $wrongs = ['fifth tuesday 10:00', 'first tuesday 25:00', 'first tuesday 9:00', 'every tuesday 10:00',
            'first martes 10:00', '', 'off'];
        foreach ($wrongs as $wrong) {
            $this->assertNull(door::parse_monthly($wrong), $wrong);
        }
        $this->assertNull(door::monthly());
        $this->rule('second wednesday 16:00');
        $second = ['week' => 'second', 'weekday' => 'wednesday', 'time' => '16:00', 'hours' => 2, 'reason' => ''];
        $this->assertSame($second, door::monthly());
    }

    /**
     * Each month's day and time come out of the rule, in the site's clock, also after the clocks change.
     */
    public function test_when_each_month(): void {
        $first = door::parse_monthly('first tuesday 10:00');
        $this->assertSame($this->clock('2030-03-05 10:00'), door::month_time($first, 2030, 3));
        $this->assertSame($this->clock('2030-04-02 10:00'), door::month_time($first, 2030, 4));
        $this->assertSame($this->clock('2030-03-29 09:30'), door::month_time(door::parse_monthly('last friday 09:30'), 2030, 3));
    }

    /**
     * The next one is planned, one at a time: this month's while it is ahead, the next month's once it has opened.
     */
    public function test_it_plans_itself(): void {
        global $DB;
        $this->rule('first tuesday 10:00');
        $march = door::plan_month($this->clock('2030-03-01 12:00'));
        $visit = $DB->get_record(door::TABLE, ['id' => $march]);
        $this->assertEquals($this->clock('2030-03-05 10:00'), $visit->scheduledat);
        $this->assertSame('month:2030-03', $visit->ref);
        $this->assertSame('review', $visit->kind);
        $this->assertSame('Review of March', $visit->reason);
        $this->assertEquals(2, $visit->hours);
        // While it waits, nothing more.
        $this->assertNull(door::plan_month($this->clock('2030-03-02 12:00')));
        $this->assertCount(1, door::planned());
        // It opens by itself, and the next month's is planned there and then.
        door::tick($this->clock('2030-03-05 10:01'));
        $this->assertEquals($march, door::current()->id);
        $april = door::plan_month($this->clock('2030-03-05 10:01'));
        $this->assertEquals($this->clock('2030-04-02 10:00'), $DB->get_field(door::TABLE, 'scheduledat', ['id' => $april]));
        $this->assertSame('month:2030-04', $DB->get_field(door::TABLE, 'ref', ['id' => $april]));
    }

    /**
     * With this month's day gone and never planned, the next month's; a missed one lets the next come too; a moved one
     * still waits; and without the door there is nothing to plan.
     */
    public function test_late_missed_and_moved(): void {
        global $DB;
        $this->rule('first tuesday 10:00', 'Monthly maintenance');
        $april = door::plan_month($this->clock('2030-03-10 08:00'));
        $this->assertSame('month:2030-04', $DB->get_field(door::TABLE, 'ref', ['id' => $april]));
        $this->assertSame('Monthly maintenance', $DB->get_field(door::TABLE, 'reason', ['id' => $april]));

        // Moved by the client to later in the month: it still waits, and May's does not come yet.
        door::reschedule($april, $this->clock('2030-04-16 12:00'));
        $this->assertNull(door::plan_month($this->clock('2030-04-03 08:00')));
        $this->assertCount(1, $this->waiting());

        // Nobody opened it in its time (no cron that day): written down as missed, and May's can come.
        door::tick($this->clock('2030-04-16 15:00'));
        $this->assertSame('missed', $DB->get_field(door::TABLE, 'closedhow', ['id' => $april]));
        // Not without the door.
        set_config('dooraccounts', '', 'block_oksigeniaaravo');
        $this->assertNull(door::plan_month($this->clock('2030-04-20 08:00')));
        set_config('dooraccounts', 'prov.daniel', 'block_oksigeniaaravo');
        $may = door::plan_month($this->clock('2030-04-20 08:00'));
        $this->assertSame('month:2030-05', $DB->get_field(door::TABLE, 'ref', ['id' => $may]));
        $this->assertEquals($this->clock('2030-05-07 10:00'), $DB->get_field(door::TABLE, 'scheduledat', ['id' => $may]));
    }

    /**
     * A new rule takes away the visit the old one planned, never one agreed with --plan, and plans its own; off takes it
     * away and plans nothing.
     */
    public function test_set_and_take_away(): void {
        $agreed = door::schedule(time() + 3 * DAYSECS, 'Agreed by hand', 1, 0);
        $this->rule('first tuesday 10:00');
        door::plan_month($this->clock('2030-03-01 12:00'));
        $id = door::set_monthly(door::parse_monthly('last friday 09:30'), 4, 'The review');
        $this->assertNotNull($id);
        $waiting = $this->waiting();
        $this->assertCount(1, $waiting);
        $this->assertEquals($id, $waiting[0]->id);
        $this->assertGreaterThan(time(), (int) $waiting[0]->scheduledat);
        $this->assertSame('friday', strtolower(date('l', (int) $waiting[0]->scheduledat)));
        $this->assertEquals(4, $waiting[0]->hours);
        $this->assertSame('last friday 09:30', get_config('block_oksigeniaaravo', 'doormonthly'));
        $this->assertArrayHasKey($agreed, door::planned());

        $this->assertNull(door::set_monthly(null));
        $this->assertCount(0, $this->waiting());
        $this->assertNull(door::monthly());
        $this->assertArrayHasKey($agreed, door::planned());

        $this->expectException(\moodle_exception::class);
        door::set_monthly(door::parse_monthly('first monday 10:00'), 3);
    }

    /**
     * The card says, under the visit, that it comes back every month, and beside «Change the day», that changing it changes
     * only that one; a visit agreed by hand says neither.
     */
    public function test_the_card_says_it(): void {
        $this->rule('first tuesday 10:00');
        door::plan_month($this->clock('2030-03-01 12:00'));
        door::schedule($this->clock('2030-03-20 09:00'), 'Agreed by hand', 1, 0);
        $this->setUser($this->manager);
        $nexts = doorview::door(false, (int) $this->manager->id)['nexts'];
        $this->assertCount(2, $nexts);
        $this->assertStringNotContainsString('every month', $nexts[0]['text']);
        $this->assertSame('It comes back every month, on the first Tuesday at 10:00.', $nexts[0]['repeat']);
        $this->assertSame('Changing it changes only this one.', $nexts[0]['change']['hint']);
        $this->assertSame('', $nexts[1]['repeat']);
        $this->assertSame('', $nexts[1]['change']['hint']);

        $viewer = $this->getDataGenerator()->create_user();
        $this->setUser($viewer);
        $next = doorview::door(false, (int) $viewer->id)['nexts'][0];
        $this->assertSame('It comes back every month, on the first Tuesday at 10:00.', $next['repeat']);
        $this->assertFalse($next['change']);
    }
}
