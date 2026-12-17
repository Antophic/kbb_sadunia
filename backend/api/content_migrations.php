<?php
/**
 * Idempotent editorial content migrations.
 *
 * These migrations are intentionally separate from schema migrations because
 * production is deployed over FTPS without database shell access. Each batch
 * is guarded by a settings key and every article slug remains unique, so a
 * deployment or concurrent request cannot create duplicate stories.
 */

function runEditorialContentMigrations(PDO $db): void {
    $migrationKey = 'content_migration_20261110_multimedia';

    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261111($db);
        return;
    }

    $authorStmt = $db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    );
    $authorId = (int)$authorStmt->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }

    $articles = [
        [
            'title' => 'KBB Singapura Periode 2025–2029 Dikukuhkan, Diaspora Banjar Diajak Kembangkan Investasi Gaharu',
            'slug' => 'kbb-singapura-2025-2029-dikukuhkan-investasi-gaharu',
            'excerpt' => 'Latief Omar resmi memimpin PWLN KBB Singapura periode 2025–2029. Pengukuhan menjadi momentum memperkuat silaturahmi diaspora Banjar sekaligus membuka percakapan tentang investasi gaharu.',
            'content' => <<<'HTML'
<p>Pengurus Wilayah Luar Negeri Kerukunan Bubuhan Banjar (PWLN KBB) Singapura memasuki masa bakti 2025–2029 setelah dikukuhkan oleh Ketua Umum Pengurus Pusat KBB Sadunia, H. Sahbirin Noor atau Paman Birin. H. Latief Omar dipercaya memimpin kepengurusan tersebut.</p>
<p>Dalam pertemuan itu, Paman Birin menekankan pentingnya KBB sebagai ruang silaturahmi bagi urang Banjar yang tersebar di berbagai negara. Jejaring diaspora dinilai tidak hanya menjaga hubungan kekeluargaan, tetapi juga dapat membuka kerja sama yang bermanfaat bagi Banua.</p>
<h2>Gagasan investasi gaharu</h2>
<p>Salah satu gagasan yang dibawa dalam agenda tersebut adalah peluang investasi penanaman pohon gaharu. Tawaran ini diarahkan sebagai pintu partisipasi diaspora Banjar dalam pengembangan ekonomi yang terhubung dengan daerah asal.</p>
<p>Latief Omar turut mengingatkan jejak panjang masyarakat Banjar di Singapura. Selain aktif dalam perdagangan, sejarah mencatat adanya tokoh Banjar yang pernah mendapat kepercayaan sebagai Mufti Singapura. Catatan ini memperkuat pesan bahwa kepengurusan KBB Singapura memiliki akar sejarah sekaligus tanggung jawab untuk membangun jejaring masa depan.</p>
<p><strong>Catatan redaksi:</strong> tulisan ini merupakan ringkasan redaksi KBB Sadunia berdasarkan laporan Vlood.id yang terbit 24 November 2025. Baca <a href="https://vlood.id/detail/3607/paman-birin-kukuhkan-pengurus-kbb-singapura-gaungkan-investasi-gaharu-untuk-diaspora-banjar" target="_blank" rel="noopener noreferrer">laporan sumber</a> untuk konteks selengkapnya.</p>
HTML,
            'image_url' => '/article_images/curated-202611/kbb-singapura-gaharu.jpg',
            'image_caption' => 'Suasana pertemuan PWLN KBB Singapura yang menandai dimulainya kepengurusan masa bakti 2025–2029.',
            'image_credit' => 'Vlood.id / Dokumentasi KBB Singapura',
            'video_url' => '',
            'category_slug' => 'pelantikan-kbb',
            'featured' => 0,
            'read_time' => '3 menit',
            'source_name' => 'Vlood.id',
            'source_url' => 'https://vlood.id/detail/3607/paman-birin-kukuhkan-pengurus-kbb-singapura-gaungkan-investasi-gaharu-untuk-diaspora-banjar',
            'editor_note' => 'Ringkasan orisinal redaksi dari sumber publik; foto menggunakan gambar utama dari sumber dengan kredit.',
            'meta_title' => 'KBB Singapura 2025–2029 Dikukuhkan, Dorong Investasi Gaharu',
            'meta_description' => 'KBB Singapura periode 2025–2029 dikukuhkan. Diaspora Banjar diajak memperkuat silaturahmi dan menjajaki investasi gaharu.',
            'published_at' => '2026-11-10 10:40:00',
            'tags' => ['KBB Sadunia', 'Pelantikan', 'Diaspora Banjar', 'Singapura', 'Ekonomi'],
        ],
        [
            'title' => 'KBB Arab Saudi dan Kuwait Dikukuhkan di Mekkah, Silaturahmi Diaspora Banjar Diperkuat',
            'slug' => 'kbb-arab-saudi-kuwait-dikukuhkan-di-mekkah',
            'excerpt' => 'Kepengurusan KBB Arab Saudi dan KBB Kuwait periode 2023–2027 dikukuhkan di Mekkah. Warga Banjar di perantauan diajak menjaga kebersamaan dan hubungan dengan Banua.',
            'content' => <<<'HTML'
<p>Pengurus Kerukunan Bubuhan Banjar (KBB) Arab Saudi dan KBB Kuwait periode 2023–2027 dikukuhkan di Mekkah oleh Ketua Umum KBB Sadunia, H. Sahbirin Noor atau Paman Birin. Agenda tersebut sekaligus menjadi ruang pertemuan warga Banjar yang menetap di dua negara.</p>
<p>Paman Birin menyampaikan rasa syukur dapat bertemu langsung dengan bubuhan Banjar di Arab Saudi dan Kuwait. Ia mengajak warga di perantauan terus menjaga kebersamaan, saling membantu, dan tetap menengok Banua melalui silaturahmi.</p>
<h2>Menjaga hubungan dengan Banua</h2>
<p>Dalam sambutannya, Paman Birin menyinggung tradisi merantau urang Banjar yang telah membentuk komunitas di berbagai wilayah Indonesia dan luar negeri. Jaringan tersebut diharapkan menjadi kekuatan sosial yang tetap berakar pada nilai keagamaan, toleransi, dan gotong royong.</p>
<p>Pertemuan juga mengangkat keteladanan ulama Banjar, termasuk Syekh Muhammad Arsyad Al-Banjari dan Abah Guru Sekumpul. Pesan yang dibawa adalah pentingnya menjaga ilmu, persaudaraan, dan manfaat bagi lingkungan tempat warga Banjar bermukim.</p>
<p><strong>Catatan redaksi:</strong> tulisan ini merupakan ringkasan redaksi KBB Sadunia berdasarkan laporan Radar Banjarmasin yang terbit 25 Desember 2023. Baca <a href="https://radarbanjarmasin.jawapos.com/banua/2312250031/di-mekkah-paman-birin-lantik-kerukunan-bubuhan-banjar-di-arab-saudi-dan-kuwait-ajak-selalu-tengok-banua-untuk-silaturahmi" target="_blank" rel="noopener noreferrer">laporan sumber</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202611/kbb-arab-saudi-kuwait.jpg',
            'image_caption' => 'H. Sahbirin Noor bersama pengurus dan warga Banjar setelah pengukuhan KBB Arab Saudi dan KBB Kuwait di Mekkah.',
            'image_credit' => 'Adpim Pemprov Kalsel via Radar Banjarmasin',
            'video_url' => '',
            'category_slug' => 'pelantikan-kbb',
            'featured' => 0,
            'read_time' => '3 menit',
            'source_name' => 'Radar Banjarmasin',
            'source_url' => 'https://radarbanjarmasin.jawapos.com/banua/2312250031/di-mekkah-paman-birin-lantik-kerukunan-bubuhan-banjar-di-arab-saudi-dan-kuwait-ajak-selalu-tengok-banua-untuk-silaturahmi',
            'editor_note' => 'Ringkasan orisinal redaksi dari sumber publik; foto menggunakan gambar utama dari sumber dengan kredit.',
            'meta_title' => 'KBB Arab Saudi dan Kuwait Dikukuhkan di Mekkah',
            'meta_description' => 'KBB Arab Saudi dan Kuwait periode 2023–2027 dikukuhkan di Mekkah untuk memperkuat silaturahmi diaspora Banjar.',
            'published_at' => '2026-11-10 10:30:00',
            'tags' => ['KBB Sadunia', 'Pelantikan', 'Diaspora Banjar', 'Arab Saudi', 'Kuwait'],
        ],
        [
            'title' => 'Pra Kongres II KBB Sadunia di Bogor Satukan Langkah Menuju Kongres Banjarbaru',
            'slug' => 'pra-kongres-ii-kbb-sadunia-bogor-menuju-kongres-banjarbaru',
            'excerpt' => 'Pra Kongres II KBB Sadunia di Puncak, Bogor, mempertemukan pengurus wilayah dari Indonesia, Singapura, dan Malaysia serta menguatkan rencana Kongres II di Banjarbaru.',
            'content' => <<<'HTML'
<p>Pra Kongres II Kerukunan Bubuhan Banjar (KBB) Sadunia berlangsung pada 26–28 Oktober 2026 di Puncak, Bogor, Jawa Barat. Forum ini mempertemukan pengurus wilayah KBB dari berbagai daerah di Indonesia serta perwakilan dari Singapura dan Malaysia.</p>
<p>Ketua Umum PP KBB Sadunia, H. Sahbirin Noor, membuka agenda yang mengusung semangat konsolidasi organisasi: menata kepengurusan, menyatukan langkah, dan meneguhkan arah KBB Sadunia.</p>
<h2>Dari konsolidasi menuju Kongres II</h2>
<p>Pembahasan Pra Kongres mencakup administrasi kepesertaan, verifikasi kepengurusan wilayah, evaluasi organisasi, serta draf usulan perubahan AD/ART. Salah satu arah yang mengemuka adalah kesiapan Banjarbaru menjadi lokasi Kongres II KBB Sadunia.</p>
<p>Wali Kota Banjarbaru, Hj. Erna Lisa Halaby, menyampaikan kesiapan kota tersebut menyambut keluarga besar Banjar dari dalam dan luar negeri. Forum ini diharapkan memperluas jejaring, memperkuat sumber daya manusia, dan menjaga adat Banjar di tengah pergaulan nasional maupun internasional.</p>
<p>Pembukaan turut dimeriahkan atraksi budaya Banjar dan peragaan busana Sasirangan. Video liputan Lintas Banua Banjar TV dapat disaksikan langsung pada pemutar di halaman ini.</p>
<h2>Sumber liputan</h2>
<ul>
  <li><a href="https://inikalsel.id/paman-birin-ajak-peserta-pra-kongres-kerukunan-bubuhan-banjar-kbb-ll-sadunia-sujud-syukur/" target="_blank" rel="noopener noreferrer">Berita inikalsel.id</a></li>
  <li><a href="https://youtube.com/watch?v=NciKVqWGmXo" target="_blank" rel="noopener noreferrer">Video Lintas Banua Banjar TV</a></li>
  <li><a href="https://www.facebook.com/radarbanjarmasin/posts/1753269950133228/" target="_blank" rel="noopener noreferrer">Liputan sosial Radar Banjarmasin</a></li>
</ul>
<p><strong>Catatan redaksi:</strong> artikel ini dirangkum secara orisinal dari sumber-sumber di atas agar berita, video, dan dokumentasi acara tersaji dalam satu halaman tanpa duplikasi.</p>
HTML,
            'image_url' => '/article_images/curated-202611/pra-kongres-ii-bogor.jpg',
            'image_caption' => 'Peserta Pra Kongres II KBB Sadunia melakukan sujud syukur pada pembukaan agenda di Puncak, Bogor.',
            'image_credit' => 'inikalsel.id / Sitti Maryam',
            'video_url' => 'https://youtube.com/watch?v=NciKVqWGmXo',
            'category_slug' => 'kegiatan-sosial',
            'featured' => 1,
            'read_time' => '4 menit',
            'source_name' => 'inikalsel.id & Lintas Banua Banjar TV',
            'source_url' => 'https://inikalsel.id/paman-birin-ajak-peserta-pra-kongres-kerukunan-bubuhan-banjar-kbb-ll-sadunia-sujud-syukur/',
            'editor_note' => 'Liputan multimedia: ringkasan orisinal redaksi, foto sumber, video YouTube, dan tautan unggahan Facebook terkait.',
            'meta_title' => 'Pra Kongres II KBB Sadunia di Bogor Menuju Kongres Banjarbaru',
            'meta_description' => 'Pra Kongres II KBB Sadunia di Bogor menyatukan pengurus wilayah dan memperkuat rencana Kongres II di Banjarbaru.',
            'published_at' => '2026-11-10 10:50:00',
            'tags' => ['KBB Sadunia', 'Pra Kongres', 'Bogor', 'Banjarbaru', 'Budaya Banjar'],
        ],
        [
            'title' => 'Arsip Visual KBB Sadunia: Semangat Sumpah Pemuda 2026 untuk Indonesia',
            'slug' => 'arsip-visual-kbb-sadunia-sumpah-pemuda-2026',
            'excerpt' => 'PP KBB Sadunia menyampaikan semangat Hari Sumpah Pemuda 2026 melalui pesan “Patriotik, Gigih, Berempati: Pemuda untuk Indonesia” dalam balutan identitas budaya Banjar.',
            'content' => <<<'HTML'
<p>Pengurus Pusat KBB Sadunia menyampaikan Selamat Hari Sumpah Pemuda Tahun 2026 dengan tema <strong>“Patriotik, Gigih, Berempati: Pemuda untuk Indonesia.”</strong></p>
<p>Poster resmi memadukan Merah Putih dengan lanskap sungai, rumah Banjar, Menara Pandang 0 Kilometer Banjarmasin, busana tradisional, dan simbol kebersamaan generasi muda. Unsur-unsur tersebut membawa pesan bahwa kecintaan kepada Indonesia dapat berjalan beriringan dengan kebanggaan terhadap akar budaya Banjar.</p>
<h2>Pemuda yang berakar dan bergerak</h2>
<p>Semangat Sumpah Pemuda mengingatkan generasi muda Banjar di mana pun berada untuk menjaga persatuan, bekerja gigih, dan menghadirkan manfaat bagi sesama. Nilai patriotik bukan hanya hadir dalam peringatan, tetapi juga dalam keberanian belajar, berkolaborasi, merawat kebudayaan, dan ikut menyelesaikan persoalan masyarakat.</p>
<p>Melalui semboyan <em>“Bergerak! Banjar Menjemput Dunia”</em>, KBB Sadunia mengajak pemuda tetap berakar pada jati diri sambil membangun jejaring dan karya yang relevan bagi Indonesia dan dunia.</p>
<p><strong>Arsip redaksi:</strong> poster diterima langsung dari pengelola KBB Sadunia dan ditampilkan utuh sebagai dokumentasi visual organisasi.</p>
HTML,
            'image_url' => '/article_images/curated-202611/sumpah-pemuda-2026-kbb.jpg',
            'image_caption' => 'Poster ucapan Hari Sumpah Pemuda 2026 dari PP KBB Sadunia dengan tema “Patriotik, Gigih, Berempati: Pemuda untuk Indonesia”.',
            'image_credit' => 'Dokumentasi PP KBB Sadunia',
            'video_url' => '',
            'category_slug' => 'sosial',
            'featured' => 0,
            'read_time' => '2 menit',
            'source_name' => 'Dokumentasi PP KBB Sadunia',
            'source_url' => '',
            'editor_note' => 'Poster dikirim langsung oleh pengelola; ditampilkan sebagai arsip visual resmi.',
            'meta_title' => 'KBB Sadunia: Semangat Sumpah Pemuda 2026 untuk Indonesia',
            'meta_description' => 'Ucapan Hari Sumpah Pemuda 2026 dari PP KBB Sadunia dengan pesan patriotik, gigih, berempati, dan bangga pada budaya Banjar.',
            'published_at' => '2026-11-10 10:20:00',
            'tags' => ['KBB Sadunia', 'Sumpah Pemuda', 'Pemuda', 'Indonesia', 'Budaya Banjar'],
        ],
    ];

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $insertArticle = $db->prepare(
        'INSERT INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, :video_url,
            :category_id, :author_id, \'published\', :featured, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');

    foreach ($articles as $article) {
        $categoryStmt->execute([':slug' => $article['category_slug']]);
        $categoryId = $categoryStmt->fetchColumn();

        $insertArticle->execute([
            ':title' => $article['title'],
            ':slug' => $article['slug'],
            ':excerpt' => $article['excerpt'],
            ':content' => $article['content'],
            ':image_url' => $article['image_url'],
            ':image_caption' => $article['image_caption'],
            ':image_credit' => $article['image_credit'],
            ':video_url' => $article['video_url'],
            ':category_id' => $categoryId ?: null,
            ':author_id' => $authorId,
            ':featured' => $article['featured'],
            ':read_time' => $article['read_time'],
            ':source_name' => $article['source_name'],
            ':source_url' => $article['source_url'],
            ':editor_note' => $article['editor_note'],
            ':meta_title' => $article['meta_title'],
            ':meta_description' => $article['meta_description'],
            ':published_at' => $article['published_at'],
            ':check_slug' => $article['slug'],
        ]);

        $articleIdStmt->execute([':slug' => $article['slug']]);
        $articleId = (int)$articleIdStmt->fetchColumn();
        if ($articleId < 1) {
            throw new RuntimeException('Failed to resolve editorial article: ' . $article['slug']);
        }

        foreach ($article['tags'] as $tagName) {
            $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
            $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
            $tagIdStmt->execute([':slug' => $tagSlug]);
            $tagId = (int)$tagIdStmt->fetchColumn();
            if ($tagId > 0) {
                $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
            }
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261111($db);
}

function runEditorialContentMigration20261111(PDO $db): void {
    $migrationKey = 'content_migration_20261111_alwi_as';

    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261115($db);
        return;
    }

    $authorStmt = $db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    );
    $authorId = (int)$authorStmt->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $categoryStmt->execute([':slug' => 'kegiatan-sosial']);
    $categoryId = $categoryStmt->fetchColumn();

    $article = [
        'title' => 'KBB Sadunia Turut Berduka atas Wafatnya Bapak Alwi A.S., Tokoh Pers Kaltim',
        'slug' => 'kbb-sadunia-berduka-wafatnya-alwi-as-tokoh-pers-kaltim',
        'excerpt' => 'Keluarga besar dan Pengurus Pusat KBB Sadunia menyampaikan duka cita atas wafatnya Bapak Alwi A.S., tokoh pers Kalimantan Timur dan mantan pimpinan Mimbar Masyarakat.',
        'content' => <<<'HTML'
<p>Keluarga besar dan Pengurus Pusat Kerukunan Bubuhan Banjar (KBB) Sadunia menyampaikan duka cita yang mendalam atas wafatnya <strong>Bapak Alwi A.S.</strong>, tokoh pers Kalimantan Timur dan mantan pimpinan surat kabar <em>Mimbar Masyarakat</em>.</p>
<p>Almarhum, yang juga dikenal sebagai Sayid Alwi bin Gholib Alaydrus, berpulang di RSUD Abdul Wahab Sjahranie, Samarinda, pada Selasa malam, 10 November 2026, pukul 23.36 WITA. Kepergiannya menjadi kehilangan besar bagi keluarga, kerabat, dan insan pers di Kalimantan Timur.</p>
<h2>Jejak panjang dalam dunia pers</h2>
<p>Bapak Alwi A.S. dikenal sebagai salah satu figur yang ikut membangun fondasi pers di Kalimantan Timur sejak dekade 1970-an. Melalui Mimbar Masyarakat, ia menjadi pemimpin dan tempat belajar bagi wartawan lintas generasi. Media tersebut juga tercatat sebagai tempat Dahlan Iskan memulai pengalaman jurnalistiknya di Samarinda.</p>
<p>Selain berkarya sebagai wartawan dan pengelola media, almarhum pernah mengemban amanah sebagai anggota DPRD Kalimantan Timur, aktif di Majelis Ulama Indonesia, serta terlibat dalam pengelolaan Islamic Center Kalimantan Timur. Dedikasi panjangnya memperoleh Lifetime Appreciation Award dalam Wartawan Legend Award 2023.</p>
<h2>Doa keluarga besar KBB Sadunia</h2>
<p>Ketua Umum PP KBB Sadunia H. Sahbirin Noor dan Sekretaris Umum H. Taufik Arbain, bersama seluruh keluarga besar KBB Sadunia, mendoakan semoga Allah SWT menerima seluruh amal ibadah almarhum, melapangkan kuburnya, menempatkannya di tempat terbaik di sisi-Nya, serta memberikan ketabahan dan kekuatan kepada keluarga yang ditinggalkan.</p>
<p><em>Inna lillahi wa inna ilaihi raji'un.</em></p>
<p><strong>Catatan redaksi:</strong> poster duka diterima langsung dari pengelola KBB Sadunia. Informasi riwayat dan waktu wafat dirangkum dari <a href="https://mediakaltim.com/tokoh-pers-senior-kaltim-alwi-as-meninggal-dunia-pernah-jadi-atasan-dahlan-iskan/" target="_blank" rel="noopener noreferrer">Media Kaltim</a> dan <a href="https://nomorsatukaltim.disway.id/utama/read/82403/berduka-pers-kaltim-kehilangan-guru-dan-begawan-media-sayid-alwi-alaydrus" target="_blank" rel="noopener noreferrer">Nomor Satu Kaltim</a>.</p>
HTML,
        'image_url' => '/article_images/curated-202611/duka-alwi-as-kbb.jpg',
        'image_caption' => 'Poster duka cita Keluarga Besar dan Pengurus Pusat KBB Sadunia atas wafatnya Bapak Alwi A.S., tokoh pers Kalimantan Timur.',
        'image_credit' => 'Dokumentasi PP KBB Sadunia',
        'category_id' => $categoryId ?: null,
        'author_id' => $authorId,
        'read_time' => '3 menit',
        'source_name' => 'Media Kaltim / Dokumentasi PP KBB Sadunia',
        'source_url' => 'https://mediakaltim.com/tokoh-pers-senior-kaltim-alwi-as-meninggal-dunia-pernah-jadi-atasan-dahlan-iskan/',
        'editor_note' => 'Poster dikirim langsung oleh pengelola; riwayat dan waktu wafat diverifikasi dari dua sumber berita Kaltim.',
        'meta_title' => 'KBB Sadunia Berduka atas Wafatnya Alwi A.S., Tokoh Pers Kaltim',
        'meta_description' => 'KBB Sadunia menyampaikan duka cita atas wafatnya Alwi A.S., tokoh pers Kaltim dan mantan pimpinan Mimbar Masyarakat.',
        'published_at' => '2026-11-11 15:15:00',
        'tags' => ['KBB Sadunia', 'Duka Cita', 'Alwi AS', 'Pers Kaltim', 'Samarinda'],
    ];

    $insertArticle = $db->prepare(
        'INSERT INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, \'\',
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $insertArticle->execute([
        ':title' => $article['title'],
        ':slug' => $article['slug'],
        ':excerpt' => $article['excerpt'],
        ':content' => $article['content'],
        ':image_url' => $article['image_url'],
        ':image_caption' => $article['image_caption'],
        ':image_credit' => $article['image_credit'],
        ':category_id' => $article['category_id'],
        ':author_id' => $article['author_id'],
        ':read_time' => $article['read_time'],
        ':source_name' => $article['source_name'],
        ':source_url' => $article['source_url'],
        ':editor_note' => $article['editor_note'],
        ':meta_title' => $article['meta_title'],
        ':meta_description' => $article['meta_description'],
        ':published_at' => $article['published_at'],
        ':check_slug' => $article['slug'],
    ]);

    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $articleIdStmt->execute([':slug' => $article['slug']]);
    $articleId = (int)$articleIdStmt->fetchColumn();
    if ($articleId < 1) {
        throw new RuntimeException('Failed to resolve editorial article: ' . $article['slug']);
    }

    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');
    foreach ($article['tags'] as $tagName) {
        $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
        $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
        $tagIdStmt->execute([':slug' => $tagSlug]);
        $tagId = (int)$tagIdStmt->fetchColumn();
        if ($tagId > 0) {
            $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261115($db);
}

function runEditorialContentMigration20261115(PDO $db): void {
    $migrationKey = 'content_migration_20261115_tablig_milad_sarasehan';

    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261127($db);
        return;
    }

    $authorStmt = $db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    );
    $authorId = (int)$authorStmt->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }

    $articles = [
        [
            'title' => 'Tablig Akbar Bersama Ustaz Aa Hilman, Warga Banua Berdoa untuk Keselamatan Negeri',
            'slug' => 'tablig-akbar-aa-hilman-doa-keselamatan-negeri-banjarbaru',
            'excerpt' => 'Tablig Akbar di Masjid Agung Al-Munawwarah Banjarbaru menghadirkan Ustaz Hilman Fauzi dan mengajak warga Banua memanjatkan doa bagi keselamatan negeri.',
            'content' => <<<'HTML'
<p>Tablig Akbar bertajuk <strong>“Penyejuk Hati dan Doa Keselamatan Negeri serta Presiden RI”</strong> digelar di Masjid Agung Al-Munawwarah, Banjarbaru, Sabtu, 14 November 2026. Jamaah memenuhi ruang utama masjid untuk mengikuti kajian dan doa bersama.</p>
<p>Kegiatan yang diketuai H. Sahbirin Noor atau Paman Birin ini menghadirkan Ustaz Hilman Fauzi, yang dikenal sebagai Aa Hilman. Dalam rangkaian acara juga dijadwalkan lantunan ayat suci Al-Qur'an oleh qari internasional K.H. Muammar Zainal Asyikin serta doa oleh K.H. Muhammad Wildan Salman atau Guru Wildan.</p>
<h2>Doa untuk persatuan dan keselamatan bangsa</h2>
<p>Tablig Akbar menjadi ruang bagi warga Banua untuk memohon keselamatan, kedamaian, dan perlindungan bagi Indonesia. Doa juga dipanjatkan untuk kesehatan dan kekuatan Presiden RI Prabowo Subianto dalam mengemban amanah serta untuk kesejahteraan masyarakat.</p>
<figure>
  <img src="/article_images/curated-202611/tablig-akbar-aa-hilman-2.jpg" alt="Jamaah memenuhi Masjid Agung Al-Munawwarah pada Tablig Akbar" loading="lazy">
  <figcaption>Jamaah mengikuti rangkaian Tablig Akbar dan doa keselamatan negeri di Masjid Agung Al-Munawwarah, Banjarbaru.</figcaption>
</figure>
<p>Dokumentasi yang diterima redaksi memperlihatkan jamaah dari berbagai usia menyimak kajian dengan khidmat. Kehadiran mereka menegaskan semangat kebersamaan dan kepedulian warga Banua terhadap persatuan bangsa.</p>
<h2>Sumber pemberitaan</h2>
<ul>
  <li><a href="https://klikkalsel.com/tablik-akbar-hadirkan-ustadz-aa-hilman-paman-birin-ajak-warga-banua-doakan-keselamatan-negeri-dan-presiden-prabowo/" target="_blank" rel="noopener noreferrer">KlikKalsel, 12 November 2026</a></li>
  <li><a href="https://kalimantandigital.com/index.php/2026/11/12/paman-birin-gelar-tablig-akbar-bersama-ustaz-aa-hilman-doa-untuk-presiden-prabowo-dan-keselamatan-negeri/" target="_blank" rel="noopener noreferrer">Kalimantan Digital, 12 November 2026</a></li>
</ul>
<p><strong>Catatan redaksi:</strong> naskah dirangkum secara orisinal dari dua sumber pemberitaan dan dilengkapi dokumentasi acara yang dikirim langsung kepada pengelola portal KBB Sadunia.</p>
HTML,
            'image_url' => '/article_images/curated-202611/tablig-akbar-aa-hilman-1.jpg',
            'image_caption' => 'Ustaz Hilman Fauzi menyampaikan kajian dalam Tablig Akbar di Masjid Agung Al-Munawwarah, Banjarbaru.',
            'image_credit' => 'Dokumentasi KBB Sadunia',
            'video_url' => '',
            'category_slug' => 'kegiatan-sosial',
            'featured' => 1,
            'read_time' => '3 menit',
            'source_name' => 'KlikKalsel / Kalimantan Digital',
            'source_url' => 'https://klikkalsel.com/tablik-akbar-hadirkan-ustadz-aa-hilman-paman-birin-ajak-warga-banua-doakan-keselamatan-negeri-dan-presiden-prabowo/',
            'editor_note' => 'Ringkasan orisinal dari dua sumber berita dan dua foto dokumentasi asli yang dikirim pengelola.',
            'meta_title' => 'Tablig Akbar Aa Hilman dan Doa Keselamatan Negeri di Banjarbaru',
            'meta_description' => 'Tablig Akbar bersama Ustaz Aa Hilman di Banjarbaru mengajak warga Banua berdoa untuk keselamatan negeri dan persatuan bangsa.',
            'published_at' => '2026-11-15 09:30:00',
            'tags' => ['KBB Sadunia', 'Tablig Akbar', 'Aa Hilman', 'Banjarbaru', 'Religi'],
        ],
        [
            'title' => 'Milad ke-59 H. Sahbirin Noor, Ucapan Mengalir dari Jaringan KBB Nusantara dan Mancanegara',
            'slug' => 'milad-ke-59-sahbirin-noor-ucapan-kbb-nusantara-mancanegara',
            'excerpt' => 'Jaringan Kerukunan Bubuhan Banjar dari Sumatera, Malaysia, hingga Singapura menyampaikan ucapan Milad ke-59 kepada Ketua Umum PP KBB Sadunia H. Sahbirin Noor.',
            'content' => <<<'HTML'
<p>Keluarga besar Kerukunan Bubuhan Banjar (KBB) dari berbagai wilayah menyampaikan ucapan <strong>Milad ke-59</strong> kepada Ketua Umum Pengurus Pusat KBB Sadunia, <strong>Dr. (H.C.) H. Sahbirin Noor, S.Sos., M.H.</strong>, pada 12 November 2026.</p>
<p>Rangkaian ucapan datang dari pengurus KBB di Indonesia dan luar negeri. Setiap poster membawa doa untuk kesehatan, keberkahan, kekuatan dalam mengemban amanah, serta semangat mempererat persaudaraan bubuhan Banjar di mana pun berada.</p>
<h2>Ucapan PW-KBB Sumatera Utara</h2>
<blockquote>
  <p><strong>SELAMAT MILAD KETUA UMUM PP KBB SADUNIA BAPAK H. SAHBIRIN NOOR</strong></p>
  <p>Keluarga Besar dan Pengurus Wilayah Kerukunan Bubuhan Banjar (PW-KBB) Sumatera Utara menyampaikan ucapan selamat ulang tahun kepada Bapak H. Sahbirin Noor.</p>
  <p>Semoga senantiasa diberikan kesehatan, keberkahan, serta kekuatan dalam mengemban setiap amanah. 🤲</p>
</blockquote>
<h2>Galeri ucapan wilayah</h2>
<figure>
  <img src="/article_images/curated-202611/milad-sahbirin-singapura-2026.jpg" alt="Ucapan Milad ke-59 H. Sahbirin Noor dari PWLN KBB Singapura" loading="lazy">
  <figcaption>Ucapan dari PWLN Kerukunan Bubuhan Banjar Singapura.</figcaption>
</figure>
<figure>
  <img src="/article_images/curated-202611/milad-sahbirin-malaysia-2026.jpg" alt="Ucapan Milad H. Sahbirin Noor dari Pertubuhan Banjar Malaysia" loading="lazy">
  <figcaption>Ucapan dari Pertubuhan Banjar Malaysia.</figcaption>
</figure>
<figure>
  <img src="/article_images/curated-202611/milad-sahbirin-sumsel-2026.jpg" alt="Ucapan Milad ke-59 H. Sahbirin Noor dari KBB Sumatera Selatan" loading="lazy">
  <figcaption>Ucapan dari keluarga besar dan Pengurus Wilayah KBB Sumatera Selatan.</figcaption>
</figure>
<p>Ucapan dari KBB Sumatera Barat menjadi gambar utama halaman ini. Bersama poster dari Singapura, Malaysia, Sumatera Selatan, dan pesan PW-KBB Sumatera Utara, dokumentasi tersebut menunjukkan luasnya jaringan persaudaraan KBB Sadunia.</p>
<p><strong>Arsip redaksi:</strong> seluruh poster dan naskah ucapan diterima langsung dari pengelola KBB Sadunia dan ditampilkan sebagai dokumentasi organisasi.</p>
HTML,
            'image_url' => '/article_images/curated-202611/milad-sahbirin-sumbar-2026.jpg',
            'image_caption' => 'Ucapan Selamat Milad kepada H. Sahbirin Noor dari keluarga besar KBB Sumatera Barat.',
            'image_credit' => 'Dokumentasi KBB Sumatera Barat',
            'video_url' => '',
            'category_slug' => 'kegiatan-sosial',
            'featured' => 0,
            'read_time' => '3 menit',
            'source_name' => 'Dokumentasi Pengurus Wilayah KBB',
            'source_url' => '',
            'editor_note' => 'Galeri menggunakan empat poster asli yang dikirim pengelola dan teks ucapan PW-KBB Sumatera Utara tanpa mengubah maksudnya.',
            'meta_title' => 'Milad ke-59 Sahbirin Noor, Ucapan KBB Nusantara dan Mancanegara',
            'meta_description' => 'Galeri ucapan Milad ke-59 H. Sahbirin Noor dari jaringan KBB di Sumatera, Singapura, dan Malaysia.',
            'published_at' => '2026-11-15 09:20:00',
            'tags' => ['KBB Sadunia', 'Sahbirin Noor', 'Milad', 'Diaspora Banjar', 'Galeri'],
        ],
        [
            'title' => 'Saksikan Sarasehan Kebangsaan MPR RI Bersama K.H. Muhammad Mursyid',
            'slug' => 'video-sarasehan-kebangsaan-mpr-ri-kh-muhammad-mursyid',
            'excerpt' => 'Siaran ulang Sarasehan Kebangsaan MPR RI bersama K.H. Muhammad Mursyid, M.Pd.I dapat disaksikan langsung melalui pemutar video portal KBB Sadunia.',
            'content' => <<<'HTML'
<p>Portal KBB Sadunia menghadirkan dokumentasi video <strong>Sarasehan Kebangsaan MPR RI bersama K.H. Muhammad Mursyid, M.Pd.I.</strong> Video ditayangkan melalui kanal YouTube Marbai Inhil dan dapat disaksikan langsung pada pemutar di halaman ini.</p>
<p>Sarasehan kebangsaan menjadi ruang untuk memperkuat wawasan kebangsaan, persaudaraan, dan kepedulian terhadap kehidupan bersama. Dokumentasi ini ditempatkan sebagai konten video tersendiri agar tidak tercampur dengan liputan Tablig Akbar Ustaz Aa Hilman yang merupakan kegiatan berbeda.</p>
<p><strong>Sumber video:</strong> <a href="https://www.youtube.com/live/OOoAHexmokA" target="_blank" rel="noopener noreferrer">Marbai Inhil di YouTube</a>.</p>
HTML,
            'image_url' => 'https://i.ytimg.com/vi/OOoAHexmokA/hqdefault.jpg',
            'image_caption' => 'Cuplikan video Sarasehan Kebangsaan MPR RI bersama K.H. Muhammad Mursyid, M.Pd.I.',
            'image_credit' => 'YouTube / Marbai Inhil',
            'video_url' => 'https://www.youtube.com/watch?v=OOoAHexmokA',
            'category_slug' => 'sosial',
            'featured' => 0,
            'read_time' => '1 menit',
            'source_name' => 'Marbai Inhil',
            'source_url' => 'https://www.youtube.com/live/OOoAHexmokA',
            'editor_note' => 'Konten video dipisahkan dari berita Tablig Akbar karena merupakan acara yang berbeda.',
            'meta_title' => 'Video Sarasehan Kebangsaan MPR RI bersama K.H. Muhammad Mursyid',
            'meta_description' => 'Saksikan Sarasehan Kebangsaan MPR RI bersama K.H. Muhammad Mursyid melalui pemutar video KBB Sadunia.',
            'published_at' => '2026-11-15 09:10:00',
            'tags' => ['KBB Sadunia', 'Sarasehan Kebangsaan', 'MPR RI', 'Muhammad Mursyid', 'Video'],
        ],
    ];

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $insertArticle = $db->prepare(
        'INSERT INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, :video_url,
            :category_id, :author_id, \'published\', :featured, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');

    foreach ($articles as $article) {
        $categoryStmt->execute([':slug' => $article['category_slug']]);
        $categoryId = $categoryStmt->fetchColumn();

        $insertArticle->execute([
            ':title' => $article['title'],
            ':slug' => $article['slug'],
            ':excerpt' => $article['excerpt'],
            ':content' => $article['content'],
            ':image_url' => $article['image_url'],
            ':image_caption' => $article['image_caption'],
            ':image_credit' => $article['image_credit'],
            ':video_url' => $article['video_url'],
            ':category_id' => $categoryId ?: null,
            ':author_id' => $authorId,
            ':featured' => $article['featured'],
            ':read_time' => $article['read_time'],
            ':source_name' => $article['source_name'],
            ':source_url' => $article['source_url'],
            ':editor_note' => $article['editor_note'],
            ':meta_title' => $article['meta_title'],
            ':meta_description' => $article['meta_description'],
            ':published_at' => $article['published_at'],
            ':check_slug' => $article['slug'],
        ]);

        $articleIdStmt->execute([':slug' => $article['slug']]);
        $articleId = (int)$articleIdStmt->fetchColumn();
        if ($articleId < 1) {
            throw new RuntimeException('Failed to resolve editorial article: ' . $article['slug']);
        }

        foreach ($article['tags'] as $tagName) {
            $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
            $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
            $tagIdStmt->execute([':slug' => $tagSlug]);
            $tagId = (int)$tagIdStmt->fetchColumn();
            if ($tagId > 0) {
                $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
            }
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261127($db);
}

function runEditorialContentMigration20261127(PDO $db): void {
    $migrationKey = 'content_migration_20261127_kbb_regional_news';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261128($db);
        return;
    }

    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }

    // Original summaries of public reports. Every photo documents the matching event.
    $articles = [
        [
            'title' => 'KBB Riau dan Pemuda Inhil Pererat Silaturahmi di Ponpes Khairul Ummah',
            'slug' => 'kbb-riau-pemuda-inhil-silaturahmi-ponpes-khairul-ummah',
            'excerpt' => 'Pengurus KBB di Riau dan Pemuda Inhil bertemu K.H. Muhammad Mursyid di Pondok Pesantren Khairul Ummah, Indragiri Hulu, untuk memperkuat hubungan antargenerasi.',
            'content' => <<<'HTML'
<p>Pengurus Kerukunan Bubuhan Banjar (KBB) di Riau bersama Pemuda Indragiri Hilir Rayon Indragiri Hulu dan Kuantan Singingi bersilaturahmi dengan <strong>K.H. Muhammad Mursyid, M.Pd.I.</strong> di Pondok Pesantren Khairul Ummah, Desa Batu Gajah, Kecamatan Pasir Penyu, Indragiri Hulu. Mursyid merupakan anggota DPD RI asal Riau sekaligus Ketua KBB Provinsi Riau.</p>
<p>Pertemuan tersebut mempertemukan pengurus KBB dan kelompok pemuda dalam suasana kekeluargaan. Menurut laporan Tran7Riau yang terbit pada 24 November 2026, Mursyid mengajak peserta menjaga persaudaraan dan membuka komunikasi untuk kegiatan bersama yang bermanfaat bagi masyarakat.</p>
<p>Ketua Pemuda Inhil Rayon Inhu–Kuansing, Rieskie Kurniawan, menyampaikan apresiasi atas sambutan yang diterima. Sekretaris KBB Inhu Mansur Sulaiman dan sejumlah anggota kedua kelompok juga hadir. Harapannya, hubungan yang terjalin berlanjut menjadi kerja sama antargenerasi di wilayah Indragiri Hulu dan sekitarnya.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://tran7riau.com/silaturahmi-ke-ponpes-khairul-ummah-pemuda-inhil-temui-anggota-dpd-ri-kh-muhammad-mursyid/" target="_blank" rel="noopener noreferrer">liputan Tran7Riau, 24 November 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202611/silaturahmi-kbb-riau-pemuda-inhil-20261124.webp',
            'image_caption' => 'Foto bersama dalam silaturahmi pengurus KBB dan Pemuda Inhil di Ponpes Khairul Ummah, Indragiri Hulu.',
            'image_credit' => 'Foto: Tran7Riau',
            'category_slug' => 'kegiatan-sosial',
            'read_time' => '2 menit',
            'source_name' => 'Tran7Riau',
            'source_url' => 'https://tran7riau.com/silaturahmi-ke-ponpes-khairul-ummah-pemuda-inhil-temui-anggota-dpd-ri-kh-muhammad-mursyid/',
            'editor_note' => 'Ringkasan orisinal dari liputan Tran7Riau; foto acara dari sumber tersebut.',
            'published_at' => '2026-11-24 21:40:00',
            'tags' => ['KBB Riau', 'Pemuda Inhil', 'Muhammad Mursyid', 'Silaturahmi'],
        ],
        [
            'title' => 'Pengurus KBB Langkat Temui Plt Bupati, Bahas Sinergi dan Rencana Pelantikan',
            'slug' => 'pengurus-kbb-langkat-audiensi-plt-bupati-rencana-pelantikan',
            'excerpt' => 'Pengurus KBB Langkat beraudiensi dengan Plt Bupati Tiorita Br Surbakti. Pertemuan membahas kerja sama kemasyarakatan dan rencana pelantikan kepengurusan 2026–2031.',
            'content' => <<<'HTML'
<p>Pengurus Kerukunan Bubuhan Banjar (KBB) Kabupaten Langkat yang dipimpin ketua terpilih <strong>H. Mansyur</strong> beraudiensi dengan Pelaksana Tugas Bupati Langkat, Tiorita Br Surbakti, pada Kamis, 19 November 2026. Pertemuan berlangsung di kantor bupati sebagai langkah awal membangun komunikasi dengan pemerintah daerah.</p>
<p>Dalam pertemuan itu, kedua pihak membahas peluang kerja sama di bidang sosial kemasyarakatan dan penguatan persatuan warga. Tiorita menyampaikan harapan agar KBB aktif memberi manfaat bagi masyarakat Langkat serta menjaga hubungan baik dengan berbagai kelompok di daerah.</p>
<p>Menurut laporan Binjai Langkat Today, pengurus KBB juga membahas rencana pelantikan masa bakti 2026–2031 yang <em>direncanakan</em> pada 17 Desember 2026 di Jentera Malay. Tanggal itu masih merupakan agenda yang disampaikan dalam audiensi, bukan laporan bahwa pelantikan sudah berlangsung.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://www.binjailangkattoday.com/2026/11/plt-bupati-tiorita-ajak-bubuhan-banjar.html" target="_blank" rel="noopener noreferrer">liputan Binjai Langkat Today, 20 November 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202611/audiensi-kbb-langkat-20261119.jpg',
            'image_caption' => 'Pertemuan pengurus KBB Langkat dengan Plt Bupati Langkat di kantor bupati.',
            'image_credit' => 'Foto: Binjai Langkat Today',
            'category_slug' => 'kegiatan-sosial',
            'read_time' => '2 menit',
            'source_name' => 'Binjai Langkat Today',
            'source_url' => 'https://www.binjailangkattoday.com/2026/11/plt-bupati-tiorita-ajak-bubuhan-banjar.html',
            'editor_note' => 'Ringkasan orisinal; tanggal pelantikan disebut sebagai rencana, bukan kepastian.',
            'published_at' => '2026-11-20 10:44:00',
            'tags' => ['KBB Langkat', 'Audiensi', 'Sumatera Utara', 'Pelantikan'],
        ],
        [
            'title' => 'Sarasehan Kebangsaan KBB Inhil Bahas Peran DPD RI dan Aspirasi Daerah',
            'slug' => 'sarasehan-kebangsaan-kbb-inhil-peran-dpd-ri',
            'excerpt' => 'KBB Indragiri Hilir mengikuti sarasehan kebangsaan bersama K.H. Muhammad Mursyid di Tembilahan. Forum membahas peran DPD RI dan penyampaian aspirasi daerah.',
            'content' => <<<'HTML'
<p>Pengurus Kerukunan Bubuhan Banjar (KBB) Indragiri Hilir dan Ikatan Wanita Bubuhan Banjar Riau (IWABBRI) menghadiri Sarasehan Kebangsaan bersama <strong>K.H. Muhammad Mursyid, M.Pd.I.</strong> di Hotel Top 5, Tembilahan, pada pertengahan November 2026. Tokoh masyarakat, tokoh agama, kalangan pemuda, dan sejumlah pejabat daerah turut mengikuti forum tersebut.</p>
<p>Mursyid menjelaskan peran DPD RI dalam menyerap aspirasi daerah dan menjaga konstitusi. Dialog memberi ruang bagi peserta untuk membahas bagaimana kebutuhan masyarakat di daerah dapat disampaikan melalui wakilnya di tingkat nasional.</p>
<p>Ketua KBB Inhil yang akrab disapa Julak Aqil berharap kegiatan tersebut membantu warga memahami tugas dan fungsi DPD RI. Liputan ini melengkapi <a href="https://kbbsadunia.com/article/video-sarasehan-kebangsaan-mpr-ri-kh-muhammad-mursyid">rekaman video sarasehan</a> yang sudah tersedia di portal KBB Sadunia.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://koranindragiripos.com/daerah/17/11/2026/kh-muhammad-mursyid-gelar-sarasehan-kebangsaan-bersama-kbb-inhil.html" target="_blank" rel="noopener noreferrer">Koran Indragiri Pos, 17 November 2026</a> dan <a href="https://kabarlah.com/berita/nasional/2026/11/15/tokoh-banjar-inhil-bersatu-sambut-hangat-senator-riau-k-h-muhammad-mursyid-dalam-sarasehan-kbb/" target="_blank" rel="noopener noreferrer">Kabarlah, 15 November 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202611/sarasehan-kbb-inhil-20261115.jpg',
            'image_caption' => 'Suasana Sarasehan Kebangsaan bersama K.H. Muhammad Mursyid di Tembilahan.',
            'image_credit' => 'Foto: Kabarlah',
            'category_slug' => 'sosial',
            'read_time' => '2 menit',
            'source_name' => 'Koran Indragiri Pos / Kabarlah',
            'source_url' => 'https://koranindragiripos.com/daerah/17/11/2026/kh-muhammad-mursyid-gelar-sarasehan-kebangsaan-bersama-kbb-inhil.html',
            'editor_note' => 'Liputan acara, berbeda dari arsip video; foto dokumentasi dari Kabarlah.',
            'published_at' => '2026-11-17 07:38:00',
            'tags' => ['KBB Inhil', 'Sarasehan Kebangsaan', 'Muhammad Mursyid', 'DPD RI'],
        ],
        [
            'title' => 'KBB dan Pemko Banjarbaru Gelar Salat Istisqa, Doakan Hujan dan Keselamatan',
            'slug' => 'kbb-pemko-banjarbaru-salat-istisqa-doa-hujan-2026',
            'excerpt' => 'DPC KBB Kota Banjarbaru bersama pemerintah kota menggelar Salat Istisqa di halaman Balai Kota pada 2 November 2026 sebagai doa menghadapi dampak karhutla.',
            'content' => <<<'HTML'
<p>Dewan Pengurus Cabang Kerukunan Bubuhan Banjar (KBB) Kota Banjarbaru bekerja sama dengan Pemerintah Kota Banjarbaru menggelar <strong>Salat Istisqa berjamaah</strong> di halaman Balai Kota, Senin, 2 November 2026. Kegiatan ini menjadi ikhtiar bersama untuk memohon hujan dan keselamatan saat daerah menghadapi dampak kebakaran hutan dan lahan.</p>
<p>Salat dipimpin Tuan Guru K.H. Muhammad Wildan Salman dan diikuti warga, tokoh agama, serta jajaran pemerintah daerah. Wali Kota Banjarbaru Hj. Erna Lisa Halaby dan Ketua Umum KBB Sadunia H. Sahbirin Noor hadir dalam kegiatan tersebut.</p>
<p>Media Center Banjarbaru melaporkan bahwa pemkot dan KBB mengadakan kegiatan ini secara bersama. Selain berdoa agar kondisi kabut asap membaik, pemerintah kota menyampaikan langkah antisipasi banjir dalam peralihan ke musim hujan, termasuk penanganan saluran drainase.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://mediacenter.banjarbarukota.go.id/2026/11/02/doa-bersama-akhiri-karhutla-pemko-banjarbaru-dan-kerukunan-bubuhan-banjar-gelar-salat-istisqa-berjamaah/" target="_blank" rel="noopener noreferrer">Media Center Banjarbaru, 2 November 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202611/salat-istisqa-kbb-banjarbaru-20261102.jpg',
            'image_caption' => 'Kegiatan Salat Istisqa bersama KBB dan Pemko Banjarbaru di halaman Balai Kota.',
            'image_credit' => 'Foto: Media Center Banjarbaru',
            'category_slug' => 'sosial',
            'read_time' => '2 menit',
            'source_name' => 'Media Center Banjarbaru',
            'source_url' => 'https://mediacenter.banjarbarukota.go.id/2026/11/02/doa-bersama-akhiri-karhutla-pemko-banjarbaru-dan-kerukunan-bubuhan-banjar-gelar-salat-istisqa-berjamaah/',
            'editor_note' => 'Ringkasan orisinal dari sumber resmi Pemko Banjarbaru; foto acara dari sumber tersebut.',
            'published_at' => '2026-11-02 12:00:00',
            'tags' => ['KBB Banjarbaru', 'Salat Istisqa', 'Karhutla', 'Sosial'],
        ],
    ];

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, NULL,
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');

    foreach ($articles as $article) {
        $categoryStmt->execute([':slug' => $article['category_slug']]);
        $categoryId = (int)$categoryStmt->fetchColumn();
        if ($categoryId < 1) {
            throw new RuntimeException('Editorial migration missing category: ' . $article['category_slug']);
        }
        $insertArticle->execute([
            ':title' => $article['title'],
            ':slug' => $article['slug'],
            ':excerpt' => $article['excerpt'],
            ':content' => $article['content'],
            ':image_url' => $article['image_url'],
            ':image_caption' => $article['image_caption'],
            ':image_credit' => $article['image_credit'],
            ':category_id' => $categoryId,
            ':author_id' => $authorId,
            ':read_time' => $article['read_time'],
            ':source_name' => $article['source_name'],
            ':source_url' => $article['source_url'],
            ':editor_note' => $article['editor_note'],
            ':meta_title' => $article['title'],
            ':meta_description' => $article['excerpt'],
            ':published_at' => $article['published_at'],
            ':check_slug' => $article['slug'],
        ]);

        $articleIdStmt->execute([':slug' => $article['slug']]);
        $articleId = (int)$articleIdStmt->fetchColumn();
        if ($articleId < 1) {
            throw new RuntimeException('Failed to resolve editorial article: ' . $article['slug']);
        }
        foreach ($article['tags'] as $tagName) {
            $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
            $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
            $tagIdStmt->execute([':slug' => $tagSlug]);
            $tagId = (int)$tagIdStmt->fetchColumn();
            if ($tagId > 0) {
                $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
            }
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261128($db);
}

function runEditorialContentMigration20261128(PDO $db): void {
    $migrationKey = 'content_migration_20261128_pumpung_kongres_kbb';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261128Archive2026($db);
        return;
    }

    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }
    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $categoryStmt->execute([':slug' => 'budaya-banjar']);
    $categoryId = (int)$categoryStmt->fetchColumn();
    if ($categoryId < 1) {
        throw new RuntimeException('Editorial migration missing category: budaya-banjar');
    }

    $title = 'Pemko Banjarbaru Bidik Promosi Budaya Cempaka Lewat Kongres KBB';
    $slug = 'banjarbaru-promosi-budaya-cempaka-kongres-kbb-2026';
    $excerpt = 'Saat membuka Festival Pumpung, Wali Kota Lisa Halaby menyebut rencana Kongres KBB di Banjarbaru pada Desember sebagai peluang mengenalkan seni, budaya, dan produk kreatif Cempaka.';
    $content = <<<'HTML'
<p>Wali Kota Banjarbaru <strong>Hj. Erna Lisa Halaby</strong> membuka Festival Pumpung 2026 di Pumpung Creative Space, Kelurahan Sungai Tiung, Kecamatan Cempaka, pada Sabtu, 21 November 2026. Festival ini menampilkan potensi seni, budaya, kuliner, kerajinan, dan produk ekonomi kreatif warga setempat.</p>
<p>Menurut Media Center Banjarbaru, pemerintah kota ingin memperluas jangkauan promosi potensi Cempaka. Salah satu peluang yang disebut Lisa adalah <strong>rencana penyelenggaraan Kongres Kerukunan Bubuhan Banjar (KBB)</strong> di Banjarbaru pada Desember 2026. Momentum itu diharapkan membuka kesempatan memperkenalkan karya dan produk lokal kepada khalayak yang lebih luas.</p>
<p>Penyebutan Kongres KBB dalam laporan tersebut merupakan rencana pemanfaatan momentum acara mendatang. Festival Pumpung bukan laporan bahwa kongres telah berlangsung atau bahwa pengurus KBB hadir dalam pembukaan festival.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://mediacenter.banjarbarukota.go.id/2026/11/21/wali-kota-lisa-buka-festival-pumpung-2026-dorong-potensi-kreatif-cempaka-tembus-pasar-internasional/" target="_blank" rel="noopener noreferrer">Media Center Banjarbaru, 21 November 2026</a>.</p>
HTML;
    $sourceUrl = 'https://mediacenter.banjarbarukota.go.id/2026/11/21/wali-kota-lisa-buka-festival-pumpung-2026-dorong-potensi-kreatif-cempaka-tembus-pasar-internasional/';

    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, NULL,
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $insertArticle->execute([
        ':title' => $title,
        ':slug' => $slug,
        ':excerpt' => $excerpt,
        ':content' => $content,
        ':image_url' => '/article_images/curated-202611/festival-pumpung-banjarbaru-20261121.jpg',
        ':image_caption' => 'Salah satu kegiatan Festival Pumpung 2026 di Cempaka, Banjarbaru.',
        ':image_credit' => 'Foto: Media Center Banjarbaru',
        ':category_id' => $categoryId,
        ':author_id' => $authorId,
        ':read_time' => '2 menit',
        ':source_name' => 'Media Center Banjarbaru',
        ':source_url' => $sourceUrl,
        ':editor_note' => 'Ringkasan orisinal dari sumber resmi; Kongres KBB disebut sebagai agenda mendatang, bukan kegiatan yang sudah berlangsung.',
        ':meta_title' => $title,
        ':meta_description' => $excerpt,
        ':published_at' => '2026-11-21 15:00:00',
        ':check_slug' => $slug,
    ]);

    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $articleIdStmt->execute([':slug' => $slug]);
    $articleId = (int)$articleIdStmt->fetchColumn();
    if ($articleId < 1) {
        throw new RuntimeException('Failed to resolve editorial article: ' . $slug);
    }
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');
    foreach (['Kongres KBB', 'Budaya Banjar', 'Banjarbaru', 'Festival Pumpung'] as $tagName) {
        $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
        $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
        $tagIdStmt->execute([':slug' => $tagSlug]);
        $tagId = (int)$tagIdStmt->fetchColumn();
        if ($tagId > 0) {
            $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261128Archive2026($db);
}

function runEditorialContentMigration20261128Archive2026(PDO $db): void {
    $migrationKey = 'content_migration_20261128_kbb_2026_archive';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261201PuisiKongres($db);
        return;
    }

    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }

    // Original summaries of ten previously missing 2026 reports. Each photo is from its own event.
    $articles = [
        [
            'title' => 'Aruh Ganal KBB Bulungan Pererat Persaudaraan Warga Banjar dan Masyarakat Kaltara',
            'slug' => 'aruh-ganal-kbb-bulungan-budaya-banjar-2026',
            'excerpt' => 'KBB Bulungan menggelar Aruh Ganal di Tanjung Selor dengan seni, kuliner, dan kegiatan warga untuk mempererat persaudaraan lintas komunitas.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Kabupaten Bulungan menggelar <strong>Aruh Ganal Bubuhan Banjar</strong> di lapangan terbuka Jalan Pahlawan, Tanjung Selor, pada 10 Oktober 2026. Kegiatan ini mempertemukan warga Banjar dan masyarakat dari berbagai latar belakang di Kalimantan Utara.</p>
<p>Ketua KBB Bulungan Dharmawan menyampaikan bahwa pertemuan budaya tersebut menjadi ruang untuk merawat persaudaraan. Sekretaris Daerah Bulungan Risdianto turut hadir. Selain pertunjukan budaya, pengunjung dapat mengenal kuliner Banjar seperti serabi dan amparan tatak serta produk pelaku usaha kecil.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/aruh-ganal-kbb-bulungan-20261010.jpg',
            'image_caption' => 'Kegiatan Aruh Ganal Bubuhan Banjar di Tanjung Selor, Bulungan.',
            'image_credit' => 'Foto: ANTARA/Agus Salam',
            'category_slug' => 'budaya-banjar',
            'source_name' => 'ANTARA Kaltara',
            'source_url' => 'https://kaltara.antaranews.com/berita/524309/aruh-ganal-bubuhan-banjar-perkuat-persaudaraan-masyarakat-bulungan',
            'published_at' => '2026-10-10 20:49:00',
            'tags' => ['KBB Bulungan', 'Aruh Ganal', 'Budaya Banjar'],
        ],
        [
            'title' => 'Bubuhan Banjar Balikpapan Siapkan Konsolidasi Enam DPC Usai Musda',
            'slug' => 'kbkkt-balikpapan-konsolidasi-enam-dpc-2026',
            'excerpt' => 'Pengurus Bubuhan Banjar di Balikpapan menyiapkan konsolidasi enam DPC dan paguyuban setelah Musda V, disertai rencana kegiatan keagamaan dan budaya.',
            'content' => <<<'HTML'
<p>Setelah Musyawarah Daerah V pada 27 September 2026, pengurus Kerukunan Bubuhan Banjar Kalimantan Timur (KBKKT) di Balikpapan menyiapkan langkah konsolidasi. Ketua terpilih Rendy S. Ismail menyebut <strong>enam DPC</strong> dan sejumlah paguyuban Banjar sebagai bagian dari jaringan yang perlu dirangkul.</p>
<p>Dalam laporan yang terbit 4 Oktober, Rendy juga membicarakan rencana kegiatan keagamaan, pelestarian budaya, dan penguatan ekonomi warga. Agenda tersebut masih berupa arah kerja kepengurusan, bukan kegiatan yang telah selesai dilaksanakan.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/kbkkt-balikpapan-konsolidasi-20261004.jpg',
            'image_caption' => 'Pertemuan pengurus Bubuhan Banjar di Balikpapan seusai Musda V.',
            'image_credit' => 'Foto: Gerbang Kaltim',
            'category_slug' => 'kegiatan',
            'source_name' => 'Gerbang Kaltim',
            'source_url' => 'https://www.gerbangkaltim.com/kbkkt-balikpapan-fokus-konsolidasi-enam-dpc-dan-paguyuban-banjar/',
            'published_at' => '2026-10-04 20:26:00',
            'tags' => ['KBB Balikpapan', 'Musda', 'Kalimantan Timur'],
        ],
        [
            'title' => 'Maulid KBB Sulawesi Tengah di Palu Jadi Ruang Silaturahmi Warga Banjar',
            'slug' => 'maulid-kbb-sulteng-palu-silaturahmi-2026',
            'excerpt' => 'Warga KBB Sulawesi Tengah memperingati Maulid Nabi di Asrama Haji Transit Palu dan memperkuat silaturahmi warga Banjar di perantauan.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Sulawesi Tengah mengadakan peringatan Maulid Nabi Muhammad SAW di Asrama Haji Transit Palu pada 18 September 2026. Warga Banjar dari Palu dan sekitarnya berkumpul untuk berdoa dan menjaga hubungan kekeluargaan.</p>
<p>Ketua TP PKK Kota Palu Diah Puspita menghadiri kegiatan tersebut dan mengajak warga meneladani akhlak Rasulullah serta memperkuat silaturahmi. Acara ini juga menjadi kesempatan bagi keluarga Banjar di perantauan untuk bertemu dalam kegiatan keagamaan bersama.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/maulid-kbb-sulteng-palu-20260918.jpeg',
            'image_caption' => 'Peringatan Maulid Nabi yang digelar KBB Sulawesi Tengah di Palu.',
            'image_credit' => 'Foto: Harian Mercusuar',
            'category_slug' => 'kegiatan-sosial',
            'source_name' => 'Pemerintah Kota Palu',
            'source_url' => 'https://palukota.go.id/maulid-nabi-ketua-tp-pkk-palu-ajak-warga-teladani-akhlak-rasulullah-dan-perkuat-silaturahim/',
            'photo_source_url' => 'https://mercusuar.web.id/sulteng-membangun/warga-kerukunan-keluarga-banjar-sulteng-gelar-maulid-nabi-muhammad-saw/',
            'published_at' => '2026-09-18 18:00:00',
            'tags' => ['KBB Sulawesi Tengah', 'Maulid Nabi', 'Palu'],
        ],
        [
            'title' => 'KBB Jawa Timur Doakan Keluarga Korban KMP Virgo di Tanjung Perak',
            'slug' => 'kbb-jatim-doa-keluarga-korban-kmp-virgo-2026',
            'excerpt' => 'KBB Jatim bersama komunitas Banjar dan majelis taklim mengadakan tausiah serta doa bagi keluarga korban KMP Virgo Transport 8 di Surabaya.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Jawa Timur bersama Anak Muda Bubuhan Banjar Jawa Timur dan Majelis Taklim Sirrul Qulub mengadakan tausiah serta doa bersama pada 17 September 2026. Kegiatan berlangsung di posko Pelabuhan Tanjung Perak, Surabaya, dan diikuti keluarga korban KMP Virgo Transport 8 serta masyarakat sekitar.</p>
<p>Para peserta mendoakan keluarga yang terdampak dan petugas yang melakukan pencarian. Kegiatan ini merupakan bentuk dukungan moral bagi keluarga pada masa penanganan musibah, tanpa mendahului hasil pencarian atau penyelidikan.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/doa-kbb-jatim-kmp-virgo-20260917.jpg',
            'image_caption' => 'Doa bersama KBB Jawa Timur dan keluarga korban di posko Tanjung Perak.',
            'image_credit' => 'Foto: Indonesiakini',
            'category_slug' => 'sosial-dan-kemanusiaan',
            'source_name' => 'Indonesiakini',
            'source_url' => 'https://indonesiakini.id/2026/09/19/keluarga-korban-kmp-virgo-transport-8-dikuatkan-lewat-tausiyah-dan-doa-bersama/',
            'published_at' => '2026-09-19 00:13:00',
            'tags' => ['KBB Jawa Timur', 'Doa Bersama', 'Surabaya'],
        ],
        [
            'title' => 'KBB Dukung Satu Hari Sasirangan di Bogor, Perkenalkan Kain dan Kuliner Banjar',
            'slug' => 'kbb-sadunia-dukung-satu-hari-sasirangan-bogor-2026',
            'excerpt' => 'Kegiatan Satu Hari Sasirangan di Bogor mempertemukan peragaan busana, lokakarya pewarna alami, dan kuliner Banjar dengan dukungan KBB Sadunia.',
            'content' => <<<'HTML'
<p>Kegiatan <strong>Satu Hari Sasirangan</strong> berlangsung di Bogor pada 30 Agustus 2026. Peragaan busana, lokakarya pewarna alami, dan sajian kuliner memperkenalkan kain khas Banjar kepada pengunjung dengan cara yang dekat dengan kehidupan sehari-hari.</p>
<p>KBB Sadunia mendukung kegiatan pelestarian budaya tersebut. Perwakilan KBB Jabodetabek, Syafrudin, turut hadir. Melalui kegiatan ini, para pelaku budaya mengajak generasi muda mengenal nilai dan proses pembuatan Sasirangan sekaligus melihat peluang bagi perajin.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/satu-hari-sasirangan-bogor-20260830.jpg',
            'image_caption' => 'Peserta Satu Hari Sasirangan di Bogor memperlihatkan kain Sasirangan.',
            'image_credit' => 'Foto: Mediaprofesi',
            'category_slug' => 'budaya-banjar',
            'source_name' => 'Mediaprofesi',
            'source_url' => 'https://mediaprofesi.id/blog/2026/09/01/sasirangan-menyala-di-bogor-warisan-banjar-tampil-modern-dan-makin-memikat/',
            'published_at' => '2026-09-01 12:00:00',
            'tags' => ['KBB Sadunia', 'Sasirangan', 'Bogor', 'Budaya Banjar'],
        ],
        [
            'title' => 'KBB Pulang Pisau Tampilkan Seni Banjar pada Hari Jadi Kabupaten',
            'slug' => 'kbb-pulang-pisau-tampilkan-seni-banjar-harjad-2026',
            'excerpt' => 'KBB Pulang Pisau ikut memeriahkan Hari Jadi ke-24 kabupaten dengan kesenian dan kuliner Banjar di Stadion HM Sanusi.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Kabupaten Pulang Pisau menampilkan kesenian dan budaya Banjar dalam rangkaian Hari Jadi ke-24 Kabupaten Pulang Pisau pada Juli 2026. Kegiatan di Stadion HM Sanusi menampilkan hadrah, madihin, musik panting, dan berbagai wadai Banjar.</p>
<p>Ketua KBB Pulang Pisau Ahmad Fadli Rahman mengatakan partisipasi tersebut menjadi sarana mengenalkan warisan Banjar dan menjaga kebersamaan masyarakat di daerah. Kehadiran KBB turut menambah keragaman ekspresi budaya dalam perayaan kabupaten.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/kbb-pulang-pisau-harjad-20260708.jpg',
            'image_caption' => 'Pementasan seni dan musik Banjar oleh KBB Pulang Pisau pada Hari Jadi ke-24 kabupaten.',
            'image_credit' => 'Foto: NusaKalimantan',
            'category_slug' => 'budaya-banjar',
            'source_name' => 'NusaKalimantan',
            'source_url' => 'https://nusakalimantan.com/2026/07/08/kbb-tampilkan-kesenian-budaya-banjar-di-hari-jadi-ke-24-kabupaten-pulang-pisau/',
            'published_at' => '2026-07-08 22:00:00',
            'tags' => ['KBB Pulang Pisau', 'Seni Banjar', 'Kalimantan Tengah'],
        ],
        [
            'title' => 'Halal Bihalal KBB Sumut di Medan Pererat Hubungan Bubuhan Banjar',
            'slug' => 'kbb-sumut-halal-bihalal-medan-2026',
            'excerpt' => 'KBB Sumatera Utara menggelar halal bihalal di Medan untuk mempererat hubungan warga Banjar dari berbagai kabupaten dan kota.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Sumatera Utara mengadakan halal bihalal pada 19 April 2026 di Aula BPSDM, Medan. Warga Banjar dari berbagai kabupaten dan kota hadir untuk mempererat silaturahmi setelah Idulfitri.</p>
<p>Ketua KBB Sumut Hidayatullah mengajak bubuhan Banjar menjaga semangat <em>rakat mufakat babarkat</em>. Pertemuan juga memberi apresiasi kepada warga yang berprestasi dalam kegiatan Al-Qur'an. Kehadiran perwakilan KBB dari wilayah lain menegaskan hubungan antardaerah dalam keluarga besar Banjar.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/halalbihalal-kbb-sumut-20260419.jpg',
            'image_caption' => 'Sambutan pada acara halal bihalal KBB Sumatera Utara di Medan.',
            'image_credit' => 'Foto: Suara Akademis',
            'category_slug' => 'kegiatan-sosial',
            'source_name' => 'Suara Akademis',
            'source_url' => 'https://suaraakademis.com/halal-bihalal-kbb-sumut-bubuhan-banjar-sumut-rakat-mufakat-babarkat/',
            'published_at' => '2026-04-27 12:00:00',
            'tags' => ['KBB Sumatera Utara', 'Halal Bihalal', 'Medan'],
        ],
        [
            'title' => 'KBB Kapuas Gelar Haul ke-220 Datu Kalampayan di Masjid Al Mukarram',
            'slug' => 'kbb-kapuas-haul-datu-kalampayan-ke-220-2026',
            'excerpt' => 'KBB Kabupaten Kapuas bersama Angkatan Muda Zuriyah memperingati Haul ke-220 Syekh Muhammad Arsyad Al-Banjari di Kuala Kapuas.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Kabupaten Kapuas bersama Angkatan Muda Zuriyah menggelar Haul ke-220 Syekh Muhammad Arsyad Al-Banjari atau Datu Kalampayan pada 11 April 2026. Peringatan berlangsung di Masjid Agung Al Mukarram, Kuala Kapuas.</p>
<p>Jemaah mengikuti pembacaan maulid, zikir, tahlil, dan tausiah. Bupati Kapuas Wiyatno turut hadir. Peringatan ini mempertemukan keluarga besar bubuhan Banjar untuk mengenang keteladanan ulama dan menjaga silaturahmi.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/haul-datu-kalampayan-kbb-kapuas-20260411.jpg',
            'image_caption' => 'Jemaah Haul Datu Kalampayan di Masjid Agung Al Mukarram, Kapuas.',
            'image_credit' => 'Foto: EnterKal',
            'category_slug' => 'kegiatan-sosial',
            'source_name' => 'EnterKal',
            'source_url' => 'https://www.enterkal.com/2026/04/11/haul-ke-220-syekh-muhammad-arsyad-al-banjari-digelar-khidmat-di-kapuas/',
            'published_at' => '2026-04-11 12:00:00',
            'tags' => ['KBB Kapuas', 'Datu Kalampayan', 'Haul'],
        ],
        [
            'title' => 'Halal Bihalal dan Pelantikan KBB Jatim Berlangsung di Surabaya',
            'slug' => 'halal-bihalal-pelantikan-kbb-jatim-surabaya-2026',
            'excerpt' => 'Bubuhan Banjar di Jawa Timur menggelar halal bihalal di STIESIA Surabaya, disertai pelantikan pengurus dan kegiatan budaya.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Jawa Timur menggelar halal bihalal di STIESIA Surabaya pada 5 April 2026. Warga Banjar di perantauan berkumpul untuk mempererat hubungan dan mengikuti rangkaian kegiatan budaya.</p>
<p>Ketua Umum KBB Sadunia H. Sahbirin Noor menghadiri acara tersebut dan melantik kepengurusan KBB Jawa Timur yang dipimpin H. Noor Alamsyah. Bazar dan kesenian Banjar turut meramaikan kegiatan. Pertemuan ini menjadi ruang bagi warga untuk mempertahankan bahasa, budaya, dan kebersamaan di perantauan.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/halalbihalal-kbb-jatim-20260405.jpeg',
            'image_caption' => 'Warga Banjar dan pengurus KBB Jawa Timur dalam acara di Surabaya.',
            'image_credit' => 'Foto: KBB Jawa Timur (via Wartabanjar)',
            'category_slug' => 'pelantikan-kbb',
            'source_name' => 'RRI Banjarmasin',
            'source_url' => 'https://rri.co.id/banjarmasin/regional/2312435/halal-bihalal-kbb-jatim-pererat-silaturahmi-bubuhan-banjar',
            'photo_source_url' => 'https://wartabanjar.com/2026/04/05/himung-banar-betamuan-paman-birin-puji-kekompakan-bubuhan-banjar-di-perantauan',
            'published_at' => '2026-04-06 06:27:00',
            'tags' => ['KBB Jawa Timur', 'Halal Bihalal', 'Pelantikan', 'Surabaya'],
        ],
        [
            'title' => 'KBB Inhu dan Pemuda Inhil Bagikan Takjil, Bibit Pohon, serta Layanan Kesehatan',
            'slug' => 'kbb-inhu-pemuda-inhil-takjil-bibit-kesehatan-2026',
            'excerpt' => 'KBB Indragiri Hulu dan Pemuda Inhil mengadakan aksi sosial di Rengat dengan pembagian 400 takjil, bibit pohon, dan pemeriksaan kesehatan gratis.',
            'content' => <<<'HTML'
<p>Kerukunan Bubuhan Banjar (KBB) Indragiri Hulu bersama Pemuda Indragiri Hilir mengadakan kegiatan sosial di Rengat pada 14 Maret 2026. Kegiatan di sekitar Warkop Varia Baru mencakup pembagian <strong>400 paket takjil</strong>, penyerahan bibit pohon, serta pemeriksaan kesehatan tanpa biaya.</p>
<p>Panitia menyiapkan sekitar 200 bibit sebagai bagian dari ajakan menjaga lingkungan. Kegiatan ini mempertemukan warga dan relawan lintas kelompok selama Ramadan, sekaligus memperluas manfaat pertemuan bubuhan Banjar bagi masyarakat sekitar.</p>
HTML,
            'image_url' => '/article_images/curated-2026-archive/aksi-sosial-kbb-inhu-20260314.jpg',
            'image_caption' => 'Aksi sosial KBB Inhu dan Pemuda Inhil di Rengat pada Ramadan 2026.',
            'image_credit' => 'Foto: BeritaOne',
            'category_slug' => 'sosial-dan-kemanusiaan',
            'source_name' => 'BeritaOne',
            'source_url' => 'https://beritaone.id/news/detail/14636/pemuda-inhil-dan-kbb-banjar-inhu-berbagi-400-takjil-bibit-pohon-hingga-cek-kesehatan-gratis-di-rengat',
            'published_at' => '2026-03-14 20:45:00',
            'tags' => ['KBB Indragiri Hulu', 'Pemuda Inhil', 'Ramadan', 'Aksi Sosial'],
        ],
    ];

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, NULL,
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');

    foreach ($articles as $article) {
        $categoryStmt->execute([':slug' => $article['category_slug']]);
        $categoryId = (int)$categoryStmt->fetchColumn();
        if ($categoryId < 1) {
            throw new RuntimeException('Editorial migration missing category: ' . $article['category_slug']);
        }

        $sourceLink = htmlspecialchars($article['source_url'], ENT_QUOTES, 'UTF-8');
        $sourceName = htmlspecialchars($article['source_name'], ENT_QUOTES, 'UTF-8');
        $content = $article['content'] . '<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan '
            . '<a href="' . $sourceLink . '" target="_blank" rel="noopener noreferrer">'
            . $sourceName . '</a>';
        if (isset($article['photo_source_url'])) {
            $photoSourceLink = htmlspecialchars($article['photo_source_url'], ENT_QUOTES, 'UTF-8');
            $content .= '; dokumentasi foto dari <a href="' . $photoSourceLink
                . '" target="_blank" rel="noopener noreferrer">sumber foto</a>';
        }
        $content .= '.</p>';

        $insertArticle->execute([
            ':title' => $article['title'],
            ':slug' => $article['slug'],
            ':excerpt' => $article['excerpt'],
            ':content' => $content,
            ':image_url' => $article['image_url'],
            ':image_caption' => $article['image_caption'],
            ':image_credit' => $article['image_credit'],
            ':category_id' => $categoryId,
            ':author_id' => $authorId,
            ':read_time' => '2 menit',
            ':source_name' => $article['source_name'],
            ':source_url' => $article['source_url'],
            ':editor_note' => 'Ringkasan orisinal dari sumber tercantum; foto dokumentasi acara sesuai judul.',
            ':meta_title' => $article['title'],
            ':meta_description' => $article['excerpt'],
            ':published_at' => $article['published_at'],
            ':check_slug' => $article['slug'],
        ]);

        $articleIdStmt->execute([':slug' => $article['slug']]);
        $articleId = (int)$articleIdStmt->fetchColumn();
        if ($articleId < 1) {
            throw new RuntimeException('Failed to resolve editorial article: ' . $article['slug']);
        }
        foreach ($article['tags'] as $tagName) {
            $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
            $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
            $tagIdStmt->execute([':slug' => $tagSlug]);
            $tagId = (int)$tagIdStmt->fetchColumn();
            if ($tagId > 0) {
                $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
            }
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261201PuisiKongres($db);
}

function runEditorialContentMigration20261201PuisiKongres(PDO $db): void {
    $migrationKey = 'content_migration_20261201_puisi_kongres_yusdi_anra';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261201BanjarbaruKongres($db);
        return;
    }

    // A non-login byline preserves the name on the submitted manuscript.
    $db->exec("INSERT IGNORE INTO users (username, email, password_hash, display_name, role)
               VALUES ('yusdi_anra_archive', 'yusdi-anra-archive@kbbsadunia.invalid', '!',
                       'Dr. Drs. H. Yusdi Anra, M.Pd.', 'author')");
    $authorStmt = $db->query("SELECT id FROM users WHERE username = 'yusdi_anra_archive' LIMIT 1");
    $authorId = (int)$authorStmt->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration missing Yusdi Anra byline');
    }

    $db->exec("INSERT IGNORE INTO categories (name, slug, color)
               VALUES ('Artikel dan Opini', 'artikel--opini', '#7c2d12')");
    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $categoryStmt->execute([':slug' => 'artikel--opini']);
    $categoryId = (int)$categoryStmt->fetchColumn();
    if ($categoryId < 1) {
        throw new RuntimeException('Editorial migration missing category: artikel--opini');
    }

    $title = 'Puisi Kongres 2026: Dari Banua untuk Dunia';
    $slug = 'puisi-kongres-2026-dari-banua-untuk-dunia-yusdi-anra';
    $excerpt = 'Karya Yusdi Anra untuk Kongres II KBB Sadunia tentang jati diri Banjar, persaudaraan di perantauan, dan harapan agar bubuhan Banjar tetap bersatu.';
    $content = <<<'HTML'
<p><em>Oleh Yusdi Anra. Ditulis antara Bogor dan Jakarta pada akhir November 2026.</em></p>
<p>Di tahun dua ribu dua puluh enam ini, kita kembali berkumpul di tanah leluhur. Tanah Banua yang selalu kita kenang. Kami hadir di Kongres II ini bukan kita tidak punya kesibukan, tapi kehadiran kita di tanah leluhur, tanah Benua karena satu panggilan, panggilan Banua, panggilan KBB Rumah Besar Kita, Rumah Juang Kita. Dari Martapura berkilau dengan intannya, dari Banjarmasin indah karena sungainya. Dari pulau Sumatra, pulau Jawa, Sulawesi, Bali, NTB, Malaysia, Singapura, Berunai dan Jazirah Asia Barat, kami datang menyatukan satu nama. Nama yang kami banggakan KERUKUNAN BUBUHAN BANJAR.</p>
<p>Dulu datuk kita berlayar tanpa atlas, tanpa peta. Hanya bermodalkan keyakinan, do’a dan keberanian yang gigih. Datu kita membuka hutan belantara, membangun kampung. Datu kata menanam adat dan agama, agar anak dan cucunya tidak kehilangan jati dirinya sebagai orang Banjar. Agar anak dan cucunya tidak menebar kebencian, tetap bersopan santun dalam berbicara, lembut dalam bertingkah dan mulia menerima siapapun yang datang. Padatuan kita tidak pernah mengajari anak cucunya untuk mencari musuh.</p>
<p>Kini waktunya giliran kita Keluarga Bubuhan Banjar, generasi wayahini yang tidak hanya pandai bicara, tapi generasi yang pandai bekerja, pandai berkarya. Generasi yang beradat, tahu mana cupak, mana gantang. Tidak sapamatuk sapangikih. Generasi yang sukses di Banua dan di Perantauan.</p>
<h2>Wahai para Kongres KBB Sadunia!</h2>
<p>Kongres bukan sekedar tempat memilih Ketua. Kongres adalah tempat kita menitipkan sebuah pesan dan harapan besar. Harapan agar KBB menjadi rumah yang indah, bak kata pepatah adat kita, ibarat pohon ditanah lapang, Pohonnya besar daunnya rindang, tempat berteduh dan berlindung. KBB tempat bertanya dan menitipkan harapan. Harapan agar KBB menjadi rumah besar, rumah yang menyatukan siapa saja yang mengaku BANJAR.</p>
<p>Jangan Tanya apa yang KBB berikan untuk kita, tapi tanyalah apa yang sudah kau berikan untuk KBB. Ulurkan tangan untuk membantu, satu do’a untuk Banua itu sudah cukup. Jika hari ini kita sepakat untuk bersatu, maka dunia akan melihat. Bahwa orang Banjar itu orangnya rakat, ruhui, pekerja keras. Orang Banjar taat beragama, setia kawan sampai akhir HAYAT.</p>
<h2>Selamat berkongres</h2>
<p>Selamat kita badapatan lagi bubuhan ulun semua, kita bermusyawarah dengan penuh kebersamaan, berbeda pendapat itu indah. Jangan memecah persaudaraan kita. Ketika kongres ini selesai, kita akan kembali ke daerah masing-masing. Kita membawa oleh-oleh yang paling berharga, bukan intan dan perhiasan, Bukan Sasirangan, BUKAN WAJIK, BUKAN APAM BARABAI, tapi oleh-oleh BANJAR BERSATU.</p>
<p><em>Antara Bogor dan Jakarta, Akhir Nopember 2026.</em></p>
<h2>Naskah asli</h2>
<p>Halaman pertama ditampilkan sebagai gambar utama di atas. Berikut halaman kedua naskah yang diterima redaksi.</p>
<figure><img src="/article_images/puisi-kongres-2026-yusdi-anra-halaman-2.jpeg" alt="Halaman kedua Puisi Kongres 2026 Dari Banua untuk Dunia oleh Yusdi Anra" loading="lazy" decoding="async" width="1236" height="1600"><figcaption>Halaman kedua naskah asli. Dokumentasi KBB Sadunia.</figcaption></figure>
HTML;

    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, NULL,
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, \'\',
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $insertArticle->execute([
        ':title' => $title,
        ':slug' => $slug,
        ':excerpt' => $excerpt,
        ':content' => $content,
        ':image_url' => '/article_images/puisi-kongres-2026-yusdi-anra-halaman-1.jpeg',
        ':image_caption' => 'Halaman pembuka naskah Puisi Kongres 2026: Dari Banua untuk Dunia karya Yusdi Anra.',
        ':image_credit' => 'Dokumentasi KBB Sadunia',
        ':category_id' => $categoryId,
        ':author_id' => $authorId,
        ':read_time' => '4 menit',
        ':source_name' => 'Naskah Yusdi Anra',
        ':editor_note' => 'Dua halaman naskah asli diterima redaksi pada 30 November 2026; teks ditranskripsikan agar dapat dibaca dan dicari.',
        ':meta_title' => $title,
        ':meta_description' => $excerpt,
        ':published_at' => '2026-12-01 09:00:00',
        ':check_slug' => $slug,
    ]);

    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $articleIdStmt->execute([':slug' => $slug]);
    $articleId = (int)$articleIdStmt->fetchColumn();
    if ($articleId < 1) {
        throw new RuntimeException('Failed to resolve Puisi Kongres article');
    }
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');
    foreach (['KBB Sadunia', 'Kongres II', 'Puisi', 'Yusdi Anra', 'Banjar Bersatu'] as $tagName) {
        $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
        $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
        $tagIdStmt->execute([':slug' => $tagSlug]);
        $tagId = (int)$tagIdStmt->fetchColumn();
        if ($tagId > 0) {
            $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261201BanjarbaruKongres($db);
}

function runEditorialContentMigration20261201BanjarbaruKongres(PDO $db): void {
    $migrationKey = 'content_migration_20261201_banjarbaru_kongres_kbb';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261201SundayMedia($db);
        return;
    }

    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }
    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $categoryStmt->execute([':slug' => 'budaya-banjar']);
    $categoryId = (int)$categoryStmt->fetchColumn();
    if ($categoryId < 1) {
        throw new RuntimeException('Editorial migration missing category: budaya-banjar');
    }

    $title = 'Banjarbaru Siapkan Kongres II KBB Sadunia dan Kongres Budaya Banjar VII';
    $slug = 'banjarbaru-siapkan-kongres-ii-kbb-dan-kongres-budaya-banjar-vii';
    $excerpt = 'Pemko Banjarbaru dan panitia membahas persiapan dua kongres yang direncanakan berlangsung 8–9 Desember 2026, termasuk penerimaan peserta, kunjungan budaya, dan stan UMKM.';
    $content = <<<'HTML'
<p>Pemerintah Kota Banjarbaru dan panitia menggelar rapat persiapan <strong>Kongres II KBB Sadunia</strong> serta <strong>Kongres Budaya Banjar VII</strong> di Aula Srikandi Kantor Pemko Banjarbaru pada Sabtu, 28 November 2026. Menurut laporan Rilis Kalimantan, kedua agenda itu direncanakan berlangsung pada 8–9 Desember 2026 di Hotel Grand Maya, Banjarbaru.</p>
<p>Rapat dipimpin Wakil Ketua Panitia Drs. H. Wahyudin, M.AP. dan Sekretaris Panitia Drs. H. Tarmuji, M.Pd. Panitia serta perwakilan Pemko membahas kebutuhan penyambutan peserta dan kesiapan setiap bidang. Hasil rapat akan disampaikan kepada Wali Kota Banjarbaru Hj. Erna Lisa Halaby.</p>
<h2>Menyiapkan sambutan dan ruang budaya</h2>
<p>Persiapan yang dibicarakan mencakup penjemputan peserta dari Bandara Syamsudin Noor, pengenalan Kota Banjarbaru, serta rencana kunjungan ke kawasan pendulangan intan di Cempaka. Panitia juga berencana menyediakan stan UMKM untuk memperkenalkan suvenir dan kuliner khas Banjar.</p>
<p>Panitia menargetkan sekitar 150 peserta di luar peninjau. Laporan sumber menyebut undangan dari berbagai wilayah Indonesia dan luar negeri, termasuk Malaysia, Singapura, Brunei Darussalam, dan Taiwan. Pada saat laporan terbit, kedatangan dan seluruh rangkaian acara masih berupa rencana persiapan.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://www.riliskalimantan.com/2026/11/pemko-banjarbaru-dukung-penuh.html" target="_blank" rel="noopener noreferrer">laporan Rilis Kalimantan, 29 November 2026</a>.</p>
HTML;

    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, NULL,
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $insertArticle->execute([
        ':title' => $title,
        ':slug' => $slug,
        ':excerpt' => $excerpt,
        ':content' => $content,
        ':image_url' => '/article_images/pemko-banjarbaru-rapat-kongres-kbb-20261128.jpg',
        ':image_caption' => 'Wakil ketua dan sekretaris panitia dalam rapat persiapan Kongres II KBB Sadunia dan Kongres Budaya Banjar VII di Banjarbaru.',
        ':image_credit' => 'Yadie Asa / Rilis Kalimantan',
        ':category_id' => $categoryId,
        ':author_id' => $authorId,
        ':read_time' => '2 menit',
        ':source_name' => 'Rilis Kalimantan',
        ':source_url' => 'https://www.riliskalimantan.com/2026/11/pemko-banjarbaru-dukung-penuh.html',
        ':editor_note' => 'Ringkasan dari liputan 29 November 2026; foto rapat asli dari sumber. Kongres disebut sebagai agenda mendatang.',
        ':meta_title' => $title,
        ':meta_description' => $excerpt,
        ':published_at' => '2026-11-29 12:00:00',
        ':check_slug' => $slug,
    ]);

    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $articleIdStmt->execute([':slug' => $slug]);
    $articleId = (int)$articleIdStmt->fetchColumn();
    if ($articleId < 1) {
        throw new RuntimeException('Failed to resolve Banjarbaru congress article');
    }
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');
    foreach (['KBB Sadunia', 'Kongres II', 'Kongres Budaya Banjar', 'Banjarbaru'] as $tagName) {
        $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
        $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
        $tagIdStmt->execute([':slug' => $tagSlug]);
        $tagId = (int)$tagIdStmt->fetchColumn();
        if ($tagId > 0) {
            $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261201SundayMedia($db);
}

function runEditorialContentMigration20261201SundayMedia(PDO $db): void {
    $migrationKey = 'content_migration_20261201_sunday_kbb_media';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261201SundayMediaFollowup($db);
        return;
    }

    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Editorial migration requires at least one user');
    }

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $articles = [
        [
            'title' => 'Serba Serbi Kegiatan Pra Kongres II KBB Sadunia di Bogor',
            'slug' => 'serba-serbi-kegiatan-pra-kongres-ii-kbb-sadunia-bogor',
            'excerpt' => 'Dokumentasi asli Pra Kongres II KBB Sadunia di Bogor, 26–28 Oktober 2026: suasana sidang, pertemuan antarpeserta, diskusi, dan silaturahmi.',
            'content' => <<<'HTML'
<p>Pra Kongres II Kerukunan Bubuhan Banjar (KBB) Sadunia berlangsung pada 26–28 Oktober 2026 di Amaryllis Boutique &amp; Resort, Puncak, Bogor. Forum ini menjadi tempat konsolidasi organisasi sebelum Kongres II di Banjarbaru. <a href="/article/pra-kongres-ii-kbb-sadunia-bogor-menuju-kongres-banjarbaru">Laporan utama Pra Kongres</a> memuat rangkuman agenda dan sumber liputannya.</p>
<p>Berikut pilihan foto asli yang dikirimkan pengurus kepada redaksi pada 29 November 2026. Gambar memperlihatkan suasana forum dan pertemuan peserta di sela kegiatan.</p>
<div class="kbb-gallery-note">Pilih foto untuk melihat versi utuhnya. Seluruh gambar di halaman ini merupakan dokumentasi kegiatan, bukan ilustrasi.</div>
<div class="kbb-gallery-grid kbb-gallery-grid--photos">
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-kebersamaan.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-kebersamaan.jpg" alt="Peserta berdiri bersama pada rangkaian Pra Kongres II KBB Sadunia" loading="lazy"></a><figcaption>Peserta berkumpul pada salah satu rangkaian acara.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-silaturahmi.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-silaturahmi.jpg" alt="Peserta Pra Kongres berbincang di sela kegiatan" loading="lazy"></a><figcaption>Silaturahmi antarpeserta di sela agenda.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-ruang-sidang.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-ruang-sidang.jpg" alt="Ruang pertemuan Pra Kongres II KBB Sadunia saat diskusi berlangsung" loading="lazy"></a><figcaption>Peserta mengikuti pembahasan di ruang pertemuan.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-foto-bersama.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-foto-bersama.jpg" alt="Sejumlah peserta Pra Kongres II KBB Sadunia berfoto bersama di luar ruangan" loading="lazy"></a><figcaption>Foto bersama di sela rangkaian kegiatan.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-panel.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-panel.jpg" alt="Panel peserta pada salah satu sesi Pra Kongres II KBB Sadunia" loading="lazy"></a><figcaption>Salah satu sesi pembahasan Pra Kongres.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-diskusi-teras.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-diskusi-teras.jpg" alt="Peserta berdiskusi di teras lokasi Pra Kongres" loading="lazy"></a><figcaption>Obrolan peserta di luar ruang sidang.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-jamuan.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-jamuan.jpg" alt="Peserta Pra Kongres II KBB Sadunia makan bersama" loading="lazy"></a><figcaption>Kebersamaan peserta saat jamuan.</figcaption></figure>
</div>
<p><strong>Rujukan kegiatan:</strong> <a href="https://inikalsel.id/paman-birin-ajak-peserta-pra-kongres-kerukunan-bubuhan-banjar-kbb-ll-sadunia-sujud-syukur/" target="_blank" rel="noopener noreferrer">liputan inikalsel.id</a> dan <a href="https://www.gardamedia.co.id/2026/09/pengumuman-resmi-pra-kongres-kerukunan.html" target="_blank" rel="noopener noreferrer">pengumuman Pra Kongres</a>. Foto pada galeri berasal dari dokumentasi yang dikirim langsung kepada redaksi.</p>
HTML,
            'image_url' => '/article_images/curated-202612/pra-kongres-bogor-sidang.jpg',
            'image_caption' => 'Peserta mengikuti sidang Pra Kongres II KBB Sadunia di Bogor.',
            'image_credit' => 'Dokumentasi KBB Sadunia',
            'video_url' => '',
            'category_slug' => 'kegiatan-sosial',
            'read_time' => '2 menit',
            'source_name' => 'Dokumentasi KBB Sadunia',
            'source_url' => 'https://inikalsel.id/paman-birin-ajak-peserta-pra-kongres-kerukunan-bubuhan-banjar-kbb-ll-sadunia-sujud-syukur/',
            'editor_note' => 'Album dokumentasi yang diteruskan pengurus pada 29 November 2026. Foto acara 26–28 Oktober 2026; tidak mencampur poster ucapan Kongres Desember.',
            'published_at' => '2026-12-01 10:15:00',
            'tags' => ['KBB Sadunia', 'Pra Kongres', 'Bogor', 'Galeri Foto'],
        ],
        [
            'title' => 'Ucapan dari Daerah Menyambut Kongres II KBB Sadunia 2026',
            'slug' => 'ucapan-daerah-menyambut-kongres-ii-kbb-sadunia-2026',
            'excerpt' => 'Pilihan poster ucapan dari KBB Aceh, Jambi, Jawa Barat, Jawa Timur, Kalimantan Barat, Sumatera Selatan, NTB, Amuntai HSU, dan KBB-KU menjelang Kongres II.',
            'content' => <<<'HTML'
<p>Menjelang Kongres II Kerukunan Bubuhan Banjar (KBB) Sadunia dan Kongres Budaya Banjar VII di Banjarbaru, pengurus dan keluarga besar KBB dari sejumlah daerah menyampaikan ucapan selamat dan sukses. Pilihan poster berikut diteruskan kepada redaksi pada 29 November 2026.</p>
<p>Ucapan dari KBB Amuntai, Hulu Sungai Utara, tampil sebagai gambar pembuka. Poster lainnya disusun berdasarkan daerah asal agar mudah dilihat dan tidak tercampur dengan foto liputan Pra Kongres di Bogor.</p>
<div class="kbb-gallery-note">Pilih poster untuk membaca tulisannya pada ukuran penuh. Poster merupakan materi ucapan yang dikirim pengurus, bukan foto pelaksanaan kongres.</div>
<div class="kbb-gallery-grid kbb-gallery-grid--posters">
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-aceh.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-aceh.jpg" alt="Poster ucapan Kongres II dari Pengurus Wilayah KBB Aceh" loading="lazy"></a><figcaption>Pengurus Wilayah KBB Aceh.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-jambi.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-jambi.jpg" alt="Poster ucapan Kongres II dari KBB Provinsi Jambi" loading="lazy"></a><figcaption>KBB Provinsi Jambi.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-jabar.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-jabar.jpg" alt="Poster ucapan Kongres II dari KBB Jawa Barat" loading="lazy"></a><figcaption>KBB Jawa Barat.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-jatim.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-jatim.jpg" alt="Poster ucapan Kongres II dari Pengurus Wilayah KBB Jawa Timur" loading="lazy"></a><figcaption>Pengurus Wilayah KBB Jawa Timur.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-kalbar.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-kalbar.jpg" alt="Poster ucapan Kongres II dari Pengurus Wilayah KBB Kalimantan Barat" loading="lazy"></a><figcaption>Pengurus Wilayah KBB Kalimantan Barat.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-sumsel.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-sumsel.jpg" alt="Poster ucapan Kongres II dari Pengurus Wilayah KBB Sumatera Selatan" loading="lazy"></a><figcaption>Pengurus Wilayah KBB Sumatera Selatan.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-ntb.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-ntb.jpg" alt="Poster ucapan Kongres II dari Pengurus Wilayah KBB Nusa Tenggara Barat" loading="lazy"></a><figcaption>Pengurus Wilayah KBB Nusa Tenggara Barat.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-ku.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-ku.jpg" alt="Poster ucapan Kongres II dari H. Herwansyah, Ketua KBB-KU" loading="lazy"></a><figcaption>H. Herwansyah, Ketua KBB-KU.</figcaption></figure>
</div>
<p>Video ucapan yang turut diteruskan pengurus dapat diputar pada pemutar di atas. <a href="https://www.instagram.com/reel/DgPVi0HzT-Y/" target="_blank" rel="noopener noreferrer">Tautan ucapan lain di Instagram</a> juga tersedia bagi pembaca.</p>
<p><strong>Catatan redaksi:</strong> tanggal dan rincian acara yang tercetak pada setiap poster adalah bagian dari materi kiriman. Untuk jadwal terbaru, ikuti pengumuman panitia KBB Sadunia.</p>
HTML,
            'image_url' => '/article_images/curated-202612/ucapan-kongres-kbb-amuntai-hsu.jpg',
            'image_caption' => 'Poster ucapan menyambut Kongres II dari KBB Amuntai, Hulu Sungai Utara.',
            'image_credit' => 'Dokumentasi KBB Amuntai HSU',
            'video_url' => '/article_images/curated-202612/ucapan-kongres-kbb-video.mp4',
            'category_slug' => 'budaya-banjar',
            'read_time' => '2 menit',
            'source_name' => 'Dokumentasi KBB Sadunia',
            'source_url' => '',
            'editor_note' => 'Pilihan ucapan yang diteruskan pengurus pada 29 November 2026. Tanggal pada poster tidak diperlakukan sebagai konfirmasi jadwal final.',
            'published_at' => '2026-12-01 10:00:00',
            'tags' => ['KBB Sadunia', 'Kongres II', 'Kongres Budaya Banjar', 'Ucapan'],
        ],
    ];

    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT
            :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, :video_url,
            :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
            :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');

    foreach ($articles as $article) {
        $categoryStmt->execute([':slug' => $article['category_slug']]);
        $categoryId = (int)$categoryStmt->fetchColumn();
        if ($categoryId < 1) {
            throw new RuntimeException('Editorial migration missing category: ' . $article['category_slug']);
        }
        $insertArticle->execute([
            ':title' => $article['title'],
            ':slug' => $article['slug'],
            ':excerpt' => $article['excerpt'],
            ':content' => $article['content'],
            ':image_url' => $article['image_url'],
            ':image_caption' => $article['image_caption'],
            ':image_credit' => $article['image_credit'],
            ':video_url' => $article['video_url'],
            ':category_id' => $categoryId,
            ':author_id' => $authorId,
            ':read_time' => $article['read_time'],
            ':source_name' => $article['source_name'],
            ':source_url' => $article['source_url'],
            ':editor_note' => $article['editor_note'],
            ':meta_title' => $article['title'],
            ':meta_description' => $article['excerpt'],
            ':published_at' => $article['published_at'],
            ':check_slug' => $article['slug'],
        ]);

        $articleIdStmt->execute([':slug' => $article['slug']]);
        $articleId = (int)$articleIdStmt->fetchColumn();
        if ($articleId < 1) {
            throw new RuntimeException('Failed to resolve editorial article: ' . $article['slug']);
        }
        foreach ($article['tags'] as $tagName) {
            $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
            $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
            $tagIdStmt->execute([':slug' => $tagSlug]);
            $tagId = (int)$tagIdStmt->fetchColumn();
            if ($tagId > 0) {
                $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
            }
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261201SundayMediaFollowup($db);
}

/** Add Sunday media omitted from the first publication without replacing later CMS edits. */
function runEditorialContentMigration20261201SundayMediaFollowup(PDO $db): void {
    $migrationKey = 'content_migration_20261201_sunday_kbb_media_followup';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        runEditorialContentMigration20261217KongresII($db);
        return;
    }

    $articleStmt = $db->prepare('SELECT id, content FROM articles WHERE slug = :slug LIMIT 1');
    $updateStmt = $db->prepare(
        'UPDATE articles SET content = :content, excerpt = :excerpt, meta_description = :meta_description WHERE id = :id'
    );
    $insertIntoGallery = static function (string $content, string $galleryClass, string $figures): string {
        $galleryStart = strpos($content, 'class="kbb-gallery-grid ' . $galleryClass . '"');
        $galleryEnd = $galleryStart === false ? false : strpos($content, '</div>', $galleryStart);
        if ($galleryEnd === false) {
            return $content . "\n<div class=\"kbb-gallery-grid " . $galleryClass . "\">\n" . $figures . "\n</div>";
        }
        return substr_replace($content, "\n" . $figures, $galleryEnd, 0);
    };

    $photoSlug = 'serba-serbi-kegiatan-pra-kongres-ii-kbb-sadunia-bogor';
    $articleStmt->execute([':slug' => $photoSlug]);
    $photoArticle = $articleStmt->fetch(PDO::FETCH_ASSOC);
    if (!$photoArticle) {
        throw new RuntimeException('Missing Sunday photo article: ' . $photoSlug);
    }
    $photoContent = (string)$photoArticle['content'];
    if (strpos($photoContent, 'pra-kongres-bogor-perjalanan.jpg') === false) {
        $photoContent = $insertIntoGallery($photoContent, 'kbb-gallery-grid--photos', <<<'HTML'
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-perjalanan.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-perjalanan.jpg" alt="Sejumlah peserta berkumpul di dekat kendaraan pada rangkaian perjalanan Pra Kongres" loading="lazy"></a><figcaption>Peserta berkumpul di sela perjalanan.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-jamuan-peserta.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-jamuan-peserta.jpg" alt="Sejumlah peserta Pra Kongres duduk bersama di meja makan" loading="lazy"></a><figcaption>Pertemuan peserta di luar sesi sidang.</figcaption></figure>
HTML);
    }
    if (strpos($photoContent, 'pra-kongres-bogor-poster.jpg') === false) {
        $posterSection = <<<'HTML'
<h2>Poster Pra Kongres</h2>
<p>Poster berikut memuat tanggal, lokasi, dan tema acara. Materi ini ditampilkan sebagai arsip informasi, terpisah dari foto kegiatan.</p>
<div class="kbb-gallery-grid kbb-gallery-grid--posters">
  <figure><a href="/article_images/curated-202612/pra-kongres-bogor-poster.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/pra-kongres-bogor-poster.jpg" alt="Poster Pra Kongres II KBB Sadunia, Bogor, 26 sampai 28 Oktober 2026" loading="lazy"></a><figcaption>Poster Pra Kongres II KBB Sadunia 2026.</figcaption></figure>
</div>
HTML;
        $reference = '<p><strong>Rujukan kegiatan:</strong>';
        $photoContent = strpos($photoContent, $reference) === false
            ? $photoContent . "\n" . $posterSection
            : str_replace($reference, $posterSection . "\n" . $reference, $photoContent);
    }
    $photoContent = str_replace(
        'Seluruh gambar di halaman ini merupakan dokumentasi kegiatan, bukan ilustrasi.',
        'Foto dalam galeri merupakan dokumentasi kegiatan; poster di bagian akhir adalah materi informasi Pra Kongres.',
        $photoContent
    );
    $updateStmt->execute([
        ':id' => $photoArticle['id'],
        ':content' => $photoContent,
        ':excerpt' => 'Dokumentasi asli Pra Kongres II KBB Sadunia di Bogor, 26–28 Oktober 2026: sepuluh foto kegiatan dan poster informasi acara.',
        ':meta_description' => 'Sepuluh foto asli Pra Kongres II KBB Sadunia di Bogor, 26–28 Oktober 2026, beserta poster kegiatan dan rujukan liputan.',
    ]);

    $greetingSlug = 'ucapan-daerah-menyambut-kongres-ii-kbb-sadunia-2026';
    $articleStmt->execute([':slug' => $greetingSlug]);
    $greetingArticle = $articleStmt->fetch(PDO::FETCH_ASSOC);
    if (!$greetingArticle) {
        throw new RuntimeException('Missing Sunday greeting article: ' . $greetingSlug);
    }
    $greetingContent = (string)$greetingArticle['content'];
    if (strpos($greetingContent, 'ucapan-kongres-kbb-sumbar.jpg') === false) {
        $greetingContent = $insertIntoGallery($greetingContent, 'kbb-gallery-grid--posters', <<<'HTML'
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-sumbar.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-sumbar.jpg" alt="Poster ucapan Kongres II dari Ketua dan Wakil Ketua PW KBB Sumatera Barat" loading="lazy"></a><figcaption>PW KBB Sumatera Barat.</figcaption></figure>
  <figure><a href="/article_images/curated-202612/ucapan-kongres-kbb-sumut.jpg" target="_blank" rel="noopener noreferrer"><img src="/article_images/curated-202612/ucapan-kongres-kbb-sumut.jpg" alt="Poster ucapan Kongres II dari Bendahara Umum KBB Sumatera Utara" loading="lazy"></a><figcaption>Drs. H. Jumri, S.Pd., KBB Sumatera Utara.</figcaption></figure>
HTML);
    }
    $updateStmt->execute([
        ':id' => $greetingArticle['id'],
        ':content' => $greetingContent,
        ':excerpt' => 'Sebelas poster ucapan dari pengurus KBB di berbagai daerah menyambut Kongres II KBB Sadunia, disertai video ucapan dan tautan Instagram.',
        ':meta_description' => 'Kumpulan sebelas poster ucapan Kongres II KBB Sadunia dari berbagai daerah, ditambah video ucapan yang dikirim pengurus.',
    ]);

    // This PP KBB poster concerns a separate election, so it has its own article.
    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $categoryStmt->execute([':slug' => 'kegiatan-sosial']);
    $categoryId = (int)$categoryStmt->fetchColumn();
    if ($authorId < 1 || $categoryId < 1) {
        throw new RuntimeException('Sunday poster article requires an author and Kegiatan Sosial category');
    }
    $electionTitle = 'KBB Sadunia Ucapkan Selamat kepada H. M. Yamin HR, Ketua Karang Taruna Kalsel 2026–2031';
    $electionSlug = 'kbb-sadunia-ucapkan-selamat-yamin-karang-taruna-kalsel-2026';
    $electionExcerpt = 'Pengurus Pusat KBB Sadunia menyampaikan ucapan selamat kepada H. M. Yamin HR melalui poster organisasi setelah ia terpilih memimpin Karang Taruna Kalimantan Selatan.';
    $electionContent = <<<'HTML'
<p>Pengurus Pusat dan keluarga besar Kerukunan Bubuhan Banjar (KBB) Sadunia menyampaikan ucapan selamat kepada H. M. Yamin HR atas terpilihnya sebagai Ketua Karang Taruna Provinsi Kalimantan Selatan periode 2026–2031. Ucapan itu disampaikan melalui poster organisasi yang diteruskan kepada redaksi pada 29 November 2026.</p>
<p><a href="https://disbudporapar.banjarmasinkota.go.id/2026/11/selamat-sukses-atas-amanah-barunya.html" target="_blank" rel="noopener noreferrer">Disbudporapar Kota Banjarmasin</a> turut menyampaikan ucapan selamat pada 26 November. Menurut <a href="https://www.informasibanjarmasin.com/temu-karya-karang-taruna-kalsel-tetapkan-hm-yamin-sebagai-ketua-periode-2026-2031/" target="_blank" rel="noopener noreferrer">laporan Informasi Banjarmasin</a>, Yamin terpilih dalam Temu Karya Karang Taruna Kalsel di Banjarbaru pada hari yang sama.</p>
<p><strong>Catatan redaksi:</strong> gambar di atas adalah poster ucapan PP KBB Sadunia, bukan foto dokumentasi Temu Karya. Poster dipublikasikan sebagai arsip pernyataan organisasi.</p>
HTML;
    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, :video_url,
                :category_id, :author_id, \'published\', 0, :read_time, :source_name, :source_url,
                :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $insertArticle->execute([
        ':title' => $electionTitle,
        ':slug' => $electionSlug,
        ':excerpt' => $electionExcerpt,
        ':content' => $electionContent,
        ':image_url' => '/article_images/curated-202612/ucapan-kbb-karang-taruna-yamin.jpg',
        ':image_caption' => 'Poster ucapan PP KBB Sadunia kepada H. M. Yamin HR.',
        ':image_credit' => 'Dokumentasi PP KBB Sadunia',
        ':video_url' => '',
        ':category_id' => $categoryId,
        ':author_id' => $authorId,
        ':read_time' => '1 menit',
        ':source_name' => 'Poster PP KBB Sadunia / Disbudporapar Kota Banjarmasin',
        ':source_url' => 'https://disbudporapar.banjarmasinkota.go.id/2026/11/selamat-sukses-atas-amanah-barunya.html',
        ':editor_note' => 'Poster organisasi diteruskan pengurus pada 29 November 2026. Fakta terpilihnya Yamin diperiksa pada pengumuman Disbudporapar Kota Banjarmasin dan liputan Informasi Banjarmasin.',
        ':meta_title' => $electionTitle,
        ':meta_description' => $electionExcerpt,
        ':published_at' => '2026-11-29 10:00:00',
        ':check_slug' => $electionSlug,
    ]);
    $articleStmt->execute([':slug' => $electionSlug]);
    $electionArticle = $articleStmt->fetch(PDO::FETCH_ASSOC);
    if (!$electionArticle) {
        throw new RuntimeException('Failed to resolve Sunday poster article: ' . $electionSlug);
    }
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');
    foreach (['KBB Sadunia', 'Karang Taruna', 'Kalimantan Selatan'] as $tagName) {
        $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
        $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
        $tagIdStmt->execute([':slug' => $tagSlug]);
        $tagId = (int)$tagIdStmt->fetchColumn();
        if ($tagId > 0) {
            $attachTag->execute([':article_id' => $electionArticle['id'], ':tag_id' => $tagId]);
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
    runEditorialContentMigration20261217KongresII($db);
}

/** Publish the December congress reports shared by KBB's editorial group. */
function runEditorialContentMigration20261217KongresII(PDO $db): void {
    $migrationKey = 'content_migration_20261217_kongres_ii_reports';
    $statusStmt = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $statusStmt->execute([':key' => $migrationKey]);
    if ($statusStmt->fetchColumn() === 'complete') {
        return;
    }

    $authorId = (int)$db->query(
        "SELECT id FROM users ORDER BY CASE role WHEN 'admin' THEN 0 WHEN 'editor' THEN 1 ELSE 2 END, id LIMIT 1"
    )->fetchColumn();
    if ($authorId < 1) {
        throw new RuntimeException('Congress reports require an editorial author');
    }

    $articles = [
        [
            'title' => 'Bubuhan Banjar dari Malaysia dan Singapura Tiba di Banua untuk Kongres II',
            'slug' => 'bubuhan-banjar-malaysia-singapura-tiba-untuk-kongres-ii',
            'excerpt' => 'Rombongan bubuhan Banjar dari Malaysia dan Singapura disambut keluarga serta panitia di Banjarmasin sebelum mengikuti Kongres II KBB Sadunia di Banjarbaru.',
            'content' => <<<'HTML'
<p>Rombongan bubuhan Banjar dari Malaysia dan Singapura tiba di Banjarmasin pada 8 Desember 2026. Keluarga dan panitia menyambut mereka sebelum peserta melanjutkan perjalanan ke Banjarbaru untuk mengikuti Kongres II Kerukunan Bubuhan Banjar (KBB) Sadunia.</p>
<p>Perjumpaan itu menghubungkan warga Banjar di Banua dengan keluarga besar yang menetap di luar negeri. Rangkaian kongres pada 8–10 Desember memberi ruang untuk mempererat hubungan antarkomunitas, termasuk membicarakan cara generasi muda di perantauan mengenal bahasa dan budaya Banjar.</p>
<p>Kongres Budaya Banjar VII, seminar, dan pameran usaha daerah turut menjadi bagian dari rangkaian pertemuan. Foto di atas memperlihatkan penyambutan rombongan, bukan suasana sidang kongres.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://kbbsadunia.org/post/view/Dari%20Malaysia%20dan%20Singapura,%20Bubuhan%20Banjar%20Disambut%20Keluarga%20di%20Banua/156" target="_blank" rel="noopener noreferrer">laporan Media KBB, 8 Desember 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202612/kongres-ii/kedatangan-bubuhan-malaysia-singapura.jpg',
            'image_caption' => 'Penyambutan bubuhan Banjar dari luar negeri saat tiba di Banjarmasin menjelang Kongres II.',
            'category_slug' => 'kegiatan-sosial',
            'source_url' => 'https://kbbsadunia.org/post/view/Dari%20Malaysia%20dan%20Singapura,%20Bubuhan%20Banjar%20Disambut%20Keluarga%20di%20Banua/156',
            'published_at' => '2026-12-08 10:32:00',
            'tags' => ['KBB Sadunia', 'Kongres II KBB', 'Diaspora Banjar', 'Malaysia', 'Singapura'],
        ],
        [
            'title' => 'Musik Banjar Sambut Peserta Kongres II di Hotel Grand Maya',
            'slug' => 'musik-banjar-sambut-peserta-kongres-ii-grand-maya',
            'excerpt' => 'Peserta dari berbagai wilayah mulai berdatangan ke Hotel Grand Maya, Banjarbaru, pada hari pertama Kongres II KBB Sadunia dan disambut suasana kekeluargaan.',
            'content' => <<<'HTML'
<p>Peserta Kongres II KBB Sadunia mulai berdatangan ke Hotel Grand Maya, Banjarbaru, pada Selasa, 8 Desember 2026. Musik Banjar mengiringi penyambutan, sementara para peserta dari berbagai wilayah kembali bertemu dengan kerabat dan rekan yang lama terpisah jarak.</p>
<p>Di area penerimaan peserta, panitia membantu proses kedatangan dan persiapan agenda. Pertemuan tiga hari ini mempertemukan utusan wilayah untuk mengikuti kongres organisasi, Kongres Budaya Banjar VII, seminar, pameran UMKM, dan promosi potensi Kalimantan Selatan.</p>
<p>Foto di atas adalah dokumentasi penerimaan peserta di lokasi acara. Liputan pembukaan dan hasil sidang tersedia sebagai berita tersendiri di portal ini.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://kbbsadunia.org/post/view/Musik%20Banjar%20Menyambut,%20Canda%20Perantau%20Mengisi%20Grand%20Maya/157" target="_blank" rel="noopener noreferrer">laporan Media KBB, 8 Desember 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202612/kongres-ii/penyambutan-peserta-grand-maya.jpg',
            'image_caption' => 'Panitia menerima peserta Kongres II KBB Sadunia di Hotel Grand Maya, Banjarbaru.',
            'category_slug' => 'kegiatan-sosial',
            'source_url' => 'https://kbbsadunia.org/post/view/Musik%20Banjar%20Menyambut,%20Canda%20Perantau%20Mengisi%20Grand%20Maya/157',
            'published_at' => '2026-12-08 13:35:00',
            'tags' => ['KBB Sadunia', 'Kongres II KBB', 'Banjarbaru', 'Silaturahmi'],
        ],
        [
            'title' => 'Sekitar Seribu Peserta Hadiri Pembukaan Kongres II KBB Sadunia',
            'slug' => 'seribu-peserta-pembukaan-kongres-ii-kbb-sadunia-banjarbaru',
            'excerpt' => 'Pembukaan Kongres II KBB Sadunia di Banjarbaru mempertemukan utusan dalam dan luar negeri, menampilkan budaya Banjar, serta membuka peluang kerja sama UMKM.',
            'content' => <<<'HTML'
<p>Sekitar seribu orang menghadiri pembukaan Kongres II KBB Sadunia di Banjarbaru pada Selasa, 8 Desember 2026, menurut laporan Media KBB. Perwakilan daerah di Indonesia dan utusan luar negeri, termasuk dari Malaysia dan Singapura, berkumpul bersama tokoh masyarakat dan pemerintah daerah.</p>
<p>Tarian adat Banjar mengawali pertemuan. Produk pelaku usaha lokal juga ditampilkan melalui pameran UMKM. Pada kesempatan itu, KBB Pusat dan Pemerintah Kota Banjarbaru menandatangani nota kesepahaman untuk pengembangan UMKM di kota tuan rumah.</p>
<p>Ketua Umum KBB Sadunia H. Sahbirin Noor mengajak peserta menjaga semangat <em>waja sampai kaputing</em> dan menyampaikan harapan agar bubuhan Banjar menanam seribu pohon. Ajakan menanam pohon tersebut adalah harapan yang disampaikan dalam acara, bukan laporan bahwa penanaman sudah terlaksana.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://kbbsadunia.org/post/view/Seribu%20Orang%20Hadiri%20Pembukaan%20Kongres%20KBB%20Sadunia%20II,%20dari%20Kisah%20Perantau%20hingga%20Harapan%20Menanam%20Seribu%20Pohon/158" target="_blank" rel="noopener noreferrer">laporan Media KBB</a> dan <a href="https://suratkabardigital.com/kongres-kerukunan-bubuhan-banjar-sadunia-kkb-ii-dan-budaya-banjar-vii-sukses-digelar-di-banjarbaru/" target="_blank" rel="noopener noreferrer">liputan Surat Kabar Digital</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202612/kongres-ii/pembukaan-kongres-kbb.jpg',
            'image_caption' => 'Peserta menghadiri pembukaan Kongres II KBB Sadunia dan Kongres Budaya Banjar VII di Banjarbaru.',
            'category_slug' => 'budaya-banjar',
            'source_url' => 'https://kbbsadunia.org/post/view/Seribu%20Orang%20Hadiri%20Pembukaan%20Kongres%20KBB%20Sadunia%20II,%20dari%20Kisah%20Perantau%20hingga%20Harapan%20Menanam%20Seribu%20Pohon/158',
            'published_at' => '2026-12-08 21:03:00',
            'tags' => ['KBB Sadunia', 'Kongres II KBB', 'Kongres Budaya Banjar VII', 'UMKM', 'Banjarbaru'],
        ],
        [
            'title' => 'Sidang Pleno Kongres II KBB Dengarkan Pandangan 25 DPW',
            'slug' => 'sidang-pleno-kongres-ii-kbb-pandangan-25-dpw',
            'excerpt' => 'Setelah tata tertib disahkan, 25 dewan pimpinan wilayah menyampaikan pandangan dalam sidang pleno Kongres II KBB Sadunia di Banjarbaru.',
            'content' => <<<'HTML'
<p>Sidang pleno Kongres II KBB Sadunia di Banjarbaru pada Rabu, 9 Desember 2026, memberi giliran kepada 25 Dewan Pimpinan Wilayah (DPW) untuk menyampaikan pandangan. Tahap itu berlangsung sebelum forum memilih ketua umum.</p>
<p>Menurut Media KBB, peserta lebih dulu mengesahkan tata tertib persidangan. Forum kemudian memilih Dr. Ir. H. Irianto Lambrie, M.M. sebagai ketua sidang pleno, didampingi Alamsyah dan H. Apriansyah sebagai anggota pimpinan sidang. Setelah itu, para ketua DPW membawa pandangan wilayah masing-masing ke forum.</p>
<p>Penyampaian pandangan menjadi bagian dari proses musyawarah organisasi. Hasil pemilihan ketua umum dilaporkan terpisah agar urutan pembahasan dan keputusan kongres tetap jelas.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://kbbsadunia.org/post/view/Irianto%20Lambrie%20Pimpin%20Pleno,%2025%20DPW%20Sampaikan%20Pandangan/159" target="_blank" rel="noopener noreferrer">laporan Media KBB, 9 Desember 2026</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202612/kongres-ii/sidang-pleno-25-dpw.jpg',
            'image_caption' => 'Pimpinan sidang dalam rangkaian pleno Kongres II KBB Sadunia di Banjarbaru.',
            'category_slug' => 'kegiatan-sosial',
            'source_url' => 'https://kbbsadunia.org/post/view/Irianto%20Lambrie%20Pimpin%20Pleno,%2025%20DPW%20Sampaikan%20Pandangan/159',
            'published_at' => '2026-12-09 14:36:00',
            'tags' => ['KBB Sadunia', 'Kongres II KBB', 'Sidang Pleno', 'DPW KBB'],
        ],
        [
            'title' => 'Paman Birin Kembali Pimpin KBB Sadunia Periode 2026–2030',
            'slug' => 'paman-birin-kembali-pimpin-kbb-sadunia-2026-2030',
            'excerpt' => 'Sebanyak 25 DPW menyepakati H. Sahbirin Noor atau Paman Birin kembali memimpin KBB Sadunia secara aklamasi dalam Kongres II di Banjarbaru.',
            'content' => <<<'HTML'
<p>H. Sahbirin Noor, yang akrab disapa Paman Birin, kembali dipercaya memimpin Kerukunan Bubuhan Banjar (KBB) Sadunia untuk periode 2026–2030. Sebanyak 25 Dewan Pimpinan Wilayah (DPW) menyepakati pilihan itu secara aklamasi dalam Kongres II di Banjarbaru pada Rabu, 9 Desember 2026.</p>
<p>Pemilihan berlangsung setelah para ketua DPW menyampaikan pandangan dalam sidang pleno yang dipimpin Irianto Lambrie bersama Alamsyah dan Apriansyah. Keputusan tersebut memberi Paman Birin mandat untuk melanjutkan penguatan hubungan warga Banjar di kampung halaman dan perantauan.</p>
<p>Laporan Prokal pada 10 Desember menguatkan hasil aklamasi dan menyebut kongres berlangsung 8–10 Desember. Foto di atas adalah dokumentasi Paman Birin berbicara pada rangkaian kongres, bersumber dari Media KBB.</p>
<p><strong>Sumber:</strong> ringkasan redaksi berdasarkan <a href="https://kbbsadunia.org/post/view/Satu%20Suara%20dari%2025%20DPW,%20Paman%20Birin%20Kembali%20Pimpin%20KBB%20Sa%20Dunia%20Periode%202026-2030/160" target="_blank" rel="noopener noreferrer">laporan Media KBB</a> dan <a href="https://www.prokal.co/nasional/2612100013/aklamasi-paman-birin-kembali-pimpin-kerukunan-bubuhan-banjar-sadunia" target="_blank" rel="noopener noreferrer">laporan Prokal</a>.</p>
HTML,
            'image_url' => '/article_images/curated-202612/kongres-ii/pemilihan-ketua-umum.jpg',
            'image_caption' => 'H. Sahbirin Noor berbicara dalam rangkaian Kongres II KBB Sadunia di Banjarbaru.',
            'category_slug' => 'kegiatan-sosial',
            'source_url' => 'https://kbbsadunia.org/post/view/Satu%20Suara%20dari%2025%20DPW,%20Paman%20Birin%20Kembali%20Pimpin%20KBB%20Sa%20Dunia%20Periode%202026-2030/160',
            'published_at' => '2026-12-09 15:26:00',
            'tags' => ['KBB Sadunia', 'Kongres II KBB', 'Paman Birin', 'DPW KBB'],
        ],
    ];

    $categoryStmt = $db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
    $insertArticle = $db->prepare(
        'INSERT IGNORE INTO articles
            (title, slug, excerpt, content, image_url, image_caption, image_credit, video_url,
             category_id, author_id, status, featured, read_time, source_name, source_url,
             editor_note, meta_title, meta_description, published_at)
         SELECT :title, :slug, :excerpt, :content, :image_url, :image_caption, :image_credit, NULL,
                :category_id, :author_id, \'published\', 0, \'2 menit\', \'Media KBB Sadunia\', :source_url,
                :editor_note, :meta_title, :meta_description, :published_at
         WHERE NOT EXISTS (SELECT 1 FROM articles WHERE slug = :check_slug)'
    );
    $articleIdStmt = $db->prepare('SELECT id FROM articles WHERE slug = :slug LIMIT 1');
    $upsertTag = $db->prepare(
        'INSERT INTO tags (name, slug) VALUES (:name, :slug)
         ON DUPLICATE KEY UPDATE name = VALUES(name)'
    );
    $tagIdStmt = $db->prepare('SELECT id FROM tags WHERE slug = :slug LIMIT 1');
    $attachTag = $db->prepare('INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES (:article_id, :tag_id)');

    foreach ($articles as $article) {
        $categoryStmt->execute([':slug' => $article['category_slug']]);
        $categoryId = (int)$categoryStmt->fetchColumn();
        if ($categoryId < 1) {
            throw new RuntimeException('Congress report missing category: ' . $article['category_slug']);
        }
        $insertArticle->execute([
            ':title' => $article['title'],
            ':slug' => $article['slug'],
            ':excerpt' => $article['excerpt'],
            ':content' => $article['content'],
            ':image_url' => $article['image_url'],
            ':image_caption' => $article['image_caption'],
            ':image_credit' => 'Foto: Media KBB Sadunia',
            ':category_id' => $categoryId,
            ':author_id' => $authorId,
            ':source_url' => $article['source_url'],
            ':editor_note' => 'Ringkasan orisinal dari Media KBB; foto kegiatan diambil dari liputan yang sama.',
            ':meta_title' => $article['title'],
            ':meta_description' => $article['excerpt'],
            ':published_at' => $article['published_at'],
            ':check_slug' => $article['slug'],
        ]);

        $articleIdStmt->execute([':slug' => $article['slug']]);
        $articleId = (int)$articleIdStmt->fetchColumn();
        if ($articleId < 1) {
            throw new RuntimeException('Failed to resolve congress report: ' . $article['slug']);
        }
        foreach ($article['tags'] as $tagName) {
            $tagSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $tagName), '-'));
            $upsertTag->execute([':name' => $tagName, ':slug' => $tagSlug]);
            $tagIdStmt->execute([':slug' => $tagSlug]);
            $tagId = (int)$tagIdStmt->fetchColumn();
            if ($tagId > 0) {
                $attachTag->execute([':article_id' => $articleId, ':tag_id' => $tagId]);
            }
        }
    }

    $completeStmt = $db->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:key, 'complete')
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );
    $completeStmt->execute([':key' => $migrationKey]);
}

