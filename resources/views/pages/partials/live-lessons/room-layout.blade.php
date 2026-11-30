{{--
    Diagram: the room seen from above. The piano against the wall, the laptop
    standing in the middle of its lid looking back at the player, the phone
    clamped at the side of the keyboard. Every label is a numbered badge whose
    text sits in the HTML legend underneath, so a longer translation can never
    overflow the drawing.
--}}
<svg viewBox="0 0 640 390" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.room_caption') }}">
    <defs>
        <clipPath id="llRoomHead"><circle cx="320" cy="188" r="23"/></clipPath>
    </defs>

    {{-- Floor and the wall the piano stands against --}}
    <rect x="34" y="14" width="572" height="362" rx="18" fill="#fdfbf7" stroke="#e7e2d8" stroke-width="2"/>
    <rect x="34" y="14" width="572" height="16" rx="8" fill="#e9e4da"/>

    {{-- Piano: case against the wall, keys facing the player --}}
    <rect x="168" y="60" width="304" height="52" rx="6" fill="#f4f1ec" stroke="#9ca3af" stroke-width="2"/>
    <rect x="180" y="112" width="280" height="22" rx="3" fill="#ffffff" stroke="#9ca3af" stroke-width="2"/>
    <g stroke="#cbd5e1" stroke-width="1.5">
        @for ($i = 1; $i < 20; $i++)
            <line x1="{{ 180 + $i * 14 }}" y1="112" x2="{{ 180 + $i * 14 }}" y2="134"/>
        @endfor
    </g>

    {{-- Laptop, centred on the lid, screen turned towards the player --}}
    <polygon points="320,84 262,250 378,250" fill="#9333ea" opacity="0.13"/>
    <rect x="288" y="64" width="64" height="11" rx="3" fill="#111827"/>
    <rect x="286" y="75" width="68" height="20" rx="4" fill="#374151"/>
    <rect x="300" y="79" width="40" height="12" rx="2" fill="#4b5563"/>
    <circle cx="320" cy="79" r="3" fill="#a78bfa"/>

    {{-- Phone on a clamp at the side of the keyboard, looking across the keys --}}
    <polygon points="424,96 360,134 466,134" fill="#9333ea" opacity="0.13"/>
    <g transform="rotate(-18 424 82)">
        <rect x="408" y="66" width="32" height="24" rx="5" fill="#1f2937"/>
        <circle cx="424" cy="86" r="3" fill="#a78bfa"/>
    </g>

    {{-- The player at the keyboard, seen from above: hair, and a face turned
         towards the instrument so the drawing has a front and a back. --}}
    <path d="M288 216 q32 -26 64 0 l6 44 q-38 12 -76 0 z" fill="#ede9fe" stroke="#7c3aed" stroke-width="2"/>
    <path d="M292 224 q28 -14 56 0" fill="none" stroke="#c4b5fd" stroke-width="2"/>
    {{-- Seen from directly above, a head is mostly hair: the forehead and the
         tip of the nose at the front are what say which way the player faces. --}}
    <circle cx="320" cy="188" r="23" fill="#4a3f38" stroke="#3a302a" stroke-width="2"/>
    <g clip-path="url(#llRoomHead)">
        <path d="M296 182 q24 -20 48 0 q-24 -9 -48 0 z" fill="#fcd9bd"/>
        <path d="M303 176 q17 -12 34 0 q-17 -5 -34 0 z" fill="#f0c49c"/>
    </g>
    <path d="M316 172 q4 -9 8 0 z" fill="#e8b98e" stroke="#d8a67e" stroke-width="1"/>
    <rect x="276" y="266" width="88" height="13" rx="4" fill="#e9e4da" stroke="#b9b2a4" stroke-width="1.5"/>

    @foreach ([[1, 206, 86], [2, 320, 44], [3, 470, 58], [4, 320, 302]] as [$n, $x, $y])
        <g>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="14" fill="#9333ea"/>
            <text x="{{ $x }}" y="{{ $y + 5 }}" text-anchor="middle" font-size="15" font-weight="700" fill="#ffffff">{{ $n }}</text>
        </g>
    @endforeach
</svg>
