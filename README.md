<div align="center">
  <img src="public/images/logo-miru.png" width="96" alt="Logo MI Raudlatul Ulum Jabung Wetan">
</div>

<div align="center">

# WEB PROFIL MADRASAH & SPMB ONLINE

**MI Raudlatul Ulum Jabung Wetan**

Website profil, pengelolaan konten, dan penerimaan murid baru.

![Laravel 9.52.22](https://img.shields.io/badge/Laravel-9.52.22-305B49?logo=laravel&logoColor=white)
![PHP 8.2.20 di Vercel](https://img.shields.io/badge/PHP-8.2.20-305B49?logo=php&logoColor=white)
![MySQL lokal](https://img.shields.io/badge/MySQL-lokal-305B49?logo=mysql&logoColor=white)
![Tailwind CSS 3.4.17](https://img.shields.io/badge/Tailwind_CSS-3.4.17-305B49?logo=tailwindcss&logoColor=white)
![Alpine.js 3.17.4](https://img.shields.io/badge/Alpine.js-3.17.4-305B49?logo=alpinedotjs&logoColor=white)
![Vite 4.5.14](https://img.shields.io/badge/Vite-4.5.14-305B49?logo=vite&logoColor=white)
![Deploy Vercel](https://img.shields.io/badge/Deploy-Vercel-305B49?logo=vercel&logoColor=white)

**[Live Website](https://web-profil-miru.vercel.app/)** · **[Dokumentasi Teknis](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_SUPABASE_DEPLOYMENT.md)**

</div>

> **Cakupan dokumentasi** · Tampilan, fitur, versi dependensi, arsitektur, konfigurasi deployment, dan hasil pengujian di bawah merujuk ke versi [deploy-vercel](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127). Untuk mengikuti panduan instalasi versi tersebut, pilih branch `deploy-vercel`.

## Daftar Isi

- [Ringkasan](#ringkasan-proyek) · [Tampilan aplikasi](#tampilan-aplikasi) · [Fitur](#fitur-aplikasi)
- [Hak akses](#hak-akses-pengguna) · [Alur](#alur-sistem) · [Arsitektur](#arsitektur-sistem)
- [Teknologi](#teknologi) · [Database](#struktur-database) · [Struktur proyek](#struktur-proyek)
- [Instalasi](#instalasi-lokal) · [Keamanan](#keamanan-dan-privasi) · [Pengujian](#pengujian)
- [Deployment](#deployment) · [Status](#status-pengembangan) · [Dokumentasi](#dokumentasi-pendukung) · [Pengembang](#pengembang)

---

## Ringkasan Proyek

Aplikasi ini dikembangkan untuk memusatkan informasi MI Raudlatul Ulum Jabung Wetan dan mendigitalisasi Sistem Penerimaan Murid Baru (SPMB). Madrasah memperbarui profil, publikasi, galeri, dan banner melalui CMS. Orang tua dan calon murid dapat mengenal program pendidikan, membuat akun, melengkapi formulir, dan mengunggah berkas persyaratan.

Petugas memeriksa berkas, meminta perbaikan, menetapkan hasil, dan mengekspor laporan dari dashboard. Pendaftar dapat melihat perkembangan dan catatan petugas serta mengunduh bukti pendaftaran dengan kode QR.

---

## Tampilan Aplikasi

Tangkapan layar halaman publik diambil dari [situs Vercel](https://web-profil-miru.vercel.app/) pada 29 November 2026. Galeri dashboard pendaftar dan administrator menggunakan data demo lokal. Klik gambar untuk melihat ukuran penuh.

### Website Publik

[![Beranda MI Raudlatul Ulum Jabung Wetan](docs/screenshots/live-beranda.jpg)](docs/screenshots/live-beranda.jpg)

**Beranda** · Tampilan situs live dengan banner madrasah, menu utama, dan informasi penerimaan.

<table>
  <tr>
    <td width="50%"><a href="docs/screenshots/live-informasi-spmb.jpg"><img src="docs/screenshots/live-informasi-spmb.jpg" alt="Informasi SPMB" width="100%"></a><br><strong>Informasi SPMB</strong><br><sub>Ringkasan penerimaan pada beranda.</sub></td>
    <td width="50%"><a href="docs/screenshots/live-profil.jpg"><img src="docs/screenshots/live-profil.jpg" alt="Profil" width="100%"></a><br><strong>Profil</strong><br><sub>Identitas dan pengenalan madrasah.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/live-program.jpg"><img src="docs/screenshots/live-program.jpg" alt="Program unggulan" width="100%"></a><br><strong>Program unggulan</strong><br><sub>Program pendidikan yang dipublikasikan.</sub></td>
    <td width="50%"><a href="docs/screenshots/live-berita.jpg"><img src="docs/screenshots/live-berita.jpg" alt="Berita" width="100%"></a><br><strong>Berita</strong><br><sub>Daftar publikasi madrasah.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/live-kegiatan.jpg"><img src="docs/screenshots/live-kegiatan.jpg" alt="Kegiatan siswa" width="100%"></a><br><strong>Kegiatan siswa</strong><br><sub>Kegiatan dan dokumentasi.</sub></td>
    <td width="50%"><a href="docs/screenshots/live-galeri.jpg"><img src="docs/screenshots/live-galeri.jpg" alt="Galeri" width="100%"></a><br><strong>Galeri</strong><br><sub>Daftar album madrasah.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/live-login.jpg"><img src="docs/screenshots/live-login.jpg" alt="Login" width="100%"></a><br><strong>Login</strong><br><sub>Akses akun pendaftar dan admin.</sub></td>
    <td width="50%"><a href="docs/screenshots/live-registrasi.jpg"><img src="docs/screenshots/live-registrasi.jpg" alt="Registrasi" width="100%"></a><br><strong>Registrasi</strong><br><sub>Pembuatan akun pendaftar.</sub></td>
  </tr>
</table>

### Dashboard Pendaftar

<table>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-pendaftar.png"><img src="docs/screenshots/demo-pendaftar.png" alt="Dashboard" width="100%"></a><br><strong>Dashboard</strong><br><sub>Progres dan akses ke tahap pendaftaran.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-biodata.png"><img src="docs/screenshots/demo-biodata.png" alt="Biodata" width="100%"></a><br><strong>Biodata</strong><br><sub>Formulir data calon murid.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-orang-tua.png"><img src="docs/screenshots/demo-orang-tua.png" alt="Data orang tua" width="100%"></a><br><strong>Data orang tua</strong><br><sub>Formulir orang tua dan wali.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-dokumen.png"><img src="docs/screenshots/demo-dokumen.png" alt="Dokumen" width="100%"></a><br><strong>Dokumen</strong><br><sub>Persyaratan dan unggahan.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-review.png"><img src="docs/screenshots/demo-review.png" alt="Review" width="100%"></a><br><strong>Review</strong><br><sub>Ringkasan formulir dan berkas.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-status.png"><img src="docs/screenshots/demo-status.png" alt="Status" width="100%"></a><br><strong>Status</strong><br><sub>Hasil pemeriksaan dan riwayat.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-bukti.png"><img src="docs/screenshots/demo-bukti.png" alt="Pratinjau bukti PDF" width="100%"></a><br><strong>Pratinjau bukti PDF</strong><br><sub>Tombol unduh bukti. Kode QR disamarkan.</sub></td>
    <td width="50%"></td>
  </tr>
</table>

### Dashboard Administrator

<table>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-admin.png"><img src="docs/screenshots/demo-admin.png" alt="Dashboard admin" width="100%"></a><br><strong>Dashboard admin</strong><br><sub>Statistik SPMB dan konten.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-admin-pendaftar.png"><img src="docs/screenshots/demo-admin-pendaftar.png" alt="Daftar pendaftar" width="100%"></a><br><strong>Daftar pendaftar</strong><br><sub>Pencarian dan filter pendaftaran.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-admin-verifikasi.png"><img src="docs/screenshots/demo-admin-verifikasi.png" alt="Detail pendaftaran" width="100%"></a><br><strong>Detail pendaftaran</strong><br><sub>Antarmuka pemeriksaan dan tindakan verifikasi.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-admin-periode.png"><img src="docs/screenshots/demo-admin-periode.png" alt="Periode" width="100%"></a><br><strong>Periode</strong><br><sub>Pengelolaan tahun ajaran dan periode.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-admin-gelombang.png"><img src="docs/screenshots/demo-admin-gelombang.png" alt="Gelombang" width="100%"></a><br><strong>Gelombang</strong><br><sub>Jadwal gelombang dalam periode.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-admin-laporan.png"><img src="docs/screenshots/demo-admin-laporan.png" alt="Laporan" width="100%"></a><br><strong>Laporan</strong><br><sub>Filter hasil dan ekspor CSV.</sub></td>
  </tr>
  <tr>
    <td width="50%"><a href="docs/screenshots/demo-admin-pengguna.png"><img src="docs/screenshots/demo-admin-pengguna.png" alt="Akun admin" width="100%"></a><br><strong>Akun admin</strong><br><sub>Pengelolaan akun oleh super admin.</sub></td>
    <td width="50%"><a href="docs/screenshots/demo-admin-konten.png"><img src="docs/screenshots/demo-admin-konten.png" alt="CMS banner" width="100%"></a><br><strong>CMS banner</strong><br><sub>Pengaturan teks, tombol, dan gambar hero.</sub></td>
  </tr>
</table>

---

## Fitur Aplikasi

✅ **Implemented** berarti fungsi tersedia pada kode. 🟡 **Partial** berarti fungsi tersedia sebagian.

### Website Publik dan Verifikasi

| Fitur | Endpoint | Deskripsi | Status |
| --- | --- | --- | --- |
| Beranda | `/` | Identitas, banner, dan informasi SPMB. | ✅ Implemented |
| Profil dan sambutan | `/profil`, `/profil/sambutan` | Profil madrasah dan sambutan kepala madrasah. | ✅ Implemented |
| Sejarah dan visi misi | `/profil/sejarah`, `/profil/visi-misi` | Sejarah dan arah pendidikan. | ✅ Implemented |
| Guru | `/guru` | Daftar guru aktif. | ✅ Implemented |
| Program unggulan | `/program-unggulan` | Program pendidikan yang dipublikasikan. | ✅ Implemented |
| Prestasi | `/prestasi` | Capaian siswa. | ✅ Implemented |
| Ekstrakurikuler | `/ekstrakurikuler` | Pilihan kegiatan ekstrakurikuler. | ✅ Implemented |
| Berita | `/berita`, `/berita/{slug}` | Daftar dan detail berita terbit. | ✅ Implemented |
| Kegiatan siswa | `/kegiatan`, `/kegiatan/{slug}` | Publikasi kegiatan dan foto. | ✅ Implemented |
| Pengumuman | `/pengumuman` | Informasi yang telah dipublikasikan. | ✅ Implemented |
| Galeri | `/galeri`, `/galeri/{slug}` | Album, gambar, dan keterangan. | ✅ Implemented |
| Kontak dan media sosial | `/kontak` | Kontak dan tautan media sosial aktif. | ✅ Implemented |
| Verifikasi QR | `/verifikasi-spmb/{token}` | Verifikasi bukti melalui UUID publik. | ✅ Implemented |
| Struktur organisasi | `/profil/struktur-organisasi` | Halaman dengan tampilan kondisi kosong. | 🟡 Partial |
| Kurikulum | `/akademik/kurikulum` | Informasi statis yang perlu diverifikasi madrasah. | 🟡 Partial |

### Sistem SPMB Online

| Fitur | Endpoint | Deskripsi | Status |
| --- | --- | --- | --- |
| Registrasi | `GET/POST /register` | Membuat akun dan masuk ke area pendaftar. | ✅ Implemented |
| Login | `GET/POST /login` | Membuka sesi dan mengarahkan pengguna sesuai peran. | ✅ Implemented |
| Dashboard | `GET /dashboard` | Menampilkan progres pendaftaran sendiri. | ✅ Implemented |
| Biodata | `GET/POST /dashboard/biodata` | Mengisi identitas calon murid. | ✅ Implemented |
| Data orang tua | `GET/POST /dashboard/orang-tua` | Mengisi data orang tua dan wali. | ✅ Implemented |
| Dokumen | `GET /dashboard/dokumen`, `POST /dashboard/dokumen/{type}` | Melihat dan mengunggah berkas persyaratan. | ✅ Implemented |
| Review | `GET /dashboard/review` | Memeriksa kelengkapan formulir. | ✅ Implemented |
| Pengiriman | `POST /dashboard/submit` | Memvalidasi persyaratan, memeriksa jadwal pada pengiriman awal, dan menerbitkan nomor pendaftaran. | ✅ Implemented |
| Pemantauan | `GET /dashboard/status` | Melihat perkembangan, riwayat, serta catatan petugas. | ✅ Implemented |
| Revisi | `POST /dashboard/biodata`, `POST /dashboard/orang-tua`, `POST /dashboard/dokumen/{type}`, `POST /dashboard/submit` | Memperbaiki data saat revisi dan mengirim ulang dengan nomor semula. | ✅ Implemented |
| Bukti PDF | `GET /dashboard/cetak-bukti/{application}`, `GET /dashboard/cetak-bukti/{application}/pdf` | Pratinjau dan unduhan setelah memperoleh nomor registrasi. | ✅ Implemented |
| QR pada bukti | `GET /verifikasi-spmb/{token}` | QR pada PDF mengarah ke halaman verifikasi publik. | ✅ Implemented |

### Pengelolaan Administrator

| Fitur | Endpoint | Deskripsi | Status |
| --- | --- | --- | --- |
| Dashboard statistik | `GET /admin` | Ringkasan pendaftaran dan konten. | ✅ Implemented |
| Pengelolaan pendaftar | `GET /admin/pendaftar`, `GET /admin/pendaftar/{application}` | Daftar, pencarian, filter, dan detail pendaftaran. | ✅ Implemented |
| Pemeriksaan dokumen | `GET /admin/berkas/{document}`, `POST /admin/pendaftar/{application}/status` | Membuka berkas privat dan menandai pendaftaran terverifikasi. | ✅ Implemented |
| Permintaan revisi | `POST /admin/pendaftar/{application}/status` | Meminta perbaikan dengan catatan wajib. | ✅ Implemented |
| Hasil penerimaan | `POST /admin/pendaftar/{application}/status` | Menetapkan diterima atau ditolak setelah verifikasi. Penolakan memerlukan catatan. | ✅ Implemented |
| Periode SPMB | `/admin/spmb/periode` | Mengelola tahun ajaran, tanggal, status aktif, dan kuota tercatat. | ✅ Implemented |
| Gelombang SPMB | `/admin/spmb/gelombang` | Mengelola jadwal gelombang pada periode. | ✅ Implemented |
| CMS | `/admin/profil`, `/admin/{type}`, `/admin/kegiatan`, `/admin/kontak`, `/admin/media-sosial`, `/admin/pengaturan-website` | Mengelola profil, publikasi, galeri, kontak, serta identitas website. | ✅ Implemented |
| Hero banner | `/admin/hero` | Mengelola teks, tombol, banner desktop, dan banner seluler opsional. | ✅ Implemented |
| Akun admin | `/admin/pengguna` | Super admin mengelola akun dan mereset kata sandi admin. | ✅ Implemented |
| Laporan | `GET /admin/spmb/laporan`, `GET /admin/spmb/laporan/export` | Menyaring data dan mengunduh CSV. | ✅ Implemented |

Kuota dicatat pada periode dan gelombang. Petugas menetapkan keputusan penerimaan. [Route aplikasi](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/routes/web.php) · [Aturan transisi status](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/app/Services/ApplicationStatusService.php)

## Hak Akses Pengguna

| Akses | Pengunjung | Pendaftar | Admin | Super admin |
| --- | :---: | :---: | :---: | :---: |
| Website publik dan verifikasi QR | ✓ | ✓ | ✓ | ✓ |
| Registrasi melalui route tamu | ✓ | ✗ | ✗ | ✗ |
| Formulir, berkas, status, dan bukti sendiri | ✗ | ✓ | ✗ | ✗ |
| Pemeriksaan berkas dan keputusan SPMB | ✗ | ✗ | ✓ | ✓ |
| CMS, periode, gelombang, dan laporan | ✗ | ✗ | ✓ | ✓ |
| Pengelolaan akun admin | ✗ | ✗ | ✗ | ✓ |

Akses administrator memerlukan akun aktif. [Middleware role](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/app/Http/Middleware/RoleMiddleware.php)

---

## Alur Sistem

### Pendaftaran Murid Baru

```mermaid
flowchart TD
    Web["Buka website dan informasi SPMB"] --> Login["Daftar akun atau masuk"]
    Login --> Bio["Isi biodata calon murid"]
    Bio --> Parents["Isi data orang tua atau wali"]
    Parents --> Files["Unggah dokumen persyaratan"]
    Files --> Review["Review dan kirim pendaftaran"]
    Review --> Gate{"Pengiriman awal?"}
    Gate -->|Ya| Schedule{"Periode dan gelombang aktif?"}
    Schedule -->|Tidak| Wait["Tunggu jadwal pendaftaran"]
    Schedule -->|Ya| Number["Nomor pendaftaran diterbitkan"]
    Number --> Proof["Pratinjau atau unduh bukti PDF"]
    Number --> Check["Pemeriksaan admin"]
    Gate -->|Kirim ulang revisi| Check
    Check -->|Perlu perbaikan| Bio
    Check -->|Terverifikasi| Result["Pantau hasil penerimaan"]
```

### Alur Administrator

```mermaid
flowchart TD
    Login["Masuk dengan akun admin aktif"] --> Dash["Dashboard admin"]
    Dash --> CMS["Kelola konten dan identitas website"]
    Dash --> Schedule["Kelola periode dan gelombang"]
    Dash --> Report["Saring laporan dan ekspor CSV"]
    Dash --> List["Buka daftar pendaftar"]
    List --> Check["Mulai pemeriksaan dan tinjau berkas"]
    Check -->|Perlu perbaikan| Revise["Minta revisi dengan catatan"]
    Revise -->|Pendaftar mengirim ulang| List
    Check -->|Sesuai| Verified["Verifikasi pendaftaran"]
    Verified --> Result["Tetapkan diterima atau ditolak"]
```

### Siklus Status Pendaftaran

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> submitted: Kirim pendaftaran awal
    submitted --> under_review: Mulai pemeriksaan
    under_review --> revision: Minta revisi dengan catatan
    under_review --> verified: Verifikasi
    revision --> submitted: Kirim ulang
    verified --> accepted: Terima
    verified --> rejected: Tolak dengan catatan
```

### Verifikasi Kode QR

```mermaid
flowchart TD
    Number["Pendaftaran memiliki nomor registrasi"] --> Token["Gunakan atau buat UUID publik"]
    Token --> PDF["Bukti PDF memuat QR dari URL verifikasi"]
    PDF --> Scan["Pindai kode QR"]
    Scan --> Route["GET /verifikasi-spmb/{token}"]
    Route --> Match{"Format UUID valid dan token ditemukan?"}
    Match -->|Ya| Valid["Tampilkan ringkasan bukti"]
    Match -->|Tidak| Invalid["Tampilkan bukti tidak ditemukan, HTTP 404"]
```

Pengiriman awal memerlukan periode dan gelombang aktif sesuai tanggal. Pengiriman ulang saat revisi mempertahankan nomor pendaftaran. Bukti dapat diunduh setelah nomor pendaftaran diterbitkan.

## Arsitektur Sistem

```mermaid
flowchart LR
    Guest["Browser pengunjung"] --> Entry
    Applicant["Browser pendaftar"] --> Entry
    Admin["Browser administrator"] --> Entry
    Entry["Lokal: public/index.php<br/>Vercel: api/index.php"] --> Router["Laravel routing"]
    Router --> Auth["Sesi, autentikasi, CSRF, dan middleware role"]
    Auth --> Controllers["Controller publik, pendaftar, dan admin"]
    Controllers --> Models["Model Eloquent"]
    Models --> DB[("MySQL lokal atau PostgreSQL Supabase")]
    Controllers --> Views["Blade"]
    Assets["Vite: Tailwind CSS dan Alpine.js"] --> Views
    Controllers --> Media[("Disk public: lokal atau bucket media")]
    Controllers --> Files[("Disk spmb: lokal atau bucket privat")]
    Controllers --> QR["BaconQrCode SVG"]
    QR --> PDF["Dompdf dan template bukti"]
    Controllers --> PDF
```

Lokal memakai document root `public/`, MySQL dan disk lokal. Konfigurasi Vercel memakai entrypoint `api/index.php`, Supabase PostgreSQL, media S3 publik, dan dokumen S3 privat. Production menyimpan sesi dan cache di database.

---

## Teknologi

| Kategori | Teknologi | Versi | Fungsi |
| --- | --- | --- | --- |
| Runtime | PHP | `^8.0.2` pada manifest, target Vercel 8.2.20 | Menjalankan aplikasi. Versi efektif mengikuti persyaratan lockfile. |
| Backend | Laravel dan Blade | 9.52.22 | Routing, autentikasi, ORM, dan template server. |
| Database | MySQL lokal, PostgreSQL Supabase production | Mengikuti server | Menyimpan data CMS, pendaftaran, dan sesi production. |
| Frontend | Tailwind CSS dan Alpine.js | 3.4.17 dan 3.17.4 | Styling dan interaksi antarmuka. |
| Build | Vite dan Laravel Vite Plugin | 4.5.14 dan 0.7.8 | Kompilasi CSS, JavaScript, dan manifest. |
| Dependensi | Composer, npm, Node.js | Node.js 22.x. Composer dan npm mengikuti lingkungan. | Instalasi berdasarkan lockfile. |
| PDF | Laravel Dompdf dan Dompdf | 2.2.0 dan 2.0.8 | Render bukti pendaftaran. |
| QR | BaconQrCode | 2.0.8 | Render SVG. Menggantikan Simple QRCode. |
| Storage | Flysystem AWS S3 | 3.32.0 | Akses media dan dokumen di Supabase Storage. |
| Testing | PHPUnit | 9.6.37 | Suite Unit dan Feature. |
| Kontrol versi | Git dan GitHub | Mengikuti lingkungan | Riwayat kode dan hosting repositori. |
| Hosting | Vercel dan Supabase | `vercel-php@0.6.2` | Runtime PHP, basis data, dan penyimpanan objek. |

[composer.json](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/composer.json) · [composer.lock](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/composer.lock) · [package.json](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/package.json) · [package-lock.json](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/package-lock.json) · [vercel.json](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/vercel.json)

## Struktur Database

| Kelompok | Tabel | Fungsi |
| --- | --- | --- |
| Pengguna dan autentikasi | `users`, `password_resets`, `sessions`, `personal_access_tokens` | Akun, role, status aktif, reset kata sandi, sesi, dan tabel token bawaan Sanctum. |
| Profil madrasah | `school_profiles`, `hero_banners`, `social_media` | Identitas, pengaturan website, kontak, banner, dan tautan sosial. |
| Manajemen konten | `teachers`, `programs`, `achievements`, `extracurriculars`, `news`, `announcements` | Konten pendidikan dan publikasi. |
| Foto dan kegiatan | `gallery_albums`, `gallery_images`, `activities`, `activity_images` | Album, kegiatan, dan foto terkait. |
| Pendaftaran SPMB | `student_applications`, `student_profiles`, `parent_profiles` | Nomor registrasi, UUID publik, biodata calon murid dan orang tua. |
| Dokumen | `application_documents` | Metadata dan kunci penyimpanan berkas privat. |
| Periode dan gelombang | `admission_periods`, `admission_waves` | Tahun ajaran, jadwal, dan kuota tercatat. |
| Riwayat status | `application_status_histories` | Status, catatan, dan akun pengubah jika tersedia. |
| Pendukung | `cache`, `cache_locks`, `failed_jobs`, `migrations` | Cache, lock, job gagal, dan histori migrasi Laravel. |

### ERD Entitas Utama

```mermaid
erDiagram
    users ||--o| student_applications : owns
    users o|--o{ application_status_histories : changes
    admission_periods ||--o{ admission_waves : contains
    admission_periods o|--o{ student_applications : schedules
    admission_waves o|--o{ student_applications : groups
    student_applications ||--o| student_profiles : records
    student_applications ||--o| parent_profiles : records
    student_applications ||--o{ application_documents : contains
    student_applications ||--o{ application_status_histories : tracks
    gallery_albums ||--o{ gallery_images : contains
    activities ||--o{ activity_images : contains

    users {
        bigint id PK
    }
    admission_periods {
        bigint id PK
    }
    admission_waves {
        bigint id PK
        bigint admission_period_id FK
    }
    student_applications {
        bigint id PK
        bigint user_id FK, UK
        bigint admission_period_id FK
        bigint admission_wave_id FK
        string registration_number UK
        uuid public_token UK
    }
    student_profiles {
        bigint id PK
        bigint student_application_id FK, UK
    }
    parent_profiles {
        bigint id PK
        bigint student_application_id FK, UK
    }
    application_documents {
        bigint id PK
        bigint student_application_id FK
    }
    application_status_histories {
        bigint id PK
        bigint student_application_id FK
        bigint changed_by FK
    }
    gallery_albums {
        bigint id PK
    }
    gallery_images {
        bigint id PK
        bigint gallery_album_id FK
    }
    activities {
        bigint id PK
    }
    activity_images {
        bigint id PK
        bigint activity_id FK
    }
```

Foreign key periode dan gelombang pada pendaftaran serta akun pengubah status dapat kosong. [Migrasi database](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127/database/migrations)

## Struktur Proyek

```text
WEB_PROFIL_MIRU/
├── api/index.php             # Entrypoint Laravel di Vercel
├── app/
│   ├── Http/                 # Controller, validasi request, dan middleware
│   ├── Models/               # Model Eloquent CMS dan SPMB
│   ├── Services/             # Status pendaftaran serta berkas
│   └── Support/              # QR, logo PDF, dan kompatibilitas platform
├── config/                   # Konfigurasi database, filesystem, dan sesi
├── database/
│   ├── migrations/          # Definisi dan perubahan skema
│   └── seeders/              # Bootstrap produksi dan data demo
├── docs/                     # PRD, panduan, audit, dan screenshot
├── public/                   # Document root lokal dan aset
├── resources/
│   ├── css/                  # Stylesheet
│   ├── js/                   # JavaScript dan Alpine.js
│   └── views/                # Blade publik, pendaftar, admin, dan PDF
├── routes/web.php            # Route dan pembatasan akses
├── scripts/vercel-check.php  # Pemeriksaan platform Vercel
├── tests/                    # Unit, Feature, Integration, dan Browser
├── .env.example              # Template environment lokal
└── vercel.json               # Build, routing, dan runtime Vercel
```

---

## Instalasi Lokal

### Persyaratan Sistem

- Composer dan PHP yang memenuhi seluruh dependency dalam `composer.lock`; deklarasi aplikasi adalah `^8.0.2`, bukan jaminan semua versi PHP terbaru kompatibel.
- Production Vercel ditargetkan pada PHP 8.2.20; guard project menerima PHP 8.2.x.
- Extension yang diperiksa guard Vercel: `pdo_pgsql`, `xmlwriter`, `mbstring`, `fileinfo`, `dom`, dan `openssl`. Kebutuhan platform dependency lainnya tetap diperiksa Composer.
- PDO MySQL bila memakai MySQL lokal; PDO SQLite untuk suite pengujian lokal.
- GD tidak diwajibkan oleh jalur PDF/QR production. PNG/WebP asli untuk website tetap disimpan; PDF memakai JPEG yang disiapkan melalui CMS.
- Node.js 22.x dan npm; akses database serta bucket Storage yang sesuai lingkungan.
- Lokal: `storage/` dan `bootstrap/cache/` dapat ditulis; document root mengarah ke `public/`.
- Vercel: entrypoint `api/index.php`, direktori sementara untuk cache/view/font; media dan dokumen persisten berada di Supabase, sesi dan cache memakai database.

Periksa platform pada mesin yang benar-benar menjalankan aplikasi:

```powershell
php -v
composer check-platform-reqs --no-dev
```

PHP lokal yang tercatat pada audit sebelumnya adalah 8.0.30. Hasil tes lokal tidak otomatis membuktikan kompatibilitas runtime Vercel.

### Instalasi Dependensi

Jika belum memiliki salinan proyek, clone repositori terlebih dahulu. Jika sudah, jalankan langsung dari folder yang berisi file `artisan`.

```powershell
git clone --branch deploy-vercel https://github.com/GustyanV/WEB_PROFIL_MIRU.git
cd WEB_PROFIL_MIRU
```

```powershell
composer install
npm ci
```

Jika .env belum ada, salin contoh konfigurasi. Jangan menimpa .env instalasi yang sudah berjalan.

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

Pada Linux dan macOS, gunakan perintah berikut.

```sh
test -f .env || cp .env.example .env
```

Setelah mengisi .env, buat application key untuk instalasi baru.

```powershell
php artisan key:generate
```

Jangan mengganti APP_KEY pada instalasi existing karena dapat memengaruhi data terenkripsi dan sesi. Lanjutkan dengan konfigurasi database, migration, seeder yang sesuai, serta storage link di bawah.

### Konfigurasi .env

Contoh untuk pengembangan lokal; sesuaikan kredensial database dengan lingkungan masing-masing:

```dotenv
APP_NAME="Website Profil Madrasah + Sistem SPMB Online"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_profil_miru
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
CACHE_DRIVER=file
MAIL_MAILER=log
```

APP_KEY diisi oleh perintah key:generate. Unggahan modul menggunakan disk public secara eksplisit meskipun default FILESYSTEM_DISK adalah local. MAIL_MAILER=log cocok untuk pemeriksaan email lokal.

Untuk bootstrap super admin tanpa data demo, ProductionSeeder membaca variabel berikut. Isi sendiri melalui .env lokal server; password sengaja tidak dicantumkan.

```dotenv
SCHOOL_NAME="Nama Madrasah"
INITIAL_SUPER_ADMIN_NAME=
INITIAL_SUPER_ADMIN_EMAIL=
INITIAL_SUPER_ADMIN_PASSWORD=
```

Nama wajib diisi, email harus valid dan unik, serta password minimal 12 karakter. Variabel akun hanya dibutuhkan jika belum ada super admin. Hapus rahasia bootstrap dari konfigurasi setelah akun berhasil dibuat.

Untuk production, gunakan APP_ENV=production, APP_DEBUG=false, APP_URL domain HTTPS sebenarnya, dan kredensial server yang sesuai. Jangan commit .env atau rahasia ke repository.

### Setup Database

Production menggunakan Supabase PostgreSQL. Pertahankan database dan data yang sudah ada. Konfigurasi MySQL berikut hanya pilihan untuk instalasi lokal baru:

```sql
CREATE DATABASE web_profil_miru
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD pada .env. Untuk database existing, gunakan database tersebut dan lakukan backup sebelum perubahan skema.

### Migration

Jalankan migration tambahan tanpa menghapus data:

```powershell
php artisan migrate
php artisan migrate:status
```

Migration mencakup tabel konten CMS, hero/banner, pengguna, pendaftaran, dokumen, periode, dan gelombang. Jangan menggunakan migrate:fresh, db:wipe, atau reset database pada instalasi existing.

### Seeding

Seeder default memanggil ProductionSeeder, yang membuat profil minimal dan super admin awal tanpa memasukkan konten demo:

```powershell
php artisan db:seed
```

Jalankan setelah migration. Alternatif eksplisit yang setara:

```powershell
php artisan db:seed --class=ProductionSeeder
```

Seeder tidak mengganti kredensial super admin yang sudah ada.

Untuk development lokal yang membutuhkan contoh konten dan akun, gunakan pilihan berikut setelah migration:

```powershell
php artisan db:seed --class=DevelopmentSeeder
```

Akun demo tersedia di [DevelopmentSeeder](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/database/seeders/DevelopmentSeeder.php) untuk lingkungan local/testing. Periode dan gelombang demo dibuat tidak aktif. Atur tanggal dan aktifkan melalui admin sebelum mencoba pengiriman pendaftaran.

### Storage Link

Untuk disk lokal saja, hubungkan media publik:

```powershell
php artisan storage:link
```

Disk `public` lokal memakai `storage/app/public`; disk privat `spmb` memakai `storage/app/private` dengan prefix dokumen `spmb/`. Dokumen hanya dilayani melalui route yang memeriksa login, role, dan kepemilikan.

Pada Vercel, gunakan driver S3 untuk kedua disk. Konfigurasi production memakai bucket `media` yang public dan `documents` yang private, melalui `AWS_BUCKET` dan `AWS_PRIVATE_BUCKET`. Object key di database tetap relatif. URL media menggunakan disk `public`; dokumen privat di-stream melalui aplikasi, bukan URL publik. `/storage/*` diblokir pada routing Vercel; `storage:link` bukan mekanisme penyimpanan cloud.

Untuk endpoint, URL publik, dan pemindahan file lama, lihat [setup Storage](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/SUPABASE_STORAGE_SETUP.md) dan [hasil finalisasi Supabase](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/FINALISASI_SUPABASE_2026-11-14.md). Dokumen setup lama memuat contoh nama bucket; gunakan nama bucket aktual, serta penjelasan JPEG PDF terbaru di bawah.

`spmb:privatize-documents` hanya untuk migrasi dokumen lokal lama setelah backup dan peninjauan. Perintah ini dapat menghapus salinan publik setelah verifikasi; jangan digunakan sebagai alat transfer cloud.

#### Logo website dan logo PDF tanpa GD

Website mempertahankan logo PNG/JPEG/WebP asli. CMS Profil Madrasah dan Pengaturan Website menyiapkan JPEG khusus PDF melalui Canvas browser, dengan latar putih dan proporsi asli. Admin wajib memeriksa preview sebelum menyetujui. JPEG input dipakai langsung; PNG/WebP memerlukan pasangan JPEG. JPEG bersifat lossy dan tidak menyimpan transparansi; file asli website tetap dipertahankan.

Untuk logo lama, buka CMS dan gunakan tombol persiapan JPEG logo saat ini. Jangan menghapus sumber lama. Periksa kesiapan logo aktif secara read-only:

```powershell
php artisan spmb:check-pdf-logo
```

Bukti pendaftar dan PDF admin memakai template yang sama serta QR SVG. Lihat [implementasi dan pengujian logo tanpa GD](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_GDLESS_LOGO_2026-11-15.md).

### Menjalankan Vite

Jalankan pada terminal terpisah selama pengembangan:

```powershell
npm run dev
```

Untuk menghasilkan aset build:

```powershell
npm run build
```

Akses website melalui alamat Laravel. Server Vite menyediakan aset saat pengembangan; hasil build tersimpan di public/build/.

### Menjalankan Laravel

```powershell
php artisan serve
```

Alamat default:

- Website publik: http://127.0.0.1:8000
- Login: http://127.0.0.1:8000/login
- Dashboard admin: http://127.0.0.1:8000/admin
- Dashboard pendaftar: http://127.0.0.1:8000/dashboard

Gunakan dua terminal untuk Laravel dan Vite. Jika menggunakan port berbeda, sesuaikan APP_URL.

## Keamanan dan Privasi

| Mekanisme | Implementasi |
| --- | --- |
| Autentikasi sesi | Laravel menyimpan hash kata sandi, memperbarui sesi saat login, dan membatasi percobaan login serta reset kata sandi. |
| Otorisasi | Middleware `auth` dan `role` membatasi fungsi berdasarkan peran. Akun admin nonaktif ditolak saat login dan saat mengakses area admin. |
| Validasi | Middleware web melindungi operasi perubahan data melalui CSRF. Controller dan Form Request memvalidasi input di server. Foto menerima JPG/JPEG/PNG, dokumen lain juga menerima PDF, maksimal 2 MB per berkas. |
| Berkas privat | Dokumen di disk `spmb` dibaca melalui route aplikasi. Pendaftar hanya dapat membuka dokumen sendiri. Admin aktif memiliki route pemeriksaan. |
| Verifikasi QR | Token UUID yang gagal divalidasi atau tidak ditemukan menghasilkan HTTP 404. Halaman publik memuat nama, nomor pendaftaran, periode, gelombang, status, dan tanggal sesuai template. Bagikan bukti serta URL verifikasi secara terbatas. |

Audit tersimpan mencatat 24 entri advisory pada 8 paket, termasuk Laravel dan Dompdf. Pengujian fungsional tidak menutup advisory tersebut. [Laporan keamanan](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/SECURITY_DEPENDENCY_UPGRADE_2026-10-19.md) · [Snapshot audit](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/security-audit/after.json)

---

## Pengujian

| Suite | Cakupan |
| --- | --- |
| [Unit](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127/tests/Unit) | Routing dan runtime Vercel, binding boolean PostgreSQL, dan bukti PDF tanpa GD. |
| [Feature](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127/tests/Feature) | CMS, banner, kegiatan, akses dokumen, alur SPMB, PDF, dan regresi deployment. |
| [Integration](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127/tests/Integration) | Integrasi Supabase dengan opt-in. Berada di luar suite standar. |
| [Browser](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127/tests/Browser) | Harness Canvas untuk persiapan logo dan bukti PDF. |

Pada shell pengujian, atur `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE` ke path absolut file SQLite sementara yang baru, dan `DATABASE_URL=null`. Pastikan stack memakai konfigurasi pengujian, cache konfigurasi terisolasi, sesi dan mailer lokal, serta tanpa koneksi ke database production. Migrasikan file uji karena tes beranda bawaan tidak menyiapkan tabelnya sendiri. Untuk `S3EndpointTest`, pilih driver S3 pada kedua disk dengan kredensial dummy dan endpoint loopback. Tes menyuntikkan handler AWS tiruan. [Konfigurasi PHPUnit](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/phpunit.xml) · [Tes endpoint S3](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/tests/Feature/S3EndpointTest.php)

```sh
php artisan migrate
php artisan test
php artisan route:list --json
npm run build
```

| Pemeriksaan lokal | Hasil |
| --- | --- |
| Suite Unit dan Feature | **135 lulus, 0 gagal** dengan PHP 8.0.30, SQLite sementara yang sudah dimigrasi, dan konfigurasi S3 tiruan. Percobaan awal dengan SQLite in-memory kosong dan disk lokal menghasilkan 133 lulus dan dua gagal pada tes beranda dan endpoint S3. |
| Route | **109 route** terdaftar. |
| Aset | Build Vite 4.5.14 berhasil pada Node.js 22.16.0. Output diarahkan ke direktori sementara. |
| Bukti SPMB | Unduhan untuk pendaftaran demo menghasilkan respons dengan berkas PDF. |

Pengujian integrasi langsung Supabase dan alur akun production masih perlu verifikasi terpisah.

## Deployment

Website publik merespons HTTP 200 saat diperiksa. Vercel menjalankan `npm ci` dan `npm run build`, melayani aset dari `public/`, serta meneruskan route aplikasi ke `api/index.php` dengan runtime komunitas `vercel-php@0.6.2`. Guard memeriksa seri PHP 8.2 dan extension sesuai konfigurasi. [Live website](https://web-profil-miru.vercel.app/) · [Konfigurasi Vercel](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/vercel.json) · [Panduan deployment](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_SUPABASE_DEPLOYMENT.md)

### Konfigurasi production Vercel dan Supabase

Simpan nilai asli melalui Environment Variables Vercel, bukan README, JavaScript, atau Git. Jangan mengganti `APP_KEY` existing. `.env` dan `.env.supabase` harus tetap privat.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi.example
DB_CONNECTION=pgsql
DB_PORT=6543
DB_SSLMODE=require
DB_EMULATE_PREPARES=true
SESSION_DRIVER=database
CACHE_DRIVER=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=s3
PUBLIC_FILESYSTEM_DRIVER=s3
SPMB_FILESYSTEM_DRIVER=s3
AWS_USE_PATH_STYLE_ENDPOINT=true
AWS_BUCKET=media
AWS_PRIVATE_BUCKET=documents
```

Contoh port `6543` berlaku untuk transaction pooler; gunakan host, port, username, dan region yang benar dari dashboard Supabase. Isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_ENDPOINT`, serta `AWS_URL` secara privat. Guard juga mewajibkan `APP_KEY` dan URL HTTPS. Jangan menyalin nilai contoh sebagai credential.

`AWS_ENDPOINT` adalah endpoint S3; `AWS_URL` adalah base URL REST publik bucket media, bukan endpoint S3 atau URL bucket dokumen. Project memiliki compatibility layer endpoint; jangan menambahkan path S3 dua kali. Akun database dan credential S3 berbeda.

`api/index.php` menyiapkan direktori sementara dan marker Vercel. `config/app.php` membaca `env('VERCEL', false)`; Handler mengaktifkan diagnostik aman pada Vercel, sementara perilaku Laravel biasa dipertahankan di luar Vercel. Jangan menyalakan debug publik untuk investigasi.

Reset password memerlukan pengiriman email yang dikonfigurasi; `MAIL_MAILER=log` hanya untuk lokal dan tidak mengirim email ke pengguna.

## Status Pengembangan

| Area | Kondisi dan tindak lanjut |
| --- | --- |
| Implemented | Website publik, CMS, alur SPMB, dokumen privat, keputusan, bukti PDF dan QR, serta laporan CSV. |
| Partial | Struktur organisasi masih berupa tampilan kondisi kosong. Kurikulum masih berisi informasi statis. |
| Finalisasi data | Pemilik madrasah perlu memeriksa profil, kontak, daftar guru, prestasi, jadwal, dan data lainnya berdasarkan sumber resmi. Data demo untuk pengembangan. |
| Verifikasi production | Uji akses per role, unggah media, revisi dan keputusan, PDF dan QR, CSV, reset kata sandi, dan tampilan seluler dengan data uji. |
| Audit dependensi | Temuan tersimpan masih memerlukan tindak lanjut. Batas kompatibilitas dan hasil audit tercatat di laporan keamanan. |

Agenda mengikuti [checklist sekolah](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/DATA_SEKOLAH_CHECKLIST.md), [checklist deployment](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/DEPLOYMENT_CHECKLIST.md), dan [laporan keamanan](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/SECURITY_DEPENDENCY_UPGRADE_2026-10-19.md).

---

## Dokumentasi Pendukung

| Dokumen | Deskripsi | File |
| --- | --- | --- |
| PRD | Kebutuhan produk dan kriteria penerimaan. | [Buka](docs/PRD.md) |
| Deployment | Runtime, environment, dan build. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_SUPABASE_DEPLOYMENT.md) |
| Checklist deployment | Langkah verifikasi operasional. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/DEPLOYMENT_CHECKLIST.md) |
| Setup Supabase | Database dan pooler. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/SUPABASE_SETUP.md) |
| Supabase Storage | Penyimpanan media dan dokumen. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/SUPABASE_STORAGE_SETUP.md) |
| Finalisasi Supabase | Riwayat validasi database dan storage. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/FINALISASI_SUPABASE_2026-11-14.md) |
| Routing Vercel | Route Laravel dan aset statis. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_ROUTING_FIX_2026-11-15.md) |
| Diagnostik Vercel | Penyaringan data pada log kesalahan. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_EXCEPTION_DIAGNOSTICS_2026-11-15.md) |
| Platform Vercel | Investigasi persyaratan runtime. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_PLATFORM_INVESTIGATION_2026-11-14.md) |
| Boolean PostgreSQL | Kompatibilitas binding parameter. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/POSTGRES_BOOLEAN_COMPATIBILITY_2026-11-15.md) |
| Logo PDF tanpa GD | Persiapan logo JPEG dan hasil pengujian. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/VERCEL_GDLESS_LOGO_2026-11-15.md) |
| Audit responsif | Pemeriksaan tampilan desktop dan seluler. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/AUDIT_RESPONSIVE_2026-11-09.md) |
| Audit keamanan | Temuan dependensi dan batas kompatibilitas. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/SECURITY_DEPENDENCY_UPGRADE_2026-10-19.md) |
| Snapshot audit | Hasil audit dependensi tersimpan. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/security-audit/after.json) |
| Audit data madrasah | Inventaris data dan status validasi. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/AUDIT_DATA_SEKOLAH.md) |
| Checklist data madrasah | Langkah verifikasi konten resmi. | [Buka](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/DATA_SEKOLAH_CHECKLIST.md) |

## Pengembang

**Tri Agus Salim** · 2321400036 · Teknik Informatika

[Profil GitHub](https://github.com/GustyanV)
