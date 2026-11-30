<?php

/*
 * Copy deck for the Spanish landing page (`welcome.blade.php`).
 *
 * Mirrors `resources/lang/en/landing.php` key for key. It sits apart from
 * `app.welcome` on purpose: the locales still on the previous landing template
 * read `app.welcome.*`, and so do the navbar, the games page and the standalone
 * layout. Keeping the new copy here means neither can disturb the other.
 *
 * Register of address: tuteo (tú), matching `es/app.php` and `es/pages.php`,
 * where `usted` does not appear once.
 */

return [

    'page_title' => 'Harmoniva - La plataforma completa de educación musical',
    // Google cuts the snippet around 155 characters.
    'page_description' => 'Entrenamiento auditivo, juegos musicales, estudio de piano, clases online en directo y tareas: todo lo que necesita un músico, profesor o escuela.',

    // Organization node in the page's JSON-LD graph.
    'skip_to_content' => 'Saltar al contenido',

    'org_description' => 'Harmoniva es una plataforma de educación musical online: ejercicios de entrenamiento auditivo, juegos musicales, un estudio de piano virtual, clases online en directo con profesores reales y gestión de tareas y progreso para alumnos, profesores y escuelas de música.',

    // ── Navigation ────────────────────────────────────────────────────────
    //
    // Only the labels the old nav had no word for; Funciones, Juegos, Precios
    // and Piano keep their existing `app.welcome.nav_*` keys.
    'nav_live_lessons' => 'En directo',
    'nav_learn_teach' => 'Aprende y enseña',
    'nav_ear_training' => 'Oído',
    'nav_progress' => 'Progreso',

    // The bar is tight with eight links, so the upgrade button says just the verb.
    'nav_upgrade' => 'Mejorar',

    // Footer entries the shared partial does not have yet.
    'footer_live_lessons' => 'Clases en directo',
    'footer_community' => 'Comunidad',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Educación musical personalizada',
    'hero_title_main' => 'Aprende y enseña música',
    'hero_title_accent' => 'Como nunca antes',

    // The promise, then the scope. The lead is one line on desktop; the
    // description below it is three hand-set lines.
    'hero_lead' => 'Todo lo que necesitas para la música, en un solo lugar.',
    // Same deal as the lead: one sentence, three deliberate lines.
    'hero_description_1' => 'Descubre entrenamiento auditivo personalizado, clases online',
    'hero_description_2' => 'en directo con profesores reales, gestión de tareas, calendario',
    'hero_description_3' => 'y CRM, un estudio de piano virtual, juegos musicales y mucho más.',

    // ── Ear training studio & exercise library ────────────────────────────
    'exercises_label' => 'Estudio de entrenamiento auditivo y biblioteca de ejercicios',
    'exercises_title_main' => 'Entrena el oído con cabeza.',
    'exercises_title_accent' => 'Gana músculo musical.',
    'exercises_description' => 'Lleva tus habilidades musicales más lejos con rutas de aprendizaje guiadas, ejercicios totalmente personalizables y práctica asistida por IA. Domina intervalos, acordes, escalas, ritmo y mucho más, con un entrenamiento a la medida de tu nivel.',

    'ex_intervals_title' => 'Intervalos y acordes',
    'ex_intervals_desc' => 'Reconoce de oído intervalos melódicos y armónicos, tipos de acorde, cualidades e inversiones.',

    'ex_scales_title' => 'Escalas y modos',
    'ex_scales_desc' => 'Identifica escalas mayores, menores, pentatónicas y modales mientras afinas tu oído tonal.',

    'ex_rhythm_title' => 'Ritmo y dictado',
    'ex_rhythm_desc' => 'Gana precisión rítmica, reconoce patrones musicales y transcribe melodías a notación.',

    'ex_path_title' => 'Ruta de aprendizaje',
    'ex_path_desc' => 'Sigue un recorrido estructurado con ejercicios progresivos ajustados a tu nivel y a tu rendimiento.',

    'ex_setup_title' => 'Estudio de ejercicios',
    'ex_setup_desc' => 'Crea sesiones a medida eligiendo tipos de ejercicio, niveles de dificultad y ajustes musicales.',

    'ex_ai_title' => 'Ejercicios con IA',
    'ex_ai_desc' => 'Genera ejercicios de entrenamiento auditivo con IA, adaptados a tus objetivos y a tu nivel.',

    'ex_badge_premium' => 'Premium',

    // ── Music games ───────────────────────────────────────────────────────
    'games_title_main' => 'Aprende jugando.',
    'games_title_accent' => 'Entrena tu oído con diversión',
    'games_description' => 'Seis juegos rápidos sobre habilidades musicales reales —afinación, intervalos, memoria melódica, ritmo y acordes— con puntuaciones y rachas.',
    // ── Virtual piano ─────────────────────────────────────────────────────
    'piano_description' => 'Un teclado completo en tu navegador, con sonido realista. Trabaja el reconocimiento de notas, prueba un intervalo o busca el pasaje que tu profesor acaba de tocar en clase.',

    // ── Pricing ───────────────────────────────────────────────────────────
    //
    // Hosting a lesson room is a teacher/school premium capability; anyone can
    // join a room from the link a teacher shares. The copy says exactly that.
    'plan_premium_tagline' => 'Todas nuestras herramientas, sin límites diarios.',
    'plan_free_feat_6_pre' => 'Únete a las',
    'plan_free_feat_6_strong' => 'clases online en directo',
    'plan_free_feat_6_rest' => 'que organice tu profesor',
    'plan_teachers_feat_6_strong' => 'Imparte clases en directo',
    'plan_teachers_feat_6_rest' => '— cuatro cámaras, partituras compartidas y :hours horas al mes',

    // ── Features ──────────────────────────────────────────────────────────
    'features_label' => 'Funciones',
    'features_title_main' => 'Explora un mundo de',
    'features_title_accent' => 'posibilidades musicales',
    'features_description' => 'Herramientas potentes para aprender, practicar, enseñar y conectar, pensadas para cada etapa de tu camino musical.',

    'feature_teachers_title' => 'Encuentra profesores',
    'feature_teachers_desc' => 'Explora profesores reales, lee sus perfiles y las opiniones de sus alumnos, y reserva la hora que encaje en tu semana. Tu próximo profesor está a unos clics.',

    'feature_lessons_title' => 'Clases online en directo',
    'feature_lessons_desc' => 'Encuentra a tu profesor en un aula hecha para la música: cuatro cámaras, partituras compartidas y un audio que conserva cada matiz de tu instrumento. Nada que instalar.',

    'feature_ear_title' => 'Entrenamiento auditivo personalizado',
    'feature_ear_desc' => 'Intervalos, acordes, escalas, ritmo y dictado: ejercicios que leen tu nivel y se siguen adaptando a medida que tu oído se afina, pregunta tras pregunta.',

    'feature_assignments_title' => 'Tareas y progreso',
    'feature_assignments_desc' => 'El profesor plantea el trabajo, el alumno lo resuelve y ambos ven cómo la precisión, las rachas y los puntos débiles forman una misma imagen clara con el tiempo.',

    'feature_games_title' => 'Juegos musicales interactivos',
    'feature_games_desc' => 'Práctica con sabor a juego: partidas rápidas y adictivas que agudizan el oído, el ritmo, la memoria y el reconocimiento de acordes mientras la puntuación te hace volver.',

    'feature_community_title' => 'Comunidad musical',
    'feature_community_desc' => 'Comparte lo que estás trabajando, sigue a otros músicos, celebra cada logro y escala las clasificaciones junto a jugadores de todo el mundo.',

    // ── Live online lessons ───────────────────────────────────────────────
    //
    // Every claim here maps to something Derslik actually does: four paired
    // cameras, PDF scores with page turning and a pen, music-mode audio, six
    // layout presets, phone-as-piano-camera, and a waiting room the teacher
    // controls. Nothing aspirational.
    'lessons_label' => 'Clases de música online en directo',
    'lessons_title_main' => 'Un aula virtual',
    'lessons_title_accent' => 'hecha para músicos',
    'lessons_description' => 'Enseña y aprende cara a cara en un aula pensada para instrumentos, no para reuniones: cuatro cámaras a la vez, partituras compartidas en ambos lados y un audio que mantiene la música intacta.',

    'lessons_item_1_title' => 'Cuatro cámaras a la vez',
    'lessons_item_1_desc' => 'Cara y teclado en ambos lados: las manos y la postura quedan visibles toda la clase.',

    'lessons_item_2_title' => 'Tu móvil como cámara del piano',
    'lessons_item_2_desc' => 'Escanea un código y el móvil se vuelve una cámara sobre el teclado: sin equipo extra ni cables.',

    'lessons_item_3_title' => 'Partituras compartidas',
    'lessons_item_3_desc' => 'Abre un PDF para los dos lados, pasa las páginas a la vez y anótalo con el lápiz mientras explicas.',

    'lessons_item_4_title' => 'Audio pensado para la música',
    'lessons_item_4_desc' => 'Audio de alta fidelidad que conserva el timbre y la dinámica en lugar de filtrarlos.',

    'lessons_item_5_title' => 'Seis diseños de aula',
    'lessons_item_5_desc' => 'Cambia entre foco en el profesor, teclados divididos o foco en la partitura con un solo clic.',

    'lessons_cta' => 'Descubre las clases en directo',

    // Labels inside the lesson-room mockup, which mirrors the real Derslik room.
    'mockup_dashboard' => 'Panel',
    'mockup_live' => 'EN VIVO',
    'mockup_title' => 'Clase de Harmoniva',
    'mockup_student_link' => 'Enlace clase',
    'mockup_end_lesson' => 'Finalizar',
    'mockup_teacher_name' => 'Elena Navarro',
    'mockup_teacher_short' => 'Elena',
    'mockup_student_name' => 'Mateo',
    'mockup_teacher_role' => 'Profesora',
    'mockup_student_role' => 'Alumno',
    'mockup_layout' => 'DISEÑO',
    'mockup_everyone' => 'Todos',
    'mockup_layout_hint' => 'Los alumnos ven el diseño que elijas.',
    'mockup_preset_piano' => 'Piano',
    'mockup_preset_faces' => 'Caras',
    'mockup_preset_others' => 'Del otro',
    'mockup_preset_practice' => 'Práctica',
    'mockup_preset_sheet' => 'Partitura',
    'mockup_preset_screen' => 'Pantalla',
    'mockup_devices' => 'EQUIPOS',
    'mockup_connected' => '1/2 conectados',
    'mockup_you' => 'Elena Navarro (tú)',
    'mockup_computer' => 'Ordenador',
    'mockup_phone' => 'Móvil',
    'mockup_connect' => 'Conectar',
    'mockup_teacher_piano' => 'Elena · cámara del piano',
    'mockup_student_piano' => 'Mateo · cámara del piano',
    'mockup_leave' => 'Salir',

    // ── Students, teachers & schools ──────────────────────────────────────
    'roles_label' => 'Para todos',
    'roles_title_main' => 'Alumnos, profesores',
    'roles_title_accent' => 'y escuelas',
    'roles_description' => 'Una sola plataforma para alumnos particulares, educadores musicales e instituciones: de la práctica diaria a las clases en directo y la gestión completa de una escuela.',

    'role_student_title' => 'Portal del alumno',
    'role_student_subtitle' => 'Panel de aprendizaje personal',
    'role_student_item_1' => 'Entrenamiento auditivo personalizado, juegos musicales y herramientas de IA 24/7',
    'role_student_item_2' => 'Encuentra un profesor, reserva clases y únete en directo desde el navegador',
    'role_student_item_3' => 'Completa tareas y sigue tu progreso en todas las áreas de habilidad',
    'role_student_item_4' => 'Gana logros, escala las clasificaciones y comparte en el feed de la comunidad',

    'role_teacher_title' => 'Portal del profesor',
    'role_teacher_subtitle' => 'Clases en directo + CRM docente',
    'role_teacher_item_1' => 'Abre un aula en directo con un clic y comparte el enlace con tu alumno',
    'role_teacher_item_2' => 'Asigna ejercicios, creados a mano o con IA, y revisa cada respuesta',
    'role_teacher_item_3' => 'Agenda, calendario, mensajería, documentos y opiniones de alumnos en un solo lugar',
    'role_teacher_item_4' => 'Un perfil público de profesor y analíticas detalladas por alumno y por clase',

    'role_school_title' => 'Portal de la escuela de música',
    'role_school_subtitle' => 'Centro institucional multiprofesor',
    'role_school_item_1' => 'Gestiona varios profesores, departamentos y grupos de clase',
    'role_school_item_2' => 'Clases en directo para toda la escuela y una biblioteca común de material docente',
    'role_school_item_3' => 'Facturación centralizada, suscripciones y analíticas de toda la escuela',
    'role_school_item_4' => 'Marca personalizada y opciones de marca blanca',

    // ── Closing section ───────────────────────────────────────────────────
    'closing_label' => 'IA y progreso',
    'closing_title_main' => 'Mira cada paso que das,',
    'closing_title_accent' => 'guiado por IA',
    'closing_description' => 'Ejercicios, juegos, clases y tareas alimentan un único panel, y un tutor de IA que lo lee, responde a tus preguntas y decide qué practicas a continuación.',

    'closing_item_1_title' => 'Pregúntale lo que sea al tutor de IA',
    'closing_item_1_desc' => 'Habla de teoría, de un pasaje que no te sale o de un ejercicio que acabas de fallar, a cualquier hora del día.',

    'closing_item_2_title' => 'Un plan de práctica que se adapta',
    'closing_item_2_desc' => 'Harmoniva lee tus resultados y elige lo siguiente, así el tiempo va a tus puntos débiles y no a lo que ya dominas.',

    'closing_item_3_title' => 'Un progreso que ven los dos',
    'closing_item_3_desc' => 'Precisión, rachas y logros en un mismo sitio, y tu profesor abre esa misma imagen antes de la clase.',

    'closing_cta_line' => 'Empezar es gratis. Sin tarjeta, sin configuración, nada que instalar.',

    'hero_cta_dashboard' => 'Ir al panel',
    'hero_cta_register' => 'Empezar gratis',
    'hero_cta_login' => '¿Ya tienes una cuenta?',
    'hero_piano_label' => 'Piano interactivo — pulsa una tecla',

];
