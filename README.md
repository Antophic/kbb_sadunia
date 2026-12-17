# Portal KBB Sadunia

Source code Portal Kerukunan Bubuhan Banjar (KBB) Sadunia. Aplikasi terdiri dari frontend React/Vite dan API PHP dengan database MySQL/MariaDB.

## Struktur

- `frontend/` — antarmuka publik dan dashboard pengelola.
- `backend/api/` — endpoint API PHP.
- `backend/config/` — koneksi database dan logger.
- `backend/database/` — schema dan migration database.
- `docs/FLOWCHART.md` — flowchart arsitektur, alur pengunjung, RBAC, artikel, upload, reset password, dan CI/CD.
- `SECURITY.md` — model keamanan, kontrol yang diterapkan, prosedur pelaporan, dan checklist operasional.
- `.github/workflows/ci.yml` — pemeriksaan lint, build, dan sintaks PHP.
- `.github/workflows/deploy-hostinger.yml` — deployment otomatis dari branch `main` ke Hostinger melalui FTPS, dengan opsi jalankan ulang secara manual.

## Menjalankan frontend

```bash
cd frontend
npm ci
npm run dev
```

Salin `frontend/.env.example` menjadi `frontend/.env` untuk konfigurasi lokal. File `.env` tidak boleh di-commit.

## Pemeriksaan sebelum push

```bash
cd frontend
npm ci
npm run security:audit
npm run lint
npm run build

cd ../backend
composer validate --strict
composer install --no-dev --prefer-dist --optimize-autoloader
composer audit --locked
```

Untuk memeriksa sintaks backend:

```bash
find backend -name "*.php" -print0 | xargs -0 -n1 php -l
```

## Deployment Hostinger

Deployment kode berjalan otomatis setiap ada push ke branch `main` setelah GitHub Actions Secrets berikut ditambahkan ke repository. Workflow tetap dapat dijalankan ulang secara manual dari tab **Actions**:

- `HOSTINGER_FTP_SERVER`
- `HOSTINGER_FTP_USERNAME`
- `HOSTINGER_FTP_PASSWORD`
- `HOSTINGER_FTP_PATH`

Nilai `HOSTINGER_FTP_PATH` biasanya `/public_html/` atau path domain yang ditampilkan hPanel. Jangan simpan kredensial langsung di source code.

Migrasi database awal dan pembuatan file `.env` server tetap dilakukan satu kali melalui hPanel. Lihat `HOSTINGER_READY_CHECKLIST.md`.

## Identitas portal dan pencarian

Berita yang diterbitkan melalui CMS langsung tersedia di domain utama. Sorotan Utama dimulai dari berita dengan waktu terbit terbaru, diikuti tiga judul berikutnya di Fokus Hari Ini. Penanda pilihan redaksi mengisi rubrik Pilihan Redaksi. Daftar berita diperbarui ketika dibuka, setiap satu menit selama tab terlihat, dan ketika pengunjung kembali atau tersambung lagi. Jika koneksi terputus, daftar terakhir tetap terlihat sampai permintaan berikutnya berhasil.

Empat ringkasan liputan KBB Riau, Langkat, Inhil, dan Banjarbaru (November 2026) dikelola oleh migrasi editorial `content_migration_20261127_kbb_regional_news` di `backend/api/content_migrations.php`. Tiap berita memakai foto dari acara yang sama, kredit foto, dan tautan sumber. Migrasi berdasarkan slug hanya menambah artikel yang belum ada, sehingga permintaan berulang tidak menduplikasi berita.

Liputan Festival Pumpung tentang rencana Pemko Banjarbaru memanfaatkan Kongres KBB untuk promosi budaya Cempaka dikelola oleh migrasi `content_migration_20261128_pumpung_kongres_kbb`. Berita bertanggal 21 November 2026 sesuai sumber resmi [Media Center Banjarbaru](https://mediacenter.banjarbarukota.go.id/2026/11/21/wali-kota-lisa-buka-festival-pumpung-2026-dorong-potensi-kreatif-cempaka-tembus-pasar-internasional/), memakai foto dokumentasi acara dengan kredit sumber. Kongres disebut sebagai agenda mendatang, bukan kegiatan yang telah berlangsung.

Sepuluh liputan KBB lain dari Maret–Oktober 2026 dikelola oleh migrasi `content_migration_20261128_kbb_2026_archive`: aksi sosial Inhu, halal bihalal dan pelantikan Jatim, haul Kapuas, halal bihalal Sumut, seni Banjar Pulang Pisau, Sasirangan Bogor, doa KBB Jatim bagi keluarga korban KMP Virgo, Maulid KBB Sulteng, konsolidasi Balikpapan, dan Aruh Ganal Bulungan. Rujukannya masing-masing adalah [BeritaOne](https://beritaone.id/news/detail/14636/pemuda-inhil-dan-kbb-banjar-inhu-berbagi-400-takjil-bibit-pohon-hingga-cek-kesehatan-gratis-di-rengat), [RRI](https://rri.co.id/banjarmasin/regional/2312435/halal-bihalal-kbb-jatim-pererat-silaturahmi-bubuhan-banjar), [EnterKal](https://www.enterkal.com/2026/04/11/haul-ke-220-syekh-muhammad-arsyad-al-banjari-digelar-khidmat-di-kapuas/), [Suara Akademis](https://suaraakademis.com/halal-bihalal-kbb-sumut-bubuhan-banjar-sumut-rakat-mufakat-babarkat/), [NusaKalimantan](https://nusakalimantan.com/2026/07/08/kbb-tampilkan-kesenian-budaya-banjar-di-hari-jadi-ke-24-kabupaten-pulang-pisau/), [Mediaprofesi](https://mediaprofesi.id/blog/2026/09/01/sasirangan-menyala-di-bogor-warisan-banjar-tampil-modern-dan-makin-memikat/), [Indonesiakini](https://indonesiakini.id/2026/09/19/keluarga-korban-kmp-virgo-transport-8-dikuatkan-lewat-tausiyah-dan-doa-bersama/), [Pemkot Palu](https://palukota.go.id/maulid-nabi-ketua-tp-pkk-palu-ajak-warga-teladani-akhlak-rasulullah-dan-perkuat-silaturahim/), [Gerbang Kaltim](https://www.gerbangkaltim.com/kbkkt-balikpapan-fokus-konsolidasi-enam-dpc-dan-paguyuban-banjar/), dan [ANTARA Kaltara](https://kaltara.antaranews.com/berita/524309/aruh-ganal-bubuhan-banjar-perkuat-persaudaraan-masyarakat-bulungan). Setiap ringkasan ditulis ulang, memakai satu foto acara yang sesuai dan berbeda dari berita lain, mencantumkan kredit serta tautan sumber, dan menggunakan tanggal liputan sumber. Migrasi hanya menambah slug yang belum ada; artikel arsip tidak mengambil posisi berita November terbaru di beranda.

Puisi **Dari Banua untuk Dunia** karya Dr. Drs. H. Yusdi Anra, M.Pd. ditempatkan di rubrik Artikel dan Opini melalui migrasi `content_migration_20261201_puisi_kongres_yusdi_anra`. Dua halaman gambar yang dikirim pengelola disimpan di `frontend/public/article_images/puisi-kongres-2026-yusdi-anra-halaman-{1,2}.jpeg`: halaman pertama menjadi gambar utama, halaman kedua tampil dalam artikel. Teks ditranskripsikan supaya dapat dibaca, dicari, dan diakses tanpa membaca gambar. Byline memakai akun arsip tanpa akses login; migrasi berdasarkan slug mencegah duplikasi pada deployment ulang.

Liputan rapat persiapan Kongres II KBB Sadunia dan Kongres Budaya Banjar VII di Banjarbaru dikelola oleh migrasi `content_migration_20261201_banjarbaru_kongres_kbb`. [Laporan Rilis Kalimantan](https://www.riliskalimantan.com/2026/11/pemko-banjarbaru-dukung-penuh.html) tanggal 29 November 2026 menjadi sumber fakta dan foto rapat. Artikel menggunakan tanggal sumber, menandai pelaksanaan kongres sebagai rencana, serta mencantumkan kredit fotografer dan tautan laporan asli.

Kiriman pengurus pada Minggu, 29 November 2026, ditangani oleh migrasi `content_migration_20261201_sunday_kbb_media` dan susulan `content_migration_20261201_sunday_kbb_media_followup`. Artikel **Serba Serbi Kegiatan Pra Kongres II KBB Sadunia di Bogor** masuk rubrik Kegiatan Sosial dengan sepuluh foto asli kegiatan 26–28 Oktober 2026 dan satu poster informasi yang diberi label terpisah. Artikel **Ucapan dari Daerah Menyambut Kongres II KBB Sadunia 2026** masuk rubrik Budaya Banjar dengan sebelas poster daerah yang berbeda, satu video ucapan pendek, dan tautan Instagram. Poster PP KBB untuk terpilihnya H. M. Yamin HR sebagai Ketua Karang Taruna Kalsel ditempatkan sebagai artikel tersendiri karena bukan ucapan Kongres; fakta pemilihannya diperiksa pada [Disbudporapar Kota Banjarmasin](https://disbudporapar.banjarmasinkota.go.id/2026/11/selamat-sukses-atas-amanah-barunya.html) dan [Informasi Banjarmasin](https://www.informasibanjarmasin.com/temu-karya-karang-taruna-kalsel-tetapkan-hm-yamin-sebagai-ketua-periode-2026-2031/). Semua poster disebut sebagai materi ucapan atau informasi, bukan foto pelaksanaan acara. Aset disimpan di `frontend/public/article_images/curated-202612/` dengan nama unik agar cache perangkat menerima berkas baru. Galeri mempertahankan gambar utuh dan dapat dibuka dengan keyboard pada ukuran penuh. Tanggal tercetak di poster merupakan isi materi kiriman; pastikan jadwal final pada pengumuman panitia sebelum mengubah informasi agenda.

Lima laporan Kongres II KBB Sadunia pada 8–9 Desember 2026 dikelola oleh migrasi `content_migration_20261217_kongres_ii_reports`: kedatangan bubuhan Banjar dari Malaysia dan Singapura, penerimaan peserta di Hotel Grand Maya, pembukaan kongres, sidang pleno 25 DPW, dan terpilihnya kembali H. Sahbirin Noor. Fakta dan foto setiap laporan merujuk pada [Media KBB Sadunia, berita 156–160](https://kbbsadunia.org/post/list); hasil pemilihan juga dicocokkan dengan [Prokal](https://www.prokal.co/nasional/2612100013/aklamasi-paman-birin-kembali-pimpin-kerukunan-bubuhan-banjar-sadunia), sedangkan liputan pembukaan dengan [Surat Kabar Digital](https://suratkabardigital.com/kongres-kerukunan-bubuhan-banjar-sadunia-kkb-ii-dan-budaya-banjar-vii-sukses-digelar-di-banjarbaru/). Teks portal berupa ringkasan baru dengan tautan sumber, dan setiap berita memakai foto dokumentasi yang berbeda dari laporan resminya. Pengumuman pra-acara pada 6 Desember (berita 155) dipakai sebagai konteks, bukan diterbitkan ulang sebagai kabar terbaru setelah acara berakhir. Agenda statis di halaman kalender diperbarui menjadi arsip kegiatan dengan tanggal dan lokasi pelaksanaan yang sudah terkonfirmasi. Migrasi hanya menambah slug yang belum ada sehingga deployment berulang tidak menggandakan berita atau menimpa penyuntingan CMS berikutnya.

Alamat utama portal adalah [kbbsadunia.com](https://kbbsadunia.com/). Alamat `www` dialihkan ke domain tersebut. Beranda mengirimkan nama **KBB Sadunia** (nama alternatif **KBBSadunia**), identitas organisasi, dan tautan berita terbit dalam HTML sebelum JavaScript dimuat. Ikon tab dan ikon ponsel memakai perisai dari logo resmi; untuk membuat ulang berkasnya, jalankan `php scripts/build_favicons.php` dari akar repositori dengan ekstensi GD.

Ikon utama untuk pencarian adalah `/favicon-kbb-96.png`. Pertahankan juga `/favicon.svg` dan `/favicon.ico`: peramban dan mesin pencari yang mengenal alamat lama tetap harus mendapat perisai KBB. Setelah mengganti gambar, cek ketiga alamat di domain publik dan bersihkan cache CDN untuk ikon tersebut jika salinan lama masih muncul. Google memperbarui ikonnya sendiri setelah membaca kembali beranda dan berkas ikon.

[Sitemap XML](https://kbbsadunia.com/sitemap.xml) diperbarui dari basis data dan tercantum dalam [robots.txt](https://kbbsadunia.com/robots.txt). Setelah memverifikasi properti domain di [Google Search Console](https://search.google.com/search-console/), kirim `sitemap.xml`, lalu gunakan **Inspeksi URL → Minta pengindeksan** untuk beranda. Pantau kueri `kbbsadunia` pada laporan Performa. Perayapan dan posisi pencarian ditentukan mesin pencari.

Untuk Bing dan mesin lain yang mendukung [IndexNow](https://www.indexnow.org/documentation), kirim hanya URL publik yang berubah ke endpoint IndexNow setelah deployment. Berkas bukti host di `frontend/public/22e386036b794aa29c82a6ec75e9e292.txt` memang harus tersedia untuk umum; ini bukan kredensial pengelola.

## Keamanan

Portal menggunakan pertahanan berlapis dan tidak hanya bergantung pada frontend:

- autentikasi memakai cookie `Secure`, `HttpOnly`, `SameSite=Strict` dan token bertanda tangan dengan masa berlaku 8 jam;
- role dan versi akun diverifikasi kembali ke database pada setiap penggunaan token, sehingga penghapusan akun, perubahan role, dan perubahan password membatalkan sesi lama;
- seluruh request perubahan dilindungi CSRF bertanda tangan dan pemeriksaan origin;
- password baru minimal 12 karakter serta harus memakai sedikitnya tiga jenis karakter;
- token reset password disimpan sebagai hash SHA-256, bukan token mentah;
- artikel disanitasi di server dengan HTMLPurifier dan kembali disanitasi di browser dengan DOMPurify;
- query dinamis memakai prepared statements, endpoint sensitif memakai RBAC dan rate limiting;
- menu dashboard dipisahkan berdasarkan role dan data pengguna hanya dapat dibaca admin;
- pengaturan situs dibatasi dengan allowlist field, sanitasi, batas panjang, dan validasi URL;
- upload gambar/PDF dibatasi ukuran, MIME, magic bytes, dimensi, ekstensi, dan nama file acak;
- `.env`, log, database, vendor, dotfile, dan skrip internal diblokir dari web;
- CSP, HSTS, anti-framing, MIME sniffing protection, referrer policy, dan permissions policy dikirim oleh server;
- CI memeriksa audit npm/Composer, lint, build, sintaks PHP, dan keberadaan header keamanan;
- CodeQL menjalankan analisis statis JavaScript pada push, pull request, dan jadwal mingguan;
- Dependabot memantau npm, Composer, dan GitHub Actions setiap minggu;
- GitHub Actions pihak ketiga dikunci ke commit SHA untuk mengurangi risiko supply-chain.

Detail lengkap, asumsi, risiko tersisa, dan prosedur insiden tersedia di [SECURITY.md](SECURITY.md).

## Flowchart sistem

Alur website disusun berdasarkan route dan kontrol yang benar-benar digunakan aplikasi, bukan diagram konseptual terpisah. Diagram arsitektur, perjalanan pengunjung, login dan otorisasi, hak akses dashboard, siklus artikel, upload, reset password, serta deployment tersedia di [docs/FLOWCHART.md](docs/FLOWCHART.md).

Jika route, endpoint, role, aturan upload, atau workflow deployment berubah, implementasi dan flowchart wajib diperbarui dalam commit yang sama agar dokumentasi tetap menjadi acuan yang akurat.

## Alur update

1. Ubah source code.
2. Jalankan lint dan build.
3. Commit lalu push ke `main`.
4. Pantau workflow **CI** di tab **Actions** GitHub.
5. Merge atau push perubahan ke branch `main`. Workflow **Deploy to Hostinger** akan membangun frontend, memasang dependency backend dari `composer.lock`, menjalankan audit keamanan, lalu mengunggah aplikasi secara otomatis tanpa menyentuh `.env` atau isi folder `uploads`. Jika diperlukan, workflow yang sama bisa dijalankan ulang secara manual dari tab **Actions**.

