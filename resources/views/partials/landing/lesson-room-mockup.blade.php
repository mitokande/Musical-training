{{--
    The Harmoniva live lesson room, drawn to match the real product: a top bar with
    the lesson title and the two owner actions, a sidebar carrying both face cameras,
    the six layout presets and the paired devices, and a stage showing each side's
    piano camera with its keys lit in that participant's colour.

    Inline SVG rather than a screenshot: nothing to re-shoot when the UI moves on, no
    asset to ship, and it stays sharp at any width. Label text is a little larger than
    a true-to-scale screenshot would make it, so the words still read at column width.
--}}
@php($a1img = asset('images/landing/').'/')
{{-- preserveAspectRatio="none" changes nothing on its own: with height:auto the
     viewBox ratio still sets the height. It only takes effect where a stylesheet
     gives this SVG an explicit height, which the landing page does from lg up to
     take height off the card without narrowing it. --}}
<svg viewBox="0 0 1000 660" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img"
     preserveAspectRatio="none"
     aria-label="{{ __('landing.lessons_label') }}"
     style="width:100%;height:auto;display:block;">
    <defs>
        <linearGradient id="a1-purple-btn" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#7C3AED"/><stop offset="1" stop-color="#9333EA"/>
        </linearGradient>
    </defs>

    <rect x="0.5" y="0.5" width="999" height="659" rx="14" fill="#0A0E16" stroke="rgba(255,255,255,0.09)"/>

    {{-- top bar --}}
    <path d="M0,14 a14,14 0 0 1 14,-14 h972 a14,14 0 0 1 14,14 v34 H0 Z" fill="#0F1521"/>
    <line x1="0" y1="48" x2="1000" y2="48" stroke="rgba(255,255,255,0.07)"/>

    <rect x="16" y="12" width="24" height="24" rx="8" fill="#1A1430"/>
    <path d="M21,26 q3.5,-9 7,0 t7,-4" stroke="#A855F7" stroke-width="2.2" fill="none" stroke-linecap="round"/>
    <text x="47" y="29" font-size="14.5" font-weight="800" fill="#F1F5F9">Harmoni<tspan fill="#EC4899">va</tspan></text>

    <rect x="152" y="11" width="88" height="26" rx="8" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <path d="M169,24 h-6 m3,-3 l-3,3 l3,3" stroke="#94A3B8" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    <text x="177" y="28" font-size="10.5" font-weight="600" fill="#CBD5E1">{{ __('landing.mockup_dashboard') }}</text>

    {{-- The live pill scales with its label: "LIVE" is four characters, "EN DIRECT" is nine.
         The title that follows is pushed by the same amount, so neither can overlap. --}}
    @php($a1LivePill = 28 + mb_strlen(__('landing.mockup_live')) * 5.6)
    <rect x="252" y="13" width="{{ $a1LivePill }}" height="22" rx="11" fill="rgba(239,68,68,0.14)" stroke="rgba(239,68,68,0.45)"/>
    <circle cx="263" cy="24" r="3.4" fill="#EF4444"/>
    <text x="270" y="28" font-size="9" font-weight="800" letter-spacing="0.4" fill="#FCA5A5">{{ __('landing.mockup_live') }}</text>

    <text x="{{ 252 + $a1LivePill + 14 }}" y="29" font-size="13" font-weight="700" fill="#F1F5F9">{{ __('landing.mockup_title') }} &#183; {{ __('landing.mockup_teacher_name') }}</text>

    <rect x="778" y="10" width="106" height="28" rx="9" fill="url(#a1-purple-btn)"/>
    <circle cx="795" cy="21" r="3.6" fill="#F3E8FF"/>
    <path d="M789,29 a6.5,6.5 0 0 1 12,0 Z" fill="#F3E8FF"/>
    <text x="807" y="28" font-size="10.5" font-weight="700" fill="#FFFFFF">{{ __('landing.mockup_student_link') }}</text>

    <rect x="892" y="10" width="94" height="28" rx="9" fill="#19202E" stroke="rgba(255,255,255,0.1)"/>
    <circle cx="908" cy="24" r="5.5" fill="none" stroke="#F87171" stroke-width="1.6"/>
    <line x1="908" y1="24" x2="911.5" y2="20.5" stroke="#F87171" stroke-width="1.6" stroke-linecap="round"/>
    <text x="920" y="28" font-size="10.5" font-weight="600" fill="#E2E8F0">{{ __('landing.mockup_end_lesson') }}</text>

    {{-- teacher camera --}}
    <clipPath id="a1-face-teacher"><rect x="14" y="56" width="190" height="130" rx="10"/></clipPath>
    <g clip-path="url(#a1-face-teacher)">
        <rect x="14" y="56" width="190" height="130" fill="#0C0F16"/>
        <image href="{{ $a1img }}lesson-teacher-face.jpg" xlink:href="{{ $a1img }}lesson-teacher-face.jpg" x="14" y="56" width="190" height="130" preserveAspectRatio="xMidYMid slice"/>
    </g>
    <rect x="14" y="56" width="190" height="130" rx="10" fill="none" stroke="#F59E0B" stroke-width="1.6"/>
    <rect x="21" y="63" width="116" height="17" rx="8.5" fill="rgba(5,8,14,0.62)"/>
    <path d="M27,75 l1.6,-7.5 l3.6,3.8 l3.2,-5.2 l3.2,5.2 l3.6,-3.8 l1.6,7.5 Z" fill="#FBBF24"/>
    <text x="45" y="76" font-size="10" font-weight="700" fill="#F1F5F9">{{ __('landing.mockup_teacher_short') }}</text>
    <rect x="81" y="64" width="50" height="15" rx="7.5" fill="rgba(245,158,11,0.16)" stroke="rgba(245,158,11,0.5)"/>
    <text x="106" y="75" font-size="8.5" font-weight="700" fill="#F59E0B" text-anchor="middle">{{ __('landing.mockup_teacher_role') }}</text>
    <g fill="#4ADE80">
        <rect x="179" y="72" width="2.6" height="5" rx="1.3"/>
        <rect x="184" y="69" width="2.6" height="8" rx="1.3"/>
        <rect x="189" y="65" width="2.6" height="12" rx="1.3"/>
    </g>
    <circle cx="27" cy="175" r="4" fill="#22C55E"/>
    <rect x="128" y="167" width="34" height="13" rx="6.5" fill="rgba(5,8,14,0.62)"/>
    <rect x="133" y="170" width="8" height="6.5" rx="1.4" fill="#A8B3C2"/>
    <rect x="144" y="171.5" width="14" height="3.6" rx="1.8" fill="#64748B"/>
    <rect x="166" y="167" width="30" height="13" rx="6.5" fill="rgba(5,8,14,0.62)"/>
    <rect x="171" y="169" width="6" height="9" rx="1.6" fill="#A8B3C2"/>
    <rect x="180" y="171.5" width="12" height="3.6" rx="1.8" fill="#64748B"/>

    {{-- student camera --}}
    <clipPath id="a1-face-student"><rect x="14" y="192" width="190" height="130" rx="10"/></clipPath>
    <g clip-path="url(#a1-face-student)">
        <rect x="14" y="192" width="190" height="130" fill="#0C0F16"/>
        <image href="{{ $a1img }}lesson-student-face.jpg" xlink:href="{{ $a1img }}lesson-student-face.jpg" x="14" y="192" width="190" height="130" preserveAspectRatio="xMidYMid slice"/>
    </g>
    <rect x="14" y="192" width="190" height="130" rx="10" fill="none" stroke="#3B82F6" stroke-width="1.6"/>
    <rect x="21" y="199" width="116" height="17" rx="8.5" fill="rgba(5,8,14,0.62)"/>
    <circle cx="33" cy="206" r="4.6" fill="#60A5FA"/>
    <path d="M27.5,212 a6,6 0 0 1 11,0 Z" fill="#60A5FA"/>
    <text x="43" y="212" font-size="10" font-weight="700" fill="#F1F5F9">{{ __('landing.mockup_student_name') }}</text>
    <rect x="81" y="200" width="50" height="15" rx="7.5" fill="rgba(59,130,246,0.16)" stroke="rgba(59,130,246,0.5)"/>
    <text x="106" y="211" font-size="8.5" font-weight="700" fill="#3B82F6" text-anchor="middle">{{ __('landing.mockup_student_role') }}</text>
    <g fill="#4ADE80">
        <rect x="179" y="208" width="2.6" height="5" rx="1.3"/>
        <rect x="184" y="205" width="2.6" height="8" rx="1.3"/>
        <rect x="189" y="201" width="2.6" height="12" rx="1.3"/>
    </g>
    <circle cx="27" cy="311" r="4" fill="#22C55E"/>
    <rect x="128" y="303" width="34" height="13" rx="6.5" fill="rgba(5,8,14,0.62)"/>
    <rect x="133" y="306" width="8" height="6.5" rx="1.4" fill="#A8B3C2"/>
    <rect x="144" y="307.5" width="14" height="3.6" rx="1.8" fill="#64748B"/>
    <rect x="166" y="303" width="30" height="13" rx="6.5" fill="rgba(5,8,14,0.62)"/>
    <rect x="171" y="305" width="6" height="9" rx="1.6" fill="#A8B3C2"/>
    <rect x="180" y="307.5" width="12" height="3.6" rx="1.8" fill="#64748B"/>

    {{-- layout presets --}}
    <rect x="14" y="328" width="190" height="172" rx="10" fill="#131A28" stroke="rgba(255,255,255,0.07)"/>
    <text x="26" y="346" font-size="9" font-weight="800" letter-spacing="1" fill="#94A3B8">{{ __('landing.mockup_layout') }}</text>
    <rect x="124" y="337" width="26" height="14" rx="7" fill="#7C3AED"/>
    <circle cx="143" cy="344" r="5.2" fill="#FFFFFF"/>
    <text x="156" y="347" font-size="8.5" font-weight="600" fill="#CBD5E1">{{ __('landing.mockup_everyone') }}</text>

    <rect x="23" y="358" width="54" height="56" rx="8" fill="rgba(245,158,11,0.12)" stroke="#F59E0B"/>
    <g fill="#FBBF24"><rect x="37.0" y="369" width="26" height="4.5" rx="1.5"/><rect x="37.0" y="375.5" width="26" height="4.5" rx="1.5"/><rect x="37.0" y="382" width="26" height="4.5" rx="1.5"/></g>
    <text x="50.0" y="405" font-size="8.5" font-weight="600" fill="#F1F5F9" text-anchor="middle">{{ __('landing.mockup_preset_piano') }}</text>
    <rect x="81" y="358" width="54" height="56" rx="8" fill="#1A2130" stroke="rgba(255,255,255,0.07)"/>
    <g fill="#8A96A6"><rect x="95.0" y="369" width="11" height="16" rx="2.4"/><rect x="110.0" y="369" width="11" height="16" rx="2.4"/></g>
    <text x="108.0" y="405" font-size="8.5" font-weight="600" fill="#A8B3C2" text-anchor="middle">{{ __('landing.mockup_preset_faces') }}</text>
    <rect x="139" y="358" width="54" height="56" rx="8" fill="#1A2130" stroke="rgba(255,255,255,0.07)"/>
    <rect x="153.0" y="369" width="26" height="16" rx="2.8" fill="#8A96A6"/>
    <text x="166.0" y="405" font-size="8.5" font-weight="600" fill="#A8B3C2" text-anchor="middle">{{ __('landing.mockup_preset_others') }}</text>
    <rect x="23" y="420" width="54" height="56" rx="8" fill="#1A2130" stroke="rgba(255,255,255,0.07)"/>
    <g fill="#8A96A6"><rect x="37.0" y="431" width="26" height="6" rx="1.8"/><rect x="37.0" y="439.5" width="12" height="9" rx="1.8"/><rect x="51.0" y="439.5" width="12" height="9" rx="1.8"/></g>
    <text x="50.0" y="467" font-size="8.5" font-weight="600" fill="#A8B3C2" text-anchor="middle">{{ __('landing.mockup_preset_practice') }}</text>
    <rect x="81" y="420" width="54" height="56" rx="8" fill="#1A2130" stroke="rgba(255,255,255,0.07)"/>
    <g stroke="#8A96A6" stroke-width="2.2">
        <line x1="95.0" y1="432" x2="121.0" y2="432"/>
        <line x1="95.0" y1="437.5" x2="121.0" y2="437.5"/>
        <line x1="95.0" y1="443" x2="121.0" y2="443"/>
        <line x1="95.0" y1="448.5" x2="113.0" y2="448.5"/>
    </g>
    <text x="108.0" y="467" font-size="8.5" font-weight="600" fill="#A8B3C2" text-anchor="middle">{{ __('landing.mockup_preset_sheet') }}</text>
    <rect x="139" y="420" width="54" height="56" rx="8" fill="#1A2130" stroke="rgba(255,255,255,0.07)"/>
    <rect x="153.0" y="431" width="26" height="17" rx="2.8" fill="none" stroke="#8A96A6" stroke-width="2.2"/>
    <text x="166.0" y="467" font-size="8.5" font-weight="600" fill="#A8B3C2" text-anchor="middle">{{ __('landing.mockup_preset_screen') }}</text>
    <text x="26" y="490" font-size="8" fill="#64748B">{{ __('landing.mockup_layout_hint') }}</text>

    {{-- paired devices --}}
    <rect x="14" y="506" width="190" height="90" rx="10" fill="#131A28" stroke="rgba(255,255,255,0.07)"/>
    <text x="26" y="524" font-size="9" font-weight="800" letter-spacing="1" fill="#94A3B8">{{ __('landing.mockup_devices') }}</text>
    <text x="196" y="524" font-size="8" font-weight="600" fill="#64748B" text-anchor="end">{{ __('landing.mockup_connected') }}</text>
    <circle cx="29" cy="542" r="3.4" fill="#F59E0B"/>
    <text x="38" y="545" font-size="9" font-weight="600" fill="#E2E8F0">{{ __('landing.mockup_you') }}</text>
    <circle cx="35" cy="562" r="3" fill="#22C55E"/>
    <text x="44" y="565" font-size="8.5" fill="#94A3B8">{{ __('landing.mockup_computer') }}</text>
    <rect x="128" y="556" width="14" height="13" rx="3.5" fill="#1F2937"/>
    <rect x="146" y="556" width="14" height="13" rx="3.5" fill="#1F2937"/>
    <rect x="164" y="556" width="14" height="13" rx="3.5" fill="#1F2937"/>
    <rect x="133" y="559" width="4" height="6.5" rx="2" fill="#A8B3C2"/>
    <rect x="151" y="559" width="4" height="6.5" rx="2" fill="#A8B3C2"/>
    <rect x="168" y="560" width="6" height="5" rx="1.3" fill="#A8B3C2"/>
    <text x="44" y="585" font-size="8.5" fill="#94A3B8">{{ __('landing.mockup_phone') }}</text>
    <rect x="138" y="574" width="48" height="16" rx="8" fill="#1F2937" stroke="rgba(255,255,255,0.09)"/>
    <text x="162" y="585" font-size="8.5" font-weight="700" fill="#E2E8F0" text-anchor="middle">{{ __('landing.mockup_connect') }}</text>

    {{-- teacher piano camera --}}
    <clipPath id="a1-stage-teacher"><rect x="216" y="56" width="770" height="267" rx="11"/></clipPath>
    <g clip-path="url(#a1-stage-teacher)">
        <rect x="216" y="56" width="770" height="267" fill="#0C0F16"/>
        <image href="{{ $a1img }}lesson-teacher-piano.jpg" xlink:href="{{ $a1img }}lesson-teacher-piano.jpg" x="216" y="56" width="770" height="267" preserveAspectRatio="xMidYMid slice"/>
        <rect x="216" y="56" width="770" height="52" fill="rgba(5,8,14,0.45)"/>
        <rect x="216" y="271" width="770" height="52" fill="rgba(5,8,14,0.4)"/>
    </g>
    <rect x="216" y="56" width="770" height="267" rx="11" fill="none" stroke="#7C3AED" stroke-width="2"/>
    <rect x="228" y="68" width="152" height="24" rx="12" fill="rgba(5,8,14,0.62)"/>
    <path d="M236,86 l2,-9 l4.4,4.6 l3.9,-6.3 l3.9,6.3 l4.4,-4.6 l2,9 Z" fill="#FBBF24"/>
    <text x="260" y="85" font-size="13" font-weight="700" fill="#F8FAFC">{{ __('landing.mockup_teacher_short') }}</text>
    <rect x="312" y="70" width="64" height="20" rx="10" fill="rgba(245,158,11,0.16)" stroke="rgba(245,158,11,0.5)"/>
    <text x="344" y="84" font-size="10" font-weight="700" fill="#F59E0B" text-anchor="middle">{{ __('landing.mockup_teacher_role') }}</text>
    <rect x="862" y="69" width="52" height="22" rx="11" fill="rgba(5,8,14,0.6)"/>
    <text x="888" y="84" font-size="10" font-weight="700" fill="#E2E8F0" text-anchor="middle">1080p</text>
    <g fill="#4ADE80">
        <rect x="924" y="78" width="3" height="6" rx="1.5"/>
        <rect x="930" y="74" width="3" height="10" rx="1.5"/>
        <rect x="936" y="70" width="3" height="14" rx="1.5"/>
    </g>
    <g fill="#CBD5E1">
        <circle cx="954" cy="80" r="2.1"/>
        <circle cx="962" cy="80" r="2.1"/>
        <circle cx="970" cy="80" r="2.1"/>
    </g>
    <rect x="228" y="285" width="170" height="26" rx="13" fill="rgba(5,8,14,0.68)"/>
    <circle cx="245" cy="298" r="5" fill="#F59E0B"/>
    <text x="258" y="302" font-size="11" font-weight="600" fill="#E2E8F0">{{ __('landing.mockup_teacher_piano') }}</text>

    {{-- student piano camera --}}
    <clipPath id="a1-stage-student"><rect x="216" y="329" width="770" height="267" rx="11"/></clipPath>
    <g clip-path="url(#a1-stage-student)">
        <rect x="216" y="329" width="770" height="267" fill="#0C0F16"/>
        <image href="{{ $a1img }}lesson-student-piano.jpg" xlink:href="{{ $a1img }}lesson-student-piano.jpg" x="216" y="329" width="770" height="267" preserveAspectRatio="xMidYMid slice"/>
        <rect x="216" y="329" width="770" height="52" fill="rgba(5,8,14,0.45)"/>
        <rect x="216" y="544" width="770" height="52" fill="rgba(5,8,14,0.4)"/>
    </g>
    <rect x="216" y="329" width="770" height="267" rx="11" fill="none" stroke="#3B82F6" stroke-width="2"/>
    <rect x="228" y="341" width="152" height="24" rx="12" fill="rgba(5,8,14,0.62)"/>
    <circle cx="246" cy="349" r="5.4" fill="#60A5FA"/>
    <path d="M239.5,360 a7,7 0 0 1 13,0 Z" fill="#60A5FA"/>
    <text x="260" y="358" font-size="13" font-weight="700" fill="#F8FAFC">{{ __('landing.mockup_student_name') }}</text>
    <rect x="312" y="343" width="64" height="20" rx="10" fill="rgba(59,130,246,0.16)" stroke="rgba(59,130,246,0.5)"/>
    <text x="344" y="357" font-size="10" font-weight="700" fill="#3B82F6" text-anchor="middle">{{ __('landing.mockup_student_role') }}</text>
    <rect x="862" y="342" width="52" height="22" rx="11" fill="rgba(5,8,14,0.6)"/>
    <text x="888" y="357" font-size="10" font-weight="700" fill="#E2E8F0" text-anchor="middle">1080p</text>
    <g fill="#4ADE80">
        <rect x="924" y="351" width="3" height="6" rx="1.5"/>
        <rect x="930" y="347" width="3" height="10" rx="1.5"/>
        <rect x="936" y="343" width="3" height="14" rx="1.5"/>
    </g>
    <g fill="#CBD5E1">
        <circle cx="954" cy="353" r="2.1"/>
        <circle cx="962" cy="353" r="2.1"/>
        <circle cx="970" cy="353" r="2.1"/>
    </g>
    <rect x="228" y="558" width="170" height="26" rx="13" fill="rgba(5,8,14,0.68)"/>
    <circle cx="245" cy="571" r="5" fill="#3B82F6"/>
    <text x="258" y="575" font-size="11" font-weight="600" fill="#E2E8F0">{{ __('landing.mockup_student_piano') }}</text>

    {{-- bottom bar --}}
    <line x1="0" y1="602" x2="1000" y2="602" stroke="rgba(255,255,255,0.07)"/>
    <path d="M0,602 h1000 v44 a14,14 0 0 1 -14,14 H14 a14,14 0 0 1 -14,-14 Z" fill="#0F1521"/>
    <text x="22" y="636" font-size="11" font-weight="600" fill="#94A3B8">{{ __('landing.mockup_title') }}</text>
    <text x="150" y="636" font-size="11" font-weight="700" fill="#E2E8F0">00:16</text>
    @php($a1RolePill = 32 + mb_strlen(__("landing.mockup_teacher_role")) * 6.2)
    <rect x="196" y="621" width="{{ $a1RolePill }}" height="20" rx="10" fill="rgba(245,158,11,0.14)" stroke="rgba(245,158,11,0.4)"/>
    <path d="M207,631 l6,-3.4 l6,3.4 l-6,3.4 Z" fill="#FBBF24"/>
    <text x="223" y="635" font-size="9.5" font-weight="700" fill="#FBBF24">{{ __('landing.mockup_teacher_role') }}</text>

    <circle cx="420" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <rect x="416.5" y="623" width="7" height="11" rx="3.5" fill="#E2E8F0"/>
    <path d="M414.5,633 a5.5,5.5 0 0 0 11,0" stroke="#E2E8F0" stroke-width="1.6" fill="none"/>
    <line x1="420" y1="638.5" x2="420" y2="641" stroke="#E2E8F0" stroke-width="1.6"/>
    <circle cx="462" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <rect x="454" y="625" width="13" height="11" rx="2.6" fill="#E2E8F0"/>
    <path d="M467,628 l6,-3 v11 l-6,-3 Z" fill="#E2E8F0"/>
    <circle cx="504" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <rect x="495" y="624" width="18" height="12" rx="2.4" fill="none" stroke="#E2E8F0" stroke-width="1.8"/>
    <path d="M504,633 v-6 m-3,3 l3,-3 l3,3" stroke="#E2E8F0" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    <circle cx="546" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <circle cx="542" cy="636" r="3.4" fill="#C4B5FD"/>
    <rect x="544.8" y="623" width="2.2" height="13" fill="#C4B5FD"/>
    <path d="M547,623 q7,1.5 6,6 q1,-5.5 -6,-8 Z" fill="#C4B5FD"/>
    <circle cx="588" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <rect x="582" y="622" width="12" height="18" rx="3" fill="none" stroke="#E2E8F0" stroke-width="1.7"/>
    <line x1="586" y1="637" x2="590" y2="637" stroke="#E2E8F0" stroke-width="1.7" stroke-linecap="round"/>
    <circle cx="597" cy="621" r="4" fill="#22C55E"/>
    <circle cx="630" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <g fill="#E2E8F0"><circle cx="636" cy="625" r="3.2"/><circle cx="624" cy="637" r="3.2"/><circle cx="636" cy="631" r="3.2"/></g>
    <g stroke="#E2E8F0" stroke-width="1.5"><line x1="634" y1="626" x2="626" y2="635"/><line x1="634" y1="630" x2="626" y2="636"/></g>
    <circle cx="672" cy="631" r="16" fill="#19202E" stroke="rgba(255,255,255,0.07)"/>
    <path d="M665,637 l10,-10 l3.4,3.4 l-10,10 l-4.2,0.8 Z" fill="#E2E8F0"/>
    {{-- The button follows its label: "Leave" and "Verlassen" are not the same width,
         and a fixed box let the longer ones run into the handset icon. --}}
    @php($a1LeaveW = mb_strlen(__('landing.mockup_leave')) * 6.4)
    @php($a1LeaveBox = 48 + $a1LeaveW)
    @php($a1LeaveTx = 734 + $a1LeaveW / 2)
    <rect x="700" y="615" width="{{ round($a1LeaveBox, 1) }}" height="32" rx="16" fill="#DC2626"/>
    <path d="M714,627 a10,10 0 0 1 13,0 l-2.6,3.5 a5.6,5.6 0 0 0 -7.8,0 Z" fill="#FFFFFF" transform="rotate(135 720.5 629)"/>
    <text x="{{ round($a1LeaveTx, 1) }}" y="635" font-size="11.5" font-weight="700" fill="#FFFFFF" text-anchor="middle">{{ __('landing.mockup_leave') }}</text>
    <circle cx="950" cy="627" r="5" fill="#94A3B8"/>
    <path d="M941,641 a9,9 0 0 1 18,0 Z" fill="#94A3B8"/>
    <circle cx="962" cy="620" r="7" fill="#7C3AED"/>
    <text x="962" y="623.5" font-size="9" font-weight="800" fill="#FFFFFF" text-anchor="middle">2</text>
</svg>

