{{--
    The public Live Lessons guide. Served by LiveLessonGuideController, which is
    also what puts the real start form at the top of it for a premium host — the
    CRM card and the sidebar point here rather than straight at a new room, so a
    teacher passes the camera/phone setup on the way in.

    Route names go through User::crmRouteName(): crm_route() picks its namespace
    from the *current* route name, and here that is page.live-lessons-guide, so a
    school account would otherwise be handed teacher.* URLs.
--}}
@extends('layouts.standalone')

@section('title', __('pages.live_lessons_guide.meta_title'))
@section('description', __('pages.live_lessons_guide.meta_description'))

@section('content')
@php
    $g = 'pages.live_lessons_guide';
    // Hour figures are config, never copy: config('plans.live_lessons').
    $v = ['hours' => $monthlyHours, 'lesson_hours' => $lessonHours, 'max' => $maxOpenLessons];
    $t = ['hours' => $topUpHours, 'price' => $topUpPrice];

    $sections = [
        ['id' => 'what', 'icon' => 'video', 'label' => __($g.'.toc_what')],
        ['id' => 'plan', 'icon' => 'crown', 'label' => __($g.'.toc_plan')],
        ['id' => 'steps', 'icon' => 'play-circle', 'label' => __($g.'.toc_steps')],
        ['id' => 'setup', 'icon' => 'camera', 'label' => __($g.'.toc_setup')],
        ['id' => 'tools', 'icon' => 'pen-tool', 'label' => __($g.'.toc_tools')],
        ['id' => 'students', 'icon' => 'users', 'label' => __($g.'.toc_students')],
        ['id' => 'trouble', 'icon' => 'life-buoy', 'label' => __($g.'.toc_trouble')],
        ['id' => 'faq', 'icon' => 'help-circle', 'label' => __($g.'.toc_faq')],
    ];

    $faqs = [
        ['q' => __($g.'.q1'), 'a' => __($g.'.a1')],
        ['q' => __($g.'.q2'), 'a' => __($g.'.a2', $v)],
        ['q' => __($g.'.q3'), 'a' => __($g.'.a3', $t)],
        ['q' => __($g.'.q4'), 'a' => __($g.'.a4')],
        ['q' => __($g.'.q5'), 'a' => __($g.'.a5')],
        ['q' => __($g.'.q6'), 'a' => __($g.'.a6')],
        ['q' => __($g.'.q7'), 'a' => __($g.'.a7')],
        ['q' => __($g.'.q8'), 'a' => __($g.'.a8', $v)],
        ['q' => __($g.'.q9'), 'a' => __($g.'.a9')],
        ['q' => __($g.'.q10'), 'a' => __($g.'.a10')],
        ['q' => __($g.'.q11'), 'a' => __($g.'.a11')],
        ['q' => __($g.'.q12'), 'a' => __($g.'.a12')],
    ];
@endphp

{{-- ============ HERO ============ --}}
<section class="bg-gradient-to-br from-purple-700 via-purple-600 to-purple-800 text-white py-20 px-4 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 30%, #fff 0, transparent 40%), radial-gradient(circle at 80% 70%, #f97316 0, transparent 40%);"></div>
    <div class="max-w-3xl mx-auto text-center reveal relative">
        <div class="hero-badge inline-flex items-center gap-2 bg-white/10 text-white text-sm font-medium px-4 py-2 rounded-full mb-6">
            <i data-lucide="crown" class="w-4 h-4"></i>
            {{ __($g.'.hero_badge') }}
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-5">{{ __($g.'.hero_title') }}</h1>
        <p class="text-purple-200 text-lg sm:text-xl max-w-2xl mx-auto leading-relaxed">{{ __($g.'.hero_subtitle') }}</p>
        <div class="flex flex-wrap justify-center gap-4 mt-8 text-sm text-purple-200">
            <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4"></i> {{ __($g.'.hero_stat_1', $v) }}</span>
            <span class="flex items-center gap-1.5"><i data-lucide="globe" class="w-4 h-4"></i> {{ __($g.'.hero_stat_2') }}</span>
            <span class="flex items-center gap-1.5"><i data-lucide="smartphone" class="w-4 h-4"></i> {{ __($g.'.hero_stat_3') }}</span>
        </div>
    </div>
</section>

{{-- ============ HOST PANEL ============
     The one part of the page that changes with who is reading it: the real
     start form for a premium host, the matching call to action otherwise. --}}
<section id="start" class="bg-white border-b border-gray-100 py-10 px-4 scroll-mt-24">
    <div class="max-w-3xl mx-auto">
        @if($canHost)
            <div class="light-card rounded-2xl p-6 sm:p-7">
                <div class="flex items-start gap-3 mb-4">
                    <span class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                        <i data-lucide="video" class="w-5 h-5 text-purple-600"></i>
                    </span>
                    <div>
                        <h2 class="font-bold text-gray-900">{{ __($g.'.host_ready_title') }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ __($g.'.host_ready_body') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route(auth()->user()->crmRouteName('live-lessons.store')) }}" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input id="guide-lesson-title" name="title" type="text" maxlength="80" value="{{ old('title') }}"
                           aria-label="{{ __($g.'.host_title_label') }}"
                           placeholder="{{ __($g.'.host_title_placeholder') }}"
                           class="flex-1 px-4 py-3 text-sm border border-gray-200 rounded-xl focus:ring-purple-500">
                    <button class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-bold text-white rounded-xl shadow-lg hover:opacity-90 transition-all shrink-0" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">
                        <i data-lucide="video" class="w-4 h-4"></i> {{ __($g.'.host_start') }}
                    </button>
                </form>
                @error('title')<p class="text-xs text-red-600 mt-2">{{ $message }}</p>@enderror

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-4 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5"></i> {{ __($g.'.host_hours_note', $v) }}</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="layers" class="w-3.5 h-3.5"></i> {{ __($g.'.host_open_note', ['open' => $openLessonCount, 'max' => $maxOpenLessons]) }}</span>
                    <a href="{{ route(auth()->user()->crmRouteName('live-lessons.index')) }}" class="font-semibold text-purple-600 hover:text-purple-700">{{ __($g.'.host_manage') }} →</a>
                </div>
            </div>
        @elseif($hasTeacherAccount)
            <div class="light-card rounded-2xl p-6 sm:p-7">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                        <i data-lucide="lock" class="w-5 h-5 text-amber-600"></i>
                    </span>
                    <div class="flex-1">
                        <h2 class="font-bold text-gray-900">{{ __($g.'.host_locked_title') }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ __($g.'.host_locked_body', $v) }}</p>
                        <div class="flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('checkout.show') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white rounded-xl shadow-lg hover:opacity-90 transition-all" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">
                                <i data-lucide="crown" class="w-4 h-4"></i> {{ __($g.'.host_locked_cta') }}
                            </a>
                            <a href="{{ locale_url('/pricing/teachers-and-schools') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                                {{ __($g.'.host_locked_secondary') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @elseif(auth()->check())
            <div class="light-card rounded-2xl p-6 sm:p-7">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                        <i data-lucide="hand" class="w-5 h-5 text-purple-600"></i>
                    </span>
                    <div class="flex-1">
                        <h2 class="font-bold text-gray-900">{{ __($g.'.host_student_title') }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ __($g.'.host_student_body') }}</p>
                        <a href="{{ locale_url('/find-teachers') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 text-sm font-bold text-white rounded-xl shadow-lg hover:opacity-90 transition-all" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">
                            <i data-lucide="search" class="w-4 h-4"></i> {{ __($g.'.host_student_cta') }}
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="light-card rounded-2xl p-6 sm:p-7">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                        <i data-lucide="graduation-cap" class="w-5 h-5 text-purple-600"></i>
                    </span>
                    <div class="flex-1">
                        <h2 class="font-bold text-gray-900">{{ __($g.'.host_guest_title') }}</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ __($g.'.host_guest_body') }}</p>
                        <div class="flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-white rounded-xl shadow-lg hover:opacity-90 transition-all" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">
                                <i data-lucide="user-plus" class="w-4 h-4"></i> {{ __($g.'.host_guest_cta') }}
                            </a>
                            <a href="{{ locale_url('/teachers') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                                {{ __($g.'.host_guest_secondary') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ============ TABLE OF CONTENTS ============ --}}
<section class="bg-white border-b border-gray-100 py-8 px-4">
    <div class="max-w-5xl mx-auto reveal">
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">{{ __($g.'.toc_title') }}</p>
        <div class="flex flex-wrap gap-2.5">
            @foreach($sections as $s)
                <a href="#{{ $s['id'] }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-50 hover:bg-purple-50 hover:text-purple-700 border border-gray-100 rounded-full transition-colors">
                    <i data-lucide="{{ $s['icon'] }}" class="w-4 h-4"></i> {{ $s['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('pages.partials.live-lessons.guide-body')

{{-- ============ CLOSING CTA ============ --}}
<section class="py-16 px-4">
    <div class="max-w-3xl mx-auto rounded-3xl p-8 sm:p-10 text-center text-white reveal" style="background:linear-gradient(135deg,#7c3aed,#9333ea 50%,#f97316 140%);">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">{{ __($g.'.cta_title') }}</h2>
        <p class="text-purple-100 mb-7 max-w-xl mx-auto leading-relaxed">{{ __($g.'.cta_body') }}</p>
        <div class="flex flex-wrap justify-center gap-3">
            @if($canHost)
                <a href="#start" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-purple-700 bg-white rounded-xl shadow-lg hover:opacity-90 transition-all">
                    <i data-lucide="video" class="w-4 h-4"></i> {{ __($g.'.cta_primary') }}
                </a>
            @elseif($hasTeacherAccount)
                <a href="{{ route('checkout.show') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-purple-700 bg-white rounded-xl shadow-lg hover:opacity-90 transition-all">
                    <i data-lucide="crown" class="w-4 h-4"></i> {{ __($g.'.cta_upgrade') }}
                </a>
            @else
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-bold text-purple-700 bg-white rounded-xl shadow-lg hover:opacity-90 transition-all">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> {{ __($g.'.host_guest_cta') }}
                </a>
            @endif
            <a href="{{ locale_url('/teachers') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-white/15 hover:bg-white/20 rounded-xl transition-colors">
                {{ __($g.'.cta_secondary') }}
            </a>
        </div>
    </div>
</section>

@endsection

{{-- Rendered after the content section, so $faqs is in scope. --}}
@section('structured-data')
    @php
        $llGuideJsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => __($g.'.jsonld_headline'),
            'description' => __($g.'.jsonld_description'),
            'about' => __($g.'.jsonld_about'),
            'inLanguage' => $seoHtmlLang,
            'image' => asset('images/og-image.png'),
            'author' => ['@id' => url('/').'#organization'],
            'publisher' => ['@id' => url('/').'#organization'],
            'mainEntityOfPage' => $seoCanonical,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $llGuideBreadcrumbJsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __($g.'.jsonld_home'), 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => __($g.'.jsonld_breadcrumb'), 'item' => $seoCanonical],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $llGuideFaqJsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'inLanguage' => $seoHtmlLang,
            'mainEntity' => array_map(fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
            ], $faqs),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $llGuideJsonLd !!}</script>
    <script type="application/ld+json">{!! $llGuideBreadcrumbJsonLd !!}</script>
    <script type="application/ld+json">{!! $llGuideFaqJsonLd !!}</script>
@endsection
