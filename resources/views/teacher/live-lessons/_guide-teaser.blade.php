{{--
    Compact pointer to the public Live Lessons guide (/live-lessons-guide).
    A host has the feature already, so here it is a heading, one paragraph and
    a button — the illustrated explainer (camera angles, phone over the keys,
    hours, FAQ) stays on the guide itself.
--}}
<div class="card p-6">
    <h2 class="font-bold text-gray-900 flex items-center gap-2">
        <i data-lucide="book-open" class="w-4 h-4 text-primary-600"></i>
        {{ crm_trans('live_lessons.guide_heading') }}
    </h2>
    <p class="text-sm text-gray-500 mt-2">
        {{ crm_trans('live_lessons.guide_summary', ['hours' => config('plans.live_lessons.monthly_hours')]) }}
    </p>
    <a href="{{ locale_url('/live-lessons-guide') }}"
       class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-bold rounded-xl shadow-sm transition">
        <i data-lucide="book-open" class="w-4 h-4"></i> {{ crm_trans('live_lessons.guide_cta') }}
    </a>
</div>
