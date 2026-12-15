# E-Learning & CBT Sekolah

Aplikasi web terpadu untuk **E-Learning**, **Computer Based Test (CBT)**, dan **Pengolahan Rapor** sekolah berbasis **CodeIgniter 3** (berbasis GarudaCBT).

---

## Teknologi yang Digunakan

- **Backend**: PHP (`>= 7.3`, mendukung PHP 7.4 dan 8.x), CodeIgniter 3
- **Database**: MySQL / MariaDB (`mysqli`)
- **Frontend**: AdminLTE (Bootstrap 4), jQuery 3.7.1, DataTables, Select2, Summernote, KaTeX, SweetAlert2
- **Pustaka PHP** ([composer.json](composer.json)):
  - `phpoffice/phpspreadsheet` — Impor/ekspor data & nilai Excel
  - `phpoffice/phpword` — Pemrosesan dokumen Word
  - `alhimik1986/php-excel-templator` — Template laporan Excel
  - `dompdf/dompdf` — Pembuatan dokumen PDF

---

## Fitur Utama

### 1. Manajemen Data Umum & Pengaturan (Administrator)
- Manajemen Tahun Pelajaran (`TP`), Semester (`SMT`), Mata Pelajaran, Jurusan, Kelas/Rombel, Ekstrakurikuler, Guru, Siswa, dan Alumni.
- Impor/ekspor massal data siswa, guru, jurusan, dan mata pelajaran menggunakan template Excel/Word di `uploads/import/format/`.
- Pengaturan profil sekolah, tanda tangan kepala sekolah, manajemen akun (Admin, Guru, Siswa), pengumuman, log aktivitas, serta backup/pembersihan database (`dbmanager`, `dbclear`, `dbconvert`).

### 2. E-Learning
- Pengaturan jadwal pelajaran fleksibel & hari libur.
- Pengelolaan materi dan tugas (mendukung arsip serta salin materi/jadwal dari semester sebelumnya).
- Perpustakaan digital.
- Rekap nilai harian, kehadiran harian/bulanan, dan rekap nilai semester.

### 3. Computer Based Test (CBT)
- Pengaturan jenis ujian, ruang, sesi, nomor peserta per semester, alokasi waktu, token ujian, dan pengawas.
- Bank soal (mendukung berbagai tipe soal, audio/video, impor soal, serta pengurutan soal drag-and-drop).
- Mode **Login CBT** khusus siswa (`cbtsiswa/cbt`) untuk akses langsung halaman ujian.
- Monitoring status peserta ujian secara real-time, koreksi nilai, rekap nilai, dan analisis butir soal (Indeks Kesukaran, Distraktor, dan Reliabilitas).
- Cetak kartu peserta, berita acara, daftar hadir, dan hasil ujian.

### 4. Rapor & Penilaian
- Pengaturan KKM & bobot penilaian, indikator nilai (KI/KD), input nilai pengetahuan/keterampilan, sikap spiritual & sosial, prestasi, kehadiran, serta kenaikan kelas.
- Cetak Rapor PTS, Rapor Akhir, Ledger, DKN, dan Arsip/Buku Rapor.
- **Konversi Nilai** (`Konversinilai`): Pengelolaan konversi nilai siswa berpredikat C pada ujian PTS/PAS.
- **Monitoring Input Nilai** (`Monitoringnilai`): Pemantauan status kelengkapan pengisian nilai per guru pengajar, mata pelajaran, dan kelas untuk Administrator dan Wali Kelas.

### 5. Pembaruan Skema Terbaru (`2026`)
- Penambahan kolom `tanda_tangan` pada `master_guru` serta unggah/hapus tanda tangan digital guru (`Guru.php`).
- Penambahan kolom `no_wa` dan penyesuaian lebar kolom nomor HP pada `master_guru`.

---

## Persyaratan Sistem

- Web Server: Apache (dengan `mod_rewrite` aktif untuk `.htaccess`) atau XAMPP / Laragon
- PHP `>= 7.3` (disarankan PHP 7.4 atau 8.x) dengan ekstensi aktif:
  `mysqli`, `dom`, `fileinfo`, `zip`, `json`, `gd`, `iconv`, `calendar`, `libxml`, `curl`
- Database: MySQL / MariaDB

---

## Cara Instalasi

### 1. Persiapan Proyek
Clone repository ke direktori web server Anda (misalnya `C:\xampp\htdocs\e-learning`):

```bash
git clone https://github.com/rizqidwi/e-learning.git
cd e-learning
```

Jika diperlukan untuk dependensi Composer:

```bash
composer install
```

### 2. Instalasi Database

#### Opsi A — Menggunakan Installer Web (Otomatis)
1. Pastikan Apache dan MySQL berjalan.
2. Buka browser dan akses `http://localhost/e-learning/installer`.
3. Isi **Host Name**, **Host Username**, **Host Password**, dan **Nama Database**, lalu klik **INSTALL / UPDATE** dan ikuti instruksi di layar.

#### Opsi B — Instalasi Manual
1. Buat database baru di phpMyAdmin (misalnya `els`).
2. Impor file SQL dasar dari `assets/app/db/master.sql`.
3. Sesuaikan konfigurasi koneksi di `application/config/database.php`:
   ```php
   $db['default'] = array(
       'hostname' => 'localhost',
       'username' => 'root',
       'password' => '',
       'database' => 'els',
       'dbdriver' => 'mysqli',
       // ...
   );
   ```
4. Akses `http://localhost/e-learning/init` untuk inisialisasi dan migrasi database otomatis (`migration_auto_latest` aktif pada `application/config/migration.php`).

---

## Struktur Direktori

```text
e-learning/
├── application/
│   ├── config/          # Konfigurasi CodeIgniter (database, routes, migration, dll.)
│   ├── controllers/     # Controller modul Admin, Guru, Siswa, CBT, E-Learning, Rapor
│   ├── core/            # MY_Controller & ekstensi core CI
│   ├── helpers/         # Helper kustom aplikasi
│   ├── libraries/       # Library (Datatables, Uuid, Db_manager, dll.)
│   ├── migrations/      # File migrasi database (hingga versi 2026)
│   ├── models/          # Model query database
│   └── views/           # Tampilan UI (Admin, Guru, Wali Kelas, Siswa, Auth)
├── assets/              # AdminLTE, plugin JS/CSS, ikon, dan database template (master.sql)
├── installer/           # Modul installer & updater berbasis web
├── system/              # Core framework CodeIgniter 3
├── uploads/             # Direktori upload (materi, tugas, bank soal, profil, format import)
├── .htaccess            # Rewrite rule URL bersih
├── composer.json        # Daftar dependensi PHP
└── index.php            # Entry point aplikasi & pengecekan koneksi database
```

---

## Catatan Perubahan Basis Aplikasi (V 1.6.0 RC-3)

<details>
<summary>Lihat catatan rilis V 1.6.0 RC-3</summary>

#### Database
- Versi dasar db: `20250623000000` (ditambah migrasi lanjutan hingga `20261213010000`).
- Perubahan tipe `id` key menjadi `INT AI` pada `kelas_jadwal_kbm`, `kelas_jadwal_mapel`, `kelas_jadwal_materi`, `log_materi`, `cbt_pengawas`, `cbt_sesi_siswa`, `cbt_nomor_peserta`.
- Penambahan tabel `cbt_siswa`, `cbt_rekap_jadwal`, `cbt_rekap_siswa`, dan `ci_session` (untuk driver `database`).
- Auto migrasi database dari versi sebelumnya.

#### System, E-Learning & CBT
- Kompatibilitas PHP 7.4 dan 8.x, jQuery 3.7.1, serta penyimpanan data format JSON.
- Jadwal & hari libur e-learning fleksibel, arsip materi/tugas, serta salin kelas/jadwal/materi dari semester sebelumnya.
- Drag & drop urutan soal, pembatasan pemutaran soal audio/video (3x play), rekap & analisis soal (Indeks Kesukaran, Distraktor, Reliabilitas), serta pengaturan nomor peserta, ruang, dan sesi per semester.

</details>
