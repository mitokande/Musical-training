{{-- Diagram: the light in front of you, and the same window behind you. --}}
<svg viewBox="0 0 640 200" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.light_caption') }}">
    <defs>
        <pattern id="llLightGlass" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <line x1="0" y1="0" x2="0" y2="9" stroke="#fbbf24" stroke-width="2.5"/>
        </pattern>
        <marker id="llLightRay" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
            <path d="M0 0 L10 5 L0 10 z" fill="#f59e0b"/>
        </marker>
    </defs>

    {{-- Left: window in front, face lit --}}
    <rect x="16" y="18" width="292" height="160" rx="12" fill="#fdfbf7" stroke="#16a34a" stroke-width="2.5"/>
    <rect x="36" y="56" width="34" height="84" rx="4" fill="url(#llLightGlass)" stroke="#f59e0b" stroke-width="2"/>
    <g stroke="#f59e0b" stroke-width="2" stroke-dasharray="6 5" marker-end="url(#llLightRay)">
        <line x1="76" y1="78" x2="150" y2="88"/>
        <line x1="76" y1="98" x2="150" y2="100"/>
        <line x1="76" y1="118" x2="150" y2="112"/>
    </g>
    <circle cx="196" cy="100" r="34" fill="#fef9ec" stroke="#7c3aed" stroke-width="2.5"/>
    <g fill="#7c3aed">
        <circle cx="184" cy="92" r="3.5"/><circle cx="208" cy="92" r="3.5"/>
    </g>
    <path d="M184 112 q12 9 24 0" fill="none" stroke="#7c3aed" stroke-width="2.5" stroke-linecap="round"/>
    <path d="M166 142 q30 -18 60 0 l4 28 h-68 z" fill="#ede9fe" stroke="#7c3aed" stroke-width="2"/>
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
    <circle cx="438" cy="100" r="34" fill="#374151"/>
    <path d="M408 142 q30 -18 60 0 l4 28 h-68 z" fill="#4b5563"/>
    <g>
        <circle cx="602" cy="34" r="12" fill="#dc2626"/>
        <path d="M597 29 l10 10 M607 29 l-10 10" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
    </g>
</svg>
