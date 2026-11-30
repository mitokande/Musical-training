{{--
    Diagram: the main camera from the side. The laptop stands on the piano lid,
    across the keys from the player and at about eye height, tilted a few
    degrees down — not behind the player's shoulder, where posture cannot be
    read. Labels are numbered badges; their text is in the legend beside it.
--}}
<svg viewBox="0 0 640 330" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.face_caption') }}">
    <defs>
        <clipPath id="llCamHead"><circle cx="400" cy="146" r="25"/></clipPath>
    </defs>
    {{-- Floor --}}
    <line x1="40" y1="290" x2="600" y2="290" stroke="#d6cec0" stroke-width="3"/>

    {{-- Upright piano in profile: case on the left, keys toward the player --}}
    <rect x="92" y="166" width="144" height="124" rx="4" fill="#f4f1ec" stroke="#9ca3af" stroke-width="2"/>
    <rect x="86" y="156" width="156" height="12" rx="3" fill="#e9e4da" stroke="#9ca3af" stroke-width="2"/>
    <rect x="228" y="200" width="12" height="24" rx="2" fill="#e9e4da" stroke="#9ca3af" stroke-width="1.5"/>
    <rect x="236" y="210" width="92" height="13" rx="2" fill="#ffffff" stroke="#9ca3af" stroke-width="2"/>
    <rect x="236" y="223" width="92" height="7" rx="2" fill="#e5e7eb" stroke="#9ca3af" stroke-width="1.5"/>
    <g stroke="#cbd5e1" stroke-width="1.2">
        @for ($i = 1; $i < 12; $i++)
            <line x1="{{ 236 + $i * 7.6 }}" y1="211" x2="{{ 236 + $i * 7.6 }}" y2="230"/>
        @endfor
    </g>

    {{-- What the camera sees: head to waist --}}
    <polygon points="170,132 374,92 374,240" fill="#9333ea" opacity="0.13"/>

    {{-- The laptop on the lid, screen facing the player --}}
    <polygon points="126,156 206,156 198,148 118,148" fill="#374151"/>
    <polygon points="124,149 158,149 168,112 134,112" fill="#111827"/>
    <polygon points="130,145 153,145 161,117 138,117" fill="#4b5563"/>
    <circle cx="169" cy="117" r="4" fill="#a78bfa"/>

    {{-- Eye-height reference, and the optical axis a few degrees below it --}}
    <line x1="176" y1="148" x2="396" y2="148" stroke="#9333ea" stroke-width="1.5" stroke-dasharray="4 6" opacity="0.6"/>
    <line x1="170" y1="130" x2="392" y2="148" stroke="#9333ea" stroke-width="2.5" stroke-dasharray="8 5"/>

    {{-- The player in profile, facing the keys --}}
    <rect x="392" y="166" width="18" height="16" rx="6" fill="#f0c49c"/>
    <path d="M374 182 q26 -16 52 0 l10 60 q-36 10 -72 0 z" fill="#ede9fe" stroke="#7c3aed" stroke-width="2"/>
    <path d="M386 180 q14 12 28 0" fill="none" stroke="#c4b5fd" stroke-width="2"/>
    <circle cx="400" cy="146" r="25" fill="#fcd9bd" stroke="#c49a6c" stroke-width="2"/>
    <g clip-path="url(#llCamHead)">
        <path d="M374 148 q0 -32 26 -32 q26 0 26 32 q-10 -18 -26 -18 q-16 0 -26 18 z" fill="#4a3f38"/>
        <rect x="412" y="116" width="20" height="58" fill="#4a3f38"/>
    </g>
    <ellipse cx="407" cy="150" rx="4" ry="6" fill="#f0c49c" stroke="#c49a6c" stroke-width="1.2"/>
    <path d="M378 143 l-8 11 q-1 3 3 3 l5 0" fill="none" stroke="#c49a6c" stroke-width="2" stroke-linejoin="round"/>
    <circle cx="387" cy="140" r="2.4" fill="#3f3a36"/>
    <path d="M382 133 q6 -3 11 1" fill="none" stroke="#3f3a36" stroke-width="1.8" stroke-linecap="round"/>
    <path d="M381 164 q7 3 12 -2" fill="none" stroke="#c0795c" stroke-width="2" stroke-linecap="round"/>
    {{-- The arm reaching the keys, with a hand on them --}}
    <path d="M378 198 q-28 8 -44 16" fill="none" stroke="#ddd6fe" stroke-width="12" stroke-linecap="round"/>
    <path d="M378 198 q-28 8 -44 16" fill="none" stroke="#7c3aed" stroke-width="2" stroke-dasharray="0" opacity="0.25"/>
    <g transform="rotate(14 328 212)">
        <ellipse cx="328" cy="210" rx="12" ry="7" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1.5"/>
        @foreach ([-8, -3, 2, 7] as $f)
            <rect x="{{ 326 + $f }}" y="214" width="4" height="9" rx="2" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1"/>
        @endforeach
    </g>
    <rect x="366" y="246" width="92" height="12" rx="4" fill="#e9e4da" stroke="#b9b2a4" stroke-width="1.5"/>
    <line x1="382" y1="258" x2="382" y2="290" stroke="#b9b2a4" stroke-width="4"/>
    <line x1="442" y1="258" x2="442" y2="290" stroke="#b9b2a4" stroke-width="4"/>

    {{-- Framing bracket: waist up --}}
    <path d="M478 104 h14 v132 h-14" fill="none" stroke="#f97316" stroke-width="2.5"/>

    @foreach ([[1, 196, 96], [2, 300, 82], [3, 524, 170]] as [$n, $x, $y])
        <g>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="14" fill="#9333ea"/>
            <text x="{{ $x }}" y="{{ $y + 5 }}" text-anchor="middle" font-size="15" font-weight="700" fill="#ffffff">{{ $n }}</text>
        </g>
    @endforeach
</svg>
