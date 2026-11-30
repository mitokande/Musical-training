<?php

/*
 * Copy deck for the Portuguese landing page (`welcome.blade.php`).
 *
 * Mirrors `resources/lang/en/landing.php` key for key. It sits apart from
 * `app.welcome` on purpose: the locales still on the previous landing template
 * read `app.welcome.*`, and so do the navbar, the games page and the standalone
 * layout. Keeping the new copy here means neither can disturb the other.
 *
 * Register of address: "você", matching `pt/app.php` and `pt/pages.php`, where
 * "tu" does not appear once. Variant: Brazilian Portuguese - the existing files
 * are unambiguous (usuário 57 / utilizador 1, celular 7 / telemóvel 0,
 * arquivo 12 / ficheiro 0), so celular, tela and gerenciar are the right words.
 */

return [

    'page_title' => 'Harmoniva - A plataforma completa de educação musical',
    // Google cuts the snippet around 155 characters.
    'page_description' => 'Treinamento auditivo, jogos musicais, estúdio de piano, aulas online ao vivo e tarefas: todas as ferramentas para músicos, professores e escolas.',

    // Organization node in the page's JSON-LD graph.
    'skip_to_content' => 'Ir para o conteúdo',

    'org_description' => 'A Harmoniva é uma plataforma de educação musical online: exercícios de treinamento auditivo, jogos musicais, um estúdio de piano virtual, aulas online ao vivo com professores reais e acompanhamento de tarefas e progresso para alunos, professores e escolas de música.',

    // ── Navigation ────────────────────────────────────────────────────────
    //
    // Only the labels the old nav had no word for; Recursos, Jogos, Planos and
    // Piano keep their existing `app.welcome.nav_*` keys.
    'nav_live_lessons' => 'Ao vivo',
    'nav_learn_teach' => 'Aprenda e ensine',
    'nav_ear_training' => 'Ouvido',
    'nav_progress' => 'Progresso',

    // The bar is tight with eight links, so the upgrade button says just the verb.
    'nav_upgrade' => 'Premium',

    // Footer entries the shared partial does not have yet.
    'footer_live_lessons' => 'Aulas ao vivo',
    'footer_community' => 'Comunidade',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Educação musical personalizada',
    'hero_title_main' => 'Aprenda e ensine música',
    'hero_title_accent' => 'Como nunca antes',

    // The promise, then the scope. The lead is one line on desktop; the
    // description below it is three hand-set lines.
    'hero_lead' => 'Tudo o que você precisa para a música, em um só lugar.',
    // Same deal as the lead: one sentence, three deliberate lines.
    'hero_description_1' => 'Descubra treinamento auditivo personalizado, aulas online',
    'hero_description_2' => 'ao vivo com professores reais, gestão de tarefas, agenda e CRM,',
    'hero_description_3' => 'um estúdio de piano virtual, jogos musicais interativos e muito mais.',

    // ── Ear training studio & exercise library ────────────────────────────
    'exercises_label' => 'Estúdio de treinamento auditivo e biblioteca de exercícios',
    'exercises_title_main' => 'Um ouvido mais seguro.',
    'exercises_title_accent' => 'Um músico mais sólido.',
    'exercises_description' => 'Leve suas habilidades musicais mais longe com caminhos de aprendizagem guiados, exercícios totalmente personalizáveis e prática assistida por IA. Domine intervalos, acordes, escalas, ritmo e muito mais, com um treinamento sob medida para o seu nível.',

    'ex_intervals_title' => 'Intervalos e acordes',
    'ex_intervals_desc' => 'Reconheça de ouvido intervalos melódicos e harmônicos, tipos de acorde, qualidades e inversões.',

    'ex_scales_title' => 'Escalas e modos',
    'ex_scales_desc' => 'Identifique escalas maiores, menores, pentatônicas e modais enquanto afina seu ouvido tonal.',

    'ex_rhythm_title' => 'Ritmo e ditado',
    'ex_rhythm_desc' => 'Ganhe precisão rítmica, reconheça padrões musicais e transcreva melodias em notação.',

    'ex_path_title' => 'Caminho de aprendizagem',
    'ex_path_desc' => 'Siga um percurso estruturado com exercícios progressivos ajustados ao seu nível e aos seus resultados.',

    'ex_setup_title' => 'Estúdio de exercícios',
    'ex_setup_desc' => 'Monte suas sessões escolhendo tipos de exercício, níveis de dificuldade e ajustes musicais.',

    'ex_ai_title' => 'Exercícios com IA',
    'ex_ai_desc' => 'Gere exercícios de treinamento auditivo com IA, sob medida para seus objetivos e seu nível.',

    'ex_badge_premium' => 'Premium',

    // ── Music games ───────────────────────────────────────────────────────
    'games_title_main' => 'Aprenda jogando.',
    'games_title_accent' => 'Treine seu ouvido se divertindo',
    'games_description' => 'Seis jogos rápidos sobre habilidades musicais reais — afinação, intervalos, memória melódica, ritmo e acordes — com pontuações e rankings.',
    // ── Virtual piano ─────────────────────────────────────────────────────
    'piano_description' => 'Um teclado completo no seu navegador, com som realista. Trabalhe o reconhecimento de notas, experimente um intervalo ou encontre a passagem que seu professor acabou de tocar na aula.',

    // ── Pricing ───────────────────────────────────────────────────────────
    //
    // Hosting a lesson room is a teacher/school premium capability; anyone can
    // join a room from the link a teacher shares. The copy says exactly that.
    'plan_premium_tagline' => 'Todas as nossas ferramentas, sem os limites diários.',
    'plan_free_feat_6_pre' => 'Participe das',
    'plan_free_feat_6_strong' => 'aulas online ao vivo',
    'plan_free_feat_6_rest' => 'que seu professor conduzir',
    'plan_teachers_feat_6_strong' => 'Conduza aulas ao vivo',
    'plan_teachers_feat_6_rest' => '— quatro câmeras, partituras compartilhadas e :hours horas por mês',

    // ── Features ──────────────────────────────────────────────────────────
    'features_label' => 'Recursos',
    'features_title_main' => 'Explore um mundo de',
    'features_title_accent' => 'possibilidades musicais',
    'features_description' => 'Ferramentas poderosas para aprender, praticar, ensinar e se conectar, pensadas para cada etapa da sua jornada musical.',

    'feature_teachers_title' => 'Encontre professores',
    'feature_teachers_desc' => 'Explore professores reais, leia seus perfis e as avaliações dos alunos, e reserve o horário que cabe na sua semana. Seu próximo professor está a poucos cliques.',

    'feature_lessons_title' => 'Aulas online ao vivo',
    'feature_lessons_desc' => 'Encontre seu professor em uma sala feita para música: quatro câmeras, partituras compartilhadas e um áudio que preserva cada nuance do seu instrumento. Nada para instalar.',

    'feature_ear_title' => 'Treinamento auditivo personalizado',
    'feature_ear_desc' => 'Intervalos, acordes, escalas, ritmo e ditado: exercícios que leem seu nível e seguem se adaptando conforme seu ouvido afina, pergunta após pergunta.',

    'feature_assignments_title' => 'Tarefas e progresso',
    'feature_assignments_desc' => 'O professor passa o trabalho, o aluno resolve, e os dois veem precisão, sequências e pontos fracos formarem um quadro claro ao longo do tempo.',

    'feature_games_title' => 'Jogos musicais interativos',
    'feature_games_desc' => 'Prática com cara de jogo: partidas rápidas e viciantes que afiam ouvido, ritmo, memória e reconhecimento de acordes, enquanto a pontuação faz você voltar.',

    'feature_community_title' => 'Comunidade musical',
    'feature_community_desc' => 'Compartilhe o que você está estudando, siga outros músicos, celebre cada conquista e suba nos rankings ao lado de jogadores do mundo todo.',

    // ── Live online lessons ───────────────────────────────────────────────
    //
    // Every claim here maps to something Derslik actually does: four paired
    // cameras, PDF scores with page turning and a pen, music-mode audio, six
    // layout presets, phone-as-piano-camera, and a waiting room the teacher
    // controls. Nothing aspirational.
    'lessons_label' => 'Aulas de música online ao vivo',
    'lessons_title_main' => 'Uma sala de aula',
    'lessons_title_accent' => 'feita para músicos',
    'lessons_description' => 'Ensine e aprenda frente a frente em uma sala pensada para instrumentos, não para reuniões: quatro câmeras ao mesmo tempo, partituras legíveis dos dois lados e um áudio que mantém a música intacta.',

    'lessons_item_1_title' => 'Quatro câmeras ao mesmo tempo',
    'lessons_item_1_desc' => 'Rosto e teclado dos dois lados: mãos e postura ficam visíveis a aula inteira.',

    'lessons_item_2_title' => 'Seu celular como câmera do piano',
    'lessons_item_2_desc' => 'Escaneie um código e o celular filma o teclado de cima: sem equipamento extra nem cabos.',

    'lessons_item_3_title' => 'Partituras compartilhadas',
    'lessons_item_3_desc' => 'Abra um PDF dos dois lados, vire as páginas junto e anote com a caneta enquanto explica.',

    'lessons_item_4_title' => 'Um áudio feito para música',
    'lessons_item_4_desc' => 'Áudio de alta fidelidade que preserva timbre e dinâmica em vez de filtrá-los.',

    'lessons_item_5_title' => 'Seis layouts de sala',
    'lessons_item_5_desc' => 'Alterne entre foco no professor, teclados lado a lado ou foco na partitura com um clique.',

    'lessons_cta' => 'Conheça as aulas ao vivo',

    // Labels inside the lesson-room mockup, which mirrors the real Derslik room.
    'mockup_dashboard' => 'Painel',
    'mockup_live' => 'AO VIVO',
    'mockup_title' => 'Aula Harmoniva',
    'mockup_student_link' => 'Link do aluno',
    'mockup_end_lesson' => 'Encerrar',
    'mockup_teacher_name' => 'Camila Souza',
    'mockup_teacher_short' => 'Camila',
    'mockup_student_name' => 'Pedro',
    'mockup_teacher_role' => 'Professora',
    'mockup_student_role' => 'Aluno',
    'mockup_layout' => 'LAYOUT',
    'mockup_everyone' => 'Todos',
    'mockup_layout_hint' => 'Os alunos veem o layout que você escolher.',
    'mockup_preset_piano' => 'Piano',
    'mockup_preset_faces' => 'Rostos',
    'mockup_preset_others' => 'Do outro',
    'mockup_preset_practice' => 'Prática',
    'mockup_preset_sheet' => 'Partitura',
    'mockup_preset_screen' => 'Tela',
    'mockup_devices' => 'DISPOSITIVOS',
    'mockup_connected' => '1/2 conectados',
    'mockup_you' => 'Camila Souza (você)',
    'mockup_computer' => 'Computador',
    'mockup_phone' => 'Celular',
    'mockup_connect' => 'Conectar',
    'mockup_teacher_piano' => 'Camila · câmera do piano',
    'mockup_student_piano' => 'Pedro · câmera do piano',
    'mockup_leave' => 'Sair',

    // ── Students, teachers & schools ──────────────────────────────────────
    'roles_label' => 'Para todos',
    'roles_title_main' => 'Alunos, professores',
    'roles_title_accent' => 'e escolas',
    'roles_description' => 'Uma única plataforma para alunos, educadores musicais e instituições: da prática diária às aulas ao vivo e à gestão completa de uma escola.',

    'role_student_title' => 'Portal do aluno',
    'role_student_subtitle' => 'Painel de aprendizagem pessoal',
    'role_student_item_1' => 'Treinamento auditivo personalizado, jogos musicais e ferramentas de IA 24/7',
    'role_student_item_2' => 'Encontre um professor, reserve aulas e entre ao vivo pelo navegador',
    'role_student_item_3' => 'Faça as tarefas e acompanhe seu progresso em todas as áreas',
    'role_student_item_4' => 'Ganhe conquistas, suba nos rankings e compartilhe no feed da comunidade',

    'role_teacher_title' => 'Portal do professor',
    'role_teacher_subtitle' => 'Aulas ao vivo + CRM para ensino',
    'role_teacher_item_1' => 'Abra uma sala ao vivo com um clique e compartilhe o link com um aluno',
    'role_teacher_item_2' => 'Passe exercícios, criados à mão ou com IA, e veja cada resposta',
    'role_teacher_item_3' => 'Agenda, calendário, mensagens, documentos e avaliações dos alunos em um lugar',
    'role_teacher_item_4' => 'Um perfil público de professor e análises detalhadas por aluno e por turma',

    'role_school_title' => 'Portal da escola de música',
    'role_school_subtitle' => 'Hub institucional multi-professores',
    'role_school_item_1' => 'Gerencie vários professores, departamentos e turmas',
    'role_school_item_2' => 'Aulas ao vivo para toda a escola e uma biblioteca comum de material',
    'role_school_item_3' => 'Cobrança centralizada, assinaturas e análises de toda a escola',
    'role_school_item_4' => 'Marca personalizada e opções white-label',

    // ── Closing section ───────────────────────────────────────────────────
    'closing_label' => 'IA e progresso',
    'closing_title_main' => 'Veja cada passo à frente,',
    'closing_title_accent' => 'guiado por IA',
    'closing_description' => 'Exercícios, jogos, aulas e tarefas alimentam um único painel, e um tutor de IA que lê tudo, responde suas perguntas e decide o que você pratica a seguir.',

    'closing_item_1_title' => 'Pergunte qualquer coisa ao tutor de IA',
    'closing_item_1_desc' => 'Fale sobre teoria, sobre uma passagem que não sai ou sobre um exercício que você acabou de errar, a qualquer hora.',

    'closing_item_2_title' => 'Um plano de estudo que se adapta',
    'closing_item_2_desc' => 'A Harmoniva lê seus resultados e escolhe o que vem depois: o tempo vai para os pontos fracos, não para o que você já domina.',

    'closing_item_3_title' => 'Um progresso que os dois veem',
    'closing_item_3_desc' => 'Precisão, sequências e conquistas em um só lugar, e seu professor abre esse mesmo quadro antes da aula.',

    'closing_cta_line' => 'Começar é grátis. Sem cartão, sem configuração, nada para instalar.',

    'hero_cta_dashboard' => 'Ir para o painel',
    'hero_cta_register' => 'Comece grátis',
    'hero_cta_login' => 'Já tem uma conta?',
    'hero_piano_label' => 'Piano interativo — clique em uma tecla',

];
