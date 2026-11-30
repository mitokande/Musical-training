@extends('admin.layouts.admin')

@section('page-title', 'Mobile App — Screen')

@php
    use App\Services\Telemetry\GestureAnalytics;
    use App\Services\Telemetry\JourneyAnalytics;
@endphp

@section('content')
<div class="space-y-6">
    @include('admin.app-analytics._header')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-semibold text-gray-900 font-mono">{{ $name }}</h2>
        <div class="flex gap-3 text-sm">
            <a href="{{ route('admin.app-analytics.flows', $range->query() + ['step' => $name]) }}" class="text-purple-600 hover:underline">Flow after →</a>
            <a href="{{ route('admin.app-analytics.flows', $range->query() + ['step' => $name, 'direction' => 'before']) }}" class="text-purple-600 hover:underline">Flow before →</a>
        </div>
    </div>

    @if (! $screen)
        <div class="card p-8 text-center text-sm text-gray-500">Nobody saw this screen in the range.</div>
    @else
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            @include('admin.components.stat-card', ['title' => 'Views', 'value' => number_format($screen['views']), 'icon' => 'eye', 'color' => 'purple'])
            @include('admin.components.stat-card', ['title' => 'Installs', 'value' => $screen['viewers'] === null ? '—' : number_format($screen['viewers']), 'icon' => 'smartphone', 'color' => 'blue'])
            @include('admin.components.stat-card', ['title' => 'Median time', 'value' => $screen['medianSeconds'] === null ? '—' : $screen['medianSeconds'].'s', 'icon' => 'timer', 'color' => 'indigo'])
            @include('admin.components.stat-card', ['title' => 'Session ended here', 'value' => $screen['exitRate'] === null ? '—' : $screen['exitRate'].'%', 'icon' => 'log-out', 'color' => 'orange'])
            @include('admin.components.stat-card', ['title' => 'Taps', 'value' => number_format($screen['taps']), 'icon' => 'mouse-pointer-click', 'color' => 'teal'])
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @foreach ([['Came from', $incoming, $entries], ['Went to', $outgoing, null]] as [$title, $rows, $starts])
                <div class="card p-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">{{ $title }}</h3>
                    @php $total = array_sum($rows) + ($starts ?? 0); @endphp
                    <div class="space-y-2">
                        @if ($starts)
                            <div>
                                <div class="flex justify-between text-xs"><span class="font-mono text-gray-400">(session start)</span><span class="text-gray-500">{{ number_format($starts) }} · {{ round($starts / max(1, $total) * 100) }}%</span></div>
                                <div class="h-1.5 bg-gray-100 rounded mt-0.5"><div class="h-1.5 rounded bg-gray-300" style="width: {{ round($starts / max(1, $total) * 100) }}%"></div></div>
                            </div>
                        @endif
                        @forelse ($rows as $node => $count)
                            <div>
                                <div class="flex justify-between gap-2 text-xs">
                                    @if ($node === JourneyAnalytics::EXIT)
                                        <span class="font-mono text-gray-400">(left the app)</span>
                                    @else
                                        <a href="{{ route('admin.app-analytics.screen', $range->query() + ['name' => $node]) }}" class="font-mono text-gray-800 hover:text-purple-700 truncate">{{ $node }}</a>
                                    @endif
                                    <span class="text-gray-500 whitespace-nowrap">{{ number_format($count) }} · {{ round($count / max(1, $total) * 100) }}%</span>
                                </div>
                                <div class="h-1.5 bg-gray-100 rounded mt-0.5"><div class="h-1.5 rounded {{ $node === JourneyAnalytics::EXIT ? 'bg-gray-300' : 'bg-purple-500/70' }}" style="width: {{ round($count / max(1, $total) * 100) }}%"></div></div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">—</p>
                        @endforelse
                    </div>
                </div>
            @endforeach

            <div class="card p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-1">How long it stays up</h3>
                <p class="text-xs text-gray-400 mb-2">Visits by visible time.</p>
                <div id="dwellChart"></div>
            </div>
        </div>

        {{-- Where fingers land, and how far down the screen they get. Both come from
             app builds that report them; a range with none says so instead of drawing zero. --}}
        @php
            $cell = 20;
            $mapWidth = GestureAnalytics::COLUMNS * $cell;
            $mapHeight = GestureAnalytics::ROWS * $cell;
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="card p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-1">Where it gets touched</h3>
                @if (($heat['placed'] ?? 0) === 0)
                    <p class="text-sm text-gray-400 mt-3">
                        No tap in this range says where it landed.
                        @if (($heat['unplaced'] ?? 0) > 0)
                            The {{ number_format($heat['unplaced']) }} recorded here came from an app build older than the one that reports it.
                        @endif
                    </p>
                @else
                    <p class="text-xs text-gray-400 mb-3">
                        {{ number_format($heat['placed']) }} taps, placed by their share of the window so every phone lines up.
                        Darker is more; the numbers mark the middle of where each control is tapped.
                        @if ($heat['unplaced'] > 0) {{ number_format($heat['unplaced']) }} more came without a position. @endif
                    </p>
                    <svg viewBox="-2 -2 {{ $mapWidth + 4 }} {{ $mapHeight + 4 }}" class="w-full max-w-[220px] mx-auto" role="img"
                         aria-label="Heatmap of {{ number_format($heat['placed']) }} taps on {{ $name }}">
                        <rect x="0" y="0" width="{{ $mapWidth }}" height="{{ $mapHeight }}" rx="18" fill="#f9fafb" stroke="#e5e7eb" stroke-width="2"/>
                        @foreach ($heat['cells'] as $c)
                            {{-- Square root, so one very busy button does not wash out everything else. --}}
                            <rect x="{{ $c['col'] * $cell + 1 }}" y="{{ $c['row'] * $cell + 1 }}" width="{{ $cell - 2 }}" height="{{ $cell - 2 }}" rx="4"
                                  fill="#7e22ce" fill-opacity="{{ round(0.12 + 0.83 * sqrt($c['taps'] / $heat['peak']), 2) }}">
                                <title>{{ number_format($c['taps']) }} {{ $c['taps'] === 1 ? 'tap' : 'taps' }}</title>
                            </rect>
                        @endforeach
                        @foreach ($heat['controls'] as $i => $control)
                            @php
                                $cx = min($mapWidth - 10, max(10, $control['x'] * $mapWidth / 1000));
                                $cy = min($mapHeight - 10, max(10, $control['y'] * $mapHeight / 1000));
                            @endphp
                            <g>
                                <title>{{ $control['control'] ?? 'unnamed' }} · {{ number_format($control['taps']) }} taps</title>
                                <circle cx="{{ round($cx, 1) }}" cy="{{ round($cy, 1) }}" r="9" fill="#ffffff" stroke="#374151" stroke-width="1.5"/>
                                <text x="{{ round($cx, 1) }}" y="{{ round($cy + 3.5, 1) }}" text-anchor="middle" font-size="10" font-weight="600" fill="#111827">{{ $i + 1 }}</text>
                            </g>
                        @endforeach
                    </svg>
                    <div class="flex items-center justify-center gap-2 mt-2 text-[11px] text-gray-500">
                        <span>1 tap</span>
                        <span class="flex gap-0.5">
                            @foreach ([0.12, 0.33, 0.54, 0.75, 0.95] as $step)
                                <span class="w-4 h-2 rounded-sm" style="background: rgba(126, 34, 206, {{ $step }})"></span>
                            @endforeach
                        </span>
                        <span>{{ number_format($heat['peak']) }} in one spot</span>
                    </div>
                    <ol class="mt-4 space-y-1">
                        @foreach ($heat['controls'] as $i => $control)
                            <li class="flex items-baseline gap-2 text-xs">
                                <span class="flex-none w-4 h-4 rounded-full border border-gray-700 text-[10px] font-semibold text-gray-900 flex items-center justify-center">{{ $i + 1 }}</span>
                                <span class="font-mono truncate {{ $control['control'] === null ? 'text-amber-600 italic' : 'text-gray-800' }}">{{ $control['control'] ?? 'unnamed' }}</span>
                                <span class="ml-auto text-gray-500 whitespace-nowrap">{{ number_format($control['taps']) }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="card p-5 lg:col-span-2">
                <h3 class="text-sm font-semibold text-gray-700 mb-1">How far down it gets</h3>
                @if (! $scroll)
                    <p class="text-sm text-gray-400 mt-3">
                        Nothing measured in this range. Either the screen fits without scrolling, or its visits came from an app
                        build older than the one that reports it.
                    </p>
                @else
                    <p class="text-xs text-gray-400 mb-4">
                        Over the {{ number_format($scroll['visits']) }} visits where there was more than fits on screen. A visit counts
                        as reaching a point once that much of the content had been on screen, scrolled to or not.
                    </p>
                    <dl class="grid grid-cols-3 gap-4 mb-5">
                        <div>
                            <dt class="text-xs text-gray-500">Scrolled at all</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $scroll['scrolled'] === null ? '—' : $scroll['scrolled'].'%' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Median visit saw</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $scroll['medianDepth'] === null ? '—' : $scroll['medianDepth'].'%' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500">Content length</dt>
                            <dd class="text-2xl font-semibold text-gray-900">{{ $scroll['medianPages'] === null ? '—' : $scroll['medianPages'].'×' }} <span class="text-xs font-normal text-gray-500">the screen</span></dd>
                        </div>
                    </dl>
                    <div class="space-y-2">
                        @foreach ($scroll['reach'] as $mark => $share)
                            <div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-800">{{ GestureAnalytics::REACH_LABELS[$mark] }}</span>
                                    <span class="text-gray-500">{{ $share === null ? '—' : $share.'% of visits' }}</span>
                                </div>
                                <div class="h-1.5 bg-gray-100 rounded mt-0.5"><div class="h-1.5 rounded bg-purple-500/70" style="width: {{ min(100, $share ?? 0) }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (($swipes['swipes'] ?? 0) > 0)
                    <p class="text-xs text-gray-500 mt-5 pt-4 border-t border-gray-100">
                        <span class="font-semibold text-gray-800">{{ $swipes['share'] }}%</span> of the {{ number_format($swipes['arrivals']) }}
                        arrivals from another screen were a swipe between tabs rather than a tap.
                    </p>
                @endif
            </div>
        </div>

        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-1">Taps on this screen</h3>
            <p class="text-xs text-gray-400 mb-4"><em>Reach</em> is the share of this screen's visitors who tapped the control at least once.</p>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-500 border-b">
                        <th class="py-2 pr-4 font-medium">Control</th>
                        <th class="py-2 pr-4 font-medium text-right">Taps</th>
                        <th class="py-2 pr-4 font-medium text-right">Installs</th>
                        <th class="py-2 pr-4 font-medium text-right">Reach</th>
                        <th class="py-2 font-medium w-1/3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($taps as $tap)
                        <tr class="border-b border-gray-50">
                            <td class="py-2 pr-4 font-mono text-xs {{ $tap['control'] === null ? 'text-amber-600 italic' : 'text-gray-900' }}">{{ $tap['control'] ?? 'unnamed' }}</td>
                            <td class="py-2 pr-4 text-right">{{ number_format($tap['taps']) }}</td>
                            <td class="py-2 pr-4 text-right">{{ number_format($tap['tappers']) }}</td>
                            <td class="py-2 pr-4 text-right font-semibold">@include('admin.app-analytics._rate', ['value' => $tap['reach']])</td>
                            <td class="py-2"><div class="h-2 bg-gray-100 rounded"><div class="h-2 rounded bg-teal-500/80" style="width: {{ min(100, $tap['reach'] ?? 0) }}%"></div></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-gray-400">Nothing tapped here in this range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@if ($screen)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new ApexCharts(document.querySelector('#dwellChart'), {
        // Horizontal: seven text labels do not fit under a third of the page.
        chart: { type: 'bar', height: 250, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans' },
        series: [{ name: 'Visits', data: @json($screen['buckets']) }],
        xaxis: { categories: @json(JourneyAnalytics::DWELL_LABELS), min: 0, labels: { style: { fontSize: '11px', colors: '#9ca3af' } } },
        yaxis: { labels: { style: { fontSize: '11px', colors: '#6b7280' } } },
        colors: ['#9333ea'],
        plotOptions: { bar: { horizontal: true, borderRadius: 4, borderRadiusApplication: 'end', barHeight: '70%' } },
        grid: { borderColor: '#f3f4f6', strokeDashArray: 4 },
        dataLabels: { enabled: false },
        tooltip: { y: { formatter: (v) => v.toLocaleString() + ' visits' } },
    }).render();
});
</script>
@endpush
@endif
