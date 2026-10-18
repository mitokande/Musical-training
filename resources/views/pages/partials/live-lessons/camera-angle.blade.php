{{--
    Diagram: the main camera from the side. Lens at eye height, tilted a few
    degrees down, framing the player from the waist up at a three-quarter angle.
--}}
<svg viewBox="0 0 640 330" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.face_caption') }}">
    {{-- Floor --}}
    <line x1="30" y1="286" x2="610" y2="286" stroke="#d6cec0" stroke-width="3"/>

    {{-- Upright piano in profile, keys toward the player --}}
    <rect x="58" y="92" width="104" height="194" rx="5" fill="#f4f1ec" stroke="#9ca3af" stroke-width="2"/>
    <rect x="150" y="186" width="74" height="13" rx="3" fill="#ffffff" stroke="#9ca3af" stroke-width="2"/>
    <rect x="150" y="199" width="74" height="8" rx="2" fill="#e5e7eb" stroke="#9ca3af" stroke-width="1.5"/>

    {{-- Framing bracket: waist up --}}
    <g stroke="#f97316" stroke-width="2.5" fill="none">
        <path d="M258 104 h-14 v120 h14"/>
    </g>

    {{-- The player in profile, facing the keys --}}
    <circle cx="320" cy="134" r="26" fill="#ffffff" stroke="#7c3aed" stroke-width="2"/>
    <path d="M296 166 q24 -14 48 0 l10 76 q-34 10 -68 0 z" fill="#ede9fe" stroke="#7c3aed" stroke-width="2"/>
    <path d="M298 182 q-46 6 -72 14" fill="none" stroke="#7c3aed" stroke-width="7" stroke-linecap="round"/>
    <rect x="286" y="246" width="92" height="12" rx="4" fill="#e9e4da" stroke="#b9b2a4" stroke-width="1.5"/>
    <line x1="302" y1="258" x2="302" y2="286" stroke="#b9b2a4" stroke-width="4"/>
    <line x1="362" y1="258" x2="362" y2="286" stroke="#b9b2a4" stroke-width="4"/>

    {{-- What the camera sees --}}
    <polygon points="470,142 346,96 346,236" fill="#9333ea" opacity="0.13"/>

    {{-- Eye-height reference line --}}
    <line x1="320" y1="134" x2="560" y2="134" stroke="#9333ea" stroke-width="2" stroke-dasharray="7 6"/>

    {{-- Laptop on a stand, lens at eye height --}}
    <g>
        <rect x="474" y="112" width="86" height="56" rx="5" fill="#111827"/>
        <rect x="480" y="118" width="74" height="44" rx="3" fill="#4b5563"/>
        <circle cx="470" cy="140" r="5" fill="#a78bfa"/>
        <rect x="466" y="168" width="102" height="9" rx="4" fill="#374151"/>
        <rect x="496" y="177" width="42" height="92" rx="6" fill="#d1d5db" stroke="#9ca3af" stroke-width="2"/>
        <rect x="472" y="269" width="90" height="12" rx="5" fill="#9ca3af"/>
    </g>

    @foreach ([[1, 592, 140], [2, 404, 76], [3, 236, 254]] as [$n, $x, $y])
        <g>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="14" fill="#9333ea"/>
            <text x="{{ $x }}" y="{{ $y + 5 }}" text-anchor="middle" font-size="15" font-weight="700" fill="#ffffff">{{ $n }}</text>
        </g>
    @endforeach
</svg>
