{{-- Diagram: the light in front of you, and the same window behind you. --}}
<svg viewBox="0 0 640 200" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.light_caption') }}">
    <defs>
        <pattern id="llLightGlass" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <line x1="0" y1="0" x2="0" y2="9" stroke="#fbbf24" stroke-width="2.5"/>
        </pattern>
        <marker id="llLightRay" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
            <path d="M0 0 L10 5 L0 10 z" fill="#f59e0b"/>
        </marker>
        <clipPath id="llLitHead"><circle cx="196" cy="100" r="34"/></clipPath>
        <clipPath id="llDarkHead"><circle cx="438" cy="100" r="34"/></clipPath>
    </defs>

    {{-- Left: window in front, face lit --}}
    <rect x="16" y="18" width="292" height="160" rx="12" fill="#fdfbf7" stroke="#16a34a" stroke-width="2.5"/>
    <rect x="36" y="56" width="34" height="84" rx="4" fill="url(#llLightGlass)" stroke="#f59e0b" stroke-width="2"/>
    <g stroke="#f59e0b" stroke-width="2" stroke-dasharray="6 5" marker-end="url(#llLightRay)">
        <line x1="76" y1="78" x2="150" y2="88"/>
        <line x1="76" y1="98" x2="150" y2="100"/>
        <line x1="76" y1="118" x2="150" y2="112"/>
    </g>
    <path d="M166 142 q30 -18 60 0 l4 28 h-68 z" fill="#ede9fe" stroke="#7c3aed" stroke-width="2"/>
    <circle cx="196" cy="100" r="34" fill="#fcd9bd" stroke="#c49a6c" stroke-width="2.5"/>
    <g clip-path="url(#llLitHead)">
        <path d="M162 100 q2 -38 34 -38 q32 0 34 38 q-14 -20 -34 -20 q-20 0 -34 20 z" fill="#4a3f38"/>
    </g>
    <g fill="#3f3a36">
        <ellipse cx="184" cy="96" rx="3.4" ry="3.8"/><ellipse cx="208" cy="96" rx="3.4" ry="3.8"/>
    </g>
    <g fill="none" stroke="#3f3a36" stroke-width="2" stroke-linecap="round">
        <path d="M178 87 q6 -4 12 -1"/><path d="M202 86 q6 -3 12 1"/>
    </g>
    <path d="M196 101 l-5 11 q-1 2 5 2" fill="none" stroke="#c49a6c" stroke-width="2" stroke-linejoin="round"/>
    <path d="M185 121 q11 8 22 0" fill="none" stroke="#c0795c" stroke-width="2.5" stroke-linecap="round"/>
    <g>
        <circle cx="286" cy="34" r="12" fill="#16a34a"/>
        <path d="M280 34 l4 4 l8 -9" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
    </g>

    {{-- Right: window behind, face in silhouette --}}
    <rect x="332" y="18" width="292" height="160" rx="12" fill="#fdfbf7" stroke="#dc2626" stroke-width="2.5"/>
    <rect x="556" y="56" width="34" height="84" rx="4" fill="url(#llLightGlass)" stroke="#f59e0b" stroke-width="2"/>
    <g stroke="#f59e0b" stroke-width="2" stroke-dasharray="6 5" marker-end="url(#llLightRay)" opacity="0.75">
        <line x1="552" y1="78" x2="488" y2="86"/>
        <line x1="552" y1="98" x2="488" y2="100"/>
        <line x1="552" y1="118" x2="488" y2="114"/>
    </g>
    <path d="M408 142 q30 -18 60 0 l4 28 h-68 z" fill="#4b5563"/>
    <circle cx="438" cy="100" r="34" fill="#374151"/>
    <g clip-path="url(#llDarkHead)">
        <path d="M404 100 q2 -38 34 -38 q32 0 34 38 q-14 -20 -34 -20 q-20 0 -34 20 z" fill="#1f2937"/>
    </g>
    <g>
        <circle cx="602" cy="34" r="12" fill="#dc2626"/>
        <path d="M597 29 l10 10 M607 29 l-10 10" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
    </g>
</svg>
