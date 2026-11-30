{{--
    Diagram: the paired phone above the keys. Optical axis at 45-60 degrees to
    the keyboard plane, the whole playing range inside the frame.
--}}
<svg viewBox="0 0 640 330" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.phone_caption') }}">
    <defs>
        <marker id="llPhoneTick" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
            <path d="M0 0 L10 5 L0 10 z" fill="#f97316"/>
        </marker>
    </defs>

    {{-- What the phone sees: the full playing range --}}
    <polygon points="252,118 118,228 512,228" fill="#9333ea" opacity="0.13"/>

    {{-- Keyboard in profile: keys, fronts, case --}}
    <rect x="104" y="212" width="420" height="16" rx="3" fill="#ffffff" stroke="#9ca3af" stroke-width="2"/>
    <g stroke="#cbd5e1" stroke-width="1.5">
        @for ($i = 1; $i < 30; $i++)
            <line x1="{{ 104 + $i * 14 }}" y1="212" x2="{{ 104 + $i * 14 }}" y2="228"/>
        @endfor
    </g>
    <g fill="#1f2937">
        @foreach ([0, 1, 3, 4, 5, 7, 8, 10, 11, 12, 14, 15, 17, 18, 19, 21, 22, 24, 25, 26] as $k)
            <rect x="{{ 114 + $k * 14 }}" y="212" width="8" height="7" rx="1"/>
        @endforeach
    </g>
    <rect x="104" y="228" width="420" height="44" rx="4" fill="#f4f1ec" stroke="#9ca3af" stroke-width="2"/>

    {{-- Clamp arm rising from the case, phone tilted down over the keys --}}
    <path d="M118 228 v-120 h114" fill="none" stroke="#9ca3af" stroke-width="7" stroke-linecap="round"/>
    <g transform="rotate(50 250 100)">
        <rect x="236" y="74" width="28" height="52" rx="6" fill="#1f2937"/>
        <rect x="240" y="80" width="20" height="40" rx="3" fill="#4b5563"/>
    </g>
    <circle cx="252" cy="118" r="4.5" fill="#a78bfa"/>

    {{-- A hand on the keys, reaching in from the player's side --}}
    <path d="M656 122 q-88 26 -160 70" fill="none" stroke="#ddd6fe" stroke-width="14" stroke-linecap="round"/>
    <g transform="rotate(18 478 196)">
        <ellipse cx="478" cy="194" rx="15" ry="8" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1.5"/>
        @foreach ([-12, -5, 2, 9] as $fx)
            <rect x="{{ 478 + $fx }}" y="199" width="5" height="12" rx="2.5" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1.2"/>
        @endforeach
    </g>

    {{-- Optical axis, keyboard plane and the angle between them --}}
    <line x1="252" y1="118" x2="330" y2="212" stroke="#f97316" stroke-width="2.5" stroke-dasharray="8 5"/>
    <line x1="330" y1="212" x2="470" y2="212" stroke="#f97316" stroke-width="2" stroke-dasharray="5 5"/>
    <path d="M368 212 a38 38 0 0 0 -22 -34" fill="none" stroke="#f97316" stroke-width="2.5"/>

    {{-- The range that has to stay in frame --}}
    <line x1="104" y1="294" x2="524" y2="294" stroke="#f97316" stroke-width="2.5"
          marker-start="url(#llPhoneTick)" marker-end="url(#llPhoneTick)"/>

    @foreach ([[1, 206, 74], [2, 406, 184], [3, 314, 294]] as [$n, $x, $y])
        <g>
            <circle cx="{{ $x }}" cy="{{ $y }}" r="14" fill="#9333ea"/>
            <text x="{{ $x }}" y="{{ $y + 5 }}" text-anchor="middle" font-size="15" font-weight="700" fill="#ffffff">{{ $n }}</text>
        </g>
    @endforeach
</svg>
