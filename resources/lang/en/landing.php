<?php

/*
 * Copy deck for the English landing page (`welcome.blade.php`).
 *
 * It sits apart from `app.welcome` on purpose. The other six locales still serve
 * the previous landing template, which reads `app.welcome.*`; keeping the new copy
 * in its own file means neither can disturb the other, and the navbar, the games
 * page and the standalone layout - which also read `app.welcome.*` - are untouched.
 *
 * To bring a locale onto this landing page: add `resources/lang/<locale>/landing.php`
 * with these keys translated, then point that locale's route at `welcome` instead of
 * `welcome-legacy` in routes/web.php. Everything else on the page already comes from
 * `app.welcome.*`, which is translated in all seven locales.
 */

return [

    'page_title' => 'Harmoniva - The Complete Music Education Platform',
    // 147 characters: Google cuts the snippet around 155, and the Romance locales
    // run 20-25% longer when this gets translated.
    'page_description' => 'Ear training, music games, a piano studio, live online lessons and assignments - every tool a musician, teacher or music school needs, in one place.',

    // Organization node in the page's JSON-LD graph.
    'skip_to_content' => 'Skip to content',

    'org_description' => 'Harmoniva is an online music education platform: ear training exercises, music games, a virtual piano studio, live online lessons with real teachers, and assignment and progress tracking for students, teachers and music schools.',

    // ── Navigation ────────────────────────────────────────────────────────
    //
    // Only the labels the old nav had no word for; Features, Games, Pricing and
    // Piano keep their existing `app.welcome.nav_*` keys, which are already
    // translated in all seven locales.
    'nav_live_lessons' => 'Live Lessons',
    'nav_learn_teach' => 'Learn & Teach',
    'nav_ear_training' => 'Ear Training',
    'nav_progress' => 'Progress',

    // The bar is tight with eight links, so the upgrade button says just the verb.
    // `app.dashboard.upgrade_premium` keeps its full wording for the six other
    // places that use it.
    'nav_upgrade' => 'Upgrade',

    // Footer entries the shared partial does not have yet.
    'footer_live_lessons' => 'Live Lessons',
    'footer_community' => 'Community',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Personalized Music Education',
    'hero_title_main' => 'Learn and Teach Music',
    'hero_title_accent' => 'Like Never Before',

    // The promise, then the scope. The lead is one line on desktop; the
    // description below it is three hand-set lines.
    'hero_lead' => 'Everything You Need for Music, All in One Place.',
    // Same deal as the lead: one sentence, three deliberate lines.
    'hero_description_1' => 'Discover personalized ear training, live online lessons with',
    'hero_description_2' => 'real teachers, assignment management, calendars and CRM tools,',
    'hero_description_3' => 'a virtual piano studio, interactive music games, and much more.',

    // ── Ear training studio & exercise library ────────────────────────────
    //
    // Row one is the musical skills, row two the tools that drive them: the
    // Learning Path, the Setup Studio and the AI generator. The first and third
    // cards each stand for two exercise categories, which is why their titles
    // name both.
    'exercises_label' => 'Ear Training Studio & Exercise Library',
    'exercises_title_main' => 'Smarter Ear Training.',
    'exercises_title_accent' => 'Stronger Musical Skills.',
    'exercises_description' => 'Take your musical abilities further with guided learning paths, fully customizable exercises, and AI-assisted practice. Master intervals, chords, scales, rhythm, and more, with training tailored to your level.',

    'ex_intervals_title' => 'Intervals & Chords',
    'ex_intervals_desc' => 'Recognize melodic and harmonic intervals, chord types, qualities, and inversions by ear.',

    'ex_scales_title' => 'Scales & Modes',
    'ex_scales_desc' => 'Identify major, minor, pentatonic, and modal scales while developing tonal recognition.',

    'ex_rhythm_title' => 'Rhythm & Dictation',
    'ex_rhythm_desc' => 'Develop rhythmic accuracy, recognize musical patterns, and transcribe melodies into notation.',

    'ex_path_title' => 'Learning Path',
    'ex_path_desc' => 'Follow a structured learning journey with progressive exercises tailored to your level and performance.',

    'ex_setup_title' => 'Exercise Setup Studio',
    'ex_setup_desc' => 'Build custom ear training sessions by choosing exercise types, difficulty levels, and musical settings.',

    'ex_ai_title' => 'AI-Assisted Exercises',
    'ex_ai_desc' => 'Generate personalized ear training exercises with AI, tailored to your musical goals and skill level.',

    'ex_badge_premium' => 'Premium',

    // ── Music games ───────────────────────────────────────────────────────
    //
    // The old copy sold the games as ear training with a scoreboard. They are a
    // way into the same skills, so the heading leads with the playing.
    'games_title_main' => 'Learn Through Games.',
    'games_title_accent' => 'Train Your Ears with Fun',
    'games_description' => 'Six fast-paced games built on real musical skills — pitch, intervals, melodic memory, rhythm and chords — with scores, streaks and leaderboards.',
    // ── Virtual piano ─────────────────────────────────────────────────────
    'piano_description' => 'A full keyboard in your browser, with realistic sound. Work on note recognition, try an interval out, or find the passage your teacher just played in a lesson.',

    // ── Pricing ───────────────────────────────────────────────────────────
    //
    // Hosting a lesson room is a teacher/school premium capability
    // (config/plans.php); the individual plans have no such flag, and anyone can
    // join a room from the link a teacher shares. The copy says exactly that.
    'plan_premium_tagline' => 'Every tool we build, without the daily limits.',
    'plan_free_feat_6_pre' => 'Join',
    'plan_free_feat_6_strong' => 'live online lessons',
    'plan_free_feat_6_rest' => 'your teacher hosts',
    'plan_teachers_feat_6_strong' => 'Host live lessons',
    'plan_teachers_feat_6_rest' => '— four cameras, shared sheet music and :hours hours a month',

    // ── Features ──────────────────────────────────────────────────────────
    //
    // Six cards, one per pillar of the platform. Piano Studio and the AI tutor
    // are no longer among them: both still have a full section of their own
    // further down the page, and a hero pill.
    'features_label' => 'Features',
    'features_title_main' => 'Explore a World of',
    'features_title_accent' => 'Musical Possibilities',
    'features_description' => 'Powerful tools to learn, practice, teach, and connect, designed for every stage of your musical journey.',

    'feature_teachers_title' => 'Find Music Teachers',
    'feature_teachers_desc' => 'Browse real teachers, read their profiles and student reviews, then book the time that fits your week. Your next teacher is a few clicks away.',

    'feature_lessons_title' => 'Live Online Lessons',
    'feature_lessons_desc' => 'Meet your teacher in a room built for music - four cameras, shared sheet music and audio that keeps every nuance of your instrument. Nothing to install.',

    'feature_ear_title' => 'Personalized Ear Training',
    'feature_ear_desc' => 'Intervals, chords, scales, rhythm and dictation: exercises that read your level and keep adapting as your ear sharpens, question after question.',

    'feature_assignments_title' => 'Assignments & Progress',
    'feature_assignments_desc' => 'Teachers set the work, students play it through, and both sides watch accuracy, streaks and weak spots build into one clear picture over time.',

    'feature_games_title' => 'Interactive Music Games',
    'feature_games_desc' => 'Practice that feels like play - fast, addictive games that sharpen pitch, rhythm, memory and chord recognition while the score keeps you coming back.',

    'feature_community_title' => 'Music Community',
    'feature_community_desc' => 'Share what you are working on, follow other musicians, celebrate every milestone and climb the leaderboards alongside players from around the world.',

    // ── Live online lessons ───────────────────────────────────────────────
    //
    // Every claim here maps to something Derslik actually does: four paired
    // cameras, PDF scores with page turning and a pen, music-mode audio, six
    // layout presets, phone-as-piano-camera, and a waiting room the teacher
    // controls. Nothing aspirational.
    'lessons_label' => 'Live Online Music Lessons',
    'lessons_title_main' => 'A Virtual Classroom',
    'lessons_title_accent' => 'built for musicians',
    'lessons_description' => 'Teach and learn face-to-face in a lesson room made for instruments, not for meetings: four cameras at once, sheet music both sides can read, and audio that keeps the music intact.',

    'lessons_item_1_title' => 'Four cameras at once',
    'lessons_item_1_desc' => 'Face and keyboard views from both sides, so hands and posture stay visible the whole lesson.',

    'lessons_item_2_title' => 'Your phone as a piano camera',
    'lessons_item_2_desc' => 'Scan a code and the phone becomes an overhead keyboard cam - no extra hardware, no cables.',

    'lessons_item_3_title' => 'Shared sheet music',
    'lessons_item_3_desc' => 'Open a PDF score for both sides, turn pages together and mark it up with the pen as you teach.',

    'lessons_item_4_title' => 'Music-friendly audio',
    'lessons_item_4_desc' => 'High-fidelity audio that keeps timbre and dynamics instead of filtering them away.',

    'lessons_item_5_title' => 'Six classroom layouts',
    'lessons_item_5_desc' => 'Switch between teacher focus, split keyboards or score focus in a single click.',

    'lessons_cta' => 'Explore Live Lessons',

    // Labels inside the lesson-room mockup, which mirrors the real Derslik room:
    // sidebar with both face cams, layout presets and paired devices, and a stage
    // showing each side's piano camera.
    'mockup_dashboard' => 'Dashboard',
    'mockup_live' => 'LIVE',
    'mockup_title' => 'Harmoniva lesson',
    'mockup_student_link' => 'Student link',
    'mockup_end_lesson' => 'End lesson',
    'mockup_teacher_name' => 'Elena Marsh',
    'mockup_teacher_short' => 'Elena',
    'mockup_student_name' => 'Daniel',
    'mockup_teacher_role' => 'Teacher',
    'mockup_student_role' => 'Student',
    'mockup_layout' => 'LAYOUT',
    'mockup_everyone' => 'Everyone',
    'mockup_layout_hint' => 'Students see the layout you choose.',
    'mockup_preset_piano' => 'Piano',
    'mockup_preset_faces' => 'Faces',
    'mockup_preset_others' => "Other's",
    'mockup_preset_practice' => 'Practice',
    'mockup_preset_sheet' => 'Sheet music',
    'mockup_preset_screen' => 'Screen',
    'mockup_devices' => 'DEVICES',
    'mockup_connected' => '1/2 connected',
    'mockup_you' => 'Elena Marsh (you)',
    'mockup_computer' => 'Computer',
    'mockup_phone' => 'Phone',
    'mockup_connect' => 'Connect',
    'mockup_teacher_piano' => 'Elena - piano cam',
    'mockup_student_piano' => 'Daniel - piano cam',
    'mockup_leave' => 'Leave',

    // ── Students, teachers & schools ──────────────────────────────────────
    'roles_label' => 'For Everyone',
    'roles_title_main' => 'Students, Teachers',
    'roles_title_accent' => '& Schools',
    'roles_description' => 'One platform for individual learners, music educators and institutions - from daily practice to live lessons and full school management.',

    'role_student_title' => 'Student Portal',
    'role_student_subtitle' => 'Personal learning dashboard',
    'role_student_item_1' => 'Personalized ear training, music games and 24/7 AI practice tools',
    'role_student_item_2' => 'Find a teacher, book lessons and join them live in the browser',
    'role_student_item_3' => 'Complete assignments and track progress across every skill area',
    'role_student_item_4' => 'Earn achievements, climb leaderboards and share on the community feed',

    'role_teacher_title' => 'Teacher Portal',
    'role_teacher_subtitle' => 'Live lessons + teaching CRM',
    'role_teacher_item_1' => 'Open a live lesson room in one click and share the link with a student',
    'role_teacher_item_2' => 'Assign exercises - hand-built or AI-generated - and see every answer',
    'role_teacher_item_3' => 'Scheduling, calendar, messaging, documents and student reviews in one place',
    'role_teacher_item_4' => 'A public teacher profile plus detailed analytics per student and class',

    'role_school_title' => 'Music School Portal',
    'role_school_subtitle' => 'Multi-teacher institution hub',
    'role_school_item_1' => 'Manage multiple teachers, departments and class groups',
    'role_school_item_2' => 'School-wide live lessons and a shared library of teaching material',
    'role_school_item_3' => 'Centralized billing, subscriptions and school-wide analytics',
    'role_school_item_4' => 'Custom branding and white-label options',

    // ── Closing section ───────────────────────────────────────────────────
    //
    // One section in place of the old AI / Statistics / final-CTA trio: the three
    // said the same thing three times, and the page had already made its case by
    // then. The dashboard carries the proof, the cards carry the AI, and the band
    // underneath asks for the sign-up.
    'closing_label' => 'AI & Progress',
    'closing_title_main' => 'See Every Step Forward,',
    'closing_title_accent' => 'guided by AI',
    'closing_description' => 'Exercises, games, lessons and assignments all feed one dashboard - and an AI tutor that reads it, answers your questions and decides what you practise next.',

    'closing_item_1_title' => 'Ask the AI tutor anything',
    'closing_item_1_desc' => 'Chat about theory, a passage that will not sit right, or an exercise you just missed - any hour of the day.',

    'closing_item_2_title' => 'A practice plan that adapts',
    'closing_item_2_desc' => 'Harmoniva reads your results and picks what comes next, so the weak spots get the time instead of the easy wins.',

    'closing_item_3_title' => 'Progress both sides can see',
    'closing_item_3_desc' => 'Accuracy, streaks and achievements in one place - and your teacher opens the same picture before a lesson.',

    'closing_cta_line' => 'Free to start. No card, no setup, nothing to install.',

    'hero_cta_dashboard' => 'Go to Dashboard',
    'hero_cta_register' => 'Start Free',
    'hero_cta_login' => 'Already have an account?',
    'hero_piano_label' => 'Interactive Piano - click a key',

];
