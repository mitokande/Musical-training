# Ana sayfa + canlı ders rehberi çeviri promptu

> Bu dosyayı yeni bir Claude Code sekmesine olduğu gibi yapıştır, sonuna hangi dili
> çevireceğini yaz. Örn: **"Bu promptu esas alarak Fransızca (fr) için uygula."**

---

## Görev

Harmoniva'nın yeni ana sayfasını ve canlı ders rehberi sayfasını hedef dile çevir.
Tasarım birebir aynı kalacak; yalnızca metin katmanı değişecek.

**Durum:** `en`, `tr`, `de` tamamlandı. Kalan: `fr`, `es`, `pt`, `it`.

---

## 1. Mimari — neyi nereye yazacağın

Çeviri iki dosyadan ibaret. Blade'e, route'a, CSS'e dokunmana gerek yok.

| Ne | Dosya | Anahtar |
|---|---|---|
| Ana sayfa metinleri | `resources/lang/{dil}/landing.php` (yeni oluştur) | 141 |
| Canlı ders rehberi | `resources/lang/{dil}/pages.php` içine `live_lessons_guide` bölümü | 207 |

**Dili devreye alan mekanizma:** `routes/web.php` içindeki `/{locale}` rotası
`file_exists(resource_path("lang/{$locale}/landing.php"))` kontrolü yapar.
Dosya varsa `welcome` (yeni şablon), yoksa `welcome-legacy` (eski şablon) sunulur.
Yani **`landing.php`'yi oluşturduğun an o dil yeni sayfaya geçer.** Route'u elleme.

Sayfanın geri kalan ~148 metni `app.welcome.*` altından gelir ve yedi dilde zaten
çevrilidir. **`app.welcome` anahtarlarını ana sayfa metni için EZME** — o anahtarları
`partials/navbar.blade.php`, `games/index.blade.php` ve `layouts/standalone.blade.php`
de okuyor; üzerine yazarsan o sayfaları bozarsın.

İlgili diğer dosyalar (bunlar dilden bağımsız, dokunma):
- `resources/views/welcome.blade.php` — yeni şablon
- `resources/views/welcome-legacy.blade.php` — eski şablon, çevrilmemiş diller için
- `resources/views/partials/landing/lesson-room-mockup.blade.php` — elle çizilmiş SVG ders odası; etiketleri `landing.mockup_*` anahtarlarından gelir
- `public/images/landing/*.jpg` — ders odasındaki 4 gerçek fotoğraf

---

## 2. Çeviri kriterleri

**1. Hitap biçimini varsayma, ölç.** Her dilin mevcut dosyalarında yerleşik bir hitap
vardır; yeni metinler onların yanında duracağı için uyuşmazlık anında göze çarpar.

```bash
php -r '$p=require "resources/lang/fr/pages.php"; $t=""; array_walk_recursive($p, function($v) use (&$t){ if(is_string($v)) $t.=" ".$v; });
printf("vous:%d  tu/ton:%d\n", preg_match_all("/\bvous\b/i",$t), preg_match_all("/\b(tu|ton|ta|tes)\b/i",$t));'
```

Şu ana kadarki bulgular: **de → "du"** (gayrı resmî), **tr → resmî "siz"**.
İkisi birbirinin tersi; dilin kendi dosyası ne diyorsa o.

**2. Müzik terminolojisini mevcut sözlükten al.** Uydurma, kontrol et:

```bash
php -r '$w=(require "resources/lang/fr/app.php")["welcome"];
foreach(["ex_intervals_title","ex_chords_title","ex_scales_title","ex_rhythm_title","ex_dictation_title","piano_label","level_all"] as $k) printf("%-22s %s\n",$k,$w[$k]);'
php -r '$p=require "resources/lang/fr/pages.php"; echo $p["faq"]["a1"] ?? "", "\n";'
```

Referans karşılıklar (yerleşmiş olanlar):
`ear training` → tr **kulak eğitimi** · de **Gehörbildung**
`interval` → tr **aralık** · de **Intervall**
`chord` → tr **akor** · de **Akkord**
`scale` → tr **gam** · de **Tonleiter**
`melodic dictation` → tr **dikte** · de **Melodisches Diktat**
`pitch` → tr **perde** · de **Tonhöhe**
`inversion` → tr **çevrim** · de **Umkehrung**
`timbre` → tr **tını** · de **Klangfarbe**
`dynamics` → tr **nüans** · de **Dynamik**
`sheet music` → tr **nota** · de **Noten**
`learning path` → tr **Öğrenme Yolu** · de **Lernpfad**
`assignment` → tr **ödev** · de **Hausaufgabe**
`live lesson` → tr **canlı ders** · de **Live-Unterricht**
`waiting room` → tr **bekleme odası** · de **Warteraum**

Rehber sayfası ek olarak çalgı/kamera terminolojisi ister:
upright piano (tr duvar piyanosu / de Klavier), grand piano (kuyruklu piyano / Flügel),
music desk (nota sehpası / Notenpult), key action (tuş mekanizması / Tastenmechanik),
fingering (parmak numarası / Fingersatz), framing (kadraj / Bildausschnitt),
three-quarter angle (dörtte üç açı / Dreiviertelansicht), eye height (göz hizası / Augenhöhe),
noise suppression (gürültü bastırma / Rauschunterdrückung),
dynamic range (dinamik aralık / Dynamikumfang), bandwidth (bant genişliği / Bandbreite),
clamp (kıskaç / Klemme), gooseneck clamp (esnek kollu kıskaç / Schwanenhals-Klemme).

**3. Kelime kelime değil, karşılık çevir.** İngilizce metin pazarlama dilinde değil,
deneyimli bir öğretmenin anlatımıyla yazılmış. O tonu koru. Örnekler:

- *"A camera placed low turns every explanation into a view of your chin"*
  → tr "Alçağa konan kamera her açıklamayı çene manzarasına çevirir"
- *"the weak spots get the time instead of the easy wins"*
  → tr "zaman kolay sorulara değil, zayıf noktalara ayrılır"
- *"Skills You Build by playing"* → tr "Oynayarak Kazandığınız müzik becerileri"
  (İngilizcedeki ikili yapı tek akışa dönüştü — birebir değil, karşılık)

**4. Yer tutucular birebir korunacak:** `:hours`, `:price`, `:max`, `:open`,
`:lesson_hours`. Çeviride kaybolursa sayfa yanlış bilgi gösterir.

**5. Anahtar seti birebir aynı olacak** — eksik anahtar İngilizce'ye düşer, fazlası ölü kalır.

---

## 3. Yerleşim disiplini — EN KRİTİK BÖLÜM

Diller farklı uzunlukta. Bu sayfada **sabit genişlikli ve satır sayısı sınırlı** alanlar
var; uzun çeviri oralarda ya taşar ya da sessizce kesilir.

### Tahminle ölçme, gerçek fontla ölç

Varsayılan karakter genişliğiyle yapılan tahmin 6 kutunun 4'ünde yanlış alarm verdi.
Doğru yöntem:

```bash
cd <scratch>
curl -s "https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" -H "User-Agent: Mozilla/5.0" -o pjs.css
curl -s "$(grep -oE 'https://[^)]+latin-400-normal.woff2' pjs.css | head -1)" -o pjs400.woff2
curl -s "$(grep -oE 'https://[^)]+latin-600-normal.woff2' pjs.css | head -1)" -o pjs600.woff2
python3 -c "
from fontTools.ttLib import TTFont
for n in ('400','600'):
    f=TTFont('pjs%s.woff2'%n); f.flavor=None; f.save('pjs%s.ttf'%n)"
```

```python
# measure.py
from PIL import ImageFont
def W(text, px, font='pjs400.ttf', ls=0.0):
    return ImageFont.truetype(font, px).getlength(text) + ls*px*max(len(text)-1, 0)
def wrap_lines(text, px, box, font='pjs400.ttf', ls=0.0):
    lines, cur = [], ''
    for w in text.split():
        t = (cur+' '+w).strip()
        if W(t, px, font, ls) <= box: cur = t
        else:
            if cur: lines.append(cur)
            cur = w
    if cur: lines.append(cur)
    return lines
```

### Kontrol edilecek kutular ve sınırları

| Alan | Kutu | Punto | Sınır |
|---|---|---|---|
| Egzersiz kartı açıklaması (`ex_*_desc`) | 309px | 15px, ls .015em | **3 satır — aşarsa KESİLİR** (`card-clamp-3`) |
| Kapanış kartı açıklaması (`closing_item_*_desc`) | 476px | 15px, ls .015em | **3 satır — aşarsa KESİLİR** |
| Canlı ders maddeleri (`lessons_item_*_desc`) | 392px | 16px, ls .015em | tasarım 2 satır ister (kesilmez ama 5'i de eşit olmalı) |
| Hero lead + 3 açıklama satırı | 960px | 20px / 18px | ≥1024px'te `white-space:nowrap` — **taşarsa ekrandan çıkar** |
| Bölüm başlıkları (`*_title_main/accent`) | 1088px | 48px (600) | tek satır |
| Features kutusu açıklaması | 309px | 15px | clamp yok, serbest |

Kesilme kontrolü:

```python
for k in ['ex_intervals_desc','ex_scales_desc','ex_rhythm_desc','ex_path_desc','ex_setup_desc','ex_ai_desc']:
    n = len(wrap_lines(L[k], 15, 309, 'pjs400.ttf', 0.015))
    if n > 3: print('KESİLİYOR:', k, n, 'satır')
```

Taşan metni **kısalt** (aynı anlamı veren daha kısa karşılık) — clamp'i kaldırma,
punto küçültme. Almancada iki metin böyle kısaltıldı.

### Navbar bütçesi

Sekiz bağlantı + logo + arama + iki buton, `max-w-7xl` kapsayıcıda yan yana durur.
1280px breakpoint'te **kullanılabilir genişlik 1216px**, logo **210px**
(`420×104` görsel `h-52px`'e ölçekli). Hesap:

```
210 (logo) + 8 (pl) + Σ(bağlantı metni @13.5px + 12) + 8
          + giriş butonu + 8 + kayıt butonu + 8 + 80 (arama)   ≤ 1216
```

**En az 50px pay bırak.** Almanca ilk hâlinde 65px taşıyordu; çözüm:
bağlantı puntosu 13.5px + iç boşluk 6px (`.nav-link` sınıfı, zaten uygulandı) ve
`app.welcome.nav_start_free` için kısa karşılık (de: "Kostenlos starten" → **"Loslegen"**).
Hero'daki büyük buton tam ifadeyi koruyabilir; dar olan navbar'dır.

### SVG ders odası etiketleri

Çoğu rozet sabit genişlikte. Rol rozeti ve "Leave" butonu etiket uzunluğuna göre
otomatik ölçekleniyor (düzeltildi), diğerleri **render edip gözle kontrol edilmeli**:

```python
import re, cairosvg
t = open('de.html').read()
m = re.search(r'<svg viewBox="0 0 1000 660".*?</svg>', t, re.S).group(0)
open('room.svg','w').write(m.replace('style="width:100%;height:auto;display:block;"','width="1000" height="660"'))
cairosvg.svg2png(url='room.svg', write_to='room.png', output_width=1300)
```
(cairosvg `<image>` etiketlerini çizmez; fotoğraflar boş çıkar, sorun değil —
kontrol edilen şey metin etiketleri.)

Kısa tutulması gereken etiketler: `mockup_dashboard`, `mockup_student_link`,
`mockup_end_lesson`, `mockup_preset_*` (buton 54px), `mockup_connect`,
`mockup_layout_hint` (190px kart), `mockup_*_piano` (170px çip).

İsimler yerelleştirilebilir (tr: Ayşe Yılmaz / Can · de: Anna Weber / Jonas).

---

## 4. Bu depoya özgü tuzaklar

1. **Purge edilmiş CSS.** `public/build/assets/landing-*.css` purge edilmiş bir derleme.
   **Yeni bir Tailwind sınıfı yazarsan sessizce hiçbir şey yapmaz.** Önce kontrol et:
   `grep -cF '.sm\:p-6' public/build/assets/landing-*.css` → 0 ise kullanma.
   Çözüm: sayfanın kendi `<style>` bloğuna düz CSS yaz.
2. **Blade.** Partial içinde **çok satırlı `@php ... @endphp` değişkeni dışarı vermedi**;
   tek satırlık `@php(...)` kullan. HTML attribute içine **asla `@if` yazma** — derleme kırılır.
3. **Footer paylaşılan partial** (`partials/footer.blade.php`) — düzenlersen tüm site etkilenir.
   Oraya eklenen anahtarlar yedi dilde de çevrilmeli.
4. **`git stash` kullanma** — bu depoda root sahipli dosyalar yüzünden untracked dosyaları yutuyor.
5. Dil dosyası değişince `php artisan view:clear`. Opcache 2 saniyede bir yeniler;
   hemen `curl` atarsan eski metni görebilirsin, bir kez daha dene.
6. **Üretim sunucusu.** `/home/harmoniva/public_html` canlı sitenin kendisi,
   `APP_ENV=production`. Kaydettiğin an yayında.

---

## 5. Doğrulama listesi

```bash
# anahtar + yer tutucu paritesi
php -r '
$en = require "resources/lang/en/landing.php"; $x = require "resources/lang/fr/landing.php";
$m=array_diff(array_keys($en),array_keys($x)); $e=array_diff(array_keys($x),array_keys($en));
printf("en:%d hedef:%d eksik:%d fazla:%d\n",count($en),count($x),count($m),count($e));
if($m) echo "EKSİK: ",implode(", ",$m),"\n";
foreach($en as $k=>$v){ preg_match_all("/:[a-z_]+/",$v,$a); preg_match_all("/:[a-z_]+/",$x[$k],$b);
  sort($a[0]); sort($b[0]); if($a[0]!==$b[0]) echo "YER TUTUCU: $k\n"; }'
```

- [ ] `/{dil}` 200 dönüyor ve **yeni şablonda** (`grep -c "sec-label"` > 0)
- [ ] `<title>` < 60, `meta description` < 155 karakter
- [ ] `<html lang>`, `og:locale`, canonical doğru
- [ ] 8 hreflang (7 dil + x-default) ve **karşılıklı** — her dil hepsini listeliyor
- [ ] JSON-LD parse ediliyor; `WebPage` ve `WebSite` → `inLanguage={dil}`;
      `Organization` → `description` + 6 `sameAs`
- [ ] Sayfadaki **her bağlantı** 200 veya 302 (302 = giriş isteyen sayfa, normal)
- [ ] İngilizce kalıntı taraması (şirket adresi hariç — o çevrilmez)
- [ ] Hitap tutarlılığı taraması (du/Sie, tu/vous…)
- [ ] Tüm sınırlı kutularda satır sayısı ölçümü (yukarıdaki tablo)
- [ ] Navbar bütçesi ≥ 50px pay
- [ ] SVG ders odası render edilip gözle kontrol edildi
- [ ] Rehber sayfası yapısı İngilizce ile aynı (`h2`, `h3`, `svg`, `section` sayıları)
- [ ] Rehber diyagram etiketleri çevrildi (`room_label_*`, `face_label_*`,
      `phone_angle_label`, `frame_good_label`, `light_good_label` — bunlar dil anahtarı,
      çizimin içine gömülü değil, çevirince diyagram da çevriliyor)
- [ ] `storage/logs/laravel.log` bugünkü yeni hata yok
      (mevcut gürültü: "Support mail import failed" — ilgisiz, bilinen bir sorun)
- [ ] Diğer diller ve üretim ana sayfası etkilenmedi

---

## 6. Sıra ve beklenen sonuç

1. `resources/lang/{dil}/landing.php` yaz (141 anahtar) → `/{dil}` kendiliğinden yeni şablona geçer
2. Sınırlı kutuları ölç, taşanları kısalt
3. Navbar bütçesini hesapla, gerekiyorsa `nav_start_free` için kısa karşılık
4. SVG'yi render et, etiketleri gözle kontrol et
5. `resources/lang/{dil}/pages.php` içine `live_lessons_guide` ekle (207 anahtar)
   → `/{dil}/live-lessons-guide` açılır, hreflang ve sitemap kendiliğinden güncellenir
6. Doğrulama listesini baştan sona çalıştır
7. Raporla: ne çevrildi, hangi metinler yerleşim için kısaltıldı, kalan eksikler

