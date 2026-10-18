{{--
    Diagram: the room seen from above. Window in front of the player, piano
    against the wall, phone looking down at the keys, main camera at a
    three-quarter angle. Every label is a numbered badge with its text in the
    HTML legend underneath, so a longer translation can never overflow the SVG.
--}}
<svg viewBox="0 0 640 390" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.room_caption') }}">
    <defs>
        <pattern id="llRoomGlass" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <line x1="0" y1="0" x2="0" y2="9" stroke="#c4b5fd" stroke-width="2.5"/>
        </pattern>
        <marker id="llRoomRay" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
            <path d="M0 0 L10 5 L0 10 z" fill="#f59e0b"/>
        </marker>
    </defs>

    {{-- Floor --}}
    <rect x="34" y="14" width="572" height="362" rx="18" fill="#fdfbf7" stroke="#e7e2d8" stroke-width="2"/>

    {{-- Wall with the window --}}
    <rect x="34" y="14" width="572" height="16" rx="8" fill="#e9e4da"/>
    <rect x="212" y="12" width="216" height="20" rx="6" fill="url(#llRoomGlass)" stroke="#a78bfa" stroke-width="2"/>

    {{-- Daylight falling on the player --}}
    <g stroke="#f59e0b" stroke-width="2" stroke-dasharray="6 5" marker-end="url(#llRoomRay)" opacity="0.85">
        <line x1="258" y1="36" x2="286" y2="196"/>
        <line x1="320" y1="36" x2="320" y2="190"/>
        <line x1="382" y1="36" x2="354" y2="196"/>
    </g>

    {{-- Piano: case against the wall, keys facing the player --}}
    <rect x="168" y="52" width="304" height="52" rx="6" fill="#f4f1ec" stroke="#9ca3af" stroke-width="2"/>
    <rect x="180" y="104" width="280" height="22" rx="3" fill="#ffffff" stroke="#9ca3af" stroke-width="2"/>
    <g stroke="#cbd5e1" stroke-width="1.5">
        @for ($i = 1; $i < 20; $i++)
            <line x1="{{ 180 + $i * 14 }}" y1="104" x2="{{ 180 + $i * 14 }}" y2="126"/>
        @endfor
    </g>

    {{-- Phone on top of the case, looking down over the keys --}}
    <polygon points="320,96 196,126 444,126" fill="#9333ea" opacity="0.13"/>
    <rect x="304" y="64" width="32" height="24" rx="5" fill="#1f2937"/>
    <circle cx="320" cy="84" r="3" fill="#a78bfa"/>

    {{-- The player at the keyboard, facing the window --}}
    <path d="M292 206 q28 -22 56 0 l6 44 q-34 12 -68 0 z" fill="#ede9fe" stroke="#7c3aed" stroke-width="2"/>
    <circle cx="320" cy="182" r="23" fill="#ffffff" stroke="#7c3aed" stroke-width="2"/>
    <rect x="276" y="258" width="88" height="13" rx="4" fill="#e9e4da" stroke="#b9b2a4" stroke-width="1.5"/>

    {{-- Main camera: a laptop at a three-quarter angle, looking at the player --}}
    <polygon points="474,206 372,166 356,244" fill="#9333ea" opacity="0.13"/>
    <g transform="rotate(-34 490 212)">
        <rect x="462" y="190" width="56" height="34" rx="4" fill="#111827"/>
        <rect x="466" y="194" width="48" height="26" rx="2" fill="#4b5563"/>
        <rect x="456" y="224" width="68" height="8" rx="3" fill="#374151"/>
    </g>

    {{-- Numbered badges; their text lives in the legend below the figure --}}
    @foreach ([[1, 440, 22], [2, 186, 72], [3, 320, 46], [4, 528, 186], [5, 320, 300]] as [$n, $x, $y])
        <g>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="14" fill="#9333ea"/>
            <text x="{{ $x }}" y="{{ $y + 5 }}" text-anchor="middle" font-size="15" font-weight="700" fill="#ffffff">{{ $n }}</text>
        </g>
    @endforeach
</svg>
