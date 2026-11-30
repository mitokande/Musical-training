<?php

/*
 * Texte der deutschen Startseite (`welcome.blade.php`).
 *
 * Existiert diese Datei, schaltet die /{locale}-Route in routes/web.php diese
 * Sprache auf die neue Startseiten-Vorlage um. Alle übrigen Texte der Seite
 * kommen aus `app.welcome.*` und sind dort bereits übersetzt.
 *
 * Anredeform: durchgehend "du" - genau wie `app.welcome` und `pages.php` im
 * Deutschen. Beide Textquellen stehen auf derselben Seite direkt nebeneinander,
 * ein Wechsel zu "Sie" würde sofort auffallen.
 *
 * Fachbegriffe wie im übrigen Bestand: Gehörbildung, Intervall, Akkord,
 * Tonleiter, Modus, Rhythmus, Melodisches Diktat, Tonhöhe, Umkehrung,
 * Klangfarbe, Dynamik, Noten, Lernpfad.
 */

return [

    // 51 Zeichen.
    'page_title' => 'Harmoniva - Die komplette Plattform für Musikbildung',
    // 148 Zeichen: Google kürzt das Snippet bei etwa 155.
    'page_description' => 'Gehörbildung, Musikspiele, Klavierstudio, Live-Unterricht und Hausaufgaben - alle Werkzeuge für Musiker, Lehrkräfte und Musikschulen an einem Ort.',

    'skip_to_content' => 'Zum Inhalt springen',

    'org_description' => 'Harmoniva ist eine Online-Plattform für Musikbildung: Gehörbildungsübungen, Musikspiele, ein virtuelles Klavierstudio, Live-Unterricht mit echten Lehrkräften sowie Hausaufgaben- und Fortschrittsverwaltung für Schüler, Lehrkräfte und Musikschulen.',

    // ── Navigation ────────────────────────────────────────────────────────
    'nav_live_lessons' => 'Live-Unterricht',
    'nav_learn_teach' => 'Lernen & Lehren',
    'nav_ear_training' => 'Gehörbildung',
    'nav_progress' => 'Fortschritt',
    'nav_upgrade' => 'Upgrade',

    'footer_live_lessons' => 'Live-Unterricht',
    'footer_community' => 'Community',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Personalisierte Musikbildung',
    'hero_title_main' => 'Musik lernen und lehren',
    'hero_title_accent' => 'Wie nie zuvor',

    // Der Beschreibungstext ist bewusst in drei Zeilen gesetzt; die Zeilenlängen
    // entsprechen etwa der englischen Fassung, damit das Layout am Desktop hält.
    'hero_lead' => 'Alles, was du für Musik brauchst - an einem Ort.',
    'hero_description_1' => 'Personalisierte Gehörbildung, Live-Unterricht mit echten',
    'hero_description_2' => 'Lehrkräften, Hausaufgabenverwaltung, Kalender und CRM-Tools,',
    'hero_description_3' => 'ein virtuelles Klavierstudio, Musikspiele und vieles mehr.',

    'hero_cta_dashboard' => 'Zum Dashboard',
    'hero_cta_register' => 'Kostenlos starten',
    'hero_cta_login' => 'Du hast schon ein Konto?',
    'hero_piano_label' => 'Interaktives Klavier - klick eine Taste an',

    // ── Funktionen ────────────────────────────────────────────────────────
    'features_label' => 'Funktionen',
    'features_title_main' => 'Entdecke eine Welt',
    'features_title_accent' => 'voller Musik',
    'features_description' => 'Starke Werkzeuge zum Lernen, Üben, Unterrichten und Vernetzen - gemacht für jede Etappe deines musikalischen Wegs.',

    'feature_teachers_title' => 'Musiklehrkräfte finden',
    'feature_teachers_desc' => 'Stöbere durch echte Lehrkräfte, lies Profile und Bewertungen und buche die Zeit, die in deine Woche passt. Deine nächste Lehrkraft ist ein paar Klicks entfernt.',

    'feature_lessons_title' => 'Live-Unterricht online',
    'feature_lessons_desc' => 'Triff deine Lehrkraft in einem Raum, der für Musik gebaut ist: vier Kameras, gemeinsame Noten und ein Klang, der jede Nuance deines Instruments behält. Ohne Installation.',

    'feature_ear_title' => 'Personalisierte Gehörbildung',
    'feature_ear_desc' => 'Intervalle, Akkorde, Tonleitern, Rhythmus und Diktat: Übungen, die dein Niveau lesen und sich Frage für Frage mitentwickeln, während dein Gehör schärfer wird.',

    'feature_assignments_title' => 'Hausaufgaben & Fortschritt',
    'feature_assignments_desc' => 'Die Lehrkraft stellt die Aufgabe, du spielst sie durch - und beide seht ihr, wie sich Treffsicherheit, Serien und Schwachstellen über die Zeit zu einem klaren Bild fügen.',

    'feature_games_title' => 'Interaktive Musikspiele',
    'feature_games_desc' => 'Üben, das sich wie Spielen anfühlt: schnelle Spiele für Tonhöhe, Rhythmus, Gedächtnis und Akkorderkennung - und der Punktestand holt dich zurück.',

    'feature_community_title' => 'Musik-Community',
    'feature_community_desc' => 'Teile, woran du gerade arbeitest, folge anderen Musikern, feiere jeden Meilenstein und klettere gemeinsam mit Spielern aus aller Welt in der Rangliste.',

    // ── Live-Unterricht ───────────────────────────────────────────────────
    'lessons_label' => 'Live-Musikunterricht online',
    'lessons_title_main' => 'Ein virtuelles Klassenzimmer',
    'lessons_title_accent' => 'für Musiker gebaut',
    'lessons_description' => 'Unterrichte und lerne von Angesicht zu Angesicht in einem Raum, der für Instrumente gemacht ist und nicht für Meetings: vier Kameras gleichzeitig, Noten, die beide Seiten lesen, und ein Klang, der die Musik unversehrt lässt.',

    'lessons_item_1_title' => 'Vier Kameras gleichzeitig',
    'lessons_item_1_desc' => 'Gesicht und Klaviatur von beiden Seiten - Hände und Haltung bleiben die ganze Stunde sichtbar.',

    'lessons_item_2_title' => 'Dein Handy als Klavierkamera',
    'lessons_item_2_desc' => 'Code scannen, und das Handy wird zur Kamera über der Klaviatur - ohne Zusatzgerät, ohne Kabel.',

    'lessons_item_3_title' => 'Gemeinsame Noten',
    'lessons_item_3_desc' => 'Öffne ein PDF für beide Seiten, blättert gemeinsam um und markiere direkt auf der Seite.',

    'lessons_item_4_title' => 'Klang für Musik',
    'lessons_item_4_desc' => 'Hochauflösender Klang, der Klangfarbe und Dynamik behält, statt sie wegzufiltern.',

    'lessons_item_5_title' => 'Sechs Layouts',
    'lessons_item_5_desc' => 'Wechsle per Klick zwischen Lehrkraft-Fokus, geteilter Klaviatur und Notenansicht.',

    'lessons_cta' => 'Live-Unterricht entdecken',

    // ── Beschriftungen im Unterrichtsraum-Bild ────────────────────────────
    // Die Texte sitzen in fest breiten Pillen im SVG; lange Entsprechungen
    // würden überlaufen, deshalb bewusst kurz gehalten.
    'mockup_dashboard' => 'Übersicht',
    'mockup_live' => 'LIVE',
    'mockup_title' => 'Harmoniva-Stunde',
    'mockup_student_link' => 'Schülerlink',
    'mockup_end_lesson' => 'Beenden',
    'mockup_teacher_name' => 'Anna Weber',
    'mockup_teacher_short' => 'Anna',
    'mockup_student_name' => 'Jonas',
    'mockup_teacher_role' => 'Lehrkraft',
    'mockup_student_role' => 'Schüler',
    'mockup_layout' => 'LAYOUT',
    'mockup_everyone' => 'Alle',
    'mockup_layout_hint' => 'Schüler sehen dein gewähltes Layout.',
    'mockup_preset_piano' => 'Klavier',
    'mockup_preset_faces' => 'Gesichter',
    'mockup_preset_others' => 'Andere',
    'mockup_preset_practice' => 'Üben',
    'mockup_preset_sheet' => 'Noten',
    'mockup_preset_screen' => 'Bildschirm',
    'mockup_devices' => 'GERÄTE',
    'mockup_connected' => '1/2 verbunden',
    'mockup_you' => 'Anna Weber (du)',
    'mockup_computer' => 'Computer',
    'mockup_phone' => 'Telefon',
    'mockup_connect' => 'Verbinden',
    'mockup_teacher_piano' => 'Anna - Klavierkamera',
    'mockup_student_piano' => 'Jonas - Klavierkamera',
    'mockup_leave' => 'Verlassen',

    // ── Schüler, Lehrkräfte und Schulen ───────────────────────────────────
    'roles_label' => 'Für alle',
    'roles_title_main' => 'Schüler, Lehrkräfte',
    'roles_title_accent' => '& Schulen',
    'roles_description' => 'Eine Plattform für Lernende, Musikpädagogen und Institutionen - vom täglichen Üben über Live-Unterricht bis zur kompletten Schulverwaltung.',

    'role_student_title' => 'Schülerbereich',
    'role_student_subtitle' => 'Persönliches Lern-Dashboard',
    'role_student_item_1' => 'Personalisierte Gehörbildung, Musikspiele und KI-Werkzeuge rund um die Uhr',
    'role_student_item_2' => 'Lehrkraft finden, Stunden buchen und live im Browser teilnehmen',
    'role_student_item_3' => 'Hausaufgaben erledigen und den Fortschritt in jedem Bereich verfolgen',
    'role_student_item_4' => 'Erfolge sammeln, in der Rangliste steigen und im Community-Feed teilen',

    'role_teacher_title' => 'Lehrkraftbereich',
    'role_teacher_subtitle' => 'Live-Unterricht + Unterrichts-CRM',
    'role_teacher_item_1' => 'Mit einem Klick einen Unterrichtsraum öffnen und den Link weitergeben',
    'role_teacher_item_2' => 'Aufgaben stellen - selbst gebaut oder KI-generiert - und jede Antwort sehen',
    'role_teacher_item_3' => 'Termine, Kalender, Nachrichten, Dokumente und Bewertungen an einem Ort',
    'role_teacher_item_4' => 'Öffentliches Lehrkraftprofil plus Auswertungen je Schüler und Klasse',

    'role_school_title' => 'Musikschulbereich',
    'role_school_subtitle' => 'Zentrale für mehrere Lehrkräfte',
    'role_school_item_1' => 'Mehrere Lehrkräfte, Fachbereiche und Klassengruppen verwalten',
    'role_school_item_2' => 'Live-Unterricht schulweit und eine gemeinsame Materialsammlung',
    'role_school_item_3' => 'Zentrale Abrechnung, Abos und schulweite Auswertungen',
    'role_school_item_4' => 'Eigenes Branding und White-Label-Optionen',

    // ── Gehörbildungsstudio und Übungsbibliothek ──────────────────────────
    'exercises_label' => 'Gehörbildungsstudio & Übungsbibliothek',
    'exercises_title_main' => 'Klügere Gehörbildung.',
    'exercises_title_accent' => 'Stärkere Musikalität.',
    'exercises_description' => 'Bring dein musikalisches Können weiter - mit geführten Lernpfaden, frei konfigurierbaren Übungen und KI-gestütztem Training. Meistere Intervalle, Akkorde, Tonleitern, Rhythmus und mehr, abgestimmt auf dein Niveau.',

    'ex_intervals_title' => 'Intervalle & Akkorde',
    'ex_intervals_desc' => 'Erkenne melodische und harmonische Intervalle, Akkordtypen, Geschlechter und Umkehrungen nach Gehör.',

    'ex_scales_title' => 'Tonleitern & Modi',
    'ex_scales_desc' => 'Unterscheide Dur, Moll, Pentatonik und Kirchentonarten und baue dabei dein tonales Gespür auf.',

    'ex_rhythm_title' => 'Rhythmus & Diktat',
    'ex_rhythm_desc' => 'Schärfe deine rhythmische Genauigkeit, erkenne musikalische Muster und schreibe gehörte Melodien in Noten.',

    'ex_path_title' => 'Lernpfad',
    'ex_path_desc' => 'Folge einem strukturierten Weg mit Übungen, die sich an deinem Niveau und deinen Ergebnissen entlangbewegen.',

    'ex_setup_title' => 'Übungsstudio',
    'ex_setup_desc' => 'Stell dir eigene Übungseinheiten zusammen: Übungstyp, Schwierigkeit und musikalische Einstellungen.',

    'ex_ai_title' => 'KI-gestützte Übungen',
    'ex_ai_desc' => 'Lass dir Gehörbildungsübungen von der KI erzeugen - zugeschnitten auf deine musikalischen Ziele und dein Niveau.',

    'ex_badge_premium' => 'Premium',

    // ── Musikspiele ───────────────────────────────────────────────────────
    'games_title_main' => 'Lerne durch Spiele.',
    'games_title_accent' => 'Trainiere dein Gehör mit Spaß',
    'games_description' => 'Sechs schnelle Spiele für echtes Gehör — Tonhöhe, Intervalle, melodisches Gedächtnis, Rhythmus und Akkorde — mit Punkten, Serien und Ranglisten.',
    // ── Virtuelles Klavier ────────────────────────────────────────────────
    'piano_description' => 'Eine komplette Klaviatur im Browser, mit echtem Klang. Übe Tonerkennung, probier ein Intervall aus oder such die Stelle, die deine Lehrkraft gerade gespielt hat.',

    // ── Preise ────────────────────────────────────────────────────────────
    // Einen Raum eröffnen dürfen laut config/plans.php nur Lehrkraft- und
    // Schul-Premiumpläne; in den Einzelplänen gibt es dieses Recht nicht.
    // Der Text sagt genau das: teilnehmen kann jede und jeder, eröffnen die Lehrkraft.
    'plan_premium_tagline' => 'Jedes Werkzeug, das wir bauen - ohne Tageslimits.',
    'plan_free_feat_6_pre' => 'Nimm an',
    'plan_free_feat_6_strong' => 'Live-Stunden',
    'plan_free_feat_6_rest' => 'teil, die deine Lehrkraft eröffnet',
    'plan_teachers_feat_6_strong' => 'Live-Unterricht geben',
    'plan_teachers_feat_6_rest' => '— vier Kameras, gemeinsame Noten und :hours Stunden pro Monat',

    // ── Abschluss: KI und Fortschritt ─────────────────────────────────────
    'closing_label' => 'KI & Fortschritt',
    'closing_title_main' => 'Sieh jeden Schritt nach vorn,',
    'closing_title_accent' => 'begleitet von KI',
    'closing_description' => 'Übungen, Spiele, Stunden und Hausaufgaben laufen in einem Dashboard zusammen - und in einem KI-Tutor, der es liest, deine Fragen beantwortet und entscheidet, was du als Nächstes übst.',

    'closing_item_1_title' => 'Frag den KI-Tutor alles',
    'closing_item_1_desc' => 'Theorie, eine Stelle, die einfach nicht sitzen will, oder eine Übung, die du gerade verhauen hast - zu jeder Tageszeit.',

    'closing_item_2_title' => 'Ein Übungsplan, der mitdenkt',
    'closing_item_2_desc' => 'Harmoniva liest deine Ergebnisse und wählt das Nächste aus - die Zeit geht an die Schwachstellen, nicht an die leichten Punkte.',

    'closing_item_3_title' => 'Fortschritt, den beide sehen',
    'closing_item_3_desc' => 'Treffsicherheit, Serien und Erfolge an einem Ort - und deine Lehrkraft öffnet vor der Stunde dasselbe Bild.',

    'closing_cta_line' => 'Der Start ist kostenlos. Keine Karte, keine Einrichtung, nichts zu installieren.',

];
