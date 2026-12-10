# Tema WordPress FRESH Consultant

Tema WordPress custom **“Fresh Consultant”** yang dibangun untuk tes tahap pertama
**Fullstack Website Developer — PT Arena Wisata Mandiri**.

Tema ini mereplikasi desain 3 halaman acuan (listing pelatihan, detail pelatihan,
dan pendaftaran multi-step) menjadi tema WordPress yang berfungsi penuh dan
responsif, tanpa page builder dan tanpa plugin wajib. Selain itu, halaman
**Aktivitas** dikembangkan menjadi halaman dokumentasi kegiatan (CPT) dan
halaman **Artikel** dikembangkan menjadi portal artikel corporate berbasis
postingan WordPress native.

---

## Ringkasan Fitur

### 1. Listing Pelatihan (`/`, `/pelatihan/`)
- Hero dengan judul program + overlay navy dan foto pekerja.
- Pencarian yang berfungsi (`?s=`) dan dropdown filter tampilan
  (Kategori, Metode, Sertifikasi, Lokasi, Urutkan).
- Grid kartu **Sertifikasi** dan **Non Sertifikasi** dari custom post type
  `pelatihan`, lengkap dengan badge, kategori, kota, tanggal, dan pagination.

### 2. Detail Pelatihan (`/pelatihan-detail/...`)
- Judul, pill sertifikat, CTA pendaftaran (prefill form pendaftaran).
- Strip tanggal, metode, dan kota.
- Tab navigasi: Overview, Kurikulum, Persyaratan, Fasilitas, Training Method,
  Jadwal — dengan accordion modul dan tabel jadwal.
- Form sidebar “lead” yang tersimpan sebagai entri custom post type
  `pendaftaran` di dashboard admin.
- Bagian “Pelatihan yang Mungkin Anda Butuhkan”.

### 3. Pendaftaran Pelatihan (`/pendaftaran/`)
- Panel visual navy di kiri dan form multi-step 3 tahap:
  Kebutuhan Pelatihan → Data Peserta → Konfirmasi.
- Progress bar, tombol Kembali/Selanjutnya, validasi per tahap, dan
  halaman ringkasan konfirmasi sebelum kirim.
- Submit terproteksi nonce; sukses diarahkan ke `?status=sukses` dengan
  halaman notifikasi sukses, gagal diarahkan ke `?status=error`.
- Judul pelatihan dapat terisi otomatis dari halaman detail
  (`/pendaftaran/?pelatihan=<slug>`).

### 4. Aktivitas (`/aktivitas/`, `/aktivitas-detail/...`)
- Custom post type `aktivitas` dengan kartu kegiatan (foto, label kategori,
  tanggal, lokasi, ringkasan penjelasan) dan filter kategori via JavaScript.
- Halaman detail per kegiatan dengan foto utama, strip meta, isi penjelasan,
  dan kegiatan terkait.

### 5. Artikel (`/artikel/`, halaman single post)
- Berbasis postingan WordPress native (`post`) agar dapat dikelola penuh
  dari dashboard admin: kategori, tag, excerpt, gambar unggulan.
- Hero editorial + pencarian (`?q=`), artikel unggulan, filter kategori,
  grid kartu responsif, sidebar (artikel terbaru, kategori, CTA konsultasi),
  dan pagination.
- Halaman detail: breadcrumb, meta penulis/tanggal/waktu baca, tombol
  bagikan (WhatsApp, Facebook, email, salin tautan), tipografi konten
  H2–H3/list/blockquote/tabel, tag, CTA konsultasi, navigasi
  artikel sebelumnya/berikutnya, dan artikel terkait sekategori.
- SEO dasar: meta description dan Open Graph dari excerpt/judul/foto utama.

### Global
- Header sama di semua halaman: logo, menu (dengan dropdown Pelatihan),
  pencarian (drawer), tombol “Hubungi Kami”, dan menu hamburger di mobile.
- Footer navy yang sama: profil perusahaan, alamat, badge ALPK3/ISO,
  navigasi, kontak, dan media sosial.
- Aset logo, badge, dan sebagian foto diambil/di-crop dari file desain
  (`Design1.1/1.2/1.3.png`) yang diberikan; foto stok dari Unsplash/Openverse
  (lisensi komersial) diproses lokal menjadi aset tema.

---

## Struktur Folder Tema

```
wp-content/themes/fresh-consultant/
├── style.css                 # header tema
├── functions.php             # setup tema, CPT, meta box, helper, handler form
├── header.php / footer.php
├── front-page.php            # beranda = listing pelatihan
├── page-pelatihan.php        # halaman /pelatihan/
├── page-pendaftaran.php      # form multi-step
├── page-aktivitas.php        # daftar aktivitas
├── page-artikel.php          # portal artikel
├── single-pelatihan.php      # detail pelatihan
├── single-aktivitas.php      # detail aktivitas
├── single.php                # detail artikel (post)
├── index.php                 # fallback pencarian/arsip
├── page.php                  # halaman generik
├── inc/
│   ├── icons.php             # set ikon SVG inline
│   ├── seed.php              # seed halaman + 120 pelatihan dummy
│   ├── seed-aktivitas.php    # seed 6 aktivitas
│   └── seed-artikel.php      # seed 9 artikel + kategori + gambar unggulan
├── template-parts/
│   ├── listing.php           # blok listing (dipakai beranda & /pelatihan/)
│   └── article-card.php      # kartu artikel (dipakai listing & terkait)
└── assets/
    ├── css/main.css          # seluruh styling + media query responsif
    ├── js/main.js            # nav, drawer, tab, accordion, multi-step, filter, copy-link
    └── img/                  # logo, badge, foto hero/kartu/artikel/aktivitas
```

Breakpoint responsif: **≤1120px** (2 kolom), **≤960px** (hamburger, 1 kolom
untuk detail & pendaftaran), **≤720px** (1 kolom, filter geser horizontal,
form bertumpuk), **≤420px** (penyesuaian kecil).

---

## Persyaratan

| Komponen | Versi yang dipakai saat pengerjaan |
|---|---|
| WordPress | 7.0.4 |
| PHP | 8.2.29 (bundel LocalWP) |
| MySQL | 8.4 (bundel LocalWP) |
| Web server | nginx (bundel LocalWP) |
| Font | Poppins via Google Fonts (butuh internet saat online) |

Tidak ada plugin wajib. Semua kebutuhan (CPT, meta box, form handler,
pagination) ditangani langsung oleh tema agar ringan dan mudah diaudit.

---

## Cara Install

### A. LocalWP (cara yang dipakai saat pengerjaan)

1. Install [LocalWP](https://localwp.com/), lalu buat site baru
   (PHP 8.2 disarankan).
2. Salin folder tema ke:

   ```
   <folder-site>/app/public/wp-content/themes/fresh-consultant
   ```

3. Aktifkan tema dan isi konten awal melalui WP-CLI
   (sesuaikan path dengan instalasi Anda):

   ```bash
   wp theme activate fresh-consultant
   wp eval-file wp-content/themes/fresh-consultant/inc/seed.php
   wp eval-file wp-content/themes/fresh-consultant/inc/seed-aktivitas.php
   wp eval-file wp-content/themes/fresh-consultant/inc/seed-artikel.php
   wp rewrite flush --hard
   ```

   Script seed bersifat idempotent terhadap slug yang sama (tidak menggandakan
   halaman/artikel bila dijalankan ulang) dan akan:
   - membuat halaman Beranda (ditetapkan sebagai halaman depan), Pelatihan,
     Pendaftaran, Tentang Kami, Artikel, Aktivitas, Kontak — lengkap dengan
     template masing-masing;
   - membuat 120 pelatihan dummy (60 Sertifikasi + 60 Non Sertifikasi);
   - membuat 6 aktivitas dan 9 artikel lengkap dengan kategori, tag, dan
     gambar unggulan.

4. Atur permalink ke `/%postname%/` (Settings → Permalinks), bahasa
   `id_ID` dan zona waktu `Asia/Jakarta` (Settings → General)
   bila diinginkan.
5. Buka situs dan login ke `/wp-admin` dengan akun yang dibuat saat
   instalasi LocalWP.

### B. Instalasi manual di WordPress yang sudah ada

1. Salin folder `fresh-consultant` ke `wp-content/themes/`.
2. Aktifkan tema di Dashboard → Appearance → Themes.
3. Jalankan tiga perintah seed pada langkah A.3 di atas (butuh WP-CLI),
   atau buat halaman secara manual dengan template yang sesuai
   (`page-pelatihan.php`, `page-pendaftaran.php`, `page-aktivitas.php`,
   `page-artikel.php`).
4. Aktifkan permalink `/%postname%/` lalu flush rewrite
   (Settings → Permalinks → Save, atau `wp rewrite flush --hard`).

---

## Mengelola Konten dari Dashboard

- **Pelatihan**: menu *Pelatihan* → judul, konten (= “Tentang Pelatihan”),
  gambar unggulan (= thumbnail kartu). Kotak meta **Detail Pelatihan**:
  grup tampilan (Sertifikasi/Non Sertifikasi), badge, kategori, kota, tanggal.
- **Aktivitas**: menu *Aktivitas* → judul, konten (= penjelasan kegiatan),
  gambar unggulan. Kotak meta **Detail Aktivitas**: tanggal, lokasi,
  kategori, dan foto tema bawaan (6 foto tersedia).
- **Artikel**: menu *Posts* bawaan WordPress → judul, konten, excerpt
  (= ringkasan kartu & meta description), kategori, tag, gambar unggulan.
- **Pendaftaran masuk**: menu *Pendaftaran* — setiap submit form (halaman
  pendaftaran maupun form sidebar detail) tersimpan sebagai satu entri
  berisi data peserta beserta meta per field.

---

## Penjelasan Penggunaan AI

Sesuai ketentuan tes, berikut penjelasan transparan mengenai bagian mana
yang dibantu AI dan apa yang diperiksa/diperbaiki sendiri oleh kandidat.

### Dibantu AI

Pengerjaan dibantu coding agent **OpenCode (model Muse)** dengan prompt
berupa desain acuan (`Design1.1/1.2/1.3.png`) dan arahan perbaikan bertahap.
AI membantu menghasilkan:

- Rancangan arsitektur tema: pemetaan 3 desain menjadi struktur tema
  (template per halaman, custom post type, meta box) tanpa page builder.
- Draf kode template PHP: `header.php`, `footer.php`, listing, detail
  pelatihan, pendaftaran multi-step, aktivitas, artikel, dan `single.php`.
- `assets/css/main.css`: sistem desain (variabel warna navy/biru, tipografi
  Poppins, spacing) dan media query responsif 1120/960/720/420px.
- `assets/js/main.js`: navigasi mobile, search drawer, tab detail,
  accordion modul, validasi & navigasi form multi-step 3 tahap, filter
  kategori aktivitas, dan tombol salin tautan artikel.
- Set ikon SVG inline (`inc/icons.php`), handler pendaftaran
  (`admin_post_` + nonce + redirect status sukses/gagal).
- Script seed konten dan draf isi artikel/aktivitas dummy seputar K3, SMK3,
  APD, sertifikasi kompetensi, dan pengembangan SDM.
- Pemrosesan aset: crop logo/badge/foto dari file desain, foto hero dengan
  overlay navy, dan penyesuaian ukuran foto artikel/aktivitas.

Nilai tambah yang diminta brief dan dikerjakan: animasi/transisi kartu dan
panel form, validasi form per tahap, halaman notifikasi sukses pendaftaran,
filter kategori aktivitas, dan meta description/Open Graph artikel.

### Diperiksa dan diperbaiki sendiri oleh kandidat

AI tidak langsung dipercaya hasilnya; setiap halaman diuji langsung di
LocalWP melalui screenshot browser (desktop 1440px, tablet 768px, mobile
500px) dan diperbaiki secara iteratif. Perbaikan nyata yang ditemukan dan
dituntaskan selama proses antara lain:

1. **Tombol “Kembali” selalu muncul pada step 1 pendaftaran.**
   Penyebab: CSS `.btn { display:inline-flex }` menimpa atribut `hidden`.
   Perbaikan: aturan global `[hidden] { display:none !important }`,
   diverifikasi lewat screenshot ulang.
2. **Kategori artikel tampil “Tak Berkategori” untuk semua artikel.**
   Penyebab: `wp_insert_term()` mengembalikan array, sehingga ID kategori
   terbaca sebagai `1`. Perbaikan: penanganan return value array pada seed,
   lalu seed dijalankan ulang hingga hitungan kategori benar
   (SMK3: 2, K3 & Safety: 2, Sertifikasi: 2, lainnya: 1).
3. **Pencarian artikel mengembalikan 404.**
   Penyebab: parameter `?s=` bertabrakan dengan variabel pencarian bawaan
   WordPress. Perbaikan: parameter pencarian halaman artikel diganti `?q=`
   (form, pagination, dan tautan tag disesuaikan).
4. **Artikel unggulan muncul dobel di grid.**
   Perbaikan: ID artikel unggulan dikecualikan dari query grid halaman 1
   (`post__not_in`).
5. **Foto hero detail aktivitas terlalu zoom/blur.**
   Penyebab: foto sumber resolusi kecil untuk crop lebar. Perbaikan:
   menukar ke foto sumber beresolusi besar dan mengatur
   `object-position` pada figure.
6. **Strip putih di sisi foto pendaftaran pada tablet/mobile.**
   Perbaikan: foto dibuat full-bleed terhadap padding panel
   (`width: calc(100% + …)` dengan margin negatif).
7. **Typo dan detail kecil konten** (mis. spasi pada artikel SMK3)
   diperbaiki langsung pada konten postingan di database.
8. **Setup awal**: instalasi WordPress manual pada site LocalWP bertipe
   Custom yang foldernya kosong (unduh core, buat `wp-config.php`,
   install via WP-CLI, atur charset, permalink, bahasa, dan timezone).

### Verifikasi akhir

- Seluruh URL utama terverifikasi HTTP 200 tanpa fatal error PHP:
  `/`, `/pelatihan/`, `/pendaftaran/`, `/aktivitas/`, `/artikel/`,
  halaman detail pelatihan/aktivitas, dan 9 halaman artikel.
- Alur pendaftaran diuji end-to-end: ambil nonce dari form → submit →
  redirect `?status=sukses` → data tersimpan sebagai entri Pendaftaran
  (data uji kemudian dihapus).
- Fitur yang diuji manual: pencarian & pagination listing, filter kategori
  aktivitas, pencarian/filter/pagination artikel, tab & accordion detail,
  validasi form multi-step, dan tampilan mobile (menu hamburger).

Keputusan teknis yang diambil kandidat: memakai custom post type dan meta
box bawaan WordPress (tanpa plugin) agar tema ringan, mudah dipelihara
klien, dan seluruh konten tetap dapat dikelola dari dashboard admin.

---

## Catatan dan Keterbatasan

- Dropdown filter pada listing pelatihan (Kategori, Metode, Sertifikasi,
  Lokasi, Urutkan) saat ini berfungsi sebagai tampilan; pencarian teks dan
  pagination sudah berfungsi penuh.
- Isi modul/persyaratan/fasilitas pada detail pelatihan masih berasal dari
  template. Bila diperlukan, dapat dikembangkan menjadi field terpisah
  pada meta box agar berbeda per pelatihan.
- 120 pelatihan serta artikel/aktivitas awal adalah konten dummy/seed
  untuk keperluan tes dan dapat langsung diganti dari dashboard.

Selamat mengerjakan — terima kasih atas kesempatannya.
