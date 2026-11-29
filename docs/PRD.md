# PRD — Website Profil Madrasah dan SPMB Online

Dokumen ini merujuk ke implementasi [deploy-vercel](https://github.com/GustyanV/WEB_PROFIL_MIRU/tree/4a57127).

## Ringkasan produk dan masalah

**Produk:** Website Profil Madrasah + Sistem SPMB Online untuk MI Raudlatul Ulum Jabung Wetan. Informasi madrasah dan pendaftaran dikelola dalam satu aplikasi agar pengunjung mendapat informasi, pendaftar dapat melengkapi berkas, dan petugas dapat memproses pendaftaran secara terstruktur.

PRD ini mendokumentasikan perilaku existing dan kriteria penerimaannya. Kriteria di bawah merupakan acuan verifikasi, bukan klaim seluruhnya sudah diuji pada deployment production terbaru.

## Sasaran pengguna

| Pengguna | Kebutuhan |
| --- | --- |
| Pengunjung/orang tua | Membaca profil, program, berita, kegiatan, kontak, dan informasi pendaftaran. |
| Pendaftar | Membuat akun, mengisi data, mengunggah dokumen, mengikuti revisi, memantau status, dan mengunduh bukti. |
| Admin | Memperbarui konten, memeriksa dokumen, mencatat keputusan, mengatur periode/gelombang, dan mengekspor laporan. |
| Super admin | Menjalankan seluruh tugas admin serta mengelola akses akun admin. |

## Ruang lingkup dan kriteria penerimaan

| ID | Kebutuhan tersedia | Kriteria penerimaan |
| --- | --- | --- |
| FR-01 | Website profil dan CMS konten | Konten yang disimpan dan memenuhi status publik tampil pada halaman publik terkait; kondisi kosong ditangani. |
| FR-02 | Hero/Banner CMS | Teks, tahun pelajaran, tombol, status aktif, banner desktop dan mobile opsional dapat diubah; homepage membaca database dengan fallback. |
| FR-03 | Identitas, kontak, media sosial | Perubahan CMS ditampilkan pada lokasi yang memakai data tersebut; hanya media sosial aktif yang ditampilkan. |
| FR-04 | Registrasi dan autentikasi | Akun pendaftar dapat login; dashboard mengikuti role; admin nonaktif ditolak; tautan reset memerlukan mailer yang berfungsi. |
| FR-05 | Formulir dan dokumen SPMB | Pendaftar mengelola data miliknya; validasi tipe/ukuran file berlaku; berkas privat tidak dapat dibuka oleh pihak tanpa izin. |
| FR-06 | Submit dan periode/gelombang | Pengiriman memerlukan data wajib serta periode/gelombang aktif sesuai tanggal; pendaftar dapat mengedit ketika draft/revisi. |
| FR-07 | Verifikasi dan hasil | Admin memproses status sesuai transisi existing; catatan revisi/penolakan dan riwayat dapat dilihat sesuai hak akses. |
| FR-08 | Bukti PDF dan QR | PDF pendaftar/admin menampilkan data, logo proporsional, dan QR SVG menuju URL verifikasi existing; tidak membutuhkan GD. |
| FR-09 | Laporan dan export | Admin dapat memfilter laporan dan mengekspor CSV sesuai implementasi; akses dibatasi role. |
| FR-10 | Manajemen admin | Hanya super admin mengakses pembuatan, perubahan, penonaktifan, dan reset password akun admin. |

## Alur utama

Pengunjung membaca informasi -> registrasi/login -> melengkapi biodata dan orang tua -> upload dokumen -> review dan submit -> pemeriksaan admin -> revisi bila diperlukan -> verifikasi/keputusan -> pemantauan status dan unduh bukti. Status teknis mengikuti [siklus status di README](../README.md#siklus-status-pendaftaran); PRD ini tidak menambahkan atau mengubah transisi bisnis.

## Kebutuhan nonfungsional dan batas implementasi

- **Akses dan privasi:** gunakan middleware role, pemeriksaan pemilik dokumen, bucket privat, CSRF, validasi server, dan HTTPS production. Credential tidak dimasukkan ke dokumentasi atau frontend.
- **Kompatibilitas:** Laravel 9, PHP Vercel 8.2.20, PostgreSQL Boolean asli, dan S3; pemeriksaan platform Composer tetap dijalankan tanpa memalsukan extension.
- **Penyimpanan:** media persisten di bucket publik, dokumen di bucket privat; filesystem sementara Vercel bukan penyimpanan permanen.
- **PDF:** logo asli dipertahankan untuk website; pasangan JPEG berlatar putih disetujui melalui preview admin untuk PDF. QR tetap SVG dengan payload existing.
- **Antarmuka:** halaman publik, login, pendaftar, dan admin harus diperiksa pada desktop/mobile. Lihat [audit responsif](https://github.com/GustyanV/WEB_PROFIL_MIRU/blob/4a57127/docs/AUDIT_RESPONSIVE_2026-11-09.md); audit terdahulu tidak menggantikan uji versi terbaru.
- **Observabilitas:** HTTP 500 tetap 500; diagnostik teknis aman tersedia pada Vercel tanpa merekam credential atau data pribadi pengguna.
- **Kapasitas:** upload mengikuti validasi aplikasi dan batas payload runtime; unggah banyak gambar dalam batch kecil. Belum ada klaim SLA, kapasitas pengguna bersamaan, atau benchmark production.

## Di luar fitur yang sudah tersedia

Pembayaran online, notifikasi WhatsApp otomatis, seleksi otomatis, penerimaan otomatis berdasarkan kuota, dan CMS struktur organisasi/kurikulum lengkap tidak dinyatakan sebagai fitur tersedia. Permintaan tersebut memerlukan lingkup dan persetujuan terpisah.

## Verifikasi sebelum penggunaan operasional

1. Pemilik madrasah memvalidasi data resmi dan mengatur periode/gelombang.
2. Uji akses tiap role, isolasi dokumen, dan pembatasan akun nonaktif.
3. Uji CMS, logo, media S3, dan tampilan responsif di production.
4. Uji submit, revisi, verifikasi, keputusan, export, PDF, serta scan QR memakai data uji.
5. Periksa Runtime Logs, kesiapan mailer reset password, backup/pemulihan, dan advisory dependency.

Keberhasilan produk dinilai dari kelengkapan konten resmi, kemampuan pendaftar menyelesaikan alur, ketepatan keputusan/status, dan akses dokumen sesuai izin. Target angka dan evaluasi operasional perlu ditetapkan pemilik madrasah; belum ada metrik terukur yang diklaim di sini.
