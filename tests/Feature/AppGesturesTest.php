<?php

namespace Tests\Feature;

use App\Models\AppEvent;
use App\Models\AppInstall;
use App\Models\User;
use App\Services\Telemetry\AnalyticsRange;
use App\Services\Telemetry\EventPresenter;
use App\Services\Telemetry\GestureAnalytics;
use App\Services\Telemetry\UserJourneys;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Gestures: where taps land, how far screens are scrolled, and tabs reached
 * by swipe — and that builds from before the app reported any of it read as
 * "not measured", never as zero.
 */
class AppGesturesTest extends TestCase
{
    use RefreshDatabase;

    private CarbonImmutable $now;

    private GestureAnalytics $gestures;

    private string $install = 'aaaaaaaa-0000-4000-8000-000000000001';

    protected function setUp(): void
    {
        parent::setUp();

        $this->now = CarbonImmutable::parse('2026-11-30 12:00:00');
        $this->travelTo($this->now);
        $this->gestures = app(GestureAnalytics::class);

        AppInstall::create([
            'install_id' => $this->install,
            'platform' => 'ios',
            'app_version' => '1.1.0',
            'first_seen_at' => $this->now->subDays(2),
            'last_seen_at' => $this->now->subHour(),
        ]);
    }

    private function range(): AnalyticsRange
    {
        return new AnalyticsRange($this->now->subDays(6)->startOfDay(), $this->now->endOfDay());
    }

    private function event(string $name, array $props, ?string $screen, ?string $session = null, int $second = 0): void
    {
        $at = $this->now->subDay()->addSeconds($second);

        AppEvent::create([
            'uuid' => (string) Str::uuid(),
            'install_id' => $this->install,
            'session_id' => $session ?? (string) Str::uuid(),
            'screen' => $screen,
            'name' => $name,
            'props' => $props,
            'platform' => 'ios',
            'app_version' => '1.1.0',
            'occurred_at' => $at,
            'received_at' => $at,
        ]);
    }

    private function tap(string $screen, ?string $id, ?int $x = null, ?int $y = null): void
    {
        $this->event('tap', ['id' => $id, 'kind' => 'press'] + ($x === null ? [] : ['x' => $x, 'y' => $y]), $screen);
    }

    private function scroll(string $screen, int $depth, float $pages, bool $moved): void
    {
        $this->event('scroll', ['id' => null, 'depth' => $depth, 'pages' => $pages, 'moved' => $moved], $screen);
    }

    public function test_taps_fall_into_the_cells_of_the_grid(): void
    {
        // Two on the button at the bottom, one in the top-left corner, one on the far edge.
        $this->tap('paywall', 'paywall:cta', 500, 900);
        $this->tap('paywall', 'paywall:cta', 520, 910);
        $this->tap('paywall', 'paywall:close', 0, 0);
        $this->tap('paywall', null, 1000, 1000);
        // Another screen's taps are not this screen's.
        $this->tap('home', 'home:start', 500, 900);

        $heat = $this->gestures->heatmap($this->range(), 'paywall');

        $this->assertSame(4, $heat['placed']);
        $this->assertSame(0, $heat['unplaced']);
        $this->assertSame(2, $heat['peak']);
        $this->assertSame([
            ['col' => 0, 'row' => 0, 'taps' => 1],
            ['col' => 6, 'row' => 23, 'taps' => 2],
            ['col' => GestureAnalytics::COLUMNS - 1, 'row' => GestureAnalytics::ROWS - 1, 'taps' => 1],
        ], $heat['cells']);
    }

    public function test_each_control_is_marked_at_the_middle_of_its_taps(): void
    {
        $this->tap('paywall', 'paywall:cta', 400, 900);
        $this->tap('paywall', 'paywall:cta', 600, 920);
        $this->tap('paywall', null, 100, 100);

        $controls = $this->gestures->heatmap($this->range(), 'paywall')['controls'];

        $this->assertSame([
            ['control' => 'paywall:cta', 'taps' => 2, 'x' => 500, 'y' => 910],
            ['control' => null, 'taps' => 1, 'x' => 100, 'y' => 100],
        ], $controls);
    }

    public function test_taps_from_an_older_build_are_counted_apart_rather_than_placed(): void
    {
        $this->tap('paywall', 'paywall:cta');
        $this->tap('paywall', 'paywall:cta');
        // Recorded by hand for a system dialog: a tap with nowhere to be.
        $this->event('tap', ['id' => 'confirm', 'kind' => 'press', 'x' => null, 'y' => null], 'paywall');

        $heat = $this->gestures->heatmap($this->range(), 'paywall');

        $this->assertSame(0, $heat['placed']);
        $this->assertSame(3, $heat['unplaced']);
        $this->assertSame([], $heat['cells']);
        $this->assertSame(0, $heat['peak']);
    }

    public function test_scroll_depth_is_summed_up_per_screen(): void
    {
        $this->scroll('paywall', 40, 2.5, false);
        $this->scroll('paywall', 40, 2.5, false);
        $this->scroll('paywall', 80, 2.4, true);
        $this->scroll('paywall', 100, 2.5, true);
        $this->scroll('home', 100, 1.5, true);

        $scroll = $this->gestures->scroll($this->range());

        $this->assertSame(['paywall', 'home'], array_keys($scroll));
        $this->assertSame([
            'visits' => 4,
            'scrolled' => 50.0,
            'medianDepth' => 80,
            'medianPages' => 2.5,
            'reach' => [25 => 100.0, 50 => 50.0, 75 => 50.0, 95 => 25.0],
        ], $scroll['paywall']);

        $this->assertSame(['home'], array_keys($this->gestures->scroll($this->range(), 'home')));
        $this->assertSame([], $this->gestures->scroll($this->range(), 'settings'));
    }

    public function test_arrivals_by_swipe_are_a_share_of_arrivals_from_another_screen(): void
    {
        $screen = fn (?string $prev, ?string $via) => ['name' => '(tabs)/path', 'path' => '/path', 'params' => [], 'prev' => $prev, 'prevMs' => $prev ? 4000 : null, 'via' => $via];
        $this->event('screen', $screen('(tabs)', 'swipe'), '(tabs)/path');
        $this->event('screen', $screen('(tabs)', null), '(tabs)/path');
        $this->event('screen', $screen('(tabs)', null), '(tabs)/path');
        // A session that opened here arrived from nowhere.
        $this->event('screen', $screen(null, null), '(tabs)/path');
        // From before the app said how: no `via` at all.
        $this->event('screen', ['name' => '(tabs)/path', 'path' => '/path', 'params' => [], 'prev' => '(tabs)', 'prevMs' => 900], '(tabs)/path');

        $this->assertSame(['arrivals' => 4, 'swipes' => 1, 'share' => 25.0], $this->gestures->swipes($this->range(), '(tabs)/path'));
        $this->assertSame(['arrivals' => 0, 'swipes' => 0, 'share' => null], $this->gestures->swipes($this->range(), 'paywall'));
    }

    public function test_a_journey_reads_gestures_in_words(): void
    {
        $this->assertSame('Scrolled to 75%', EventPresenter::describe('scroll', ['id' => null, 'depth' => 75, 'pages' => 2.4, 'moved' => true])['title']);

        $still = EventPresenter::describe('scroll', ['id' => null, 'depth' => 40, 'pages' => 2.5, 'moved' => false]);
        $this->assertSame('Did not scroll', $still['title']);
        $this->assertSame('saw 40% · 2.5 screens long', $still['detail']);

        // Where the finger was is not part of a tap's line of text.
        $this->assertNull(EventPresenter::describe('tap', ['id' => 'paywall:cta', 'kind' => 'press', 'x' => 500, 'y' => 900])['detail']);
        $this->assertSame('offerId=annual', EventPresenter::describe('tap', ['id' => 'paywall:cta', 'kind' => 'press', 'x' => 500, 'y' => 900, 'offerId' => 'annual'])['detail']);

        $session = (string) Str::uuid();
        $this->event('screen', ['name' => '(tabs)', 'path' => '/', 'params' => [], 'prev' => null, 'prevMs' => null, 'via' => null], '(tabs)', $session, 0);
        $this->event('scroll', ['id' => null, 'depth' => 60, 'pages' => 3, 'moved' => true], '(tabs)', $session, 5);
        $this->event('screen', ['name' => '(tabs)/path', 'path' => '/path', 'params' => [], 'prev' => '(tabs)', 'prevMs' => 6000, 'via' => 'swipe'], '(tabs)/path', $session, 6);

        $visits = UserJourneys::timeline(AppEvent::where('session_id', $session)->orderBy('occurred_at')->get())['visits'];

        $this->assertSame([false, true], array_column($visits, 'swiped'));
        $this->assertSame(['Scrolled to 60%'], array_column($visits[0]['items'], 'title'));
    }

    public function test_the_screen_page_draws_what_was_measured_and_says_what_was_not(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $session = (string) Str::uuid();
        $this->event('screen', ['name' => 'paywall', 'path' => '/paywall', 'params' => [], 'prev' => null, 'prevMs' => null], 'paywall', $session, 0);
        $this->event('screen', ['name' => 'settings', 'path' => '/settings', 'params' => [], 'prev' => 'paywall', 'prevMs' => 9000], 'settings', $session, 9);
        $this->tap('settings', 'settings:plan');

        // Before any gesture is reported: the page renders and says so.
        $this->actingAs($admin)->get(route('admin.app-analytics.screen', ['name' => 'paywall']))
            ->assertOk()
            ->assertSee('No tap in this range says where it landed.')
            ->assertSee('Nothing measured in this range.');
        $this->actingAs($admin)->get(route('admin.app-analytics.screen', ['name' => 'settings']))
            ->assertOk()
            ->assertSee('The 1 recorded here came from an app build older');

        $this->tap('paywall', 'paywall:cta', 500, 900);
        $this->tap('paywall', 'paywall:cta', 500, 900);
        $this->scroll('paywall', 40, 2.5, false);
        cache()->flush();

        $this->actingAs($admin)->get(route('admin.app-analytics.screen', ['name' => 'paywall']))
            ->assertOk()
            ->assertSee('Heatmap of 2 taps on paywall')
            ->assertSee('2 in one spot')
            ->assertSee('How far down it gets')
            ->assertSee('0% of visits');
        $this->actingAs($admin)->get(route('admin.app-analytics.screens'))
            ->assertOk()
            ->assertSee('40%');
    }
}
