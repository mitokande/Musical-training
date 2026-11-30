<?php

/*
 * Copy deck for the Italian landing page (`welcome.blade.php`).
 *
 * Mirrors `resources/lang/en/landing.php` key for key. It sits apart from
 * `app.welcome` on purpose: the locales still on the previous landing template
 * read `app.welcome.*`, and so do the navbar, the games page and the standalone
 * layout. Keeping the new copy here means neither can disturb the other.
 *
 * Register of address: informal "tu", matching `it/app.php` and `it/pages.php`,
 * where "Lei" does not appear once.
 */

return [

    'page_title' => 'Harmoniva - La piattaforma completa di educazione musicale',
    // Google cuts the snippet around 155 characters.
    'page_description' => 'Allenamento auditivo, giochi musicali, studio di pianoforte, lezioni online dal vivo e compiti: tutti gli strumenti per musicisti e insegnanti.',

    // Organization node in the page's JSON-LD graph.
    'skip_to_content' => 'Vai al contenuto',

    'org_description' => 'Harmoniva è una piattaforma di educazione musicale online: esercizi di allenamento auditivo, giochi musicali, uno studio di pianoforte virtuale, lezioni online dal vivo con insegnanti reali e gestione di compiti e progressi per studenti, insegnanti e scuole di musica.',

    // ── Navigation ────────────────────────────────────────────────────────
    //
    // Only the labels the old nav had no word for; Funzionalità, Giochi,
    // Prezzi and Pianoforte keep their existing `app.welcome.nav_*` keys.
    'nav_live_lessons' => 'Dal vivo',
    'nav_learn_teach' => 'Impara e insegna',
    'nav_ear_training' => 'Orecchio',
    'nav_progress' => 'Progressi',

    // The bar is tight with eight links, so the upgrade button says just the verb.
    'nav_upgrade' => 'Premium',

    // Footer entries the shared partial does not have yet.
    'footer_live_lessons' => 'Lezioni dal vivo',
    'footer_community' => 'Comunità',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Educazione musicale personalizzata',
    'hero_title_main' => 'Impara e insegna musica',
    'hero_title_accent' => 'Come mai prima d\'ora',

    // The promise, then the scope. The lead is one line on desktop; the
    // description below it is three hand-set lines.
    'hero_lead' => 'Tutto ciò che serve per la musica, in un unico posto.',
    // Same deal as the lead: one sentence, three deliberate lines.
    'hero_description_1' => 'Scopri allenamento auditivo personalizzato, lezioni online',
    'hero_description_2' => 'dal vivo con insegnanti reali, gestione dei compiti, calendario',
    'hero_description_3' => 'e CRM, uno studio di pianoforte virtuale, giochi musicali e altro.',

    // ── Ear training studio & exercise library ────────────────────────────
    'exercises_label' => 'Studio di allenamento auditivo e libreria di esercizi',
    'exercises_title_main' => 'Un orecchio più sicuro.',
    'exercises_title_accent' => 'Un musicista più solido.',
    'exercises_description' => 'Porta più lontano le tue capacità musicali con percorsi di apprendimento guidati, esercizi completamente personalizzabili e pratica assistita dall\'IA. Padroneggia intervalli, accordi, scale, ritmo e molto altro, con un allenamento su misura per il tuo livello.',

    'ex_intervals_title' => 'Intervalli e accordi',
    'ex_intervals_desc' => 'Riconosci ad orecchio intervalli melodici e armonici, tipi di accordo, qualità e rivolti.',

    'ex_scales_title' => 'Scale e modi',
    'ex_scales_desc' => 'Identifica scale maggiori, minori, pentatoniche e modali affinando il tuo orecchio tonale.',

    'ex_rhythm_title' => 'Ritmo e dettato',
    'ex_rhythm_desc' => 'Guadagna precisione ritmica, riconosci i pattern musicali e trascrivi melodie in notazione.',

    'ex_path_title' => 'Percorso di apprendimento',
    'ex_path_desc' => 'Segui un percorso strutturato con esercizi progressivi adatti al tuo livello e ai tuoi risultati.',

    'ex_setup_title' => 'Studio di esercizi',
    'ex_setup_desc' => 'Componi le tue sessioni scegliendo tipi di esercizio, livelli di difficoltà e impostazioni musicali.',

    'ex_ai_title' => 'Esercizi assistiti dall\'IA',
    'ex_ai_desc' => 'Genera esercizi di allenamento auditivo con l\'IA, su misura per i tuoi obiettivi e il tuo livello.',

    'ex_badge_premium' => 'Premium',

    // ── Music games ───────────────────────────────────────────────────────
    'games_title_main' => 'Impara giocando.',
    'games_title_accent' => "Allena l'orecchio divertendoti",
    'games_description' => 'Sei giochi serrati su vere capacità musicali — intonazione, intervalli, memoria melodica, ritmo e accordi — con punteggi, serie e classifiche.',
    // ── Virtual piano ─────────────────────────────────────────────────────
    'piano_description' => 'Una tastiera completa nel tuo browser, con suono realistico. Lavora sul riconoscimento delle note, prova un intervallo o ritrova il passaggio che il tuo insegnante ha appena suonato a lezione.',

    // ── Pricing ───────────────────────────────────────────────────────────
    //
    // Hosting a lesson room is a teacher/school premium capability; anyone can
    // join a room from the link a teacher shares. The copy says exactly that.
    'plan_premium_tagline' => 'Tutti i nostri strumenti, senza limiti giornalieri.',
    'plan_free_feat_6_pre' => 'Partecipa alle',
    'plan_free_feat_6_strong' => 'lezioni online dal vivo',
    'plan_free_feat_6_rest' => 'organizzate dal tuo insegnante',
    'plan_teachers_feat_6_strong' => 'Tieni lezioni dal vivo',
    'plan_teachers_feat_6_rest' => '— quattro telecamere, partiture condivise e :hours ore al mese',

    // ── Features ──────────────────────────────────────────────────────────
    'features_label' => 'Funzionalità',
    'features_title_main' => 'Esplora un mondo di',
    'features_title_accent' => 'possibilità musicali',
    'features_description' => 'Strumenti potenti per imparare, esercitarti, insegnare e connetterti, pensati per ogni tappa del tuo percorso musicale.',

    'feature_teachers_title' => 'Trova insegnanti',
    'feature_teachers_desc' => 'Esplora insegnanti reali, leggi i loro profili e le recensioni degli studenti, poi prenota l\'orario che si incastra nella tua settimana. Il tuo prossimo insegnante è a pochi clic.',

    'feature_lessons_title' => 'Lezioni online dal vivo',
    'feature_lessons_desc' => 'Incontra il tuo insegnante in un\'aula pensata per la musica: quattro telecamere, partiture condivise e un audio che conserva ogni sfumatura del tuo strumento. Niente da installare.',

    'feature_ear_title' => 'Allenamento auditivo personalizzato',
    'feature_ear_desc' => 'Intervalli, accordi, scale, ritmo e dettato: esercizi che leggono il tuo livello e continuano ad adattarsi mentre il tuo orecchio si affina, domanda dopo domanda.',

    'feature_assignments_title' => 'Compiti e progressi',
    'feature_assignments_desc' => 'L\'insegnante assegna il lavoro, lo studente lo svolge, ed entrambi vedono precisione, serie e punti deboli comporre un quadro chiaro nel tempo.',

    'feature_games_title' => 'Giochi musicali interattivi',
    'feature_games_desc' => 'Pratica che sa di gioco: partite rapide e coinvolgenti che affinano orecchio, ritmo, memoria e riconoscimento degli accordi, mentre il punteggio ti fa tornare.',

    'feature_community_title' => 'Comunità musicale',
    'feature_community_desc' => 'Condividi ciò su cui stai lavorando, segui altri musicisti, festeggia ogni traguardo e scala le classifiche accanto a giocatori di tutto il mondo.',

    // ── Live online lessons ───────────────────────────────────────────────
    //
    // Every claim here maps to something Derslik actually does: four paired
    // cameras, PDF scores with page turning and a pen, music-mode audio, six
    // layout presets, phone-as-piano-camera, and a waiting room the teacher
    // controls. Nothing aspirational.
    'lessons_label' => 'Lezioni di musica online dal vivo',
    'lessons_title_main' => 'Un\'aula virtuale',
    'lessons_title_accent' => 'pensata per i musicisti',
    'lessons_description' => 'Insegna e impara faccia a faccia in un\'aula pensata per gli strumenti, non per le riunioni: quattro telecamere insieme, partiture leggibili da entrambi i lati e un audio che mantiene intatta la musica.',

    'lessons_item_1_title' => 'Quattro telecamere insieme',
    'lessons_item_1_desc' => 'Volto e tastiera da entrambi i lati: mani e postura restano visibili per tutta la lezione.',

    'lessons_item_2_title' => 'Il telefono come camera del piano',
    'lessons_item_2_desc' => 'Scansiona un codice e il telefono riprende la tastiera dall\'alto: senza attrezzatura né cavi.',

    'lessons_item_3_title' => 'Partiture condivise',
    'lessons_item_3_desc' => 'Apri un PDF da entrambi i lati, gira le pagine insieme e annotalo con la penna mentre spieghi.',

    'lessons_item_4_title' => 'Un audio fatto per la musica',
    'lessons_item_4_desc' => 'Audio ad alta fedeltà che conserva timbro e dinamica invece di filtrarli via.',

    'lessons_item_5_title' => 'Sei layout d\'aula',
    'lessons_item_5_desc' => 'Passa dall\'insegnante in grande alle tastiere affiancate o alla partitura, con un clic.',

    'lessons_cta' => 'Scopri le lezioni dal vivo',

    // Labels inside the lesson-room mockup, which mirrors the real Derslik room.
    'mockup_dashboard' => 'Dashboard',
    'mockup_live' => 'IN DIRETTA',
    'mockup_title' => 'Lezione Harmoniva',
    'mockup_student_link' => 'Link studente',
    'mockup_end_lesson' => 'Termina',
    'mockup_teacher_name' => 'Giulia Ricci',
    'mockup_teacher_short' => 'Giulia',
    'mockup_student_name' => 'Marco',
    'mockup_teacher_role' => 'Insegnante',
    'mockup_student_role' => 'Studente',
    'mockup_layout' => 'VISTA',
    'mockup_everyone' => 'Tutti',
    'mockup_layout_hint' => 'Gli studenti vedono la vista che scegli.',
    'mockup_preset_piano' => 'Piano',
    'mockup_preset_faces' => 'Volti',
    'mockup_preset_others' => 'L\'altro',
    'mockup_preset_practice' => 'Pratica',
    'mockup_preset_sheet' => 'Partitura',
    'mockup_preset_screen' => 'Schermo',
    'mockup_devices' => 'DISPOSITIVI',
    'mockup_connected' => '1/2 connessi',
    'mockup_you' => 'Giulia Ricci (tu)',
    'mockup_computer' => 'Computer',
    'mockup_phone' => 'Telefono',
    'mockup_connect' => 'Collega',
    'mockup_teacher_piano' => 'Giulia · camera piano',
    'mockup_student_piano' => 'Marco · camera piano',
    'mockup_leave' => 'Esci',

    // ── Students, teachers & schools ──────────────────────────────────────
    'roles_label' => 'Per tutti',
    'roles_title_main' => 'Studenti, insegnanti',
    'roles_title_accent' => 'e scuole',
    'roles_description' => 'Un\'unica piattaforma per studenti, educatori musicali e istituzioni: dalla pratica quotidiana alle lezioni dal vivo e alla gestione completa di una scuola.',

    'role_student_title' => 'Portale studente',
    'role_student_subtitle' => 'Dashboard di apprendimento personale',
    'role_student_item_1' => 'Allenamento auditivo personalizzato, giochi musicali e strumenti IA 24/7',
    'role_student_item_2' => 'Trova un insegnante, prenota lezioni e partecipa dal vivo nel browser',
    'role_student_item_3' => 'Svolgi i compiti e segui i progressi in ogni area di competenza',
    'role_student_item_4' => 'Guadagna obiettivi, scala le classifiche e condividi nel feed della comunità',

    'role_teacher_title' => 'Portale insegnante',
    'role_teacher_subtitle' => 'Lezioni dal vivo + CRM didattico',
    'role_teacher_item_1' => 'Apri un\'aula dal vivo con un clic e condividi il link con uno studente',
    'role_teacher_item_2' => 'Assegna esercizi, creati a mano o con l\'IA, e vedi ogni risposta',
    'role_teacher_item_3' => 'Agenda, calendario, messaggi, documenti e recensioni degli studenti in un posto',
    'role_teacher_item_4' => 'Un profilo pubblico da insegnante e analisi dettagliate per studente e classe',

    'role_school_title' => 'Portale scuola di musica',
    'role_school_subtitle' => 'Hub istituzionale multi-insegnante',
    'role_school_item_1' => 'Gestisci più insegnanti, dipartimenti e gruppi classe',
    'role_school_item_2' => 'Lezioni dal vivo per tutta la scuola e una libreria comune di materiali',
    'role_school_item_3' => 'Fatturazione centralizzata, abbonamenti e analisi di tutta la scuola',
    'role_school_item_4' => 'Branding personalizzato e opzioni white-label',

    // ── Closing section ───────────────────────────────────────────────────
    'closing_label' => 'IA e progressi',
    'closing_title_main' => 'Guarda ogni passo avanti,',
    'closing_title_accent' => 'guidato dall\'IA',
    'closing_description' => 'Esercizi, giochi, lezioni e compiti alimentano un\'unica dashboard, e un tutor IA che la legge, risponde alle tue domande e decide cosa eserciti dopo.',

    'closing_item_1_title' => 'Chiedi qualsiasi cosa al tutor IA',
    'closing_item_1_desc' => 'Parla di teoria, di un passaggio che non viene o di un esercizio appena sbagliato, a qualsiasi ora.',

    'closing_item_2_title' => 'Un piano di studio che si adatta',
    'closing_item_2_desc' => 'Harmoniva legge i tuoi risultati e sceglie cosa viene dopo: il tempo va ai punti deboli, non a ciò che sai già.',

    'closing_item_3_title' => 'Progressi visibili da entrambi',
    'closing_item_3_desc' => 'Precisione, serie e obiettivi in un unico posto, e il tuo insegnante apre lo stesso quadro prima della lezione.',

    'closing_cta_line' => 'Iniziare è gratis. Senza carta, senza configurazione, niente da installare.',

    'hero_cta_dashboard' => 'Vai alla dashboard',
    'hero_cta_register' => 'Inizia gratis',
    'hero_cta_login' => 'Hai già un account?',
    'hero_piano_label' => 'Pianoforte interattivo — clicca un tasto',

];
