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

{{-- ============ WHAT A LIVE LESSON IS ============ --}}
<section id="what" class="py-16 px-4 scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-10 reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.what_title') }}</h2>
            <p class="text-gray-600 leading-relaxed">{{ __($g.'.what_lead') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ([['link', 'what_1'], ['smartphone', 'what_2'], ['file-music', 'what_3'], ['layout-grid', 'what_4'], ['music', 'what_5'], ['shield-check', 'what_6']] as [$icon, $key])
                <div class="light-card rounded-2xl p-6 reveal">
                    <span class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center mb-4">
                        <i data-lucide="{{ $icon }}" class="w-5 h-5 text-purple-600"></i>
                    </span>
                    <h3 class="font-bold text-gray-900 mb-2">{{ __($g.'.'.$key.'_title') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.'.$key.'_body') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PREMIUM & LESSON HOURS ============ --}}
<section id="plan" class="py-16 px-4 bg-white scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-10 reveal">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 text-xs font-bold text-purple-700 bg-purple-50 rounded-full">
                <i data-lucide="crown" class="w-3.5 h-3.5"></i> {{ __($g.'.hero_badge') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.plan_title') }}</h2>
            <p class="text-gray-600 leading-relaxed">{{ __($g.'.plan_lead') }}</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            {{-- Included --}}
            <div class="rounded-2xl p-7 text-white reveal" style="background:linear-gradient(135deg,#7c3aed,#9333ea);">
                <div class="flex items-center gap-3 mb-5">
                    <span class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-5 h-5 text-white"></i>
                    </span>
                    <h3 class="text-xl font-bold">{{ __($g.'.plan_included_title', $v) }}</h3>
                </div>
                <ul class="space-y-3 text-sm text-purple-100">
                    @foreach (['plan_included_1', 'plan_included_2', 'plan_included_3', 'plan_included_4'] as $key)
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check" class="w-4 h-4 mt-0.5 shrink-0 text-white"></i>
                            <span>{{ __($g.'.'.$key, $v) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Top-up --}}
            <div class="light-card rounded-2xl p-7 reveal">
                <div class="flex items-center gap-3 mb-5">
                    <span class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                        <i data-lucide="plus-circle" class="w-5 h-5 text-orange-600"></i>
                    </span>
                    <h3 class="text-xl font-bold text-gray-900">{{ __($g.'.plan_topup_title', $t) }}</h3>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.plan_topup_body', $t) }}</p>
                <a href="{{ locale_url('/contact') }}" class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 text-sm font-bold text-white rounded-xl shadow-sm hover:opacity-90 transition-all" style="background:linear-gradient(135deg,#ea580c,#f97316);">
                    <i data-lucide="mail" class="w-4 h-4"></i> {{ __($g.'.plan_topup_cta') }}
                </a>
                <p class="text-xs text-gray-400 mt-4 leading-relaxed">{{ __($g.'.plan_topup_note') }}</p>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-5 mt-6">
            <div class="light-card rounded-2xl p-6 reveal">
                <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i data-lucide="timer" class="w-4 h-4 text-purple-600"></i> {{ __($g.'.plan_counts_title') }}
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.plan_counts_body', $v) }}</p>
            </div>
            <div class="light-card rounded-2xl p-6 reveal">
                <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i data-lucide="lock" class="w-4 h-4 text-amber-600"></i> {{ __($g.'.host_locked_title') }}
                </h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.plan_free_note') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- ============ FOUR STEPS ============ --}}
<section id="steps" class="py-16 px-4 scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-10 reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.steps_title') }}</h2>
            <p class="text-gray-600 leading-relaxed">{{ __($g.'.steps_lead') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ([['video', 'step_1'], ['link', 'step_2'], ['door-open', 'step_3'], ['circle-stop', 'step_4']] as $i => [$icon, $key])
                <div class="light-card rounded-2xl p-6 reveal">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-white shrink-0" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">{{ $i + 1 }}</span>
                        <i data-lucide="{{ $icon }}" class="w-5 h-5 text-purple-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">{{ __($g.'.'.$key.'_title') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.'.$key.'_body') }}</p>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-gray-400 mt-5 reveal">{{ __($g.'.steps_caption') }}</p>
    </div>
</section>

{{-- ============ CAMERA, PHONE & ROOM SETUP ============ --}}
<section id="setup" class="py-16 px-4 bg-white scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-10 reveal">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 text-xs font-bold text-orange-700 bg-orange-50 rounded-full">
                <i data-lucide="camera" class="w-3.5 h-3.5"></i> {{ __($g.'.toc_setup') }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.setup_title') }}</h2>
            <p class="text-gray-600 leading-relaxed">{{ __($g.'.setup_lead') }}</p>
        </div>

        {{-- 1. The room, seen from above --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">1</span>
                        {{ __($g.'.room_title') }}
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.room_body') }}</p>
                    <ul class="space-y-2.5 mt-5">
                        @foreach (['room_tip_1', 'room_tip_2', 'room_tip_3'] as $key)
                            <li class="flex items-start gap-2.5 text-sm text-gray-700">
                                <i data-lucide="check" class="w-4 h-4 mt-0.5 shrink-0 text-green-600"></i>
                                <span>{{ __($g.'.'.$key) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <div class="rounded-2xl bg-gray-50 border border-gray-100 p-3">
                        @include('pages.partials.live-lessons.room-layout')
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1.5 mt-4">
                        @foreach ([__($g.'.room_label_window'), __($g.'.room_label_piano'), __($g.'.room_label_phone'), __($g.'.room_label_laptop'), __($g.'.room_label_you')] as $i => $label)
                            <span class="inline-flex items-center gap-1.5 text-xs text-gray-600">
                                <span class="w-5 h-5 rounded-full bg-purple-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                                {{ $label }}
                            </span>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">{{ __($g.'.room_caption') }}</p>
                </div>
            </div>
        </div>

        {{-- 2. The main camera --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">2</span>
                        {{ __($g.'.face_title') }}
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.face_body') }}</p>
                    <ul class="space-y-2.5 mt-5">
                        @foreach (['face_tip_1', 'face_tip_2', 'face_tip_3'] as $key)
                            <li class="flex items-start gap-2.5 text-sm text-gray-700">
                                <i data-lucide="check" class="w-4 h-4 mt-0.5 shrink-0 text-green-600"></i>
                                <span>{{ __($g.'.'.$key) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <div class="rounded-2xl bg-gray-50 border border-gray-100 p-3">
                        @include('pages.partials.live-lessons.camera-angle')
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1.5 mt-4">
                        @foreach ([__($g.'.face_label_1'), __($g.'.face_label_2'), __($g.'.face_label_3')] as $i => $label)
                            <span class="inline-flex items-center gap-1.5 text-xs text-gray-600">
                                <span class="w-5 h-5 rounded-full bg-purple-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                                {{ $label }}
                            </span>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">{{ __($g.'.face_caption') }}</p>
                </div>
            </div>
        </div>

        {{-- 3. The phone over the keyboard --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">3</span>
                        {{ __($g.'.phone_title') }}
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.phone_body') }}</p>
                </div>
                <div>
                    <div class="rounded-2xl bg-gray-50 border border-gray-100 p-3">
                        @include('pages.partials.live-lessons.phone-mount')
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1.5 mt-4">
                        @foreach ([__($g.'.phone_label_1'), __($g.'.phone_angle_label'), __($g.'.phone_frame_label')] as $i => $label)
                            <span class="inline-flex items-center gap-1.5 text-xs text-gray-600">
                                <span class="w-5 h-5 rounded-full bg-purple-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $i + 1 }}</span>
                                {{ $label }}
                            </span>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">{{ __($g.'.phone_caption') }}</p>
                </div>
            </div>

            {{-- Where the phone goes on each kind of instrument --}}
            <div class="grid sm:grid-cols-3 gap-5 mt-8 pt-8 border-t border-gray-100">
                @foreach ([['piano', 'phone_upright'], ['music', 'phone_grand'], ['keyboard', 'phone_digital']] as [$icon, $key])
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm mb-2 flex items-center gap-2">
                            <i data-lucide="{{ $icon }}" class="w-4 h-4 text-purple-600"></i> {{ __($g.'.'.$key.'_title') }}
                        </h4>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.'.$key.'_body') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 4. Framing --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">4</span>
                {{ __($g.'.frame_title') }}
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-6">{{ __($g.'.frame_lead') }}</p>
            @include('pages.partials.live-lessons.framing')
            <div class="grid sm:grid-cols-3 gap-5 mt-5">
                @foreach ([['frame_good', true], ['frame_bad_1', false], ['frame_bad_2', false]] as [$key, $good])
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $good ? 'text-green-700' : 'text-red-700' }}">
                            <i data-lucide="{{ $good ? 'check-circle' : 'x-circle' }}" class="w-3.5 h-3.5"></i>
                            {{ $good ? __($g.'.frame_good_label') : __($g.'.frame_bad_label') }}
                        </span>
                        <p class="text-sm text-gray-600 leading-relaxed mt-2">{{ __($g.'.'.$key) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 5. Light --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">5</span>
                        {{ __($g.'.light_title') }}
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.light_body') }}</p>
                    <div class="flex flex-wrap gap-4 mt-5">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-green-700">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> {{ __($g.'.light_good_label') }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-red-700">
                            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> {{ __($g.'.light_bad_label') }}
                        </span>
                    </div>
                </div>
                <div>
                    <div class="rounded-2xl bg-gray-50 border border-gray-100 p-3">
                        @include('pages.partials.live-lessons.lighting')
                    </div>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">{{ __($g.'.light_caption') }}</p>
                </div>
            </div>
        </div>

        {{-- 6. Sound --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">6</span>
                {{ __($g.'.audio_title') }}
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed mb-5">{{ __($g.'.audio_body') }}</p>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach ([['music', 'audio_tip_1'], ['headphones', 'audio_tip_2'], ['mic', 'audio_tip_3'], ['wifi', 'audio_tip_4']] as [$icon, $key])
                    <div class="flex items-start gap-3 p-4 bg-gray-50 rounded-xl">
                        <i data-lucide="{{ $icon }}" class="w-4 h-4 mt-0.5 shrink-0 text-purple-600"></i>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ __($g.'.'.$key) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 7. Pairing the phone --}}
        <div class="light-card rounded-2xl p-6 sm:p-8 mb-6 reveal">
            <h3 class="text-xl font-bold text-gray-900 mb-5 flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-purple-600 text-white text-sm font-bold flex items-center justify-center shrink-0">7</span>
                {{ __($g.'.pair_title') }}
            </h3>
            <div class="grid sm:grid-cols-3 gap-5">
                @foreach ([['camera', 'pair_step_1'], ['qr-code', 'pair_step_2'], ['smartphone', 'pair_step_3']] as $i => [$icon, $key])
                    <div class="p-5 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="w-7 h-7 rounded-full bg-white border border-gray-200 text-xs font-bold text-purple-700 flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                            <i data-lucide="{{ $icon }}" class="w-4 h-4 text-purple-600"></i>
                        </div>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ __($g.'.'.$key) }}</p>
                    </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-400 mt-4 leading-relaxed">{{ __($g.'.pair_note') }}</p>
        </div>

        {{-- Pre-lesson checklist --}}
        <div class="rounded-2xl p-6 sm:p-8 text-white reveal" style="background:linear-gradient(135deg,#1f2937,#111827);">
            <h3 class="text-xl font-bold mb-5 flex items-center gap-2">
                <i data-lucide="list-checks" class="w-5 h-5"></i> {{ __($g.'.checklist_title') }}
            </h3>
            <div class="grid sm:grid-cols-2 gap-x-8 gap-y-2">
                @foreach (['checklist_1', 'checklist_2', 'checklist_3', 'checklist_4', 'checklist_5', 'checklist_6'] as $key)
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="check" class="w-4 h-4 mt-0.5 shrink-0 text-green-400"></i>
                        <p class="text-sm text-gray-300 leading-relaxed">{{ __($g.'.'.$key) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ TOOLS IN THE ROOM ============ --}}
<section id="tools" class="py-16 px-4 scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-10 reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.tools_title') }}</h2>
            <p class="text-gray-600 leading-relaxed">{{ __($g.'.tools_lead') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ([['file-music', 'tool_1'], ['send', 'tool_2'], ['layout-grid', 'tool_3'], ['settings-2', 'tool_4'], ['door-open', 'tool_5'], ['target', 'tool_6']] as [$icon, $key])
                <div class="light-card rounded-2xl p-6 reveal">
                    <span class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center mb-4">
                        <i data-lucide="{{ $icon }}" class="w-5 h-5 text-orange-600"></i>
                    </span>
                    <h3 class="font-bold text-gray-900 mb-2">{{ __($g.'.'.$key.'_title') }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.'.$key.'_body') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ WHAT YOUR STUDENT NEEDS ============ --}}
<section id="students" class="py-16 px-4 bg-white scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-8 reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.students_title') }}</h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            @foreach ([['link', 'students_1'], ['globe', 'students_2'], ['headphones', 'students_3'], ['smartphone', 'students_4']] as [$icon, $key])
                <div class="flex items-start gap-3 p-5 bg-gray-50 rounded-xl reveal">
                    <i data-lucide="{{ $icon }}" class="w-4 h-4 mt-0.5 shrink-0 text-purple-600"></i>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ __($g.'.'.$key) }}</p>
                </div>
            @endforeach
        </div>
        <p class="text-sm text-gray-500 mt-5 reveal flex items-start gap-2">
            <i data-lucide="info" class="w-4 h-4 mt-0.5 shrink-0 text-gray-400"></i>
            {{ __($g.'.students_note') }}
        </p>
    </div>
</section>

{{-- ============ TROUBLESHOOTING ============ --}}
<section id="trouble" class="py-16 px-4 scroll-mt-24">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl mb-8 reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ __($g.'.trouble_title') }}</h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach ([1, 2, 3, 4, 5, 6] as $n)
                <div class="light-card rounded-2xl p-6 reveal">
                    <h3 class="font-bold text-gray-900 text-sm mb-2 flex items-start gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 mt-0.5 shrink-0 text-amber-500"></i>
                        {{ __($g.'.trouble_'.$n.'_q') }}
                    </h3>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ __($g.'.trouble_'.$n.'_a', $v) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section id="faq" class="py-16 px-4 bg-white scroll-mt-24">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8 reveal">{{ __($g.'.faq_title') }}</h2>
        <div class="space-y-3">
            @foreach($faqs as $faq)
                <div x-data="{ open: false }" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden reveal">
                    <button @click="open = !open" class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left" :aria-expanded="open">
                        <span class="font-semibold text-gray-900 text-base">{{ $faq['q'] }}</span>
                        <span class="flex-shrink-0 w-7 h-7 rounded-full bg-purple-50 flex items-center justify-center transition-transform duration-200" :class="open ? 'rotate-45' : ''">
                            <i data-lucide="plus" class="w-4 h-4 text-purple-600"></i>
                        </span>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="px-6 pb-6">
                        <div class="h-px bg-gray-100 mb-4"></div>
                        <p class="text-gray-600 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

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
