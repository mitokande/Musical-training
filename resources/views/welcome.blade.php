<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.google-analytics')
    @include('partials.posthog')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('landing.page_title') }}</title>
    <meta name="description" content="{{ __('landing.page_description') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @php
        $landingLocales = ['en', 'de', 'fr', 'es', 'pt', 'tr', 'it'];
        $landingUrlFor = fn (string $l) => $l === 'en' ? url('/') : url('/'.$l);
        $currentLandingLocale = in_array(app()->getLocale(), $landingLocales) ? app()->getLocale() : 'en';
        $canonicalUrl = $landingUrlFor($currentLandingLocale);
        // One source for the social locale: config/locales.php, the same map the
        // standalone layout reads. A second copy here drifted (pt was pt_PT while
        // the Portuguese copy is Brazilian).
        $ogLocales = config('locales.og');

        // Built inside @php: Blade would otherwise compile the literal
        // "@context" key as its @context directive and corrupt the JSON.
        $landingJsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => url('/').'#organization',
                    'name' => 'Harmoniva',
                    'url' => url('/'),
                    'logo' => asset('images/logo-full.png'),
                    'description' => __('landing.org_description'),
                    'sameAs' => [
                        'https://x.com/HarmonivaApp',
                        'https://www.instagram.com/harmonivaapp/',
                        'https://www.youtube.com/@HarmonivaApp',
                        'https://www.tiktok.com/@harmonivaapp',
                        'https://www.facebook.com/profile.php?id=61591747961788',
                        'https://www.linkedin.com/in/harmoniva-ear-training-30412b423/',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/').'#website',
                    'url' => url('/'),
                    'name' => 'Harmoniva',
                    'publisher' => ['@id' => url('/').'#organization'],
                    'inLanguage' => $currentLandingLocale,
                ],
                [
                    // The landing URL itself. WebSite/@id is shared across every
                    // locale, so the per-language signal has to live on a node
                    // that is unique per URL.
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl.'#webpage',
                    'url' => $canonicalUrl,
                    'name' => __('landing.page_title'),
                    'description' => __('landing.page_description'),
                    'inLanguage' => $currentLandingLocale,
                    'isPartOf' => ['@id' => url('/').'#website'],
                    'publisher' => ['@id' => url('/').'#organization'],
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'Harmoniva',
                    'url' => url('/'),
                    'description' => __('landing.page_description'),
                    'applicationCategory' => 'EducationalApplication',
                    'operatingSystem' => 'Web',
                    'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp

    <link rel="canonical" href="{{ $canonicalUrl }}">
    @foreach ($landingLocales as $l)
    <link rel="alternate" hreflang="{{ $l }}" href="{{ $landingUrlFor($l) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Harmoniva">
    <meta property="og:title" content="{{ __('landing.page_title') }}">
    <meta property="og:description" content="{{ __('landing.page_description') }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="{{ $ogLocales[$currentLandingLocale] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ __('landing.page_title') }}">
    <meta name="twitter:description" content="{{ __('landing.page_description') }}">
    <meta name="twitter:image" content="{{ asset('images/og-image.png') }}">


    <script type="application/ld+json">{!! $landingJsonLd !!}</script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=instrument-serif:400,400i" rel="stylesheet" />

    @vite('resources/css/landing.css')
    <script defer src="https://unpkg.com/lucide@0.460.0"></script>
    <script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        html { overflow-x: hidden; }
        body { background: #0C0A10; }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.025'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }

        /* Hero copy (/a1 preview). Plain CSS on purpose: the built landing.css is
           purged, so new Tailwind utilities would not exist. */
        /* Feature cards (/a1 preview). Every colour on a card derives from the --fc
           triplet it carries, so a card is one inline value away from restyling. */
        /* Live-lesson list: a step larger, on a measure 15% shorter so the lines
           stay easy to track beside the screenshot. */
        .lesson-item-desc {
            font-size: 1rem;
            line-height: 1.93;
            letter-spacing: 0.015em;
            max-width: 24.5rem;
        }
        /* The lesson shot answers the pointer the way the feature cards do: a small
           lift and a glow in the rose the Live Online Lessons card carries
           (--fc:251,113,133), at roughly twice the strength a card gets, since this
           element is several times the size. */
        .lesson-shot {
            transition: transform .4s ease, box-shadow .4s ease;
        }
        .lesson-shot:hover {
            transform: translateY(-6px);
            box-shadow: 0 36px 88px -14px rgba(251, 113, 133, 0.95),
                        0 0 80px -6px rgba(251, 113, 133, 0.6),
                        0 0 140px 10px rgba(251, 113, 133, 0.22);
        }

        /* It also grows 10% past its column, half into the gap and half into the
           container padding; below the two-column layout it is already full width,
           so that part only applies from lg up.

           From lg up the card also loses 15% of its height while keeping that width:
           660 × 0.85 = 561, so the box is 1000 / 561 instead of 1000 / 660. The drawing
           is a fixed-viewBox SVG, so the only way to lose height at an unchanged width
           is to compress it vertically by the same 15% — rectangles, keys and panels
           take that without reading as wrong, which is why the picture is drawn rather
           than photographed. Phones keep the original proportions. */
        @media (min-width: 1024px) {
            .lesson-shot {
                width: 110%;
                max-width: none;
                margin-left: -5%;
                aspect-ratio: 1000 / 561;
            }
            /* The mockup keeps width/height in an inline style because the A1 preview
               shares the partial and must keep its original proportions; overriding the
               height from here therefore needs !important. */
            .lesson-shot > svg {
                height: 100% !important;
            }
        }

        /* Mobile reading order in the three picture-and-list sections (Live Lessons,
           Music Games, Virtual Piano): heading, then the picture, then the list.
           Stacked single-column, the picture would otherwise sit below a list the
           reader has to scroll past before seeing what is being described.
           Written by hand because Tailwind's order-* utilities are absent from the
           compiled landing.css (public/build is a purged static build), so an
           order-first class would silently do nothing. */
        @media (max-width: 1023.98px) {
            /* Live Lessons: the room shot and the button share a cell, so the cell
               collapses here and the two are ordered on their own — picture above the
               list, button after it, which is where the button already was. */
            #live-lessons .lp-lessons-media { display: contents; }
            #live-lessons .lp-lessons-shot { order: 1; }
            #live-lessons .lp-lessons-list { order: 2; }
            #live-lessons .lp-lessons-cta { order: 3; margin-top: 0; }

            /* Music Games keeps its "all games" button under the list, where it was
               before the reorder: the button shares a cell with the mockup, so without
               this it would travel up with it and land between the picture and the
               list it is meant to follow. Collapsing the cell here only lets both be
               ordered independently; their spacing comes from the button's own
               margin-top, not the cell's gap. */
            #games .lp-split-media { display: contents; }
            #games .lp-games-shot { order: 1; }
            #games .lp-split-list { order: 2; }
            /* Four stacked cells now carry the grid's row gap between them, so the
               button's own top margin would double the space above it. */
            #games .lp-games-cta { order: 3; margin-top: 0; }
            #games .lp-split-grid { row-gap: 40px; }

            /* Virtual Piano is the one section whose picture — the keyboard — lives
               outside the text grid and is sized from the viewport (sm:mx-[10%]), not
               from the container. Moving it into that grid would resize it on desktop,
               so instead the two wrappers collapse here only: display:contents promotes
               the heading, the list and the keyboard to siblings of the section, which
               can then be ordered. Collapsing a wrapper also drops its width and
               padding, so the two text blocks take those back. Desktop never sees any
               of this. */
            #piano { display: flex; flex-direction: column; }
            #piano > .lp-piano-top,
            #piano .lp-piano-grid { display: contents; }
            #piano > .lp-piano-keys { order: 2; margin-bottom: 48px; }
            #piano .lp-piano-list { order: 3; }
            #piano .lp-piano-head,
            #piano .lp-piano-list {
                width: 100%;
                max-width: 72rem;
                margin-left: auto;
                margin-right: auto;
                padding-left: 1rem;
                padding-right: 1rem;
            }
            /* The wrapper's mb-[88px] went with it when the wrapper collapsed; the
               keyboard keeps that much air above it, and the grid's own row rhythm
               below it. Together they come to the height the section had before. */
            #piano .lp-piano-head { margin-bottom: 88px; }
        }

        /* Music Games splits its text, picture and list into three grid cells so the
           stacked order above can work. From lg up the picture spans both rows of
           column two and the list returns under the heading in column one — the
           two-column layout the section already had. Row gap is zeroed because the
           heading's own margin-bottom already spaces it from the list. */
        @media (min-width: 1024px) {
            .lp-split-grid { row-gap: 0; }
            .lp-split-grid > .lp-split-media { grid-column: 2; grid-row: 1 / span 2; align-self: center; }
            .lp-split-grid > .lp-split-list { grid-column: 1; grid-row: 2; }
        }

        /* The bar carries eight links now. Below 1280px they stop fitting beside the
           logo and the auth buttons, so the drawer takes over there. Id selectors,
           so it needs no Tailwind class that the purged build might not have. */
        @media (min-width: 1024px) and (max-width: 1279.98px) {
            #wl-nav-center, #wl-nav-right { display: none; }
            #wl-nav-burger { display: flex; }
        }

        /* Footer lists: the gap between entries drops ~30%. The dark-zone rule above
           lifts line-height to 1.93 for body copy, which is far too airy for a column
           of links, so they get their own. */
        .dark-zone .space-y-2\.5 > :not([hidden]) ~ :not([hidden]) { margin-top: 7px; }
        .dark-zone .space-y-2\.5 li { line-height: 1.4; }

        /* Free plan buttons: a purple tint that still sits under the Premium card. */
        .free-cta:hover { background: #e9d5ff; }
        .free-cta-ghost { color: #7c3aed; }
        .free-cta-ghost:hover { color: #6d28d9; background: #faf5ff; }

        /* Section eyebrow labels, 30% up from Tailwind's text-xs. One class, so the
           eight of them stay in step. */
        .sec-label {
            font-size: 0.975rem;
            line-height: 1.35;
        }

        /* Skip link: off-screen until focused. */
        .skip-link {
            position: absolute;
            left: -9999px;
            top: 0;
            z-index: 100000;
            padding: 12px 20px;
            background: #111827;
            color: #fff;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 0 0 10px 0;
        }
        .skip-link:focus {
            left: 0;
            outline: 3px solid #a855f7;
            outline-offset: 2px;
        }

        /* Navigationslinks: 13,5px statt 14px und etwas engere Innenabstände.
           Acht Links passen damit auch in den längeren Sprachen neben Logo,
           Suche und den beiden Buttons in den 1216px breiten Container. */
        /* 0.928rem is 0.845rem plus one point (1pt = 1.333px), and the 7.2px side
           padding widens the space between two neighbouring links from 12px to 14.4px
           — 20% more. The row carries no gap of its own, so that padding is what sets
           the spacing. */
        .nav-link {
            padding: 8px 7.2px;
            font-size: 0.928rem;
            line-height: 1.25rem;
        }

        /* Section headings: +15% leading at every step. Tailwind's own line-height
           tightens as the type scales up, so each breakpoint gets its own value. */
        .sec-h2 { line-height: 1.38; }
        @media (min-width: 640px) { .sec-h2 { line-height: 1.28; } }
        @media (min-width: 1024px) { .sec-h2 { line-height: 1.15; } }

        /* The Music Games heading is two whole sentences, one per line, rather than a
           phrase split by a <br>. The second sentence is the long one, and the French
           wording is the longest of the seven, so the size is driven by it: measured at
           48px it runs 623px wide, i.e. ~13px of width per px of type. The narrowest
           column it has to fit is at exactly 1024px, where the two-column layout starts
           and the column is only ~456px — narrower than at 1280px. A fixed size cannot
           satisfy both ends of that range, so the type scales with the viewport and is
           clamped at each end. No nowrap: if a future translation outgrows these, it
           should wrap rather than push the page sideways. */
        #games .sec-h2 { font-size: clamp(1.3rem, 6.6vw, 2.25rem); }
        @media (min-width: 1024px) {
            #games .sec-h2 { font-size: clamp(2.125rem, 3.1vw, 2.5rem); }
        }

        /* Card copy, everywhere: the Features cards' size and rhythm, held to three
           lines so a grid row never goes ragged. The Features cards keep their own
           four-line measure - their copy was written to it. */
        .light-card p,
        .feature-card p,
        .feature-card li {
            font-size: 0.9375rem;
            line-height: 1.93;
            letter-spacing: 0.015em;
        }
        .card-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Section intros: one step larger, with the same +15% rhythm the feature
           cards use. One class so every section stays in step. */
        .sec-desc {
            font-size: 1.0625rem;
            line-height: 1.87;
            letter-spacing: 0.015em;
        }
        @media (min-width: 640px) {
            .sec-desc { font-size: 1.125rem; }
        }

        /* Music Games only: half a point smaller than the shared section size, so its
           intro sits on three lines. The copy was trimmed to the same end — half a
           point alone is nowhere near enough, since fitting the untrimmed text into
           three lines would have meant 14px, far below the other sections. Scoped to
           this section: every other intro keeps the shared size. */
        #games .sec-desc { font-size: 1.0208rem; }
        @media (min-width: 640px) {
            #games .sec-desc { font-size: 1.0833rem; }
        }

        /* ── Dark areas of this page ──────────────────────────────────────────
           The Features cards' treatment, carried across every dark section and the
           footer: brighter body copy, the same rhythm, and edges you can see. It is
           scoped to `.dark-zone` and lives in this page's own style block, so the
           shared footer partial keeps its usual look on every other page. */
        .dark-zone p,
        .dark-zone li,
        .dark-zone .fc-desc {
            line-height: 1.93;
            letter-spacing: 0.015em;
        }
        .dark-zone .text-gray-400 { color: #FFFFFF; }
        .dark-zone .text-gray-500 { color: #E6EAF1; }
        .dark-zone .text-gray-600 { color: #C9D0DB; }
        .dark-zone .text-gray-300 { color: #FFFFFF; }
        .dark-zone .text-gray-200 { color: #FFFFFF; }

        /* Card edges: from barely-there to deliberate, with the hover glow doubled. */
        .dark-zone .feature-card,
        .dark-zone .glass-card {
            border-color: rgba(255, 255, 255, 0.16);
        }
        .dark-zone .feature-card.feature-card:hover {
            border-color: rgba(147, 51, 234, 0.6);
            box-shadow: 0 24px 58px -16px rgba(147, 51, 234, 0.5), 0 0 32px -12px rgba(147, 51, 234, 0.3);
        }
        .dark-zone .border-white\/5,
        .dark-zone .border-white\/10 { border-color: rgba(255, 255, 255, 0.16); }
        .dark-zone .border-gray-700,
        .dark-zone .border-gray-700\/50,
        .dark-zone .border-gray-700\/60,
        .dark-zone .border-gray-800,
        .dark-zone .border-gray-800\/60 { border-color: rgba(255, 255, 255, 0.2); }

        /* Card titles and list items, a notch up like the Features ones. */
        .dark-zone .feature-card h3 { font-size: 1.32rem; }
        .dark-zone .feature-card ul li { font-size: 0.9375rem; }

        /* `.reveal.visible` later in this sheet also sets `transform`, at the same
           specificity as a plain `:hover`; the doubled class below outranks it so the
           hover lift survives once a card has been revealed. */
        .feature-card-v2 {
            position: relative;
            display: block;
            padding: 26px 24px 28px;
            border-radius: 18px;
            background: linear-gradient(158deg, #191428 0%, #121019 100%);
            border: 1px solid rgba(var(--fc), 0.4);
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.04) inset;
            transition: transform .35s ease, border-color .35s ease, box-shadow .35s ease, background .35s ease;
        }
        .feature-card-v2.feature-card-v2:hover {
            transform: translateY(-5px);
            border-color: rgba(var(--fc), 0.85);
            background: linear-gradient(158deg, #1F1836 0%, #15121F 100%);
            box-shadow: 0 24px 58px -16px rgba(var(--fc), 0.9), 0 0 32px -12px rgba(var(--fc), 0.55);
        }
        .fc-head {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 16px;
        }
        .fc-icon {
            width: 54px;
            height: 54px;
            flex: 0 0 auto;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(var(--fc), 0.22);
            border: 1px solid rgba(var(--fc), 0.5);
            box-shadow: 0 8px 20px -12px rgba(var(--fc), 0.9);
            color: rgb(var(--fc));
            transition: transform .35s ease, background .35s ease;
        }
        .feature-card-v2.feature-card-v2:hover .fc-icon {
            transform: scale(1.08);
            background: rgba(var(--fc), 0.32);
        }
        .fc-icon svg, .fc-icon i { width: 28px; height: 28px; stroke-width: 2.1; }
        .fc-title {
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1.3;
            color: #FFFFFF;
            letter-spacing: -0.01em;
        }
        .fc-desc {
            font-size: 0.9375rem;
            line-height: 1.93;
            letter-spacing: 0.015em;
            color: #FFFFFF;
        }
        @media (max-width: 420px) {
            .feature-card-v2 { padding: 22px 20px 24px; }
            .fc-icon { width: 48px; height: 48px; border-radius: 13px; }
            .fc-icon svg, .fc-icon i { width: 24px; height: 24px; }
        }

        .hero-lead {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
            max-width: 40rem;
            margin: 0 auto 0.375rem;
            line-height: 1.45;
        }
        /* Hand-set line breaks in the hero copy: off on narrow screens, where the
           text has to wrap on its own. */
        .hero-br { display: none; }
        @media (min-width: 640px) {
            .hero-lead { font-size: 1.25rem; }
        }
        /* Desktop only: the hand-set lines are ~600px wide, so they need the width
           cap lifted and wrapping switched off to land exactly as written. Narrow
           screens keep the natural flow. */
        @media (min-width: 1024px) {
            .hero-br { display: inline; }
            .hero-lead,
            .hero-desc-lines {
                max-width: none;
                white-space: nowrap;
            }
        }

        .wave-bar { animation: wave 1.2s ease-in-out infinite; }
        .wave-bar:nth-child(1) { animation-delay: 0s; }
        .wave-bar:nth-child(2) { animation-delay: 0.1s; }
        .wave-bar:nth-child(3) { animation-delay: 0.2s; }
        .wave-bar:nth-child(4) { animation-delay: 0.3s; }
        .wave-bar:nth-child(5) { animation-delay: 0.15s; }
        .wave-bar:nth-child(6) { animation-delay: 0.25s; }
        .wave-bar:nth-child(7) { animation-delay: 0.05s; }
        @keyframes wave {
            0%, 100% { transform: scaleY(0.3); }
            50% { transform: scaleY(1); }
        }

        /* Hero staff (dizek) with sliding + fading notes */
        .staff-anim { display: block; overflow: visible; }
        .staff-anim .staff-line { animation: staff-sway 5s ease-in-out infinite; transform-origin: center; }
        .staff-anim .staff-note {
            animation: staff-note-slide 3.4s linear infinite;
            will-change: transform, opacity;
        }
        @keyframes staff-note-slide {
            0%   { opacity: 0; transform: translateX(108px); }
            12%  { opacity: 1; }
            84%  { opacity: 1; }
            100% { opacity: 0; transform: translateX(-14px); }
        }
        @keyframes staff-sway {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(0.8px); }
        }
        @media (prefers-reduced-motion: reduce) {
            .staff-anim .staff-note { animation: none; opacity: 0; }
            .staff-anim .staff-line { animation: none; }
        }

        .piano-key-white { transition: all 0.15s ease; transform-origin: top center; }
        .piano-key-white:hover {
            background: linear-gradient(180deg, #e9d5ff 0%, #f3e8ff 100%);
            box-shadow: 0 0 20px rgba(147, 51, 234, 0.3);
            transform: scaleY(0.98);
        }
        .piano-key-white:active {
            background: linear-gradient(180deg, #c084fc 0%, #d8b4fe 100%);
            transform: scaleY(0.96);
        }
        .piano-key-black { transition: all 0.15s ease; transform-origin: top center; }
        .piano-key-black:hover {
            background: linear-gradient(180deg, #3b1f6e 0%, #1a0a30 100%);
            box-shadow: 0 0 15px rgba(147, 51, 234, 0.4);
            transform: scaleY(0.97);
        }
        .piano-key-black:active {
            background: linear-gradient(180deg, #7c3aed 0%, #3b1f6e 100%);
            transform: scaleY(0.95);
        }

        @keyframes float-note {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.5; }
            90% { opacity: 0.5; }
            100% { transform: translateY(-400px) rotate(20deg); opacity: 0; }
        }
        .floating-note { animation: float-note linear infinite; }

        @keyframes gentle-float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(3deg); }
        }
        .animate-gentle-float { animation: gentle-float 6s ease-in-out infinite; }

        .gradient-text {
            color: #f97316;
        }

        .feature-card {
            position: relative;
            background: #14111C;
            border: 1px solid rgba(255,255,255,0.06);
            transition: all 0.4s ease;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(147,51,234,0.3), transparent, rgba(249,115,22,0.2));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-card.feature-card:hover {
            border-color: transparent;
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(147, 51, 234, 0.15);
        }

        .light-card {
            position: relative;
            background: #FFFFFF;
            border: 1px solid rgba(0,0,0,0.07);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 12px rgba(0,0,0,0.03);
            transition: all 0.4s ease;
        }
        /* Matched to the Features cards: same lift, twice the glow. */
        /* The tool cards carry a hint of purple at rest; the hover rule still wins. */
        .light-card.card-tool { border-color: rgba(147, 51, 234, 0.22); }

        .light-card.light-card:hover {
            border-color: rgba(var(--fc, 147,51,234), 0.5);
            transform: translateY(-5px);
            box-shadow: 0 24px 58px -16px rgba(var(--fc, 147,51,234), 0.45), 0 0 32px -12px rgba(var(--fc, 147,51,234), 0.25);
        }

        .glass-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(147, 51, 234, 0.4); }
            70% { box-shadow: 0 0 0 16px rgba(147, 51, 234, 0); }
            100% { box-shadow: 0 0 0 0 rgba(147, 51, 234, 0); }
        }
        .pulse-ring { animation: pulse-ring 2.5s infinite; }

        @keyframes grow-bar {
            0% { transform: scaleY(0); }
            100% { transform: scaleY(1); }
        }
        .chart-bar { transform-origin: bottom; }
        .chart-bar.visible { animation: grow-bar 0.8s ease-out forwards; }

        .dashboard-preview {
            transform: perspective(1200px) rotateX(2deg);
            transition: transform 0.6s ease;
        }
        .dashboard-preview:hover { transform: perspective(1200px) rotateX(0deg); }

        .section-glow {
            position: absolute;
            border-radius: 9999px;
            filter: blur(64px);
            pointer-events: none;
        }

        .piano-scroll::-webkit-scrollbar { display: none; }
        .piano-scroll { -ms-overflow-style: none; scrollbar-width: none; -webkit-overflow-scrolling: touch; }

        /* Hero description: mobil ~%15, desktop ~%20 harf aralığı, desktop 3 satır */
        .hero-desc {
            letter-spacing: 0.015em;
        }
        @media (min-width: 640px) {
            .hero-desc {
                letter-spacing: 0.04em;
                max-width: 34rem;
            }
            /* Türkçe hero metni: yatay genişlik %15 daha geniş (34rem × 1.15) */
            html[lang="tr"] .hero-desc {
                max-width: 39.1rem;
            }
        }
    </style>
</head>

<body class="font-sans text-gray-300 antialiased" x-data="{ mobileMenu: false }">
    <a href="#main" class="skip-link">{{ __('landing.skip_to_content') }}</a>


    {{-- ============ NAVBAR ============ --}}
    {{-- ===== TOP NAV ===== --}}
    <nav style="position:fixed; top:0; left:0; right:0; z-index:50; border-bottom:1px solid rgba(0,0,0,0.08); backdrop-filter:blur(20px); background:rgba(255,255,255,0.88);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center h-16">

                {{-- Logo (no negative margin — aligns with page content/piano) --}}
                <a href="/" class="flex items-center group shrink-0">
                    <img src="{{ asset('images/logo-full.webp') }}" alt="Harmoniva" width="420" height="104" class="h-[48px] sm:h-[52px] w-auto">
                </a>

                {{-- Desktop centre nav: flex-1 so it never overlaps right section --}}
                <div id="wl-nav-center" class="hidden lg:flex items-center justify-end flex-1 gap-0 pr-2" style="padding-left:0.5rem">
                    <a href="#features" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('app.welcome.nav_features') }}</a>
                    <a href="#live-lessons" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('landing.nav_live_lessons') }}</a>
                    <a href="#for-everyone" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('landing.nav_learn_teach') }}</a>
                    <a href="#exercises" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('landing.nav_ear_training') }}</a>
                    <a href="#games" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('app.welcome.nav_games') }}</a>
                    <a href="#pricing" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('app.welcome.nav_pricing') }}</a>
                    <a href="#piano" class="nav-link text-gray-800 hover:text-gray-900 transition-colors rounded-lg hover:bg-black/5 whitespace-nowrap">{{ __('app.welcome.nav_piano') }}</a>
                </div>

                {{-- Desktop right: auth + search (shrink-0 so it never gets compressed) --}}
                <div id="wl-nav-right" class="hidden lg:flex items-center gap-2 ml-auto shrink-0">
                    @auth
                        @unless(auth()->user()->isEffectivelyPremium())
                            <a href="{{ route('checkout.show') }}" style="display:inline-flex;align-items:center;gap:0.375rem;padding:0.5rem 0.9rem;font-size:0.875rem;font-weight:600;color:#7c3aed;background:#f3e8ff;border-radius:0.5rem;white-space:nowrap;text-decoration:none;transition:background .2s;" onmouseover="this.style.background='#e9d5ff'" onmouseout="this.style.background='#f3e8ff'">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
                                {{ __('landing.nav_upgrade') }}
                            </a>
                        @endunless
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-lg hover:from-primary-500 hover:to-primary-600 transition-all shadow-lg shadow-primary-600/25 whitespace-nowrap">
                            {{ __('app.welcome.nav_dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900 transition-colors font-medium whitespace-nowrap">
                            {{ __('app.welcome.nav_login') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-lg hover:from-primary-500 hover:to-primary-600 transition-all shadow-lg shadow-primary-600/25 whitespace-nowrap">
                                {{ __('app.welcome.nav_start_free') }}
                            </a>
                        @endif
                    @endauth
                    <form action="/search" method="GET" class="relative flex items-center ml-6">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 text-gray-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                        <input type="text" name="q" placeholder="{{ __('app.welcome.nav_search') }}"
                               class="pl-9 pr-3 py-1.5 w-20 text-sm bg-gray-100 border border-gray-200 rounded-lg text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent focus:w-36 transition-all duration-300">
                    </form>
                </div>

                {{-- Hamburger: pure JS, no Alpine/Lucide dependency --}}
                <button id="wl-nav-burger" onclick="wlMenuToggle()"
                        class="lg:hidden ml-auto flex items-center justify-center p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors"
                        style="width:40px; height:40px; background:none; border:none; cursor:pointer;">
                    <svg aria-hidden="true" id="wl-icon-menu" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24">
                        <line x1="4" y1="6"  x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
                    </svg>
                    <svg aria-hidden="true" id="wl-icon-close" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" style="display:none;">
                        <line x1="5" y1="5" x2="19" y2="19"/><line x1="19" y1="5" x2="5" y2="19"/>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    {{-- ===== MOBİL DRAWER — doğrudan DOM'da, display:none ile gizli ===== --}}
    <div id="wl-overlay" onclick="if(event.target===this)wlMenuClose()"
         style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:999999;background:rgba(0,0,0,0.6);">
        <div id="wl-panel"
             style="position:absolute;top:0;right:0;width:88vw;max-width:320px;height:100%;background:#111827;display:flex;flex-direction:column;overflow-y:auto;box-shadow:-8px 0 32px rgba(0,0,0,0.5);transform:translateX(100%);transition:transform 0.28s ease-out;">

            {{-- Header --}}
            <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid #374151;flex-shrink:0;">
                <span style="font-weight:700;color:white;font-size:0.95rem;">{{ __('app.nav.menu') }}</span>
                <button onclick="wlMenuClose()" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;color:#9ca3af;background:none;border:none;cursor:pointer;border-radius:0.5rem;">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="5" y1="5" x2="19" y2="19"/><line x1="19" y1="5" x2="5" y2="19"/></svg>
                </button>
            </div>

            {{-- Search Box --}}
            <div style="padding:0.875rem 1.25rem;border-bottom:1px solid #374151;flex-shrink:0;">
                <form action="/search" method="GET" style="display:flex;gap:0.5rem;">
                    <div style="position:relative;flex:1;">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);pointer-events:none;"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="text" name="q" placeholder="{{ __('app.welcome.nav_search') }}"
                               style="width:100%;padding:9px 12px 9px 34px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);border-radius:10px;color:white;font-size:13px;outline:none;box-sizing:border-box;"
                               onfocus="this.style.borderColor='#9333ea';"
                               onblur="this.style.borderColor='rgba(255,255,255,0.15)';">
                    </div>
                    <button type="submit" style="flex-shrink:0;padding:9px 14px;background:#9333ea;color:white;border-radius:10px;font-size:13px;font-weight:600;border:none;cursor:pointer;">{{ __('app.nav.search') }}</button>
                </form>
            </div>

            {{-- Auth buttons --}}
            <div style="padding:1rem 1.25rem;border-bottom:1px solid #374151;display:flex;flex-direction:column;gap:0.625rem;flex-shrink:0;">
                @auth
                    @unless(auth()->user()->isEffectivelyPremium())
                        <a href="{{ route('checkout.show') }}" onclick="wlMenuClose()"
                           style="display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1rem;font-size:0.875rem;font-weight:700;color:white;background:linear-gradient(135deg,#fbbf24,#f59e0b);border-radius:0.75rem;text-decoration:none;">
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
                            {{ __('landing.nav_upgrade') }}
                        </a>
                    @endunless
                    <a href="{{ url('/dashboard') }}" onclick="wlMenuClose()"
                       style="display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1rem;font-size:0.875rem;font-weight:600;color:white;background:linear-gradient(135deg,#7c3aed,#9333ea);border-radius:0.75rem;text-decoration:none;">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        {{ __('app.welcome.nav_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       style="display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1rem;font-size:0.875rem;font-weight:600;color:white;border:1px solid #4b5563;border-radius:0.75rem;text-decoration:none;">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        {{ __('app.welcome.nav_login') }}
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           style="display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1rem;font-size:0.875rem;font-weight:600;color:white;background:linear-gradient(135deg,#7c3aed,#9333ea);border-radius:0.75rem;text-decoration:none;">
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            {{ __('app.welcome.nav_start_free') }}
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Nav links --}}
            <nav style="padding:1rem 1.25rem;flex:1;display:flex;flex-direction:column;gap:0.25rem;">
                @php
                    $wlLinks = [
                        ['href'=>'#features', 'label'=> __('app.welcome.nav_features'), 'svg'=>'<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>'],
                        ['href'=>'#live-lessons', 'label'=> __('landing.nav_live_lessons'), 'svg'=>'<path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/>'],
                        ['href'=>'#for-everyone', 'label'=> __('landing.nav_learn_teach'), 'svg'=>'<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>'],
                        ['href'=>'#exercises', 'label'=> __('landing.nav_ear_training'), 'svg'=>'<path d="M3 18v-6a9 9 0 0118 0v6"/><path d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"/>'],
                        ['href'=>'#games', 'label'=> __('app.welcome.nav_games'), 'svg'=>'<line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="15" cy="13" r="1"/><circle cx="18" cy="11" r="1"/><rect x="2" y="6" width="20" height="12" rx="5"/>'],
                        ['href'=>'#pricing', 'label'=> __('app.welcome.nav_pricing'), 'svg'=>'<path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>'],
                        ['href'=>'#piano', 'label'=> __('app.welcome.nav_piano'), 'svg'=>'<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M6 4v16M10 4v10M14 4v16M18 4v10"/>'],
                        ['href'=>'#closing', 'label'=> __('landing.nav_progress'), 'svg'=>'<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>'],
                    ];
                @endphp
                @foreach($wlLinks as $lnk)
                    <a href="{{ $lnk['href'] }}" onclick="wlMenuClose()"
                       style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem 0.875rem;font-size:0.875rem;color:#d1d5db;border-radius:0.75rem;text-decoration:none;"
                       onmouseover="this.style.background='rgba(255,255,255,0.08)';this.style.color='white';"
                       onmouseout="this.style.background='';this.style.color='#d1d5db';">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="flex-shrink:0;">{!! $lnk['svg'] !!}</svg>
                        {{ $lnk['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    <script>
        window.wlMenuToggle = function() {
            var ov    = document.getElementById('wl-overlay');
            var panel = document.getElementById('wl-panel');
            if (ov.getAttribute('data-open') === '1') { wlMenuClose(); return; }

            ov.setAttribute('data-open', '1');
            panel.style.transition = 'none';
            panel.style.transform  = 'translateX(100%)';
            ov.style.display = 'block';

            document.getElementById('wl-icon-menu').style.display  = 'none';
            document.getElementById('wl-icon-close').style.display = 'block';

            requestAnimationFrame(function() {
                panel.style.transition = 'transform 0.28s ease-out';
                panel.style.transform  = 'translateX(0)';
            });
        };

        window.wlMenuClose = function() {
            var ov    = document.getElementById('wl-overlay');
            var panel = document.getElementById('wl-panel');
            if (!ov || ov.getAttribute('data-open') !== '1') return;
            ov.setAttribute('data-open', '0');
            panel.style.transition = 'transform 0.28s ease-out';
            panel.style.transform  = 'translateX(100%)';
            document.getElementById('wl-icon-menu').style.display  = 'block';
            document.getElementById('wl-icon-close').style.display = 'none';
            setTimeout(function() { ov.style.display = 'none'; }, 300);
        };
    </script>


    {{-- ============ HERO ============ --}}
    <a id="main" tabindex="-1"></a>
    <section class="relative min-h-screen flex flex-col overflow-hidden" style="background: #FFFFFF;">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-50/60 via-white to-orange-50/30 pointer-events-none"></div>
        <div class="absolute -top-60 -right-60 w-[600px] h-[600px] rounded-full bg-primary-100/50 blur-3xl pointer-events-none"></div>
        <div class="absolute -top-40 -left-60 w-[500px] h-[500px] rounded-full bg-orange-50/60 blur-3xl pointer-events-none"></div>

        <div class="h-16 shrink-0"></div>

        <div class="flex-1 flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-10 text-center relative z-10">
            <div class="flex items-center justify-center mb-8 h-8">
                <svg class="staff-anim" width="104" height="32" viewBox="0 0 104 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    {{-- Slightly wavy 5-line staff (dizek) --}}
                    <g stroke="#d9c9f2" stroke-width="1" stroke-linecap="round">
                        <path class="staff-line" d="M0 5 q13 -2.4 26 0 t26 0 t26 0 t26 0"/>
                        <path class="staff-line" d="M0 11.5 q13 -2.4 26 0 t26 0 t26 0 t26 0"/>
                        <path class="staff-line" d="M0 18 q13 -2.4 26 0 t26 0 t26 0 t26 0"/>
                        <path class="staff-line" d="M0 24.5 q13 -2.4 26 0 t26 0 t26 0 t26 0"/>
                        <path class="staff-line" d="M0 31 q13 -2.4 26 0 t26 0 t26 0 t26 0"/>
                    </g>
                    {{-- Sliding + fading notes in the icon colours --}}
                    <g class="staff-note" style="animation-delay:0s">
                        <g transform="translate(0,21)" fill="#9333ea">
                            <ellipse cx="0" cy="0" rx="3.4" ry="2.5" transform="rotate(-22)"/>
                            <rect x="2.7" y="-11.5" width="1.1" height="11.5" rx="0.55"/>
                            <path d="M3.8 -11.5 q4.4 1.5 2.7 5.4 q0.5 -3 -2.7 -3.9 z"/>
                        </g>
                    </g>
                    <g class="staff-note" style="animation-delay:-0.68s">
                        <g transform="translate(0,11.5)" fill="#f97316">
                            <ellipse cx="0" cy="0" rx="3.4" ry="2.5" transform="rotate(-22)"/>
                            <rect x="2.7" y="-11.5" width="1.1" height="11.5" rx="0.55"/>
                            <path d="M3.8 -11.5 q4.4 1.5 2.7 5.4 q0.5 -3 -2.7 -3.9 z"/>
                        </g>
                    </g>
                    <g class="staff-note" style="animation-delay:-1.36s">
                        <g transform="translate(0,24.5)" fill="#a855f7">
                            <ellipse cx="0" cy="0" rx="3.4" ry="2.5" transform="rotate(-22)"/>
                            <rect x="2.7" y="-11.5" width="1.1" height="11.5" rx="0.55"/>
                            <path d="M3.8 -11.5 q4.4 1.5 2.7 5.4 q0.5 -3 -2.7 -3.9 z"/>
                        </g>
                    </g>
                    <g class="staff-note" style="animation-delay:-2.04s">
                        <g transform="translate(0,8)" fill="#9333ea">
                            <ellipse cx="0" cy="0" rx="3.4" ry="2.5" transform="rotate(-22)"/>
                            <rect x="2.7" y="-11.5" width="1.1" height="11.5" rx="0.55"/>
                            <path d="M3.8 -11.5 q4.4 1.5 2.7 5.4 q0.5 -3 -2.7 -3.9 z"/>
                        </g>
                    </g>
                    <g class="staff-note" style="animation-delay:-2.72s">
                        <g transform="translate(0,18)" fill="#f97316">
                            <ellipse cx="0" cy="0" rx="3.4" ry="2.5" transform="rotate(-22)"/>
                            <rect x="2.7" y="-11.5" width="1.1" height="11.5" rx="0.55"/>
                            <path d="M3.8 -11.5 q4.4 1.5 2.7 5.4 q0.5 -3 -2.7 -3.9 z"/>
                        </g>
                    </g>
                </svg>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 mb-8 rounded-full bg-gray-900 text-white text-sm font-semibold shadow-md">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                {{ __('landing.hero_badge') }}
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-[1.08] tracking-tight mb-6">
                {{ __('landing.hero_title_main') }}<br>
                <span class="font-serif italic font-normal gradient-text text-2xl sm:text-3xl lg:text-4xl">{{ __('landing.hero_title_accent') }}</span>
            </h1>

            <p class="hero-lead">
                {{ __('landing.hero_lead') }}
            </p>

            <p class="hero-desc hero-desc-lines text-sm sm:text-lg text-gray-500 max-w-2xl mx-auto mb-8 leading-relaxed">
                {{ __('landing.hero_description_1') }}<br class="hero-br">
                {{ __('landing.hero_description_2') }}<br class="hero-br">
                {{ __('landing.hero_description_3') }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-10">
                @auth
                    <a href="{{ url('/dashboard') }}" class="pulse-ring px-8 py-3.5 text-base font-bold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-xl shadow-primary-600/30 hover:shadow-primary-500/40 hover:-translate-y-0.5">
                        {{ __('landing.hero_cta_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('register') }}" class="pulse-ring px-8 py-3.5 text-base font-bold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-xl shadow-primary-600/30 hover:shadow-primary-500/40 hover:-translate-y-0.5">
                        {{ __('landing.hero_cta_register') }}
                    </a>
                    {{-- Framed like the "Learn more — full guide" button in the Ear
                         Training section, at the hero's own size so it keeps the same
                         height as the register button beside it. --}}
                    {{-- py-3 rather than the register button's py-3.5: the 2px border
                         counts toward the height, so this is what makes the two the
                         same height side by side. --}}
                    <a href="{{ route('login') }}" class="group inline-flex items-center gap-2 px-6 py-3 text-base font-semibold rounded-xl bg-white border-2 border-primary-200 text-primary-700 shadow-md hover:shadow-lg hover:border-primary-300 hover:-translate-y-0.5 transition-all">
                        {{ __('landing.hero_cta_login') }}
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                @endauth
            </div>

        </div>

        {{-- Wide black piano at bottom --}}
        <div class="relative z-10 mx-0 sm:mx-[10%]" x-data="pianoHero()">
            <div class="bg-gray-950 rounded-t-2xl sm:rounded-t-3xl shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-3 border-b border-gray-800">
                    <div class="flex items-center gap-2">
                        <i data-lucide="piano" class="w-4 h-4 text-gray-500"></i>
                        <span class="text-xs text-gray-500 font-medium uppercase tracking-widest">{{ __('landing.hero_piano_label') }}</span>
                    </div>
                    <span class="text-xs font-semibold text-primary-400" x-text="activeNote" x-show="activeNote" x-transition>&nbsp;</span>
                </div>
                <div class="piano-scroll overflow-x-auto" x-ref="pianoScroll">
                    <div class="relative" :style="containerStyle">
                        <div class="flex h-full" :style="containerStyle">
                            <template x-for="key in whites" :key="key.note">
                                <button
                                    @mousedown="playNote(key)"
                                    @touchstart.prevent="playNote(key)"
                                    class="piano-key-white h-full bg-gradient-to-b from-gray-50 to-white border-x border-b border-gray-300/40 rounded-b-sm shadow-sm"
                                    :style="keyFlexStyle"
                                ></button>
                            </template>
                        </div>
                        <template x-for="key in blacks" :key="key.note">
                            <button
                                @mousedown.stop="playNote(key)"
                                @touchstart.prevent.stop="playNote(key)"
                                class="piano-key-black absolute top-0 z-10 rounded-b-md bg-gradient-to-b from-gray-700 to-gray-950 border border-gray-600/40 shadow-lg"
                                :style="'left:' + key.offset + '; width:' + key.width + '; height: 100px;'"
                            ></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============ FEATURES (dark) ============ --}}
    <section id="features" class="dark-zone py-24 sm:py-32 relative overflow-hidden" style="background: #0C0A10;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[500px] h-[500px] bg-primary-600/[0.04] top-20 -right-40"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 reveal">
                <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-400 mb-3 block">{{ __('landing.features_label') }}</span>
                <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-4">
                    {{ __('landing.features_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('landing.features_title_accent') }}</span>
                </h2>
                <p class="sec-desc text-gray-400 max-w-xl mx-auto">{{ __('landing.features_description') }}</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @php
                    // Guests get the page if it's public; auth-only pages send guests to register.
                    $linkFor = function (string $url, bool $requiresAuth = false) {
                        return ($requiresAuth && auth()->guest()) ? route('register') : $url;
                    };
                    $features = [
                        ['icon' => 'user-search', 'fc' => '192,132,252', 'title' => __('landing.feature_teachers_title'), 'desc' => __('landing.feature_teachers_desc'), 'url' => route('teachers.directory'), 'auth' => false],
                        ['icon' => 'video', 'fc' => '251,113,133', 'title' => __('landing.feature_lessons_title'), 'desc' => __('landing.feature_lessons_desc'), 'url' => locale_url('/live-lessons-guide'), 'auth' => false],
                        ['icon' => 'ear', 'fc' => '34,211,238', 'title' => __('landing.feature_ear_title'), 'desc' => __('landing.feature_ear_desc'), 'url' => '#exercises', 'auth' => false],
                        ['icon' => 'clipboard-check', 'fc' => '96,165,250', 'title' => __('landing.feature_assignments_title'), 'desc' => __('landing.feature_assignments_desc'), 'url' => locale_url('/how-it-works'), 'auth' => false],
                        ['icon' => 'gamepad-2', 'fc' => '74,222,128', 'title' => __('landing.feature_games_title'), 'desc' => __('landing.feature_games_desc'), 'url' => route('games.index'), 'auth' => false],
                        ['icon' => 'users', 'fc' => '251,191,36', 'title' => __('landing.feature_community_title'), 'desc' => __('landing.feature_community_desc'), 'url' => auth()->check() ? url('/feed') : locale_url('/community-feed'), 'auth' => false],
                    ];
                @endphp

                @foreach ($features as $i => $f)
                    <a href="{{ $linkFor($f['url'], $f['auth']) }}" class="feature-card-v2 reveal" style="--fc:{{ $f['fc'] }};transition-delay:{{ ($i * 0.05) + 0.05 }}s">
                        <div class="fc-head">
                            <span class="fc-icon"><i data-lucide="{{ $f['icon'] }}"></i></span>
                            <h3 class="fc-title">{{ $f['title'] }}</h3>
                        </div>
                        <p class="fc-desc">{{ $f['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>


    {{-- ============ LIVE ONLINE LESSONS (cream) ============ --}}
    <section id="live-lessons" class="py-24 sm:py-32 relative overflow-hidden" style="background: #FAF7F2;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[500px] h-[500px] bg-primary-200/25 top-20 -right-40"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 reveal">
                <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-600 mb-3 block">{{ __('landing.lessons_label') }}</span>
                <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4">
                    {{ __('landing.lessons_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('landing.lessons_title_accent') }}</span>
                </h2>
                <p class="sec-desc text-gray-500 max-w-xl mx-auto">{{ __('landing.lessons_description') }}</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                {{-- Left: what the room gives you. --}}
                <div class="space-y-4 reveal lp-lessons-list">
                    @php
                        $lessonItems = [
                            ['icon' => 'video', 'color' => 'primary', 'n' => 1],
                            ['icon' => 'smartphone', 'color' => 'rose', 'n' => 2],
                            ['icon' => 'file-music', 'color' => 'blue', 'n' => 3],
                            // n=4 (Music-friendly audio) is deliberately not listed. The
                            // numbers are translation-key suffixes, not positions, so the
                            // ones that stay keep their own copy.
                            ['icon' => 'layout-grid', 'color' => 'amber', 'n' => 5],
                        ];
                    @endphp
                    @foreach ($lessonItems as $item)
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-{{ $item['color'] }}-100 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5 text-{{ $item['color'] }}-600"></i>
                            </div>
                            <div>
                                <h3 class="text-gray-900 font-bold text-base mb-1">{{ __('landing.lessons_item_'.$item['n'].'_title') }}</h3>
                                <p class="lesson-item-desc text-gray-500">{{ __('landing.lessons_item_'.$item['n'].'_desc') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Right: the room itself, with the call to action sitting under it.
                     Stacked (below lg) the room moves above the list and the button
                     stays after it — see the .lp-lessons-* rules. --}}
                <div class="reveal flex flex-col h-full lp-lessons-media" style="transition-delay:0.15s">
                    <div class="lesson-shot rounded-2xl shadow-2xl overflow-hidden lp-lessons-shot">
                        @include('partials.landing.lesson-room-mockup')
                    </div>
                    {{-- flex-1 + items-end is what keeps the button's baseline level with
                         the bottom of the last list item on desktop; the margin is only
                         the floor for when there is no slack to absorb. --}}
                    <div class="flex-1 flex items-end justify-center mt-4 lp-lessons-cta">
                        <a href="{{ locale_url('/live-lessons-guide') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-lg shadow-primary-600/25 hover:-translate-y-0.5 group">
                            {{ __('landing.lessons_cta') }}
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============ STUDENTS & TEACHERS (dark) ============ --}}
    <section id="for-everyone" class="dark-zone py-24 sm:py-32 relative overflow-hidden" style="background: #0C0A10;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-400 mb-3 block">{{ __('landing.roles_label') }}</span>
                <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-4">
                    {{ __('landing.roles_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('landing.roles_title_accent') }}</span>
                </h2>
                <p class="sec-desc text-gray-400 max-w-xl mx-auto">{{ __('landing.roles_description') }}</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <a href="{{ locale_url('/students') }}" class="feature-card block rounded-2xl p-8 group reveal">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-primary-600/15 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i data-lucide="graduation-cap" class="w-7 h-7 text-primary-400"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-xl">{{ __('landing.role_student_title') }}</h3>
                            <p class="text-gray-500 text-sm">{{ __('landing.role_student_subtitle') }}</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_student_item_1') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_student_item_2') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_student_item_3') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_student_item_4') }}</li>
                    </ul>
                </a>

                <a href="{{ locale_url('/teachers') }}" class="feature-card block rounded-2xl p-8 group reveal" style="transition-delay:0.1s">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-accent-500/15 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i data-lucide="users" class="w-7 h-7 text-accent-400"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-xl">{{ __('landing.role_teacher_title') }}</h3>
                            <p class="text-gray-500 text-sm">{{ __('landing.role_teacher_subtitle') }}</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_teacher_item_1') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_teacher_item_2') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_teacher_item_3') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_teacher_item_4') }}</li>
                    </ul>
                </a>

                <a href="{{ locale_url('/schools') }}" class="feature-card block rounded-2xl p-8 group reveal" style="transition-delay:0.2s">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-violet-500/15 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i data-lucide="building-2" class="w-7 h-7 text-violet-400"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-xl">{{ __('landing.role_school_title') }}</h3>
                            <p class="text-gray-500 text-sm">{{ __('landing.role_school_subtitle') }}</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_school_item_1') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_school_item_2') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_school_item_3') }}</li>
                        <li class="flex items-center gap-3 text-sm text-gray-400"><i data-lucide="check-circle" class="w-4 h-4 text-green-400 shrink-0"></i>{{ __('landing.role_school_item_4') }}</li>
                    </ul>
                </a>
            </div>
        </div>
    </section>


    {{-- ============ EXERCISE LIBRARY (cream) ============ --}}
    <section id="exercises" class="py-24 sm:py-32 relative overflow-hidden" style="background: #FAF7F2;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[500px] h-[500px] bg-primary-200/25 bottom-0 -left-40"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 reveal">
                <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-600 mb-3 block">{{ __('landing.exercises_label') }}</span>
                <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4">
                    {{ __('landing.exercises_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('landing.exercises_title_accent') }}</span>
                </h2>
                <p class="sec-desc text-gray-500 max-w-3xl mx-auto">{{ __('landing.exercises_description') }}</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @php
                    // Cards 1 and 3 each stand for two exercise categories; they open the
                    // first of the pair, which is the entry point the app itself uses.
                    // Only /ai-exercises is gated (auth + verified), so it is the one
                    // card that sends a guest to register.
                    $exercises = [
                        ['icon' => 'music-4', 'color' => 'blue-600', 'bg' => 'blue-100', 'bar' => 'from-blue-500 to-blue-400', 'title' => __('landing.ex_intervals_title'), 'desc' => __('landing.ex_intervals_desc'), 'progress' => 55, 'level' => __('app.welcome.level_all'), 'levelColor' => 'primary-700', 'levelBg' => 'primary-100', 'url' => url('/practice/melodic-interval-practice'), 'fc' => '37,99,235', 'auth' => false, 'tool' => false],
                        ['icon' => 'piano', 'color' => 'green-600', 'bg' => 'green-100', 'bar' => 'from-green-500 to-green-400', 'title' => __('landing.ex_scales_title'), 'desc' => __('landing.ex_scales_desc'), 'progress' => 50, 'level' => __('app.welcome.level_all'), 'levelColor' => 'primary-700', 'levelBg' => 'primary-100', 'url' => url('/practice/scale-practice'), 'fc' => '22,163,74', 'auth' => false, 'tool' => false],
                        ['icon' => 'activity', 'color' => 'orange-600', 'bg' => 'orange-100', 'bar' => 'from-accent-500 to-accent-400', 'title' => __('landing.ex_rhythm_title'), 'desc' => __('landing.ex_rhythm_desc'), 'progress' => 70, 'level' => __('app.welcome.level_all'), 'levelColor' => 'primary-700', 'levelBg' => 'primary-100', 'url' => url('/practice/rhythm-practice'), 'fc' => '234,88,12', 'auth' => false, 'tool' => false],
                        ['icon' => 'route', 'color' => 'rose-600', 'bg' => 'rose-100', 'bar' => 'from-rose-500 to-rose-400', 'title' => __('landing.ex_path_title'), 'desc' => __('landing.ex_path_desc'), 'progress' => 40, 'level' => __('app.welcome.level_all'), 'levelColor' => 'primary-700', 'levelBg' => 'primary-100', 'url' => locale_url('/learn'), 'fc' => '225,29,72', 'auth' => false, 'tool' => true],
                        ['icon' => 'sliders-horizontal', 'color' => 'purple-600', 'bg' => 'purple-100', 'bar' => 'from-purple-500 to-purple-400', 'title' => __('landing.ex_setup_title'), 'desc' => __('landing.ex_setup_desc'), 'progress' => 60, 'level' => __('app.welcome.level_adaptive'), 'levelColor' => 'primary-700', 'levelBg' => 'primary-100', 'url' => route('exercise-setup.index'), 'fc' => '147,51,234', 'auth' => false, 'tool' => true],
                        ['icon' => 'sparkles', 'color' => 'amber-600', 'bg' => 'amber-100', 'bar' => 'from-amber-500 to-amber-400', 'title' => __('landing.ex_ai_title'), 'desc' => __('landing.ex_ai_desc'), 'progress' => 80, 'level' => __('landing.ex_badge_premium'), 'levelColor' => 'amber-700', 'levelBg' => 'amber-100', 'url' => route('ai.exercises'), 'fc' => '217,119,6', 'auth' => true, 'tool' => true],
                    ];
                @endphp

                @foreach ($exercises as $i => $ex)
                    <a href="{{ $linkFor($ex['url'], $ex['auth']) }}" @class(['light-card', 'block', 'rounded-2xl', 'p-5', 'group', 'reveal', 'card-tool' => $ex['tool']]) style="--fc:{{ $ex['fc'] }};transition-delay:{{ ($i * 0.05) + 0.05 }}s">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-{{ $ex['bg'] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i data-lucide="{{ $ex['icon'] }}" class="w-5 h-5 text-{{ $ex['color'] }}"></i>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-{{ $ex['levelColor'] }} bg-{{ $ex['levelBg'] }} px-2 py-0.5 rounded-full">{{ $ex['level'] }}</span>
                        </div>
                        <h3 class="text-gray-900 font-bold mb-1">{{ $ex['title'] }}</h3>
                        <p class="card-clamp-3 text-gray-500 leading-relaxed mb-3">{{ $ex['desc'] }}</p>
                        <div class="h-1.5 rounded-full bg-gray-200 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r {{ $ex['bar'] }}" style="width: {{ $ex['progress'] }}%"></div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-10 reveal">
                <a href="{{ locale_url('/how-it-works') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white border-2 border-primary-200 text-primary-700 font-semibold text-sm shadow-md hover:shadow-lg hover:-translate-y-0.5 hover:border-primary-300 transition-all group">
                    {{ __('app.welcome.how_learn_more') }}
                    <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-0.5"></i>
                </a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-lg shadow-primary-600/25 hover:-translate-y-0.5">
                        <i data-lucide="play" class="w-4 h-4"></i>
                        {{ __('app.welcome.exercises_cta_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-lg shadow-primary-600/25 hover:-translate-y-0.5">
                        <i data-lucide="play" class="w-4 h-4"></i>
                        {{ __('app.welcome.exercises_cta_register') }}
                    </a>
                @endauth
            </div>
        </div>
    </section>


    {{-- ============ MUSIC GAMES (dark) ============ --}}
    <section id="games" class="dark-zone py-24 sm:py-32 relative overflow-hidden" style="background: #0C0A10;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[500px] h-[500px] bg-purple-600/[0.05] top-0 left-1/3"></div>
            <div class="section-glow w-[300px] h-[300px] bg-pink-600/[0.04] bottom-10 right-0"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            {{-- Three children, not two: the heading, the mockup and the game list are
                 separate cells so that stacked (below lg) they read heading → mockup →
                 list. From lg up .lp-split-grid puts the list back under the heading in
                 column one and spans the mockup down column two, which is the two-column
                 layout this section has always had. --}}
            <div class="grid lg:grid-cols-2 gap-12 items-center lp-split-grid">

                {{-- Label + heading + description --}}
                <div class="reveal min-w-0">
                    <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-400 mb-3 block">{{ __('app.welcome.games_label') }}</span>
                    <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-4">
                        {{ __('landing.games_title_main') }}<br>
                        <span class="font-serif italic font-normal gradient-text">{{ __('landing.games_title_accent') }}</span>
                    </h2>
                    <p class="sec-desc text-gray-400 leading-relaxed mb-8">
                        {{ __('landing.games_description') }}
                    </p>

                    @php
                        $landingGames = [
                            ['name' => __('app.welcome.game_note_rush_name'),      'icon' => 'zap',                'color' => 'text-yellow-400',  'bg' => 'bg-yellow-500/15',  'slug' => 'note-rush'],
                            ['name' => __('app.welcome.game_melody_memory_name'),  'icon' => 'music',              'color' => 'text-purple-400',  'bg' => 'bg-purple-500/15',  'slug' => 'melody-memory'],
                            ['name' => __('app.welcome.game_interval_blitz_name'),'icon' => 'timer',              'color' => 'text-sky-400',     'bg' => 'bg-sky-500/15',     'slug' => 'interval-blitz'],
                            ['name' => __('app.welcome.game_chord_clash_name'),    'icon' => 'layers',             'color' => 'text-rose-400',    'bg' => 'bg-rose-500/15',    'slug' => 'chord-clash'],
                            ['name' => __('app.welcome.game_note_fall_name'),      'icon' => 'arrow-down-to-line', 'color' => 'text-emerald-400', 'bg' => 'bg-emerald-500/15', 'slug' => 'note-fall'],
                            ['name' => __('app.welcome.game_note_catcher_name'),   'icon' => 'move-horizontal',    'color' => 'text-violet-400',  'bg' => 'bg-violet-500/15',  'slug' => 'note-catcher'],
                        ];
                    @endphp
                </div>

                {{-- Note Fall game mockup + button below. Second in the source so the
                     stacked order is heading → mockup → list; lg puts it in column two. --}}
                <div class="reveal flex flex-col gap-4 min-w-0 lp-split-media" style="transition-delay:0.15s">

                    {{-- Note Fall mockup --}}
                    <a href="{{ url('/games/note-fall') }}" class="relative overflow-hidden rounded-2xl block group lp-games-shot">
                        <div class="absolute inset-0 rounded-2xl blur-2xl pointer-events-none" style="background: radial-gradient(ellipse at 60% 40%, rgba(52,211,153,0.08) 0%, rgba(168,85,247,0.06) 60%, transparent 100%);"></div>

                        <div class="relative rounded-2xl overflow-hidden shadow-2xl select-none" style="background:#0f0a1e; border:1px solid rgba(255,255,255,0.1);">

                            {{-- Header bar --}}
                            <div class="flex items-center justify-between px-3 py-3" style="background: rgba(255,255,255,0.03); border-bottom:1px solid rgba(255,255,255,0.08);">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" style="background: linear-gradient(135deg,#10b981,#059669);">
                                        <i data-lucide="arrow-down-to-line" class="w-4 h-4 text-white"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-white font-bold text-sm leading-none truncate">{{ __('app.welcome.game_note_fall_name') }}</div>
                                        <div class="text-gray-500 text-xs mt-0.5">{{ __('app.welcome.games_mockup_level') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <div class="flex gap-0.5">
                                        <span class="text-red-400 text-sm">&hearts;</span>
                                        <span class="text-gray-600 text-sm">&hearts;</span>
                                        <span class="text-gray-600 text-sm">&hearts;</span>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-gray-500 text-[9px] uppercase tracking-wider">{{ __('app.welcome.games_mockup_score') }}</div>
                                        <div class="text-white font-black text-sm leading-none">0</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-gray-500 text-[9px] uppercase tracking-wider">{{ __('app.welcome.games_mockup_streak') }}</div>
                                        <div class="text-white font-black text-sm leading-none">0</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Game area: falling notes --}}
                            <div class="relative overflow-hidden" style="background:#080510; height:200px;">
                                @php
                                $fallingNotes = [
                                    ['left'=>'32%',  'top'=>'10%', 'label'=>'E'],
                                    ['left'=>'55%',  'top'=>'25%', 'label'=>'G'],
                                    ['left'=>'20%',  'top'=>'44%', 'label'=>'D'],
                                    ['left'=>'68%',  'top'=>'35%', 'label'=>'B'],
                                    ['left'=>'44%',  'top'=>'58%', 'label'=>'F'],
                                    ['left'=>'14%',  'top'=>'70%', 'label'=>'A'],
                                ];
                                @endphp
                                @foreach ($fallingNotes as $fn)
                                <div class="absolute flex flex-col items-center" style="left:{{ $fn['left'] }}; top:{{ $fn['top'] }};">
                                    <svg aria-hidden="true" width="36" height="30" viewBox="0 0 40 34" fill="none">
                                        <line x1="4" y1="6"  x2="36" y2="6"  stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                                        <line x1="4" y1="12" x2="36" y2="12" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                                        <line x1="4" y1="18" x2="36" y2="18" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                                        <line x1="4" y1="24" x2="36" y2="24" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                                        <line x1="27" y1="27" x2="27" y2="6" stroke="rgba(255,255,255,0.7)" stroke-width="1.5"/>
                                        <ellipse cx="20" cy="28" rx="7" ry="5" fill="rgba(255,255,255,0.85)" transform="rotate(-15 20 28)"/>
                                    </svg>
                                </div>
                                @endforeach

                                {{-- Active note near bottom --}}
                                <div class="absolute flex flex-col items-center" style="left:24%; top:74%;">
                                    <svg aria-hidden="true" width="36" height="30" viewBox="0 0 40 34" fill="none">
                                        <line x1="4" y1="6"  x2="36" y2="6"  stroke="rgba(52,211,153,0.6)" stroke-width="1.2"/>
                                        <line x1="4" y1="12" x2="36" y2="12" stroke="rgba(52,211,153,0.6)" stroke-width="1.2"/>
                                        <line x1="4" y1="18" x2="36" y2="18" stroke="rgba(52,211,153,0.6)" stroke-width="1.2"/>
                                        <line x1="4" y1="24" x2="36" y2="24" stroke="rgba(52,211,153,0.6)" stroke-width="1.2"/>
                                        <line x1="27" y1="27" x2="27" y2="6" stroke="rgba(52,211,153,0.9)" stroke-width="1.5"/>
                                        <ellipse cx="20" cy="28" rx="7" ry="5" fill="rgba(52,211,153,0.95)" transform="rotate(-15 20 28)"/>
                                    </svg>
                                    <div class="w-full h-px mt-0.5" style="background: rgba(52,211,153,0.4); box-shadow:0 0 6px rgba(52,211,153,0.5);"></div>
                                </div>
                            </div>

                            {{-- Piano keyboard (8 beyaz tuş, doğru siyah tuş pozisyonları) --}}
                            <div class="relative" style="background:#1a1030; padding: 5px 5px 0; border-top:2px solid rgba(255,255,255,0.08);">
                                @php $pianoNotes = ['C','D','E','F','G','A','B','C']; @endphp
                                <div class="flex gap-[2px]" style="height:60px;">
                                    @foreach ($pianoNotes as $k => $pn)
                                    <div class="flex-1 rounded-b-md flex items-end justify-center pb-1 relative"
                                         style="background: linear-gradient(180deg,#f8f8f8 0%,#ffffff 100%); border:1px solid rgba(0,0,0,0.15); box-shadow: inset 0 -2px 4px rgba(0,0,0,0.1){{ $k === 2 ? ', 0 0 10px rgba(52,211,153,0.4)' : '' }};"
                                    >
                                        <span class="text-[8px] font-bold" style="color:rgba(0,0,0,0.4);">{{ $pn }}</span>
                                        @if ($k === 2)
                                        <div class="absolute inset-0 rounded-b-md" style="background: linear-gradient(180deg, rgba(52,211,153,0.15) 0%, rgba(52,211,153,0.05) 100%);"></div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                {{-- Black keys: pct=12.5%, left = pos*12.5 + 12.5*0.65, width = 12.5*0.58 --}}
                                <div class="absolute top-[5px] left-[5px] right-[5px] pointer-events-none" style="height:38px;">
                                    @php
                                    $mockBlackKeys = [
                                        ['left'=>'8.1%'],   // C#
                                        ['left'=>'20.6%'],  // D#
                                        ['left'=>'45.6%'],  // F#
                                        ['left'=>'58.1%'],  // G#
                                        ['left'=>'70.6%'],  // A#
                                    ];
                                    @endphp
                                    @foreach ($mockBlackKeys as $bk)
                                    <div class="absolute rounded-b-sm" style="
                                        left: {{ $bk['left'] }};
                                        width: 7.3%;
                                        height: 100%;
                                        background: linear-gradient(180deg,#2a1a4a 0%,#0f0820 100%);
                                        border:1px solid rgba(255,255,255,0.05);
                                    "></div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </a>

                    {{-- Explore All Games button --}}
                    <div class="flex justify-end mt-8 lp-games-cta">
                        <a href="{{ route('games.index') }}" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-lg shadow-primary-600/25 hover:-translate-y-0.5">
                            <i data-lucide="gamepad-2" class="w-4 h-4"></i>
                            {{ __('app.welcome.games_cta_explore') }}
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                </div>

                {{-- The six games, two per row. Last in the source, so stacked it reads
                     after the mockup; lg returns it under the heading in column one. --}}
                <div class="grid grid-cols-2 gap-3 reveal lp-split-list">
                    @foreach ($landingGames as $g)
                    <a href="{{ url('/games/'.$g['slug']) }}" class="flex items-center gap-3 group min-w-0">
                        <div class="w-10 h-10 rounded-xl {{ $g['bg'] }} flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                            <i data-lucide="{{ $g['icon'] }}" class="w-5 h-5 {{ $g['color'] }}"></i>
                        </div>
                        <h4 class="text-white font-semibold text-sm leading-snug truncate group-hover:text-purple-300 transition-colors">{{ $g['name'] }}</h4>
                    </a>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    {{-- ============ PRICING (cream) ============ --}}
    <section id="pricing" class="py-24 sm:py-32 relative overflow-hidden" style="background: #FAF7F2;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[500px] h-[500px] bg-primary-200/20 top-20 right-0"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 reveal">
                <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-600 mb-3 block">{{ __('app.welcome.pricing_label') }}</span>
                <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4">
                    {{ __('app.welcome.pricing_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('app.welcome.pricing_title_accent') }}</span>
                </h2>
                <p class="sec-desc text-gray-500 max-w-xl mx-auto">{{ __('app.welcome.pricing_description') }}</p>
            </div>

            {{-- Equal-height grid --}}
            <div class="grid md:grid-cols-3 gap-6 items-stretch">

                {{-- FREE --}}
                <div class="light-card rounded-2xl reveal flex flex-col h-full" style="transition-delay:0.05s; padding:24px;">
                    <div class="mb-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold uppercase tracking-wider mb-3">
                            <i data-lucide="gift" class="w-3.5 h-3.5"></i> {{ __('app.welcome.plan_free_badge') }}
                        </div>
                        <div class="flex items-end gap-1 mb-1">
                            <span class="text-4xl font-extrabold text-gray-900">{{ __('app.welcome.plan_free_price') }}</span>
                            <span class="text-gray-400 text-sm mb-1.5">{{ __('app.welcome.plan_free_period') }}</span>
                        </div>
                        <p class="text-gray-500 text-sm">{{ __('app.welcome.plan_free_tagline') }}</p>
                    </div>

                    <ul class="space-y-2.5 flex-1">
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span><strong class="text-gray-800">{{ __('app.welcome.plan_free_feat_1_strong') }}</strong> {{ __('app.welcome.plan_free_feat_1_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span><strong class="text-gray-800">{{ __('app.welcome.plan_free_feat_2_strong') }}</strong> {{ __('app.welcome.plan_free_feat_2_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_free_feat_3_pre') }} <strong class="text-gray-800">{{ __('app.welcome.plan_free_feat_3_strong') }}</strong> {{ __('app.welcome.plan_free_feat_3_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_free_feat_4_pre') }}<br><strong class="text-gray-800">{{ __('app.welcome.plan_free_feat_4_strong') }}</strong></span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_free_feat_5_pre') }} <strong class="text-gray-800">{{ __('app.welcome.plan_free_feat_5_strong') }}</strong></span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('landing.plan_free_feat_6_pre') }} <strong class="text-gray-800">{{ __('landing.plan_free_feat_6_strong') }}</strong> {{ __('landing.plan_free_feat_6_rest') }}</span>
                        </li>
                    </ul>

                    <div class="flex flex-col gap-2.5 mt-6">
                        @auth
                        <a href="{{ url('/dashboard') }}" class="block w-full text-center px-5 py-2.5 text-sm font-semibold rounded-xl transition-all free-cta" style="color:#6d28d9;background:#f3e8ff;border:1px solid rgba(147,51,234,0.28)">
                            {{ __('app.welcome.plan_free_cta_dashboard') }}
                        </a>
                        @else
                        <a href="{{ route('register') }}" class="block w-full text-center px-5 py-2.5 text-sm font-semibold rounded-xl transition-all free-cta" style="color:#6d28d9;background:#f3e8ff;border:1px solid rgba(147,51,234,0.28)">
                            {{ __('app.welcome.plan_free_cta_register') }}
                        </a>
                        @endauth
                        <a href="{{ locale_url('/pricing') }}" class="free-cta-ghost block w-full text-center px-5 py-2.5 text-sm font-semibold rounded-xl transition-all border border-gray-200/60">
                            {{ __('app.welcome.plan_learn_more') }} <i data-lucide="arrow-right" class="w-3.5 h-3.5 inline ml-1"></i>
                        </a>
                    </div>
                </div>

                {{-- PREMIUM --}}
                <div class="relative rounded-2xl reveal flex flex-col h-full"
                     style="transition-delay:0.1s; background:#1a0a30; border:2px solid rgba(147,51,234,0.5); box-shadow:0 24px 64px -12px rgba(147,51,234,0.2); padding:24px; margin-top:-16px; margin-bottom:-16px;">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-10">
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold text-white shadow-lg" style="background:linear-gradient(135deg,#9333ea,#f97316);">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i> {{ __('app.welcome.plan_popular_badge') }}
                        </span>
                    </div>

                    <div class="h-6"></div>{{-- space for badge --}}

                    <div class="mb-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-3" style="background:rgba(147,51,234,0.15);color:#c084fc;">
                            <i data-lucide="zap" class="w-3.5 h-3.5"></i> {{ __('app.welcome.plan_premium_badge') }}
                        </div>
                        <div class="flex items-end gap-1 mb-1">
                            <span class="text-4xl font-extrabold text-white">{{ __('app.welcome.plan_premium_price') }}</span>
                            <span class="text-gray-400 text-sm mb-1.5">{{ __('app.welcome.plan_premium_period') }}</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-2" style="background:rgba(249,115,22,0.15);color:#fb923c;">
                            <i data-lucide="tag" class="w-3 h-3"></i> {{ __('app.welcome.plan_premium_discount') }}
                        </div>
                        <p class="text-gray-400 text-sm">{{ __('landing.plan_premium_tagline') }}</p>
                    </div>

                    <ul class="space-y-2.5 flex-1">
                        <li class="flex items-start gap-3 text-sm text-gray-300">
                            <i data-lucide="check-circle" class="w-4 h-4 text-primary-400 shrink-0 mt-0.5"></i>
                            <span><strong class="text-white">{{ __('app.welcome.plan_premium_feat_1_strong') }}</strong> {{ __('app.welcome.plan_premium_feat_1_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-300">
                            <i data-lucide="check-circle" class="w-4 h-4 text-primary-400 shrink-0 mt-0.5"></i>
                            <span><strong class="text-white">{{ __('app.welcome.plan_premium_feat_2_strong') }}</strong> {{ __('app.welcome.plan_premium_feat_2_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-300">
                            <i data-lucide="check-circle" class="w-4 h-4 text-primary-400 shrink-0 mt-0.5"></i>
                            <span><strong class="text-white">{{ __('app.welcome.plan_premium_feat_3_strong') }}</strong> {{ __('app.welcome.plan_premium_feat_3_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-300">
                            <i data-lucide="check-circle" class="w-4 h-4 text-primary-400 shrink-0 mt-0.5"></i>
                            <span><strong class="text-white">{{ __('app.welcome.plan_premium_feat_4_strong') }}</strong> {{ __('app.welcome.plan_premium_feat_4_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-300">
                            <i data-lucide="check-circle" class="w-4 h-4 text-primary-400 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_premium_feat_5_pre') }} <strong class="text-white">{{ __('app.welcome.plan_premium_feat_5_strong') }}</strong></span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-300">
                            <i data-lucide="check-circle" class="w-4 h-4 text-primary-400 shrink-0 mt-0.5"></i>
                            <span>{{ __('landing.plan_free_feat_6_pre') }} <strong class="text-white">{{ __('landing.plan_free_feat_6_strong') }}</strong> {{ __('landing.plan_free_feat_6_rest') }}</span>
                        </li>
                    </ul>

                    <div class="flex flex-col gap-2.5 mt-6">
                        @auth
                        <a href="{{ route('checkout.show') }}" class="block w-full text-center px-5 py-2.5 text-sm font-bold text-white rounded-xl transition-all hover:-translate-y-0.5 hover:opacity-90 shadow-xl" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">
                            {{ __('app.welcome.plan_premium_cta_dashboard') }}
                        </a>
                        @else
                        <a href="{{ route('register') }}" class="block w-full text-center px-5 py-2.5 text-sm font-bold text-white rounded-xl transition-all hover:-translate-y-0.5 hover:opacity-90 shadow-xl" style="background:linear-gradient(135deg,#9333ea,#7c3aed);">
                            {{ __('app.welcome.plan_premium_cta_register') }}
                        </a>
                        @endauth
                        <a href="{{ locale_url('/pricing/teachers-and-schools') }}" class="block w-full text-center px-5 py-2.5 text-sm font-semibold rounded-xl transition-all border" style="color:#c084fc;background:rgba(147,51,234,0.08);border-color:rgba(147,51,234,0.25);">
                            {{ __('app.welcome.plan_teachers_badge') }} <i data-lucide="arrow-right" class="w-3.5 h-3.5 inline ml-1"></i>
                        </a>
                    </div>
                </div>

                {{-- TEACHERS & SCHOOLS — no icon strip --}}
                <div class="light-card rounded-2xl reveal flex flex-col h-full" style="transition-delay:0.15s; padding:24px;">
                    <div class="mb-5">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-3" style="background:rgba(249,115,22,0.1);color:#ea580c;">
                            <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i> {{ __('app.welcome.plan_teachers_badge') }}
                        </div>
                        <div class="flex items-end gap-1 mb-1">
                            <span class="text-4xl font-extrabold text-gray-900">{{ __('app.welcome.plan_teachers_price') }}</span>
                            <span class="text-gray-400 text-sm mb-1.5">{{ __('app.welcome.plan_teachers_period') }}</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-2" style="background:rgba(234,88,12,0.1);color:#ea580c;">
                            <i data-lucide="tag" class="w-3 h-3"></i> {{ __('app.welcome.plan_teachers_discount') }}
                        </div>
                        <p class="text-gray-500 text-sm">{{ __('app.welcome.plan_teachers_tagline') }}</p>
                    </div>

                    <ul class="space-y-2.5 flex-1">
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-accent-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_teachers_feat_1_pre') }} <strong class="text-gray-800">{{ __('app.welcome.plan_teachers_feat_1_strong') }}</strong> {{ __('app.welcome.plan_teachers_feat_1_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-accent-500 shrink-0 mt-0.5"></i>
                            <span><strong class="text-gray-800">{{ __('app.welcome.plan_teachers_feat_2_strong') }}</strong> {{ __('app.welcome.plan_teachers_feat_2_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-accent-500 shrink-0 mt-0.5"></i>
                            <span><strong class="text-gray-800">{{ __('app.welcome.plan_teachers_feat_3_strong') }}</strong> {{ __('app.welcome.plan_teachers_feat_3_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-accent-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_teachers_feat_4_pre') }} <strong class="text-gray-800">{{ __('app.welcome.plan_teachers_feat_4_strong') }}</strong> {{ __('app.welcome.plan_teachers_feat_4_rest') }}</span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-accent-500 shrink-0 mt-0.5"></i>
                            <span>{{ __('app.welcome.plan_teachers_feat_5_pre') }} <strong class="text-gray-800">{{ __('app.welcome.plan_teachers_feat_5_strong') }}</strong></span>
                        </li>
                        <li class="flex items-start gap-3 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-500 shrink-0 mt-0.5"></i>
                            <span><strong class="text-gray-800">{{ __('landing.plan_teachers_feat_6_strong') }}</strong> {{ __('landing.plan_teachers_feat_6_rest', ['hours' => config('plans.live_lessons.monthly_hours')]) }}</span>
                        </li>
                    </ul>

                    <div class="flex flex-col gap-2.5 mt-6">
                        {{-- Teacher/School plans are role-specific; send everyone to the dedicated
                             Teachers & Schools page where the CTA funnels into the right account. --}}
                        <a href="{{ locale_url('/pricing/teachers-and-schools') }}" class="block w-full text-center px-5 py-2.5 text-sm font-bold text-white rounded-xl transition-all hover:-translate-y-0.5 hover:opacity-90 shadow-lg" style="background:linear-gradient(135deg,#ea580c,#f97316);">
                            {{ __('app.welcome.plan_teachers_cta_start') }}
                        </a>
                        <a href="{{ locale_url('/pricing/teachers-and-schools') }}" class="block w-full text-center px-5 py-2.5 text-sm font-semibold text-accent-600 bg-orange-50 hover:bg-orange-100 rounded-xl transition-all border border-orange-200/60">
                            {{ __('app.welcome.plan_teachers_cta_learn') }} <i data-lucide="arrow-right" class="w-3.5 h-3.5 inline ml-1"></i>
                        </a>
                    </div>
                </div>

            </div>

            <p class="text-center text-gray-400 text-sm mt-8 reveal">
                {{ __('app.welcome.pricing_footnote') }}
            </p>
        </div>
    </section>


    {{-- ============ VIRTUAL PIANO SHOWCASE (dark) ============ --}}
    <section id="piano" class="dark-zone pt-24 sm:pt-32 pb-[80px] relative overflow-hidden" style="background: #0C0A10;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[400px] h-[400px] bg-accent-500/[0.03] top-20 right-0"></div>
        </div>

        {{-- Below lg these two wrappers collapse so the keyboard can sit between the
             heading and the list — see the .lp-piano-* rules. --}}
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative mb-[88px] lp-piano-top">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-x-[148px] items-start lp-piano-grid">
                <div class="reveal lp-piano-head">
                    <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-400 mb-3 block">{{ __('app.welcome.piano_label') }}</span>
                    <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-4">
                        {{ __('app.welcome.piano_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('app.welcome.piano_title_accent') }}</span>
                    </h2>
                    <p class="sec-desc text-gray-400 leading-relaxed">
                        {{ __('landing.piano_description') }}
                    </p>
                </div>

                <div class="reveal flex flex-col gap-6 lp-piano-list" style="transition-delay:0.15s">
                    <div class="flex justify-end">
                        <a href="{{ locale_url('/piano-studio') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-accent-500 hover:bg-accent-400 text-white text-sm font-semibold transition-all shadow-lg shadow-accent-500/25 hover:shadow-accent-400/30 hover:-translate-y-0.5 group">
                            {{ __('app.welcome.piano_studio_label') }}
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5"></i>
                        </a>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-accent-500/15 flex items-center justify-center shrink-0">
                                <i data-lucide="volume-2" class="w-5 h-5 text-accent-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold text-sm">{{ __('app.welcome.piano_sound_title') }}</h4>
                                <p class="text-gray-500 text-sm">{{ __('app.welcome.piano_sound_desc') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary-600/15 flex items-center justify-center shrink-0">
                                <i data-lucide="music-2" class="w-5 h-5 text-primary-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold text-sm">{{ __('app.welcome.piano_recognition_title') }}</h4>
                                <p class="text-gray-500 text-sm">{{ __('app.welcome.piano_recognition_desc') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-green-500/15 flex items-center justify-center shrink-0">
                                <i data-lucide="eye" class="w-5 h-5 text-green-400"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold text-sm">{{ __('app.welcome.piano_visual_title') }}</h4>
                                <p class="text-gray-500 text-sm">{{ __('app.welcome.piano_visual_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 mx-0 sm:mx-[10%] lp-piano-keys" x-data="pianoSection()">
            <div class="bg-gray-950 rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-gray-700/50">
                <div class="flex items-center justify-between px-5 py-3 border-b border-gray-800">
                    <div class="flex items-center gap-2">
                        <i data-lucide="piano" class="w-4 h-4 text-gray-500"></i>
                        <span class="text-xs text-gray-500 font-medium uppercase tracking-widest">{{ __('app.welcome.piano_studio_label') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        <span class="text-xs text-gray-500">{{ __('app.welcome.piano_connected') }}</span>
                        <span class="text-xs font-semibold text-primary-400 ml-1" x-text="activeNote" x-show="activeNote" x-transition>&nbsp;</span>
                    </div>
                </div>
                <div class="piano-scroll overflow-x-auto" x-ref="pianoScroll">
                    <div class="relative" :style="containerStyle">
                        <div class="flex h-full" :style="containerStyle">
                            <template x-for="key in whites" :key="key.note">
                                <button
                                    @mousedown="playNote(key)"
                                    @touchstart.prevent="playNote(key)"
                                    class="piano-key-white h-full bg-gradient-to-b from-gray-50 to-white border-x border-b border-gray-300/40 rounded-b-sm shadow-sm"
                                    :style="keyFlexStyle"
                                ></button>
                            </template>
                        </div>
                        <template x-for="key in blacks" :key="key.note">
                            <button
                                @mousedown.stop="playNote(key)"
                                @touchstart.prevent.stop="playNote(key)"
                                class="piano-key-black absolute top-0 z-10 rounded-b-md bg-gradient-to-b from-gray-700 to-gray-950 border border-gray-600/40 shadow-lg"
                                :style="'left:' + key.offset + '; width:' + key.width + '; height: 100px;'"
                            ></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ============ CLOSING: AI, PROGRESS & SIGN-UP (cream) ============ --}}
    {{--
        Replaces the old AI-tutor, Statistics and final-CTA sections. They made the
        same promise three times over, at the point in the page where the reader has
        already seen it; one section states it once and asks for the sign-up.
    --}}
    <section id="closing" class="py-24 sm:py-32 relative overflow-hidden" style="background: #FAF7F2;">
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="section-glow w-[500px] h-[500px] bg-primary-200/20 top-20 left-1/4"></div>
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-gradient-to-t from-primary-200/30 via-primary-100/10 to-transparent rounded-full blur-3xl"></div>
            <span class="floating-note absolute text-primary-400/25 text-4xl" style="left:10%;animation-duration:10s;top:72%">&#9835;</span>
            <span class="floating-note absolute text-accent-500/20 text-3xl" style="left:30%;animation-duration:12s;top:82%">&#9834;</span>
            <span class="floating-note absolute text-primary-400/20 text-5xl" style="right:15%;animation-duration:14s;top:64%">&#119070;</span>
            <span class="floating-note absolute text-accent-500/20 text-3xl" style="right:35%;animation-duration:9s;top:78%">&#9839;</span>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 reveal">
                <span class="sec-label font-bold uppercase tracking-[0.2em] text-primary-600 mb-3 block">{{ __('landing.closing_label') }}</span>
                <h2 class="sec-h2 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-4">
                    {{ __('landing.closing_title_main') }}<br><span class="font-serif italic font-normal gradient-text">{{ __('landing.closing_title_accent') }}</span>
                </h2>
                <p class="sec-desc text-gray-500 max-w-xl mx-auto">{{ __('landing.closing_description') }}</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-10 items-center">
                {{-- The dashboard keeps its dark skin on the cream section: it reads as
                     a shot of the product rather than another card. --}}
                <a href="{{ $linkFor(route('progress'), true) }}" class="dark-zone dashboard-preview reveal block rounded-2xl p-5 shadow-2xl" style="background:#14111C;border:1px solid rgba(255,255,255,0.07)">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
                        @php
                            $stats = [
                                ['icon' => 'play-circle', 'color' => 'primary-400', 'bg' => 'primary-600/15', 'value' => '2,847', 'label' => __('app.welcome.stat_sessions')],
                                ['icon' => 'clock', 'color' => 'accent-400', 'bg' => 'accent-500/15', 'value' => '1,420h', 'label' => __('app.welcome.stat_hours')],
                                ['icon' => 'flame', 'color' => 'amber-400', 'bg' => 'amber-500/15', 'value' => '14', 'label' => __('app.welcome.stat_streak')],
                                ['icon' => 'award', 'color' => 'green-400', 'bg' => 'green-500/15', 'value' => '28', 'label' => __('app.welcome.stat_achievements')],
                            ];
                        @endphp
                        @foreach ($stats as $s)
                            <div class="bg-white/[0.03] rounded-xl p-3 border border-white/5">
                                <div class="w-8 h-8 rounded-lg bg-{{ $s['bg'] }} flex items-center justify-center mb-2">
                                    <i data-lucide="{{ $s['icon'] }}" class="w-4 h-4 text-{{ $s['color'] }}"></i>
                                </div>
                                <div class="text-xl font-bold text-white">{{ $s['value'] }}</div>
                                <div class="text-xs text-gray-500">{{ $s['label'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-white/[0.03] rounded-xl p-5 border border-white/5" x-data="{ visible: false }" x-intersect.once="visible = true">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-semibold text-white">{{ __('app.welcome.stat_weekly_progress') }}</span>
                            <span class="text-xs text-gray-500">{{ __('app.welcome.stat_accuracy_subtitle') }}</span>
                        </div>
                        <div class="flex items-end justify-between gap-2 h-32">
                            @php $days = [['d' => __('app.welcome.day_mon'), 'h' => 65], ['d' => __('app.welcome.day_tue'), 'h' => 78], ['d' => __('app.welcome.day_wed'), 'h' => 72], ['d' => __('app.welcome.day_thu'), 'h' => 88], ['d' => __('app.welcome.day_fri'), 'h' => 82], ['d' => __('app.welcome.day_sat'), 'h' => 95], ['d' => __('app.welcome.day_sun'), 'h' => 90]]; @endphp
                            @foreach ($days as $di => $day)
                                <div class="flex-1 flex flex-col items-center gap-1">
                                    <div class="w-full rounded-t-md bg-gradient-to-t from-primary-600 to-primary-400 chart-bar" :class="visible ? 'visible' : ''" style="height: {{ $day['h'] }}%; animation-delay: {{ $di * 0.1 }}s;"></div>
                                    <span class="text-[10px] text-gray-500">{{ $day['d'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </a>

                <div class="space-y-4 reveal" style="transition-delay:0.1s">
                    @php
                        $closingItems = [
                            ['icon' => 'message-square', 'color' => 'primary', 'url' => $linkFor(route('ai-chat.index'), true), 'n' => 1],
                            ['icon' => 'route', 'color' => 'orange', 'url' => $linkFor(locale_url('/learn'), true), 'n' => 2],
                            ['icon' => 'bar-chart-3', 'color' => 'green', 'url' => $linkFor(route('progress'), true), 'n' => 3],
                        ];
                    @endphp
                    @foreach ($closingItems as $item)
                        <a href="{{ $item['url'] }}" class="light-card block rounded-2xl p-6 group">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-{{ $item['color'] }}-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                    <i data-lucide="{{ $item['icon'] }}" class="w-6 h-6 text-{{ $item['color'] }}-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-gray-900 font-bold mb-1">{{ __('landing.closing_item_'.$item['n'].'_title') }}</h3>
                                    <p class="card-clamp-3 text-gray-500 leading-relaxed">{{ __('landing.closing_item_'.$item['n'].'_desc') }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- The page's last ask. --}}
            <div class="text-center mt-16 reveal">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-primary-600 to-accent-500 flex items-center justify-center mb-6 shadow-xl shadow-primary-600/20 pulse-ring">
                    <i data-lucide="headphones" class="w-8 h-8 text-white"></i>
                </div>
                <p class="text-gray-900 font-bold text-lg mb-8">{{ __('landing.closing_cta_line') }}</p>

                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 text-base font-bold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-xl shadow-primary-600/30 hover:shadow-primary-500/40 hover:-translate-y-0.5">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        {{ __('app.welcome.cta_dashboard') }}
                    </a>
                @else
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-8">
                        <a href="{{ route('register') }}" class="pulse-ring inline-flex items-center gap-2 px-8 py-4 text-base font-bold text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-500 hover:to-primary-600 transition-all shadow-xl shadow-primary-600/30 hover:shadow-primary-500/40 hover:-translate-y-0.5">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                            {{ __('app.welcome.cta_register') }}
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-4 text-base font-medium text-gray-600 hover:text-gray-900 transition-colors">
                            <i data-lucide="log-in" class="w-5 h-5"></i>
                            {{ __('app.welcome.cta_signin') }}
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-6 text-sm text-gray-500">
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-green-500"></i>{{ __('app.welcome.cta_perk_free') }}</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-green-500"></i>{{ __('app.welcome.cta_perk_nocard') }}</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-green-500"></i>{{ __('app.welcome.cta_perk_ai') }}</span>
                    </div>
                @endauth
            </div>
        </div>
    </section>


    {{-- ============ FOOTER ============ --}}
    {{-- The shared footer, with this page's own tighter list spacing applied by the
         `.dark-zone` rules in the style block above. --}}
    <div class="dark-zone">
        @include('partials.footer')
    </div>


    {{-- ============ SCRIPTS ============ --}}
    <script>
        // Lucide is deferred; it has executed by the time DOMContentLoaded fires.
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());

        // Tone.js (~200KB) is only needed once a piano key is played — load on demand.
        let tonePromise = null;
        function loadTone() {
            if (!tonePromise) {
                tonePromise = new Promise((resolve, reject) => {
                    const s = document.createElement('script');
                    s.src = 'https://cdnjs.cloudflare.com/ajax/libs/tone/15.3.5/Tone.js';
                    s.crossOrigin = 'anonymous';
                    s.referrerPolicy = 'no-referrer';
                    s.onload = resolve;
                    s.onerror = () => { tonePromise = null; reject(new Error('Tone.js failed to load')); };
                    document.head.appendChild(s);
                });
            }
            return tonePromise;
        }

        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => observer.observe(el));

        const chartBars = document.querySelectorAll('.chart-bar');
        const chartObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.2 });
        chartBars.forEach(el => chartObserver.observe(el));

        function pianoSection() {
            const whiteDefs = [
                {note:'C3'},{note:'D3'},{note:'E3'},{note:'F3'},{note:'G3'},{note:'A3'},{note:'B3'},
                {note:'C4'},{note:'D4'},{note:'E4'},{note:'F4'},{note:'G4'},{note:'A4'},{note:'B4'},
                {note:'C5'},{note:'D5'},{note:'E5'},{note:'F5'},{note:'G5'},{note:'A5'},{note:'B5'},
            ];
            const blackDefs = [
                {note:'C#3',pos:0},{note:'D#3',pos:1},{note:'F#3',pos:3},{note:'G#3',pos:4},{note:'A#3',pos:5},
                {note:'C#4',pos:7},{note:'D#4',pos:8},{note:'F#4',pos:10},{note:'G#4',pos:11},{note:'A#4',pos:12},
                {note:'C#5',pos:14},{note:'D#5',pos:15},{note:'F#5',pos:17},{note:'G#5',pos:18},{note:'A#5',pos:19},
            ];
            const n = whiteDefs.length;
            const pct = 100 / n;
            const blacks = blackDefs.map(b => ({
                note: b.note,
                offset: (b.pos * pct + pct * 0.65) + '%',
                width: (pct * 0.58) + '%'
            }));

            let sampler = null;
            let samplerReady = false;

            function initSampler() {
                if (sampler) return;
                sampler = new Tone.Sampler({
                    urls: {
                        A2:'A2.mp3', C3:'C3.mp3', 'D#3':'Ds3.mp3', 'F#3':'Fs3.mp3',
                        A3:'A3.mp3', C4:'C4.mp3', 'D#4':'Ds4.mp3', 'F#4':'Fs4.mp3',
                        A4:'A4.mp3', C5:'C5.mp3', 'D#5':'Ds5.mp3', 'F#5':'Fs5.mp3',
                    },
                    release: 1,
                    baseUrl: 'https://tonejs.github.io/audio/salamander/',
                    onload: () => { samplerReady = true; }
                }).toDestination();
            }

            return {
                whites: whiteDefs,
                blacks,
                activeNote: '',
                containerStyle: 'height: 160px; min-width: 672px;',
                keyFlexStyle: 'flex: 1 0 32px',
                init() {
                    this.$nextTick(() => {
                        const el = this.$refs.pianoScroll;
                        if (el) {
                            el.scrollLeft = (el.scrollWidth - el.clientWidth) / 2;
                            el.addEventListener('pointerover', () => loadTone().catch(() => {}), { once: true, passive: true });
                        }
                    });
                },
                async playNote(key) {
                    this.activeNote = key.note;
                    try {
                        await loadTone();
                        await Tone.start();
                        if (!sampler) initSampler();
                        const deadline = Date.now() + 6000;
                        while (!samplerReady && Date.now() < deadline) {
                            await new Promise(r => setTimeout(r, 80));
                        }
                        if (samplerReady) sampler.triggerAttackRelease(key.note, 1.5);
                    } catch(e) {}
                },
                stopNote() {}
            };
        }

        function pianoHero() {
            const mobile = window.innerWidth < 640;

            // 3 oktav desktop (C3–B5 = 21 beyaz tuş), 1 oktav mobil (C4–B4 = 7 beyaz tuş)
            const whiteDefs3 = [
                {note:'C3'},{note:'D3'},{note:'E3'},{note:'F3'},{note:'G3'},{note:'A3'},{note:'B3'},
                {note:'C4'},{note:'D4'},{note:'E4'},{note:'F4'},{note:'G4'},{note:'A4'},{note:'B4'},
                {note:'C5'},{note:'D5'},{note:'E5'},{note:'F5'},{note:'G5'},{note:'A5'},{note:'B5'},
            ];
            const blackDefs3 = [
                {note:'C#3',pos:0},{note:'D#3',pos:1},{note:'F#3',pos:3},{note:'G#3',pos:4},{note:'A#3',pos:5},
                {note:'C#4',pos:7},{note:'D#4',pos:8},{note:'F#4',pos:10},{note:'G#4',pos:11},{note:'A#4',pos:12},
                {note:'C#5',pos:14},{note:'D#5',pos:15},{note:'F#5',pos:17},{note:'G#5',pos:18},{note:'A#5',pos:19},
            ];
            const whiteDefs1 = [
                {note:'C4'},{note:'D4'},{note:'E4'},{note:'F4'},{note:'G4'},{note:'A4'},{note:'B4'},
            ];
            const blackDefs1 = [
                {note:'C#4',pos:0},{note:'D#4',pos:1},{note:'F#4',pos:3},{note:'G#4',pos:4},{note:'A#4',pos:5},
            ];

            const whiteDefs = mobile ? whiteDefs1 : whiteDefs3;
            const chosenBlackDefs = mobile ? blackDefs1 : blackDefs3;
            const n = whiteDefs.length;
            const pct = 100 / n;

            const blacks = chosenBlackDefs.map(b => ({
                note: b.note,
                offset: (b.pos * pct + pct * 0.65) + '%',
                width: (pct * 0.58) + '%'
            }));

            // Desktop: 21 tuş × 32px = 672px (aynı genişlik); mobil: container genişliğini doldur
            const minW = mobile ? '100%' : '672px';
            const keyFlex = mobile ? 'flex: 1 0 0' : 'flex: 1 0 32px';

            let sampler = null;
            let samplerReady = false;

            function initSampler() {
                if (sampler) return;
                sampler = new Tone.Sampler({
                    urls: {
                        A2:'A2.mp3', C3:'C3.mp3', 'D#3':'Ds3.mp3', 'F#3':'Fs3.mp3',
                        A3:'A3.mp3', C4:'C4.mp3', 'D#4':'Ds4.mp3', 'F#4':'Fs4.mp3',
                        A4:'A4.mp3', C5:'C5.mp3', 'D#5':'Ds5.mp3', 'F#5':'Fs5.mp3',
                    },
                    release: 1,
                    baseUrl: 'https://tonejs.github.io/audio/salamander/',
                    onload: () => { samplerReady = true; }
                }).toDestination();
            }

            return {
                whites: whiteDefs,
                blacks,
                activeNote: '',
                containerStyle: `height: 160px; min-width: ${minW};`,
                keyFlexStyle: keyFlex,
                init() {
                    this.$nextTick(() => {
                        const el = this.$refs.pianoScroll;
                        if (el) {
                            if (!mobile) el.scrollLeft = (el.scrollWidth - el.clientWidth) / 2;
                            el.addEventListener('pointerover', () => loadTone().catch(() => {}), { once: true, passive: true });
                        }
                    });
                },
                async playNote(key) {
                    this.activeNote = key.note;
                    try {
                        await loadTone();
                        await Tone.start();
                        if (!sampler) initSampler();
                        const deadline = Date.now() + 6000;
                        while (!samplerReady && Date.now() < deadline) {
                            await new Promise(r => setTimeout(r, 80));
                        }
                        if (samplerReady) sampler.triggerAttackRelease(key.note, 1.5);
                    } catch(e) {}
                },
                stopNote() {}
            };
        }
    </script>

</body>
</html>
