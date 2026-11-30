<?php

/*
 * Copy deck for the French landing page (`welcome.blade.php`).
 *
 * Mirrors `resources/lang/en/landing.php` key for key. It sits apart from
 * `app.welcome` on purpose: the locales still on the previous landing template
 * read `app.welcome.*`, and so do the navbar, the games page and the standalone
 * layout. Keeping the new copy here means neither can disturb the other.
 *
 * Register of address: vouvoiement, matching `fr/app.php` and `fr/pages.php`,
 * where `tu` does not appear once.
 */

return [

    'page_title' => 'Harmoniva - La plateforme complète d\'éducation musicale',
    // Google cuts the snippet around 155 characters.
    'page_description' => 'Formation auditive, jeux musicaux, studio de piano, cours en direct et devoirs : tous les outils du musicien, du professeur et de l\'école.',

    // Organization node in the page's JSON-LD graph.
    'skip_to_content' => 'Aller au contenu',

    'org_description' => 'Harmoniva est une plateforme d\'éducation musicale en ligne : exercices de formation auditive, jeux musicaux, studio de piano virtuel, cours en ligne en direct avec de vrais professeurs, et suivi des devoirs et de la progression pour les élèves, les enseignants et les écoles de musique.',

    // ── Navigation ────────────────────────────────────────────────────────
    //
    // Only the labels the old nav had no word for; Fonctionnalités, Jeux,
    // Tarifs and Piano keep their existing `app.welcome.nav_*` keys.
    'nav_live_lessons' => 'En direct',
    'nav_learn_teach' => 'Pour tous',
    'nav_ear_training' => 'Oreille',
    'nav_progress' => 'Progression',

    // The bar is tight with eight links, so the upgrade button says just the verb.
    'nav_upgrade' => 'Premium',

    // Footer entries the shared partial does not have yet.
    'footer_live_lessons' => 'Cours en direct',
    'footer_community' => 'Communauté',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Éducation musicale personnalisée',
    'hero_title_main' => 'Apprenez et enseignez la musique',
    'hero_title_accent' => 'Comme jamais auparavant',

    // The promise, then the scope. The lead is one line on desktop; the
    // description below it is three hand-set lines.
    'hero_lead' => 'Tout ce qu\'il faut pour la musique, au même endroit.',
    // Same deal as the lead: one sentence, three deliberate lines.
    'hero_description_1' => 'Découvrez une formation auditive personnalisée, des cours',
    'hero_description_2' => 'en direct avec de vrais professeurs, la gestion des devoirs, un',
    'hero_description_3' => 'agenda et un CRM, un studio de piano virtuel, des jeux et plus encore.',

    // ── Ear training studio & exercise library ────────────────────────────
    'exercises_label' => 'Studio de formation auditive et bibliothèque d\'exercices',
    'exercises_title_main' => 'Une oreille plus sûre.',
    'exercises_title_accent' => 'Un musicien plus solide.',
    'exercises_description' => 'Allez plus loin avec des parcours d\'apprentissage guidés, des exercices entièrement personnalisables et une pratique assistée par IA. Maîtrisez les intervalles, les accords, les gammes, le rythme et bien plus, avec un entraînement adapté à votre niveau.',

    'ex_intervals_title' => 'Intervalles & accords',
    'ex_intervals_desc' => 'Reconnaissez à l\'oreille intervalles mélodiques et harmoniques, types d\'accords, qualités et renversements.',

    'ex_scales_title' => 'Gammes & modes',
    'ex_scales_desc' => 'Identifiez les gammes majeures, mineures, pentatoniques et modales en affinant votre oreille tonale.',

    'ex_rhythm_title' => 'Rythme & dictée',
    'ex_rhythm_desc' => 'Gagnez en précision rythmique, reconnaissez les motifs musicaux et transcrivez des mélodies en notation.',

    'ex_path_title' => 'Parcours d\'apprentissage',
    'ex_path_desc' => 'Suivez un parcours structuré avec des exercices progressifs adaptés à votre niveau et à vos résultats.',

    'ex_setup_title' => 'Studio de configuration',
    'ex_setup_desc' => 'Composez vos séances en choisissant types d\'exercices, niveaux de difficulté et réglages musicaux.',

    'ex_ai_title' => 'Exercices assistés par IA',
    'ex_ai_desc' => 'Générez des exercices de formation auditive avec l\'IA, adaptés à vos objectifs et à votre niveau.',

    'ex_badge_premium' => 'Premium',

    // ── Music games ───────────────────────────────────────────────────────
    'games_title_main' => 'Apprenez par le jeu.',
    'games_title_accent' => 'Entraînez votre oreille en jouant',
    'games_description' => 'Six jeux nerveux sur de vraies compétences musicales — hauteur, intervalles, mémoire mélodique, rythme et accords — avec scores et classements.',
    // ── Virtual piano ─────────────────────────────────────────────────────
    'piano_description' => 'Un clavier complet dans votre navigateur, avec un son réaliste. Travaillez la reconnaissance des notes, essayez un intervalle ou retrouvez le passage que votre professeur vient de jouer en cours.',

    // ── Pricing ───────────────────────────────────────────────────────────
    //
    // Hosting a lesson room is a teacher/school premium capability; anyone can
    // join a room from the link a teacher shares. The copy says exactly that.
    'plan_premium_tagline' => 'Tous nos outils, sans les limites quotidiennes.',
    'plan_free_feat_6_pre' => 'Participez aux',
    'plan_free_feat_6_strong' => 'cours en ligne en direct',
    'plan_free_feat_6_rest' => 'organisés par votre professeur',
    'plan_teachers_feat_6_strong' => 'Animez des cours en direct',
    'plan_teachers_feat_6_rest' => '— quatre caméras, partitions partagées et :hours heures par mois',

    // ── Features ──────────────────────────────────────────────────────────
    'features_label' => 'Fonctionnalités',
    'features_title_main' => 'Explorez un monde de',
    'features_title_accent' => 'possibilités musicales',
    'features_description' => 'Des outils puissants pour apprendre, pratiquer, enseigner et échanger, pensés pour chaque étape de votre parcours musical.',

    'feature_teachers_title' => 'Trouvez un professeur',
    'feature_teachers_desc' => 'Parcourez de vrais professeurs, lisez leurs profils et les avis de leurs élèves, puis réservez le créneau qui vous convient. Votre prochain professeur est à quelques clics.',

    'feature_lessons_title' => 'Cours en ligne en direct',
    'feature_lessons_desc' => 'Retrouvez votre professeur dans une salle pensée pour la musique : quatre caméras, partitions partagées et un son qui conserve chaque nuance de votre instrument. Rien à installer.',

    'feature_ear_title' => 'Formation auditive personnalisée',
    'feature_ear_desc' => 'Intervalles, accords, gammes, rythme et dictée : des exercices qui lisent votre niveau et s\'adaptent à mesure que votre oreille s\'affine, question après question.',

    'feature_assignments_title' => 'Devoirs & progression',
    'feature_assignments_desc' => 'Le professeur donne le travail, l\'élève le réalise, et les deux voient précision, séries et points faibles composer une même image claire au fil du temps.',

    'feature_games_title' => 'Jeux musicaux interactifs',
    'feature_games_desc' => 'Une pratique qui a le goût du jeu : des parties rapides et addictives qui aiguisent l\'oreille, le rythme, la mémoire et la reconnaissance des accords, pendant que le score vous fait revenir.',

    'feature_community_title' => 'Communauté musicale',
    'feature_community_desc' => 'Partagez ce que vous travaillez, suivez d\'autres musiciens, célébrez chaque étape et grimpez dans les classements aux côtés de joueurs du monde entier.',

    // ── Live online lessons ───────────────────────────────────────────────
    //
    // Every claim here maps to something Derslik actually does: four paired
    // cameras, PDF scores with page turning and a pen, music-mode audio, six
    // layout presets, phone-as-piano-camera, and a waiting room the teacher
    // controls. Nothing aspirational.
    'lessons_label' => 'Cours de musique en ligne en direct',
    'lessons_title_main' => 'Une salle de cours',
    'lessons_title_accent' => 'pensée pour les musiciens',
    'lessons_description' => 'Enseignez et apprenez en face à face dans une salle pensée pour les instruments, pas pour les réunions : quatre caméras à la fois, des partitions lisibles des deux côtés et un son qui préserve la musique.',

    'lessons_item_1_title' => 'Quatre caméras à la fois',
    'lessons_item_1_desc' => 'Visage et clavier des deux côtés : les mains et la posture restent visibles tout le cours.',

    'lessons_item_2_title' => 'Votre téléphone en caméra piano',
    'lessons_item_2_desc' => 'Scannez un code et le téléphone filme le clavier d\'en haut : sans matériel ni câbles.',

    'lessons_item_3_title' => 'Partitions partagées',
    'lessons_item_3_desc' => 'Ouvrez un PDF des deux côtés, tournez les pages ensemble et annotez-le au stylo en expliquant.',

    'lessons_item_4_title' => 'Un son fait pour la musique',
    'lessons_item_4_desc' => 'Un son haute fidélité qui conserve le timbre et les nuances au lieu de les filtrer.',

    'lessons_item_5_title' => 'Six dispositions de salle',
    'lessons_item_5_desc' => 'Passez du professeur en grand aux claviers côte à côte ou à la partition, en un clic.',

    'lessons_cta' => 'Découvrir les cours en direct',

    // Labels inside the lesson-room mockup, which mirrors the real Derslik room.
    'mockup_dashboard' => 'Accueil',
    'mockup_live' => 'EN DIRECT',
    'mockup_title' => 'Cours Harmoniva',
    'mockup_student_link' => 'Lien élève',
    'mockup_end_lesson' => 'Terminer',
    'mockup_teacher_name' => 'Claire Lenoir',
    'mockup_teacher_short' => 'Claire',
    'mockup_student_name' => 'Lucas',
    'mockup_teacher_role' => 'Professeure',
    'mockup_student_role' => 'Élève',
    'mockup_layout' => 'AFFICHAGE',
    'mockup_everyone' => 'Tous',
    'mockup_layout_hint' => 'Les élèves voient la vue que vous choisissez.',
    'mockup_preset_piano' => 'Piano',
    'mockup_preset_faces' => 'Visages',
    'mockup_preset_others' => 'L\'autre',
    'mockup_preset_practice' => 'Pratique',
    'mockup_preset_sheet' => 'Partition',
    'mockup_preset_screen' => 'Écran',
    'mockup_devices' => 'APPAREILS',
    'mockup_connected' => '1/2 connectés',
    'mockup_you' => 'Claire Lenoir (vous)',
    'mockup_computer' => 'Ordinateur',
    'mockup_phone' => 'Téléphone',
    'mockup_connect' => 'Connecter',
    'mockup_teacher_piano' => 'Claire · caméra piano',
    'mockup_student_piano' => 'Lucas · caméra piano',
    'mockup_leave' => 'Quitter',

    // ── Students, teachers & schools ──────────────────────────────────────
    'roles_label' => 'Pour tous',
    'roles_title_main' => 'Élèves, enseignants',
    'roles_title_accent' => '& écoles',
    'roles_description' => 'Une seule plateforme pour les élèves, les professeurs de musique et les institutions : de la pratique quotidienne aux cours en direct et à la gestion complète d\'une école.',

    'role_student_title' => 'Portail élève',
    'role_student_subtitle' => 'Tableau de bord personnel',
    'role_student_item_1' => 'Formation auditive personnalisée, jeux musicaux et outils IA 24h/24',
    'role_student_item_2' => 'Trouvez un professeur, réservez des cours et rejoignez-les en direct',
    'role_student_item_3' => 'Faites vos devoirs et suivez votre progression dans chaque domaine',
    'role_student_item_4' => 'Gagnez des succès, grimpez dans les classements et partagez sur le fil',

    'role_teacher_title' => 'Portail enseignant',
    'role_teacher_subtitle' => 'Cours en direct + CRM pédagogique',
    'role_teacher_item_1' => 'Ouvrez une salle de cours en un clic et partagez le lien avec un élève',
    'role_teacher_item_2' => 'Attribuez des exercices, créés à la main ou par l\'IA, et voyez chaque réponse',
    'role_teacher_item_3' => 'Planning, agenda, messagerie, documents et avis d\'élèves au même endroit',
    'role_teacher_item_4' => 'Un profil public de professeur et des analyses détaillées par élève et par classe',

    'role_school_title' => 'Portail école de musique',
    'role_school_subtitle' => 'Hub institutionnel multi-enseignants',
    'role_school_item_1' => 'Gérez plusieurs enseignants, départements et groupes de classe',
    'role_school_item_2' => 'Des cours en direct pour toute l\'école et une bibliothèque commune',
    'role_school_item_3' => 'Facturation centralisée, abonnements et analyses à l\'échelle de l\'école',
    'role_school_item_4' => 'Branding personnalisé et options en marque blanche',

    // ── Closing section ───────────────────────────────────────────────────
    'closing_label' => 'IA & progression',
    'closing_title_main' => 'Voyez chaque pas en avant,',
    'closing_title_accent' => 'guidé par l\'IA',
    'closing_description' => 'Exercices, jeux, cours et devoirs alimentent un seul tableau de bord, et un tuteur IA qui le lit, répond à vos questions et décide de votre prochaine séance.',

    'closing_item_1_title' => 'Posez toutes vos questions au tuteur IA',
    'closing_item_1_desc' => 'Parlez théorie, d\'un passage qui résiste ou d\'un exercice que vous venez de rater, à toute heure.',

    'closing_item_2_title' => 'Un plan de travail qui s\'adapte',
    'closing_item_2_desc' => 'Harmoniva lit vos résultats et choisit la suite : le temps va aux points faibles, pas aux acquis.',

    'closing_item_3_title' => 'Une progression visible des deux côtés',
    'closing_item_3_desc' => 'Précision, séries et succès au même endroit, et votre professeur ouvre la même vue avant le cours.',

    'closing_cta_line' => 'Gratuit au départ. Sans carte, sans configuration, rien à installer.',

    'hero_cta_dashboard' => 'Accéder au tableau de bord',
    'hero_cta_register' => 'Commencer gratuitement',
    'hero_cta_login' => 'Vous avez déjà un compte ?',
    'hero_piano_label' => 'Piano interactif — cliquez sur une touche',

];
