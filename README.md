# IntiKelas — LMS Perguruan Tinggi

IntiKelas adalah aplikasi web untuk mengelola perkuliahan secara terpusat: akun, periode akademik, mata kuliah, kelas dan peserta, presensi, materi, tugas dan nilai, kalender akademik, serta riwayat pengambilan kelas. Antarmuka memakai nama produk **SiaKuliah** dan bahasa Indonesia.

Aplikasi dirancang untuk **satu institusi dengan satu database** (tanpa multi-tenant). PRD lengkap ada di [`PRD.md`](PRD.md), daftar pekerjaan di [`task.md`](task.md), dan acuan visual di folder [`UI-design/`](UI-design/).

## Fitur utama

- **Autentikasi** — login/logout dengan email dan password, registrasi mandiri dan reset password via email dinonaktifkan, rate limit login 5 percobaan/menit, akun nonaktif ditolak, serta wajib ganti password sementara saat login pertama atau setelah direset Admin.
- **Manajemen pengguna** — Admin membuat dan mengubah akun Dosen/Mahasiswa, mengatur NIM/NIDN dan semester Mahasiswa, menonaktifkan akun tanpa menghapusnya, mencari dan memfilter pengguna, serta mengunci perubahan role jika akun sudah memiliki data akademik.
- **Periode akademik dan mata kuliah** — kelola tahun/term (`ganjil`/`genap`) dengan tepat satu periode aktif, serta data mata kuliah.
- **Kelas dan peserta** — kelas paralel per mata kuliah/periode dengan satu dosen pengampu; peserta dapat masuk/keluar dan data historisnya tersimpan sebagai snapshot.
- **Presensi** — Dosen membuka sesi, Mahasiswa menekan "Hadir" selama sesi Open, Dosen menutup sesi. Maksimal satu sesi Open per kelas, satu catatan kehadiran per mahasiswa per sesi, dan rekap tersedia sesuai role.
- **Materi** — Dosen mengunggah, mengubah, dan menghapus materi; file disimpan di disk privat dengan validasi format dan ukuran maksimal 5 MB; unduhan melewati Policy.
- **Tugas dan penilaian** — tugas esai (1–10 pertanyaan) atau unggah file, deadline ditegakkan di server, jawaban dapat diubah sampai deadline, nilai 0–100 diberikan Dosen setelah deadline, dan nilai baru terlihat Mahasiswa setelah dipublikasikan.
- **Kalender akademik** — event akademik/perkuliahan/UTS/UAS/pengumuman dengan cakupan kelas; deadline tugas dan sesi presensi dibaca langsung dari tabel sumbernya; tampilan bulanan dan kegiatan hari ini.
- **Dashboard per role** — ringkasan angka nyata sesuai role tanpa grafik.
- **Riwayat pengambilan** — halaman riwayat kelas dengan filter, dibatasi sesuai role pengguna.

## Peran dan hak akses

Setiap akun memiliki tepat satu role, ditetapkan dengan `syncRoles()`.

| Role | Permission utama |
|---|---|
| `admin` | `users.manage`, `academics.manage`, `classes.manage`, `attendance.view`, `materials.view`, `events.manage` |
| `dosen` | `attendance.manage`, `attendance.view`, `materials.manage`, `materials.view`, `assignments.manage`, `grades.manage`, `events.manage` |
| `mahasiswa` | `attendance.checkin`, `attendance.view`, `materials.view`, `submissions.create`, `grades.view` |

Otorisasi memakai dua lapis: **Spatie Permission** untuk jenis aksi dan **Laravel Policy** untuk kepemilikan data. Admin tidak dapat menilai atau melihat nilai, dan aplikasi tidak memakai `Gate::before` untuk meloloskan Admin.

## Tech stack

| Komponen | Pilihan |
|---|---|
| Bahasa | PHP 8.4 (kompatibel PHP `^8.3`) |
| Framework | Laravel 13 |
| Tampilan | Blade, Tailwind CSS v4, Vite |
| Autentikasi | `laravel/fortify` |
| Role dan permission | `spatie/laravel-permission` v8 |
| Database | MySQL 8.0+ (`utf8mb4`) untuk aplikasi; SQLite in-memory untuk test |
| Storage | Laravel Storage, disk `local` privat |
| Testing | PHPUnit |

## Kebutuhan sistem

- PHP 8.3+ (disarankan 8.4) dengan ekstensi `pdo_mysql`/`pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `zip`.
- Composer dan Node.js/npm.
- MySQL 8.0+ untuk menjalankan aplikasi, atau SQLite untuk pengembangan/testing lokal.
- Konfigurasi PHP untuk upload file:
  - `upload_max_filesize` minimal `6M`
  - `post_max_size` minimal `8M`
- Zona waktu aplikasi sudah diset `Asia/Jakarta` di `config/app.php`.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan `.env` minimal:

```dotenv
APP_NAME=IntiKelas
APP_ENV=local
APP_URL=http://localhost
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=intikelas
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
FILESYSTEM_DISK=local
```

Siapkan database, lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
npm install
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

### Akun demo

`DatabaseSeeder` menjalankan `RolePermissionSeeder`, lalu `TestDataSeeder` **hanya saat environment `local` atau `testing`**. Seeder demo tidak dijalankan di production.

| Email | Password | Role | Keterangan |
|---|---|---|---|
| `admin@intikelas.test` | `password` | `admin` | Admin |
| `dosen.a@intikelas.test` | `password` | `dosen` | Dosen kelas A |
| `dosen.b@intikelas.test` | `password` | `dosen` | Dosen kelas B |
| `mahasiswa@intikelas.test` | `password` | `mahasiswa` | Terdaftar di kelas A |
| `nonaktif@intikelas.test` | `password` | `mahasiswa` | Akun nonaktif untuk uji penolakan login |

Akun admin pertama untuk production dapat dibuat lewat seeder/perintah Artisan dengan role `admin`.

## Testing

Test memakai SQLite in-memory (lihat `phpunit.xml`), jadi tidak memerlukan MySQL:

```bash
php artisan test
```

Test fitur mencakup AC-01 sampai AC-14 di PRD, termasuk registrasi nonaktif, akun nonaktif, kepemilikan kelas, check-in ganda, sesi tertutup, sesi Open ganda, batas ukuran file, batas pertanyaan esai, deadline submission, publikasi nilai, Admin tidak dapat menilai, kalender, dashboard, dan riwayat.

## Struktur proyek

```text
app/
├── Actions/Fortify/          Aksi autentikasi Fortify
├── Http/Controllers/         Controller per fitur
├── Http/Middleware/          Cek akun aktif dan wajib ganti password
├── Http/Requests/            Form Request validasi
├── Models/                   Model Eloquent
├── Policies/                 Otorisasi kepemilikan data
└── Providers/                Service provider aplikasi dan Fortify

database/
├── migrations/               Skema database
├── seeders/                  RolePermissionSeeder dan TestDataSeeder
└── factories/                Factory pengujian

resources/views/              Blade per fitur dan layout SiaKuliah
routes/web.php                Daftar route aplikasi
tests/Feature/                Test fitur per tahap
UI-design/                    Mockup HTML dan design system SiaKuliah
PRD.md                        Product Requirements Document
task.md                       Daftar tugas pengembangan
```

## Alur utama

1. **Persiapan periode (Admin):** buat periode akademik → buat mata kuliah → buat akun Dosen/Mahasiswa → buat kelas dan tugaskan Dosen → masukkan Mahasiswa.
2. **Presensi:** Dosen membuka sesi → Mahasiswa menekan "Hadir" → Dosen menutup sesi → rekap tersedia.
3. **Tugas:** Dosen membuat tugas → deadline tampil di kalender → Mahasiswa mengirim → deadline lewat → Dosen menilai → Dosen mempublikasikan → Mahasiswa melihat nilai.

## Aturan keamanan dan integritas data

- Check-in presensi berjalan dalam transaksi dengan `lockForUpdate()`; sesi yang sudah ditutup tidak bisa diisi dan hanya boleh ada satu sesi Open per kelas (dijaga juga oleh constraint database).
- Deadline submission dicek di server, bukan hanya di UI; pertanyaan esai harus milik tugas yang sama.
- File materi dan jawaban divalidasi format serta ukurannya (`pdf,docx,pptx,xlsx,jpg,jpeg,png,zip`, maks. 5 MB), disimpan di disk privat dengan nama acak, dan diunduh lewat controller yang menjalankan Policy.
- Mengganti periode aktif dilakukan dalam satu transaksi.
- Output Blade memakai escaping `{{ }}`, CSRF aktif, validasi melalui Form Request, dan otorisasi di setiap route.

## Halaman utama

| Area | Path | Keterangan |
|---|---|---|
| Umum | `/login`, `/logout` | Autentikasi Fortify |
| Umum | `/user/password` | Ganti password |
| Umum | `/dashboard` | Ringkasan sesuai role |
| Umum | `/kalender` | Kalender akademik |
| Admin | `/pengguna`, `/periode`, `/mata-kuliah`, `/kelas` | Pengelolaan data akademik |
| Akademik | `/kelas/{class}/presensi`, `/presensi/rekap` | Presensi dan rekap |
| Akademik | `/riwayat` | Riwayat pengambilan kelas |
| Dosen/Mahasiswa | `/kelas/{class}/materi`, `/kelas/{class}/tugas` | Materi dan tugas |
| Dosen | `/dosen/kelas/{class}` | Peserta kelas |

Route lengkap ada di [`routes/web.php`](routes/web.php).

## UI dan design system

Tampilan mengikuti design system SiaKuliah di [`UI-design/siakuliah_lms_design_system.md`](UI-design/siakuliah_lms_design_system.md):

- Palet terang `#F7F9FC` / `#FFFFFF` dengan aksen biru institusional `#1E4E8C` dan pastel untuk badge status saja.
- Tipografi `Plus Jakarta Sans` untuk judul dan `Instrument Sans` untuk body/label; angka memakai `tabular-nums`.
- Sidebar 256px di desktop yang berubah menjadi drawer di layar kecil.
- Badge status selalu memakai teks eksplisit, bukan warna saja.
- Ikon `Material Symbols Outlined`, target sentuh nyaman di ponsel, dan fokus keyboard yang terlihat.

## Dokumen terkait

- [`PRD.md`](PRD.md) — sumber kebenaran kebutuhan produk.
- [`task.md`](task.md) — daftar tugas pengembangan per tahap M1–M5.
- [`UI-design/`](UI-design/) — mockup HTML dan token desain SiaKuliah.
