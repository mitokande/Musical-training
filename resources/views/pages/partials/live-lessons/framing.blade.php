{{--
    Diagram: three frames of the same keyboard as the student would see them.
    Only the first one is useful; the captions sit in the HTML beneath.
--}}
<svg viewBox="0 0 640 170" class="w-full" style="height:auto" role="img" aria-label="{{ __('pages.live_lessons_guide.frame_lead') }}">
    <defs>
        <clipPath id="llFrameA"><rect x="16" y="20" width="190" height="112" rx="8"/></clipPath>
        <clipPath id="llFrameB"><rect x="225" y="20" width="190" height="112" rx="8"/></clipPath>
        <clipPath id="llFrameC"><rect x="434" y="20" width="190" height="112" rx="8"/></clipPath>
    </defs>

    {{-- A. The keyboard fills the frame, hands and key fronts visible --}}
    <rect x="16" y="20" width="190" height="112" rx="8" fill="#111827"/>
    <g clip-path="url(#llFrameA)">
        <polygon points="10,106 212,70 212,120 10,156" fill="#ffffff"/>
        <g stroke="#cbd5e1" stroke-width="1.2">
            @for ($i = 0; $i < 14; $i++)
                <line x1="{{ 12 + $i * 15 }}" y1="{{ 105 - $i * 2.7 }}" x2="{{ 12 + $i * 15 }}" y2="{{ 155 - $i * 2.7 }}"/>
            @endfor
        </g>
        <g fill="#1f2937">
            @foreach ([0, 1, 3, 4, 5, 7, 8, 10, 11, 12] as $k)
                <rect x="{{ 20 + $k * 15 }}" y="{{ 104 - $k * 2.67 }}" width="7" height="20" rx="1"/>
            @endforeach
        </g>
        @foreach ([[78, 104, -10], [150, 90, -10]] as [$hx, $hy, $hr])
            <g transform="translate({{ $hx }},{{ $hy }}) rotate({{ $hr }})">
                <ellipse cx="0" cy="0" rx="15" ry="9" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1.2"/>
                @foreach ([[-12, 5, 12], [-5, 6, 14], [2, 6, 14], [9, 5, 11]] as [$fx, $fy, $fh])
                    <rect x="{{ $fx }}" y="{{ $fy }}" width="5" height="{{ $fh }}" rx="2.5" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1.2"/>
                @endforeach
            </g>
        @endforeach
    </g>
    <rect x="16" y="20" width="190" height="112" rx="8" fill="none" stroke="#16a34a" stroke-width="2.5"/>
    <g>
        <circle cx="194" cy="32" r="12" fill="#16a34a"/>
        <path d="M188 32 l4 4 l8 -9" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
    </g>

    {{-- B. Too far away --}}
    <rect x="225" y="20" width="190" height="112" rx="8" fill="#111827"/>
    <g clip-path="url(#llFrameB)">
        <rect x="240" y="112" width="160" height="20" rx="3" fill="#1f2937" opacity="0.6"/>
        <polygon points="288,80 356,72 356,88 288,96" fill="#ffffff"/>
        <g fill="#1f2937">
            @foreach ([0, 1, 3, 4] as $k)
                <rect x="{{ 294 + $k * 11 }}" y="78" width="4" height="7" rx="1"/>
            @endforeach
        </g>
        <g transform="translate(316,80) rotate(-7)">
            <ellipse cx="0" cy="0" rx="7" ry="4" fill="#fcd9bd" stroke="#c49a6c" stroke-width="0.8"/>
            @foreach ([-5, -1.5, 2, 5] as $fx)
                <rect x="{{ $fx }}" y="2.5" width="2.4" height="6" rx="1.2" fill="#fcd9bd" stroke="#c49a6c" stroke-width="0.8"/>
            @endforeach
        </g>
    </g>
    <rect x="225" y="20" width="190" height="112" rx="8" fill="none" stroke="#dc2626" stroke-width="2.5"/>
    <g>
        <circle cx="403" cy="32" r="12" fill="#dc2626"/>
        <path d="M398 27 l10 10 M408 27 l-10 10" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
    </g>

    {{-- C. Filmed across the keys: no black keys, no hand shape --}}
    <rect x="434" y="20" width="190" height="112" rx="8" fill="#111827"/>
    <g clip-path="url(#llFrameC)">
        <rect x="430" y="80" width="198" height="5" fill="#1f2937"/>
        <rect x="430" y="85" width="198" height="14" fill="#ffffff"/>
        <g stroke="#cbd5e1" stroke-width="1.2">
            @for ($i = 0; $i < 16; $i++)
                <line x1="{{ 434 + $i * 13 }}" y1="85" x2="{{ 434 + $i * 13 }}" y2="99"/>
            @endfor
        </g>
        <g transform="translate(520,80)">
            <ellipse cx="0" cy="0" rx="18" ry="6" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1.2"/>
            @foreach ([-13, -6, 1, 8] as $fx)
                <rect x="{{ $fx }}" y="3" width="5" height="5" rx="2" fill="#fcd9bd" stroke="#c49a6c" stroke-width="1"/>
            @endforeach
        </g>
    </g>
    <rect x="434" y="20" width="190" height="112" rx="8" fill="none" stroke="#dc2626" stroke-width="2.5"/>
    <g>
        <circle cx="612" cy="32" r="12" fill="#dc2626"/>
        <path d="M607 27 l10 10 M617 27 l-10 10" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
    </g>
</svg>
