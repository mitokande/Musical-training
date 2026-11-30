<?php

/*
 * Ana sayfanın Türkçe metinleri (`welcome.blade.php`).
 *
 * Bu dosyanın varlığı, routes/web.php'deki /{locale} rotasına "tr artık yeni ana
 * sayfa şablonunu kullanabilir" demektir. Sayfanın geri kalan metinleri zaten
 * `app.welcome.*` altında çevrilidir.
 *
 * Terim tercihleri, sitenin mevcut Türkçe metinleriyle uyumlu tutulmuştur:
 * aralık (interval), akor (chord), gam (scale), mod (mode), ritim, ezgi diktesi
 * (melodic dictation), perde (pitch), çevrim (inversion), tını (timbre),
 * nüans (dynamics), nota (sheet music), Öğrenme Yolu (Learning Path).
 * Hitap biçimi resmî "siz".
 */

return [

    // 43 karakter.
    'page_title' => 'Harmoniva - Eksiksiz Müzik Eğitim Platformu',
    // 149 karakter: Google snippet'i ~155'te kesiyor.
    'page_description' => 'Kulak eğitimi, müzik oyunları, piyano stüdyosu, canlı dersler ve ödevler - müzisyen, öğretmen ve müzik okullarının tüm araçları tek bir yerde.',

    'skip_to_content' => 'İçeriğe geç',

    'org_description' => 'Harmoniva bir çevrimiçi müzik eğitim platformudur: kulak eğitimi egzersizleri, müzik oyunları, sanal piyano stüdyosu, gerçek öğretmenlerle canlı çevrimiçi dersler ve öğrenciler, öğretmenler ile müzik okulları için ödev ve ilerleme takibi.',

    // ── Gezinme ───────────────────────────────────────────────────────────
    'nav_live_lessons' => 'Canlı Dersler',
    'nav_learn_teach' => 'Öğren ve Öğret',
    'nav_ear_training' => 'Kulak Eğitimi',
    'nav_progress' => 'İlerleme',
    'nav_upgrade' => 'Yükselt',

    'footer_live_lessons' => 'Canlı Dersler',
    'footer_community' => 'Topluluk',

    // ── Hero ──────────────────────────────────────────────────────────────
    'hero_badge' => 'Kişiselleştirilmiş Müzik Eğitimi',
    'hero_title_main' => 'Müzik Öğrenin ve Öğretin',
    'hero_title_accent' => 'Hiç Olmadığı Gibi',

    // Açıklama üç satıra elle bölünmüştür; satır uzunlukları İngilizce
    // sürümdekine yakın tutulmuştur ki masaüstündeki sabit düzen bozulmasın.
    'hero_lead' => 'Müzik İçin İhtiyacınız Olan Her Şey, Tek Bir Yerde.',
    'hero_description_1' => 'Kişiselleştirilmiş kulak eğitimi, gerçek öğretmenlerle canlı',
    'hero_description_2' => 'dersler, ödev yönetimi, takvim ve CRM araçları, sanal piyano',
    'hero_description_3' => 'stüdyosu, etkileşimli müzik oyunları ve çok daha fazlası.',

    'hero_cta_dashboard' => 'Panele Git',
    'hero_cta_register' => 'Ücretsiz Başla',
    'hero_cta_login' => 'Zaten bir hesabınız var mı?',
    'hero_piano_label' => 'Etkileşimli Piyano - bir tuşa tıklayın',

    // ── Özellikler ────────────────────────────────────────────────────────
    'features_label' => 'Özellikler',
    'features_title_main' => 'Müziğin Sınırsız',
    'features_title_accent' => 'Dünyasını Keşfedin',
    'features_description' => 'Öğrenmek, çalışmak, öğretmek ve bağlantı kurmak için güçlü araçlar; müzik yolculuğunuzun her aşaması için tasarlandı.',

    'feature_teachers_title' => 'Müzik Öğretmeni Bulun',
    'feature_teachers_desc' => 'Gerçek öğretmenlere göz atın, profillerini ve öğrenci yorumlarını okuyun, haftanıza uyan saati seçip dersi ayırtın. Yeni öğretmeniniz birkaç tık uzakta.',

    'feature_lessons_title' => 'Canlı Çevrimiçi Dersler',
    'feature_lessons_desc' => 'Öğretmeninizle müzik için kurulmuş bir odada buluşun: dört kamera, ortak nota ve çalgınızın her nüansını koruyan ses. Kurulum gerekmez.',

    'feature_ear_title' => 'Kişiselleştirilmiş Kulak Eğitimi',
    'feature_ear_desc' => 'Aralık, akor, gam, ritim ve dikte: seviyenizi okuyan ve kulağınız keskinleştikçe soru soru kendini ayarlayan egzersizler.',

    'feature_assignments_title' => 'Ödevler ve İlerleme',
    'feature_assignments_desc' => 'Öğretmen ödevi verir, öğrenci çalışır; iki taraf da doğruluk oranını, serileri ve zayıf noktaları zaman içinde tek bir tabloda görür.',

    'feature_games_title' => 'Etkileşimli Müzik Oyunları',
    'feature_games_desc' => 'Oyun gibi hissettiren çalışma: perde, ritim, bellek ve akor tanımayı keskinleştiren hızlı oyunlar; skor sizi ekrana geri çağırır.',

    'feature_community_title' => 'Müzik Topluluğu',
    'feature_community_desc' => 'Üzerinde çalıştığınızı paylaşın, başka müzisyenleri takip edin, her kilometre taşını kutlayın ve dünyanın dört yanındaki oyuncularla sıralamada yükselin.',

    // ── Canlı çevrimiçi dersler ───────────────────────────────────────────
    'lessons_label' => 'Canlı Çevrimiçi Müzik Dersleri',
    'lessons_title_main' => 'Müzisyenler İçin Kurulmuş',
    'lessons_title_accent' => 'sanal bir sınıf',
    'lessons_description' => 'Toplantı için değil, çalgı için tasarlanmış bir ders odasında yüz yüze öğretin ve öğrenin: aynı anda dört kamera, iki tarafın da okuyabildiği nota ve müziği olduğu gibi aktaran ses.',

    'lessons_item_1_title' => 'Aynı anda dört kamera',
    'lessons_item_1_desc' => 'İki taraftan da yüz ve klavye görüntüsü; eller ve duruş ders boyunca görünür kalır.',

    'lessons_item_2_title' => 'Telefonunuz piyano kamerası',
    'lessons_item_2_desc' => 'Kodu okutun, telefon klavyeyi tepeden gören kameraya dönüşsün - ek donanım ve kablo yok.',

    'lessons_item_3_title' => 'Ortak nota',
    'lessons_item_3_desc' => 'PDF notayı iki tarafa birden açın, sayfaları birlikte çevirin ve kalemle üzerine işaretleyin.',

    'lessons_item_4_title' => 'Müziğe uygun ses',
    'lessons_item_4_desc' => 'Tınıyı ve nüansları süzüp atmak yerine koruyan yüksek çözünürlüklü ses.',

    'lessons_item_5_title' => 'Altı sınıf düzeni',
    'lessons_item_5_desc' => 'Öğretmen odağı, bölünmüş klavye veya nota odağı arasında tek tıkla geçin.',

    'lessons_cta' => 'Canlı Dersleri Keşfedin',

    // ── Ders odası görselindeki etiketler ─────────────────────────────────
    // Metinler SVG içinde sabit genişlikli rozetlere yerleşir; uzun karşılıklar
    // taşma yapacağı için kısa tutulmuştur.
    'mockup_dashboard' => 'Panel',
    'mockup_live' => 'CANLI',
    'mockup_title' => 'Harmoniva dersi',
    'mockup_student_link' => 'Öğrenci linki',
    'mockup_end_lesson' => 'Dersi bitir',
    'mockup_teacher_name' => 'Ayşe Yılmaz',
    'mockup_teacher_short' => 'Ayşe',
    'mockup_student_name' => 'Can',
    'mockup_teacher_role' => 'Öğretmen',
    'mockup_student_role' => 'Öğrenci',
    'mockup_layout' => 'DÜZEN',
    'mockup_everyone' => 'Herkes',
    'mockup_layout_hint' => 'Öğrenciler seçtiğiniz düzeni görür.',
    'mockup_preset_piano' => 'Piyano',
    'mockup_preset_faces' => 'Yüzler',
    'mockup_preset_others' => 'Diğeri',
    'mockup_preset_practice' => 'Çalışma',
    'mockup_preset_sheet' => 'Nota',
    'mockup_preset_screen' => 'Ekran',
    'mockup_devices' => 'CİHAZLAR',
    'mockup_connected' => '1/2 bağlı',
    'mockup_you' => 'Ayşe Yılmaz (siz)',
    'mockup_computer' => 'Bilgisayar',
    'mockup_phone' => 'Telefon',
    'mockup_connect' => 'Bağla',
    'mockup_teacher_piano' => 'Ayşe - piyano kamerası',
    'mockup_student_piano' => 'Can - piyano kamerası',
    'mockup_leave' => 'Ayrıl',

    // ── Öğrenciler, öğretmenler ve okullar ────────────────────────────────
    'roles_label' => 'Herkes İçin',
    'roles_title_main' => 'Öğrenciler, Öğretmenler',
    'roles_title_accent' =>'ve Okullar',
    'roles_description' => 'Bireysel öğrenenler, müzik eğitmenleri ve kurumlar için tek platform - günlük çalışmadan canlı derslere ve okul yönetiminin tamamına.',

    'role_student_title' => 'Öğrenci Paneli',
    'role_student_subtitle' => 'Kişisel öğrenme paneli',
    'role_student_item_1' => 'Kişiselleştirilmiş kulak eğitimi, müzik oyunları ve 7/24 yapay zekâ araçları',
    'role_student_item_2' => 'Öğretmen bulun, ders ayırtın ve tarayıcıdan canlı derse katılın',
    'role_student_item_3' => 'Ödevleri tamamlayın, her beceri alanındaki ilerlemenizi izleyin',
    'role_student_item_4' => 'Başarımlar kazanın, sıralamada yükselin ve topluluk akışında paylaşın',

    'role_teacher_title' => 'Öğretmen Paneli',
    'role_teacher_subtitle' => 'Canlı ders + öğretim CRM’i',
    'role_teacher_item_1' => 'Tek tıkla canlı ders odası açın ve bağlantıyı öğrencinizle paylaşın',
    'role_teacher_item_2' => 'Ödev verin - elle hazırlanmış ya da yapay zekâ üretimi - ve her yanıtı görün',
    'role_teacher_item_3' => 'Randevu, takvim, mesajlaşma, belgeler ve öğrenci yorumları tek yerde',
    'role_teacher_item_4' => 'Herkese açık öğretmen profili ve öğrenci ile sınıf bazında ayrıntılı analiz',

    'role_school_title' => 'Müzik Okulu Paneli',
    'role_school_subtitle' => 'Çok öğretmenli kurum merkezi',
    'role_school_item_1' => 'Birden çok öğretmeni, bölümü ve sınıf grubunu yönetin',
    'role_school_item_2' => 'Okul genelinde canlı dersler ve ortak bir öğretim materyali kitaplığı',
    'role_school_item_3' => 'Merkezî faturalandırma, abonelikler ve okul genelinde analiz',
    'role_school_item_4' => 'Özel marka kimliği ve beyaz etiket seçenekleri',

    // ── Kulak eğitimi stüdyosu ve egzersiz kitaplığı ──────────────────────
    'exercises_label' => 'Kulak Eğitimi Stüdyosu ve Egzersiz Kitaplığı',
    'exercises_title_main' => 'Daha Akıllı Kulak Eğitimi.',
    'exercises_title_accent' => 'Daha Güçlü Müzik Becerileri.',
    'exercises_description' => 'Rehberli öğrenme yolları, tümüyle özelleştirilebilir egzersizler ve yapay zekâ destekli çalışmayla müzikal yetilerinizi ileri taşıyın. Aralıkları, akorları, gamları, ritmi ve fazlasını seviyenize göre öğrenin.',

    'ex_intervals_title' => 'Aralıklar ve Akorlar',
    'ex_intervals_desc' => 'Ezgisel ve armonik aralıkları, akor türlerini, niteliklerini ve çevrimlerini kulaktan tanıyın.',

    'ex_scales_title' => 'Gamlar ve Modlar',
    'ex_scales_desc' => 'Majör, minör, pentatonik ve modal gamları ayırt ederken tonal algınızı geliştirin.',

    'ex_rhythm_title' => 'Ritim ve Dikte',
    'ex_rhythm_desc' => 'Ritmik doğruluğunuzu geliştirin, müzikal kalıpları tanıyın ve duyduğunuz ezgileri notaya dökün.',

    'ex_path_title' => 'Öğrenme Yolu',
    'ex_path_desc' => 'Seviyenize ve performansınıza göre ilerleyen egzersizlerle yapılandırılmış bir öğrenme rotası izleyin.',

    'ex_setup_title' => 'Egzersiz Kurulum Stüdyosu',
    'ex_setup_desc' => 'Egzersiz türünü, zorluk seviyesini ve müzikal ayarları seçerek kendi kulak eğitimi seansınızı kurun.',

    'ex_ai_title' => 'Yapay Zekâ Destekli Egzersizler',
    'ex_ai_desc' => 'Müzikal hedeflerinize ve seviyenize göre uyarlanmış kulak eğitimi egzersizlerini yapay zekâyla üretin.',

    'ex_badge_premium' => 'Premium',

    // ── Müzik oyunları ────────────────────────────────────────────────────
    'games_title_main' => 'Oyunlarla öğrenin.',
    'games_title_accent' => 'Kulağınızı eğlenerek eğitin',
    'games_description' => 'Gerçek müzik becerileri üzerine kurulu altı hızlı oyun — perde, aralık, ezgi belleği, ritim ve akorlar — puanlar, seriler ve sıralamalarla.',
    // ── Sanal piyano ──────────────────────────────────────────────────────
    'piano_description' => 'Tarayıcınızda gerçekçi sesli tam bir klavye. Nota tanıma çalışın, bir aralığı deneyin ya da öğretmeninizin derste çaldığı pasajı bulun.',

    // ── Fiyatlandırma ─────────────────────────────────────────────────────
    // Canlı ders barındırma, config/plans.php'de yalnızca öğretmen/okul premium
    // planına tanımlıdır; bireysel planlarda bu yetki yoktur. Metin bunu birebir
    // yansıtır: katılmak herkese açık, barındırmak öğretmen planında.
    'plan_premium_tagline' => 'Ürettiğimiz her araç, günlük sınır olmadan.',
    'plan_free_feat_6_pre' => 'Öğretmeninizin açtığı',
    'plan_free_feat_6_strong' => 'canlı çevrimiçi derslere',
    'plan_free_feat_6_rest' => 'katılın',
    'plan_teachers_feat_6_strong' => 'Canlı ders açın',
    'plan_teachers_feat_6_rest' => '— dört kamera, ortak nota ve ayda :hours saat',

    // ── Kapanış: yapay zekâ ve ilerleme ───────────────────────────────────
    'closing_label' => 'Yapay Zekâ ve İlerleme',
    'closing_title_main' => 'Attığınız Her Adımı Görün,',
    'closing_title_accent' => 'yapay zekâ rehberliğinde',
    'closing_description' => 'Egzersizler, oyunlar, dersler ve ödevler tek bir panelde birleşir - ve onu okuyan, sorularınızı yanıtlayan, sıradaki çalışmanızı belirleyen bir yapay zekâ eğitmeni.',

    'closing_item_1_title' => 'Yapay zekâ eğitmenine her şeyi sorun',
    'closing_item_1_desc' => 'Teori, bir türlü oturmayan bir pasaj ya da az önce kaçırdığınız bir egzersiz - günün her saati konuşun.',

    'closing_item_2_title' => 'Kendini ayarlayan çalışma planı',
    'closing_item_2_desc' => 'Harmoniva sonuçlarınızı okur ve sıradakini seçer; zaman kolay sorulara değil, zayıf noktalara ayrılır.',

    'closing_item_3_title' => 'İki tarafın da gördüğü ilerleme',
    'closing_item_3_desc' => 'Doğruluk, seriler ve başarımlar tek yerde - öğretmeniniz dersten önce aynı tabloyu açar.',

    'closing_cta_line' => 'Başlamak ücretsiz. Kart yok, kurulum yok, indirilecek bir şey yok.',

];
