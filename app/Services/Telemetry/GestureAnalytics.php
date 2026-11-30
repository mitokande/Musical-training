<?php

namespace App\Services\Telemetry;

use Illuminate\Support\Facades\DB;

/**
 * Gestures: where on a screen fingers land, how far down it they get, and
 * whether they arrived by dragging the tab pager.
 *
 * Three things the app sends from the build that added them on, and older
 * builds do not — so every answer here says how much it was measured on, and
 * a screen with nothing measured says so rather than showing zero.
 *
 * - A `tap` carries `x` and `y`, the finger's place in the window in
 *   thousandths of its width and height. A share, not points: a tap on a small
 *   phone and the same tap on a large one fall in the same cell.
 * - A `scroll` is one visit to a screen whose content is longer than the
 *   window: `depth` is the share of that content that was ever on screen,
 *   `pages` how many screenfuls it is, `moved` whether the learner scrolled.
 *   Content that fits sends nothing.
 * - A `screen` carries `via: swipe` when the pager followed a finger there.
 *
 * Like the journeys, everything streams and is folded in PHP: the arithmetic
 * is on values inside `props`, which SQLite and MySQL would each do their own
 * way.
 */
class GestureAnalytics
{
    /** The heatmap's grid: near-square cells on a phone about 9 wide by 19.5 tall. */
    public const COLUMNS = 12;

    public const ROWS = 26;

    /** Taps read for one heatmap, newest first. Past this the picture has stopped changing. */
    private const MAX_TAPS = 50_000;

    /** Controls named on the heatmap. */
    private const MAX_CONTROLS = 8;

    /** Depth samples kept per screen for its median. */
    private const DEPTH_SAMPLES = 5_000;

    /** How much of a screen's content: a quarter, half, three quarters, and the end. */
    public const REACH = [25, 50, 75, 95];

    public const REACH_LABELS = [25 => 'A quarter', 50 => 'Half', 75 => 'Three quarters', 95 => 'The end'];

    private function json(string $key): string
    {
        return DB::connection()->getQueryGrammar()->wrap('props->'.$key);
    }

    private static function rate(int|float $part, int|float $whole): ?float
    {
        return $whole > 0 ? round($part / $whole * 100, 1) : null;
    }

    /** A JSON boolean as either database hands it back. */
    private static function truthy(mixed $value): bool
    {
        return in_array($value, [true, 1, '1', 'true'], true);
    }

    /**
     * Where one screen gets touched: taps per cell of the grid, and the
     * busiest controls with the middle of where each is tapped.
     *
     * A control in a scrolling list is tapped wherever it happened to be, so
     * its middle is where it usually is, not where it is drawn.
     *
     * @return array{placed: int, unplaced: int, peak: int, cells: list<array{col: int, row: int, taps: int}>, controls: list<array{control: ?string, taps: int, x: int, y: int}>}
     */
    public function heatmap(AnalyticsRange $range, string $screen): array
    {
        $rows = $range->events()
            ->where('name', 'tap')
            ->where('screen', $screen)
            ->selectRaw($this->json('x').' as x, '.$this->json('y').' as y, '.$this->json('id').' as control')
            ->orderByDesc('id')
            ->limit(self::MAX_TAPS)
            ->toBase()
            ->cursor();

        $cells = [];
        $controls = [];
        $placed = 0;
        $unplaced = 0;

        foreach ($rows as $row) {
            if (! is_numeric($row->x) || ! is_numeric($row->y)) {
                $unplaced++;

                continue;
            }

            $x = min(1000, max(0, (int) $row->x));
            $y = min(1000, max(0, (int) $row->y));
            $placed++;

            $cell = min(self::ROWS - 1, intdiv($y * self::ROWS, 1000)) * self::COLUMNS
                + min(self::COLUMNS - 1, intdiv($x * self::COLUMNS, 1000));
            $cells[$cell] = ($cells[$cell] ?? 0) + 1;

            // MySQL unquotes a JSON null into the word; SQLite hands back a real one.
            $control = $row->control === 'null' ? null : $row->control;
            $key = $control ?? '';
            $controls[$key] ??= ['control' => $control, 'taps' => 0, 'x' => 0, 'y' => 0];
            $controls[$key]['taps']++;
            $controls[$key]['x'] += $x;
            $controls[$key]['y'] += $y;
        }

        ksort($cells);
        uasort($controls, fn ($a, $b) => $b['taps'] <=> $a['taps']);

        return [
            'placed' => $placed,
            'unplaced' => $unplaced,
            'peak' => $cells === [] ? 0 : max($cells),
            'cells' => array_map(
                fn (int $cell, int $taps) => ['col' => $cell % self::COLUMNS, 'row' => intdiv($cell, self::COLUMNS), 'taps' => $taps],
                array_keys($cells),
                $cells,
            ),
            'controls' => array_map(fn (array $control) => [
                'control' => $control['control'],
                'taps' => $control['taps'],
                'x' => (int) round($control['x'] / $control['taps']),
                'y' => (int) round($control['y'] / $control['taps']),
            ], array_values(array_slice($controls, 0, self::MAX_CONTROLS))),
        ];
    }

    /**
     * How far down each screen its visits got, keyed by screen.
     *
     * `visits` counts only visits where there was something to scroll to;
     * `scrolled` is the share of those where the learner scrolled at all, and
     * `reach` the share that got at least that far down the content.
     *
     * @return array<string, array{visits: int, scrolled: ?float, medianDepth: ?int, medianPages: ?float, reach: array<int, ?float>}>
     */
    public function scroll(AnalyticsRange $range, ?string $screen = null): array
    {
        $rows = $range->events()
            ->where('name', 'scroll')
            ->whereNotNull('screen')
            ->when($screen !== null, fn ($q) => $q->where('screen', $screen))
            ->select('screen')
            ->selectRaw($this->json('depth').' as depth, '.$this->json('pages').' as pages, '.$this->json('moved').' as moved')
            ->orderBy('id')
            ->toBase()
            ->cursor();

        $screens = [];
        foreach ($rows as $row) {
            if (! is_numeric($row->depth)) {
                continue;
            }
            $depth = min(100, max(0, (int) $row->depth));

            $screens[$row->screen] ??= ['visits' => 0, 'moved' => 0, 'depths' => [], 'pages' => [], 'reach' => array_fill_keys(self::REACH, 0)];
            $s = &$screens[$row->screen];
            $s['visits']++;
            if (self::truthy($row->moved)) {
                $s['moved']++;
            }
            foreach (self::REACH as $mark) {
                if ($depth >= $mark) {
                    $s['reach'][$mark]++;
                }
            }
            if (count($s['depths']) < self::DEPTH_SAMPLES) {
                $s['depths'][] = $depth;
                if (is_numeric($row->pages)) {
                    $s['pages'][] = (float) $row->pages;
                }
            }
            unset($s);
        }

        $result = [];
        foreach ($screens as $name => $s) {
            sort($s['depths']);
            sort($s['pages']);
            $result[$name] = [
                'visits' => $s['visits'],
                'scrolled' => self::rate($s['moved'], $s['visits']),
                'medianDepth' => $s['depths'][intdiv(count($s['depths']), 2)] ?? null,
                'medianPages' => $s['pages'] !== [] ? round($s['pages'][intdiv(count($s['pages']), 2)], 1) : null,
                'reach' => array_map(fn (int $n) => self::rate($n, $s['visits']), $s['reach']),
            ];
        }

        return $result;
    }

    /**
     * Arrivals at one screen from another, and how many of them were a swipe
     * of the tab pager rather than a tap.
     *
     * @return array{arrivals: int, swipes: int, share: ?float}
     */
    public function swipes(AnalyticsRange $range, string $screen): array
    {
        $arrivals = $range->events()
            ->where('name', 'screen')
            ->where('screen', $screen)
            ->whereNotNull('props->prev');

        $total = (clone $arrivals)->count();
        $swipes = (clone $arrivals)->where('props->via', 'swipe')->count();

        return ['arrivals' => $total, 'swipes' => $swipes, 'share' => self::rate($swipes, $total)];
    }
}
