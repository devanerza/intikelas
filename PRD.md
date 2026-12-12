# PRD: LMS Perguruan Tinggi (Paket Standard)

| | |
|---|---|
| Versi | 1.0 (draft) |
| Tanggal | 11 Desember 2026 |
| Status | Menunggu konfirmasi asumsi di bagian 2 |

## 1. Ringkasan

Aplikasi web untuk mengelola perkuliahan secara terpusat: akun, kelas, presensi, materi, tugas dan nilai, serta kalender akademik.

**Tujuan**
- Dosen menjalankan satu siklus perkuliahan (materi, presensi, tugas, nilai) tanpa alat tambahan.
- Mahasiswa melihat semua kelas, tenggat, dan nilainya di satu tempat.
- Admin menyiapkan satu periode akademik secara mandiri.

**Pengguna:** Admin, Dosen, Mahasiswa. Setiap akun memiliki tepat satu role.

**Model deployment:** satu instalasi dan satu database untuk satu institusi. Tidak ada multi-tenant, sehingga skema tidak memakai `tenant_id`.

## 2. Asumsi (perlu dikonfirmasi)

Delapan keputusan produk belum dikunci. PRD ini memakai asumsi berikut.

| # | Topik | Asumsi v1 |
|---|---|---|
| A1 | Struktur akademik | Ada periode akademik (tahun + ganjil/genap). Satu periode aktif. |
| A2 | Status presensi | Hanya Hadir dan Tidak Hadir. Tidak Hadir = tidak ada catatan pada sesi yang sudah ditutup. |
| A3 | Pengumpulan tugas | Boleh diubah sampai deadline. Setelah deadline ditolak. |
| A4 | Format file | PDF, DOCX, PPTX, XLSX, JPG, PNG, ZIP. Maks. 5 MB. |
| A5 | Kelas paralel | Satu mata kuliah boleh punya banyak kelas dengan dosen berbeda. |
| A6 | Dashboard | Ringkasan dan shortcut, tanpa grafik. |
| A7 | Hosting | Ketentuan komersial, di luar PRD ini. |
| A8 | Notifikasi | Tidak ada di v1. |

Tambahan yang tidak ada di dokumen scope: nomor induk (NIM/NIDN), nonaktifkan akun, wajib ganti password saat login pertama, dan nilai berskala 0-100.

## 3. Tech Stack

| Komponen | Pilihan |
|---|---|
| Bahasa | PHP 8.4 |
| Framework | Laravel 13 |
| Tampilan | Blade (server-rendered) |
| Database | MySQL 8.0 atau lebih baru, InnoDB, `utf8mb4` |
| Autentikasi | `laravel/fortify` |
| Role dan permission | `spatie/laravel-permission` v8 |
| Penyimpanan file | Laravel Storage, disk privat |
| Testing (usulan) | Pest |

CSS belum ditentukan. Tailwind CSS adalah usulan.

## 4. UI Design System (dari folder UI-design)

SiaKuliah LMS menggunakan desain sistem yang sudah didefinisikan di folder `UI-design/`. Design ini mengikuti prinsip **SiaKuliah LMS — Design System** yang terstruktur.

### 4.1 Warna (Colors)

Dari `siakuliah_lms_design_system.md`:

- **Light-dominant canvas:** `#F7F9FC` (background), `#FFFFFF` (elevated cards)
- **Text:** `#1E293B` (slate charcoal), `#475569` (muted secondary)
- **Pastel accents:** Blue `#DCEBFE` / `#143D6B`, Green `#DCFCE7` / `#14532D`, Yellow `#FEF3C7` / `#78350F`, Red `#FEE2E2` / `#7F1D1D`
- **Borders:** `#E2E8F0` (1px), `#CBD5E1` (outline-variant)
- **Never use:** pure black `#000000`, neon/saturated backgrounds

```yaml
colors:
  pastel-blue: "#DCEBFE"
  on-pastel-blue: "#143D6B"
  pastel-green: "#DCFCE7"
  on-pastel-green: "#14532D"
  pastel-yellow: "#FEF3C7"
  on-pastel-yellow: "#78350F"
  pastel-red: "#FEE2E2"
  on-pastel-red: "#7F1D1D"
  light:
    primary: "#1E4E8C"
    on-primary: "#FFFFFF"
    ...
```

### 4.2 Tipografi (Typography)

Dari `siakuliah_lms_design_system.md`:

- **Display headings:** `Plus Jakarta Sans` (700 weight)
- **Body text:** `Instrument Sans` (400 weight for body, 600 for labels)
- **Numeric tables:** `tabular-nums` in same sans-serif family, **never monospace**
- **Font sizes:** display-lg 36px, headline-lg 28px, title-lg 18px, body-lg 16px, body-sm 12px

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
```

### 4.3 Layout & Spacing

Dari `siakuliah_lms_design_system.md`:

- **Desktop:** sidebar 256px + fluid workspace `max-w-6xl`, centered with `px-4 py-6 pt-20 lg:px-8 lg:py-8 lg:pt-8`
- **Mobile:** collapse to single-column top bar drawer
- **Spacing scale:** 4px/8px base, gutter-xs 4px, gutter-sm 8px, gutter-md 16px, gutter-lg 24px, gutter-xl 32px
- **Section spacing:** 40px, page-margin: 24px

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 40px
  page-margin: 24px
```

### 4.4 Shape & Elevation

Dari `siakuliah_lms_design_system.md`:

- **Border radius:** sm 6px, DEFAULT 8px, md 12px, lg 16px, xl 24px, full 9999px
- **Elevation:** Gentle tonal separation, 1px outline-variant border `#CBD5E1`, `shadow-sm` only on modals/dropdowns
- **Cards:** `surface-container-lowest` `#FFFFFF` over `surface` `#F7F9FC`

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

### 4.5 Motion & Micro-interaction

Dari `siakuliah_lms_design_system.md`:

- **Transitions:** 120ms color/background on hover/focus, 200ms for modal/tab switches
- **No decorative animations:** No pulsing dots, no layout-shifting transitions
- **Timing:** ease-out for state-change, cubic-bezier for surface-enter/exit

```yaml
motion:
  state-change:
    duration: 120ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

### 4.6 Voice & Content Strategy

Dari `siakuliah_lms_design_system.md`:

- **Tone:** Clear, helpful, academic-institutional in Bahasa Indonesia
- **Capitalisation:** Sentence case for headings, concise action-verb labels
- **Status clarity:** Always pair pastel status colors with explicit text
- **Do's:** One primary heading, one primary action, scannable tables/cards
- **Don'ts:** No monospace fonts, no pure black `#000000`, no neon/saturated backgrounds, no out-of-scope features

### 4.7 Components

Dari `siakuliah_lms_design_system.md`:

- Components live as HTML sticker sheets in `components/`
- Each has `<!-- COMPONENT: name -->` comment markers
- Available: Badge, Button, Card, Input Field, Table, Typography

## 5. Hak Akses

| Aktivitas | Admin | Dosen | Mahasiswa |
|---|---|---|---|
| Kelola akun, periode, mata kuliah, kelas, peserta | Ya | - | - |
| Lihat kelas | Semua | Diampu | Diikuti |
| Buka dan tutup presensi | - | Diampu | - |
| Isi presensi | - | - | Diikuti |
| Lihat rekap presensi | Semua | Diampu | Milik sendiri |
| Unggah dan hapus materi | - | Diampu | - |
| Unduh materi | Semua | Diampu | Diikuti |
| Buat tugas, nilai, publikasi | - | Diampu | - |
| Kirim tugas | - | - | Diikuti |
| Lihat submission dan nilai | - | Diampu | Milik sendiri |
| Kelola event | Semua | Buatan sendiri | - |
| Lihat kalender | Ya | Ya | Ya |

### Implementasi

Pengecekan dilakukan dua lapis:

1. **Spatie** untuk role dan permission (apa yang boleh dilakukan).
2. **Laravel Policy** untuk kepemilikan (pada data yang mana).

| Role | Permission |
|---|---|
| `admin` | `users.manage`, `academics.manage`, `classes.manage`, `attendance.view`, `materials.view`, `events.manage` |
| `dosen` | `attendance.manage`, `attendance.view`, `materials.manage`, `materials.view`, `assignments.manage`, `grades.manage`, `events.manage` |
| `mahasiswa` | `attendance.checkin`, `attendance.view`, `materials.view`, `submissions.create`, `grades.view` |

```php
// AssignmentPolicy
public function grade(User $user, Assignment $assignment): bool
{
    return $user->can('grades.manage')
        && $assignment->courseClass->lecturer_id === $user->id;
}
```

- **Jangan** memakai `Gate::before` yang meloloskan Admin untuk semua aksi. Admin tidak boleh menilai atau melihat nilai.
- Tetapkan role dengan `syncRoles()` agar satu akun hanya punya satu role.

### Konfigurasi Fortify

```php
// config/fortify.php
'features' => [
    Features::updatePasswords(),
],
```

- Daftarkan view Blade lewat `Fortify::loginView()`.
- Pakai `Fortify::authenticateUsing()` untuk menolak akun dengan `is_active = false`.
- Buat middleware untuk `must_change_password` dan untuk akun yang dinonaktifkan saat sedang login.
- Hapus migration two-factor bawaan Fortify karena fiturnya tidak dipakai.

## 6. Alur Utama

**Persiapan periode (Admin):** buat periode → buat mata kuliah → buat akun → buat kelas dan tugaskan dosen → masukkan mahasiswa.

**Presensi:** Dosen membuka sesi → Mahasiswa menekan "Hadir" → Dosen menutup sesi → rekap tersedia.

**Tugas:** Dosen membuat tugas → deadline muncul di kalender → Mahasiswa mengirim → deadline lewat → Dosen menilai → Dosen publikasi → Mahasiswa melihat nilai.

## 7. Halaman dan Route

| Area | Prefix | Halaman |
|---|---|---|
| Umum | `/` | Login, ganti password, dashboard, kalender |
| Admin | `/admin` | Pengguna, periode, mata kuliah, kelas dan peserta, rekap presensi |
| Dosen | `/dosen/kelas/{class}` | Peserta, presensi, materi, tugas, penilaian |
| Mahasiswa | `/mahasiswa/kelas/{class}` | Presensi, materi, tugas, nilai |

## 8. Skema Database

Tabel role dan permission dibuat oleh migration Spatie. Tabel bawaan Laravel (`sessions`, `cache`, `jobs`) mengikuti default.

### 8.1 ERD

```mermaid
erDiagram
    users ||--o{ course_classes : mengampu
    users ||--o{ class_student : terdaftar
    users ||--o{ model_has_roles : memiliki
    roles ||--o{ model_has_roles : diberikan
    academic_periods ||--o{ course_classes : menaungi
    courses ||--o{ course_classes : dibuka
    course_classes ||--o{ class_student : berisi
    course_classes ||--o{ attendance_sessions : punya
    attendance_sessions ||--o{ attendance_records : mencatat
    users ||--o{ attendance_records : hadir
    course_classes ||--o{ materials : punya
    course_classes ||--o{ assignments : punya
    assignments ||--o{ assignment_questions : berisi
    assignments ||--o{ submissions : menerima
    users ||--o{ submissions : mengirim
    submissions ||--o{ submission_answers : berisi
    assignment_questions ||--o{ submission_answers : dijawab
    course_classes |o--o{ calendar_events : terkait
    users ||--o{ calendar_events : membuat
```

### 8.2 DDL (MySQL)

Ini acuan untuk menulis migration Laravel. Urutannya sudah sesuai dependensi foreign key.

```sql
CREATE TABLE users (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name                 VARCHAR(150) NOT NULL,
  email                VARCHAR(191) NOT NULL UNIQUE,
  identity_number      VARCHAR(30)  NULL UNIQUE,          -- NIM / NIDN
  password             VARCHAR(255) NOT NULL,
  is_active            BOOLEAN NOT NULL DEFAULT TRUE,
  must_change_password BOOLEAN NOT NULL DEFAULT TRUE,
  remember_token       VARCHAR(100) NULL,
  created_at           TIMESTAMP NULL,
  updated_at           TIMESTAMP NULL
);

CREATE TABLE academic_periods (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

## 4. Kebutuhan Fungsional

### 4.1 Autentikasi (AUTH)

| ID | Kebutuhan |
|---|---|
| AUTH-01 | Login dengan email dan password, serta logout. |
| AUTH-02 | Registrasi mandiri dinonaktifkan. |
| AUTH-03 | Reset password via email dinonaktifkan (email otomatis di luar scope). Admin yang mereset password. |
| AUTH-04 | Pengguna wajib mengganti password sementara saat login pertama dan setelah direset. |
| AUTH-05 | Akun nonaktif tidak bisa login, dan sesi yang sedang berjalan diakhiri. |
| AUTH-06 | Percobaan login dibatasi (5 kali per menit per email dan IP). |

### 4.2 Manajemen Pengguna (USR)

| ID | Kebutuhan |
|---|---|
| USR-01 | Admin membuat dan mengubah akun dosen serta mahasiswa. |
| USR-02 | Admin menetapkan satu role per akun. Role tidak bisa diubah jika akun sudah punya data akademik. |
| USR-03 | Admin menonaktifkan akun. Akun tidak dihapus permanen. |
| USR-04 | Daftar pengguna bisa dicari (nama, email, nomor induk) dan difilter per role. |
| USR-05 | Admin pertama dibuat lewat seeder atau perintah Artisan. |

### 4.3 Periode, Mata Kuliah, dan Kelas (CLS)

| ID | Kebutuhan |
|---|---|
| CLS-01 | Admin mengelola periode akademik dan menandai satu sebagai aktif. |
| CLS-02 | Admin mengelola mata kuliah (kode, nama). |
| CLS-03 | Admin membuat kelas: mata kuliah, periode, nama kelas, satu dosen pengampu. |
| CLS-04 | Admin memasukkan dan mengeluarkan mahasiswa. Data presensi dan tugas lama tetap tersimpan. |
| CLS-05 | Dosen hanya melihat kelas yang diampu. Mahasiswa hanya melihat kelas yang diikuti. |
| CLS-06 | Kelas yang sudah punya aktivitas tidak bisa dihapus. |

### 4.4 Presensi (ATT)

| ID | Kebutuhan |
|---|---|
| ATT-01 | Dosen membuka sesi presensi (judul, waktu buka otomatis). |
| ATT-02 | Maksimal satu sesi Open per kelas. |
| ATT-03 | Mahasiswa menekan "Hadir" selama sesi Open, satu kali per sesi. |
| ATT-04 | Dosen menutup sesi. Sesi yang ditutup tidak bisa dibuka lagi. |
| ATT-05 | Rekap: Dosen per kelas, Mahasiswa milik sendiri, Admin semua kelas. |
| ATT-06 | Mahasiswa yang baru masuk setelah sesi ditutup tidak dihitung pada sesi tersebut. |

### 4.5 Materi (MAT)

| ID | Kebutuhan |
|---|---|
| MAT-01 | Dosen mengunggah materi: judul, deskripsi, satu file. |
| MAT-02 | Dosen mengubah judul dan deskripsi, serta menghapus materi beserta filenya. |
| MAT-03 | Anggota kelas dan Admin bisa mengunduh. Pengguna lain mendapat 403. |

### 4.6 Tugas dan Penilaian (ASG)

| ID | Kebutuhan |
|---|---|
| ASG-01 | Dosen membuat tugas: judul, instruksi, jenis (`essay` atau `file`), deadline. |
| ASG-02 | Tugas esai berisi 1 sampai 10 pertanyaan. |
| ASG-03 | Jenis tugas dan pertanyaan terkunci setelah ada submission. |
| ASG-04 | Mahasiswa mengirim jawaban teks atau satu file, dan boleh mengubahnya sampai deadline. |
| ASG-05 | Submission setelah deadline ditolak di sisi server. |
| ASG-06 | Dosen memberi nilai 0-100 per submission, setelah deadline lewat. |
| ASG-07 | Dosen mempublikasikan nilai per tugas. Sebelum itu mahasiswa tidak melihat nilai. |
| ASG-08 | Perubahan nilai setelah publikasi langsung terlihat. |
| ASG-09 | Deadline tidak bisa diubah setelah nilai dipublikasikan. |

### 4.7 Kalender Akademik (CAL)

| ID | Kebutuhan |
|---|---|
| CAL-01 | Admin mengelola semua event: akademik, perkuliahan, UTS, UAS, pengumuman. |
| CAL-02 | Dosen hanya membuat event `perkuliahan` untuk kelasnya, dan mengelola buatannya sendiri. |
| CAL-03 | Deadline tugas dan sesi presensi tampil otomatis, dibaca langsung dari tabel sumbernya (tidak disalin). |
| CAL-04 | Event tanpa kelas tampil untuk semua. Event kelas hanya untuk anggota kelas dan Admin. |
| CAL-05 | Tampilan bulanan dan daftar kegiatan hari ini. |

### 4.8 Dashboard (DSH)

| Role | Isi |
|---|---|
| Admin | Jumlah dosen, mahasiswa, kelas pada periode aktif. Shortcut buat akun dan kelas. |
| Dosen | Kelas diampu, sesi yang masih Open, submission yang belum dinilai. |
| Mahasiswa | Kelas diikuti, presensi yang sedang Open, tugas mendekati deadline. |

## 5. Hak Akses

| Aktivitas | Admin | Dosen | Mahasiswa |
|---|---|---|---|
| Kelola akun, periode, mata kuliah, kelas, peserta | Ya | - | - |
| Lihat kelas | Semua | Diampu | Diikuti |
| Buka dan tutup presensi | - | Diampu | - |
| Isi presensi | - | - | Diikuti |
| Lihat rekap presensi | Semua | Diampu | Milik sendiri |
| Unggah dan hapus materi | - | Diampu | - |
| Unduh materi | Semua | Diampu | Diikuti |
| Buat tugas, nilai, publikasi | - | Diampu | - |
| Kirim tugas | - | - | Diikuti |
| Lihat submission dan nilai | - | Diampu | Milik sendiri |
| Kelola event | Semua | Buatan sendiri | - |
| Lihat kalender | Ya | Ya | Ya |

### Implementasi

Pengecekan dilakukan dua lapis:

1. **Spatie** untuk role dan permission (apa yang boleh dilakukan).
2. **Laravel Policy** untuk kepemilikan (pada data yang mana).

| Role | Permission |
|---|---|
| `admin` | `users.manage`, `academics.manage`, `classes.manage`, `attendance.view`, `materials.view`, `events.manage` |
| `dosen` | `attendance.manage`, `attendance.view`, `materials.manage`, `materials.view`, `assignments.manage`, `grades.manage`, `events.manage` |
| `mahasiswa` | `attendance.checkin`, `attendance.view`, `materials.view`, `submissions.create`, `grades.view` |

```php
// AssignmentPolicy
public function grade(User $user, Assignment $assignment): bool
{
    return $user->can('grades.manage')
        && $assignment->courseClass->lecturer_id === $user->id;
}
```

- **Jangan** memakai `Gate::before` yang meloloskan Admin untuk semua aksi. Admin tidak boleh menilai atau melihat nilai.
- Tetapkan role dengan `syncRoles()` agar satu akun hanya punya satu role.

### Konfigurasi Fortify

```php
// config/fortify.php
'features' => [
    Features::updatePasswords(),
],
```

- Daftarkan view Blade lewat `Fortify::loginView()`.
- Pakai `Fortify::authenticateUsing()` untuk menolak akun dengan `is_active = false`.
- Buat middleware untuk `must_change_password` dan untuk akun yang dinonaktifkan saat sedang login.
- Hapus migration two-factor bawaan Fortify karena fiturnya tidak dipakai.

## 6. Alur Utama

**Persiapan periode (Admin):** buat periode → buat mata kuliah → buat akun → buat kelas dan tugaskan dosen → masukkan mahasiswa.

**Presensi:** Dosen membuka sesi → Mahasiswa menekan "Hadir" → Dosen menutup sesi → rekap tersedia.

**Tugas:** Dosen membuat tugas → deadline muncul di kalender → Mahasiswa mengirim → deadline lewat → Dosen menilai → Dosen publikasi → Mahasiswa melihat nilai.

## 7. Halaman dan Route

| Area | Prefix | Halaman |
|---|---|---|
| Umum | `/` | Login, ganti password, dashboard, kalender |
| Admin | `/admin` | Pengguna, periode, mata kuliah, kelas dan peserta, rekap presensi |
| Dosen | `/dosen/kelas/{class}` | Peserta, presensi, materi, tugas, penilaian |
| Mahasiswa | `/mahasiswa/kelas/{class}` | Presensi, materi, tugas, nilai |

## 8. Skema Database

Tabel role dan permission dibuat oleh migration Spatie. Tabel bawaan Laravel (`sessions`, `cache`, `jobs`) mengikuti default.

### 8.1 ERD

```mermaid
erDiagram
    users ||--o{ course_classes : mengampu
    users ||--o{ class_student : terdaftar
    users ||--o{ model_has_roles : memiliki
    roles ||--o{ model_has_roles : diberikan
    academic_periods ||--o{ course_classes : menaungi
    courses ||--o{ course_classes : dibuka
    course_classes ||--o{ class_student : berisi
    course_classes ||--o{ attendance_sessions : punya
    attendance_sessions ||--o{ attendance_records : mencatat
    users ||--o{ attendance_records : hadir
    course_classes ||--o{ materials : punya
    course_classes ||--o{ assignments : punya
    assignments ||--o{ assignment_questions : berisi
    assignments ||--o{ submissions : menerima
    users ||--o{ submissions : mengirim
    submissions ||--o{ submission_answers : berisi
    assignment_questions ||--o{ submission_answers : dijawab
    course_classes |o--o{ calendar_events : terkait
    users ||--o{ calendar_events : membuat
```

### 8.2 DDL (MySQL)

Ini acuan untuk menulis migration Laravel. Urutannya sudah sesuai dependensi foreign key.

```sql
CREATE TABLE users (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name                 VARCHAR(150) NOT NULL,
  email                VARCHAR(191) NOT NULL UNIQUE,
  identity_number      VARCHAR(30)  NULL UNIQUE,          -- NIM / NIDN
  password             VARCHAR(255) NOT NULL,
  is_active            BOOLEAN NOT NULL DEFAULT TRUE,
  must_change_password BOOLEAN NOT NULL DEFAULT TRUE,
  remember_token       VARCHAR(100) NULL,
  created_at           TIMESTAMP NULL,
  updated_at           TIMESTAMP NULL
);

CREATE TABLE academic_periods (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  academic_year CHAR(9) NOT NULL,                          -- 2026/2027
  term          ENUM('ganjil','genap') NOT NULL,
  starts_on     DATE NOT NULL,
  ends_on       DATE NOT NULL,
  is_active     BOOLEAN NOT NULL DEFAULT FALSE,
  active_marker TINYINT GENERATED ALWAYS AS (IF(is_active, 1, NULL)) VIRTUAL,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  UNIQUE KEY uq_period (academic_year, term),
  UNIQUE KEY uq_one_active_period (active_marker)
);

CREATE TABLE courses (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code       VARCHAR(20)  NOT NULL UNIQUE,
  name       VARCHAR(150) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE course_classes (
  id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id          BIGINT UNSIGNED NOT NULL,
  academic_period_id BIGINT UNSIGNED NOT NULL,
  lecturer_id        BIGINT UNSIGNED NOT NULL,
  name               VARCHAR(50) NOT NULL,                 -- A, B, C
  created_at         TIMESTAMP NULL,
  updated_at         TIMESTAMP NULL,
  UNIQUE KEY uq_class (course_id, academic_period_id, name),
  FOREIGN KEY (course_id)          REFERENCES courses(id),
  FOREIGN KEY (academic_period_id) REFERENCES academic_periods(id),
  FOREIGN KEY (lecturer_id)        REFERENCES users(id)
);

CREATE TABLE class_student (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_class_id BIGINT UNSIGNED NOT NULL,
  student_id      BIGINT UNSIGNED NOT NULL,
  enrolled_at     DATETIME NOT NULL,
  removed_at      DATETIME NULL,                           -- NULL = masih terdaftar
  UNIQUE KEY uq_enrollment (course_class_id, student_id),
  FOREIGN KEY (course_class_id) REFERENCES course_classes(id),
  FOREIGN KEY (student_id)      REFERENCES users(id)
);

CREATE TABLE attendance_sessions (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_class_id BIGINT UNSIGNED NOT NULL,
  title           VARCHAR(150) NOT NULL,
  opened_at       DATETIME NOT NULL,
  closed_at       DATETIME NULL,                           -- NULL = Open
  open_class_id   BIGINT UNSIGNED
                  GENERATED ALWAYS AS (IF(closed_at IS NULL, course_class_id, NULL)) VIRTUAL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  UNIQUE KEY uq_one_open_session (open_class_id),
  FOREIGN KEY (course_class_id) REFERENCES course_classes(id)
);

CREATE TABLE attendance_records (
  id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  attendance_session_id BIGINT UNSIGNED NOT NULL,
  student_id            BIGINT UNSIGNED NOT NULL,
  checked_in_at         DATETIME NOT NULL,
  UNIQUE KEY uq_checkin (attendance_session_id, student_id),
  FOREIGN KEY (attendance_session_id) REFERENCES attendance_sessions(id),
  FOREIGN KEY (student_id)            REFERENCES users(id)
);

CREATE TABLE materials (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_class_id BIGINT UNSIGNED NOT NULL,
  title           VARCHAR(150) NOT NULL,
  description     TEXT NULL,
  file_path       VARCHAR(255) NOT NULL,
  original_name   VARCHAR(255) NOT NULL,
  mime_type       VARCHAR(127) NOT NULL,
  file_size       INT UNSIGNED NOT NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  CHECK (file_size <= 5242880),
  FOREIGN KEY (course_class_id) REFERENCES course_classes(id)
);

CREATE TABLE assignments (
  id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_class_id     BIGINT UNSIGNED NOT NULL,
  title               VARCHAR(150) NOT NULL,
  instructions        TEXT NULL,
  type                ENUM('essay','file') NOT NULL,
  due_at              DATETIME NOT NULL,
  grades_published_at DATETIME NULL,
  created_at          TIMESTAMP NULL,
  updated_at          TIMESTAMP NULL,
  KEY idx_assignment_due (course_class_id, due_at),
  FOREIGN KEY (course_class_id) REFERENCES course_classes(id)
);

CREATE TABLE assignment_questions (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  assignment_id BIGINT UNSIGNED NOT NULL,
  position      TINYINT UNSIGNED NOT NULL,
  question      TEXT NOT NULL,
  UNIQUE KEY uq_question_position (assignment_id, position),
  CHECK (position BETWEEN 1 AND 10),
  FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE
);

CREATE TABLE submissions (
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  assignment_id BIGINT UNSIGNED NOT NULL,
  student_id    BIGINT UNSIGNED NOT NULL,
  file_path     VARCHAR(255) NULL,                         -- hanya tugas file
  original_name VARCHAR(255) NULL,
  mime_type     VARCHAR(127) NULL,
  file_size     INT UNSIGNED NULL,
  submitted_at  DATETIME NOT NULL,
  score         DECIMAL(5,2) NULL,
  graded_at     DATETIME NULL,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  UNIQUE KEY uq_submission (assignment_id, student_id),
  CHECK (score BETWEEN 0 AND 100),
  CHECK (file_size <= 5242880),
  FOREIGN KEY (assignment_id) REFERENCES assignments(id),
  FOREIGN KEY (student_id)    REFERENCES users(id)
);

CREATE TABLE submission_answers (
  id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id          BIGINT UNSIGNED NOT NULL,
  assignment_question_id BIGINT UNSIGNED NOT NULL,
  answer                 TEXT NOT NULL,
  UNIQUE KEY uq_answer (submission_id, assignment_question_id),
  FOREIGN KEY (submission_id)          REFERENCES submissions(id) ON DELETE CASCADE,
  FOREIGN KEY (assignment_question_id) REFERENCES assignment_questions(id)
);

CREATE TABLE calendar_events (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_class_id BIGINT UNSIGNED NULL,                    -- NULL = untuk semua
  created_by      BIGINT UNSIGNED NOT NULL,
  type            ENUM('akademik','perkuliahan','uts','uas','pengumuman') NOT NULL,
  title           VARCHAR(150) NOT NULL,
  description     TEXT NULL,
  starts_at       DATETIME NOT NULL,
  ends_at         DATETIME NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  KEY idx_event_range (starts_at, ends_at),
  CHECK (ends_at IS NULL OR ends_at >= starts_at),
  FOREIGN KEY (course_class_id) REFERENCES course_classes(id),
  FOREIGN KEY (created_by)      REFERENCES users(id)
);
```

### 8.3 Aturan yang dijaga di aplikasi

Database tidak bisa menjamin hal berikut, jadi wajib divalidasi di Laravel:

- `lecturer_id` harus user ber-role `dosen`, dan `student_id` harus ber-role `mahasiswa`.
- Presensi: dalam satu transaksi, kunci baris sesi (`lockForUpdate`), pastikan `closed_at` masih kosong dan mahasiswa terdaftar.
- Submission: waktu server belum melewati `due_at`, dan isinya sesuai jenis tugas.
- `assignment_question_id` harus milik tugas yang sama dengan submission.
- Tugas esai minimal punya 1 pertanyaan.
- Mengganti periode aktif: nonaktifkan yang lama dan aktifkan yang baru dalam satu transaksi.

## 9. Kebutuhan Non-Fungsional

| Area | Ketentuan |
|---|---|
| Keamanan | CSRF aktif, output Blade di-escape (`{{ }}`), validasi lewat Form Request, otorisasi di setiap route. |
| File | Disimpan di disk privat dengan nama acak. Diunduh lewat controller yang menjalankan Policy. |
| Validasi file | `mimes:pdf,docx,pptx,xlsx,jpg,jpeg,png,zip` dan `max:5120`. |
| Konfigurasi PHP | `upload_max_filesize` minimal 6M dan `post_max_size` minimal 8M (default PHP hanya 2M untuk upload). |
| Waktu | Zona waktu aplikasi dan koneksi database diset sesuai institusi, misalnya `Asia/Jakarta`. |
| Tampilan | Responsif, nyaman di ponsel terutama untuk presensi. Bahasa Indonesia. |
| Performa | Daftar dipaginasi, hindari N+1 dengan eager loading. |

Target jumlah pengguna serentak, uptime, dan jadwal backup belum ditentukan.

## 9.1 Ketentuan UI

### Arah visual

Aplikasi ini memakai bahasa visual **institusional yang tenang**: rapi, jelas, dan dapat dipercaya, tetapi tidak kaku atau terasa jadul. Tujuannya membuat dosen, mahasiswa, dan admin langsung paham harus klik apa tanpa perlu belajar antarmuka. Hindari dua sisi ekstrem: tampilan korporat kaku yang semua kotaknya sama, dan tampilan "AI generated" yang penuh dekorasi tanpa fungsi.

Dial desain: **ENERGY 1 / RHYTHM 1 / MOTION 1**. Satu fokus utama per halaman, ritme halaman konsisten, animasi hanya perubahan status saat interaksi. Tidak ada efek dekoratif yang berdiri sendiri.

### Aturan desain

| Area | Ketentuan |
|---|---|
| Struktur | Satu judul halaman, satu aksi utama, lalu konten. Gunakan pola yang sama di seluruh halaman: daftar, detail, formulir. Jangan menyusun halaman dari template generik seperti hero + kartu + testimoni + FAQ. |
| Kerangka aplikasi | Sidebar kiri permanen lebar 256px (`w-64`) berisi identitas "SiaKuliah", periode aktif, navigasi per role, dan grup kelas yang bisa dibuka-tutup. Di layar kecil sidebar jadi drawer lewat header atas. Area kerja fleksibel dengan konten terpusat `max-w-6xl` (mahasiswa `max-w-5xl`), padding `p-6 lg:p-8`. Navigasi dikelompokkan: "Umum" (Dashboard, Kalender Akademik), lalu "Administrasi" untuk admin atau "Detail Mata Kuliah" untuk dosen/mahasiswa. Item aktif memakai latar pastel blue dengan teks `on-pastel-blue`; item lain abu-abu dengan hover `surface-container-low`. |
| Skala spasi | Kelipatan 4px/8px: `gutter-xs` 4, `gutter-sm` 8, `gutter-md` 16, `gutter-lg` 24, `gutter-xl` 32, `section` 40, `page-margin` 24. Jarak antar bagian konsisten di semua halaman. |
| Radius & elevasi | Tombol dan input `8px`, kartu dan tabel `12px`, modal/panel ringkasan `16px`, pill dan avatar `full`. Border 1px `outline-variant`. Kartu datar di atas latar; `shadow-sm` hanya untuk dropdown dan modal yang melayang. |
| Tipografi skala | `display-lg` 36/44 (mobile 28/36), `headline-lg` 28/36, `headline-md` 22/28, `title-lg` 18/26, `title-md` 16/24, `body-lg` 16/24, `body-md` 14/20, `body-sm` 12/16, `label-lg` 14/20, `label-md` 12/16, `label-sm` 11/14. Judul memakai `Plus Jakarta Sans` weight 600-700; body dan label `Instrument Sans` weight 400-600. |
| Tombol | Aksi utama: latar `light-primary`, teks putih, `px-4 py-2.5`, radius 8px, hover `opacity-90`, fokus ring 2px `light-primary` dengan offset. Aksi sekunder: latar putih, border `outline-variant`, hover `surface-container-low`. Aksi destruktif (Tutup Sesi, Keluar): teks `on-pastel-red`, hover latar `pastel-red`. Ikon `Material Symbols Outlined` hanya jika mempercepat pengenalan aksi, `aria-hidden="true"`. |
| Tabel | Header latar `surface-container-low`, label `label-md` warna `on-surface-variant`, baris dipisah `divide-y divide-outline-variant`, hover baris `surface-container-low`. Kolom aksi di kanan (`text-right`). Sel teks multi-baris pakai `align-top`. Tabel dibungkus `overflow-x-auto` hanya jika kolom benar-benar tidak muat; prioritas utama tetap tanpa scroll horizontal di ponsel. |
| Form | Label selalu terlihat di atas input (`flex flex-col gap-1.5`), placeholder hanya contoh (`nama@kampus.ac.id`), bukan pengganti label. Input `px-3.5 py-2.5`, border `outline-variant`, fokus `border-light-primary` + `ring-2 ring-pastel-blue`. Error tampil dekat field dan di ringkasan atas. Satu tombol submit utama per form. |
| Badge status | Pill `rounded-full px-2.5 py-0.5`, `label-sm`, pasangan pastel + teks eksplisit: Open (green), Closed/Nonaktif (surface-container), Hadir (green), Tidak Hadir (red), Belum dinilai (yellow), Sudah dipublikasikan (green), Aktif (green), Dosen (blue), Mahasiswa (green), Admin (yellow). Warna tidak pernah jadi satu-satunya penanda. |
| Kalender | Grid tujuh kolom, header hari `label-md`, sel `min-h-20`, tanggal hari ini border 2px `light-primary`. Event pill dipotong (`truncate`) dengan warna: akademik/perkuliahan blue, UTS/pengumuman yellow, UAS/deadline tugas red, sesi presensi green. Legenda warna tampil di atas grid. Daftar "Kegiatan hari ini" di samping grid pada desktop. |
| Presensi | Banner sesi Open menonjol di atas daftar: status pill, batas waktu `tabular-nums`, judul pertemuan, jumlah hadir, dan tombol aksi. Tombol "Hadir" mahasiswa `px-6 py-3` (target sentuh besar), umpan balik "Kehadiran tercatat!" langsung tampil. Daftar semester memakai tabel dengan kolom Pertemuan, Tanggal & Batas Waktu, Status, Hadir, Aksi. |
| Dashboard | Angka nyata dalam kartu ringkasan tiga kolom (`md:grid-cols-3`), label `label-md`, angka `display-lg tabular-nums`, ikon pastel di kanan. Di bawahnya panel shortcut dengan tombol aksi. Tanpa grafik, tanpa delta buatan, tanpa feed aktivitas. |
| Motion | Transisi warna/latar `120ms ease-out` untuk hover dan fokus; masuk/keluar permukaan `200ms cubic-bezier(0.2,0,0,1)` / `150ms cubic-bezier(0.3,0,1,1)`. Tanpa animasi masuk, pulse, float, atau parallax. `prefers-reduced-motion` menonaktifkan transisi. |
| Tipografi | Dua keluarga sans-serif: `Plus Jakarta Sans` untuk judul (`font-display`, `font-headline`, `font-title`) dan `Instrument Sans` untuk body, label, dan tabel (`font-body`, `font-label`). Angka (NIM/NIDN, tanggal, nilai, jumlah) pakai `tabular-nums` pada font yang sama. Dilarang monospace. Hierarki lewat ukuran dan ketebalan, bukan warna atau huruf kapital berlebihan. Teks bahasa Indonesia. |
| Warna | Palet terang: latar `#F7F9FC`, kartu `#FFFFFF`, teks `#1E293B`, border `#CBD5E1`. Aksen institusional biru `#1E4E8C` hanya untuk aksi utama, navigasi aktif, dan fokus. Empat pasangan pastel (blue `#DCEBFE`/`#143D6B`, green `#DCFCE7`/`#14532D`, yellow `#FEF3C7`/`#78350F`, red `#FEE2E2`/`#7F1D1D`) **hanya** untuk badge status, pill kalender, dan highlight ringkasan—bukan dekorasi latar. Teks pada pastel harus memakai warna `on-pastel-*` yang berpasangan. Jangan pakai gradien biru-ungu, neon, hitam murni, atau pastel sebagai latar halaman. |
| Komponen | Kartu hanya untuk informasi yang memang berdiri sendiri. Tabel untuk daftar data. Form input dengan label terlihat, placeholder bukan pengganti label. Radius konsisten dan tidak semua elemen berbentuk pil. |
| Ikon | Pakai `Material Symbols Outlined` secara konsisten untuk navigasi dan aksi. Ikon wajib `aria-hidden="true"` bila bersampingan dengan teks. Jangan pakai ikon dekoratif generik (sparkle, petir, robot, berlian) atau ikon tanpa teks penjelas. |
| Status | Gunakan teks status yang jelas, misalnya "Open", "Closed", "Belum dinilai", "Sudah dipublikasikan". Warna boleh mendukung, tetapi teks tetap jadi sumber informasi. |
| Grafik | Dashboard berupa angka dan shortcut, tanpa grafik (A6). Angka hanya dari data nyata. |
| Responsif | Tampilan nyaman di ponsel, terutama alur presensi. Tombol "Hadir" mudah dijangkau, teks tidak keluar dari wadah, tidak ada scroll horizontal. |
| Aksesibilitas | Kontras teks minimal WCAG AA. Setiap elemen interaktif bisa dicapai dengan keyboard dan punya indikator fokus yang terlihat. |
| Konten | Tidak ada statistik, testimoni, atau klaim buatan. Gunakan data nyata atau kosongkan bagian tersebut. |

### Keadaan tampilan

Setiap halaman yang menampilkan data wajib punya tiga keadaan:

- **Kosong**: ada pesan jelas dan, jika relevan, aksi untuk membuat data pertama.
- **Memuat**: indikator saat data atau aksi sedang diproses.
- **Gagal**: pesan error yang menjelaskan masalah dan langkah berikutnya.

### Dilarang

- Gradien, glow, glassmorphism, background grid, atau dekorasi lain tanpa alasan fungsional.
- Kartu identik berulang tanpa hierarki informasi.
- Tombol atau tautan yang tidak melakukan apa-apa.
- Teks abu-abu muda di atas latar abu-abu, atau teks putih di atas gradien terang.
- Ikon generik, badge "AI Powered"/"New"/"Secure" tanpa fungsi nyata.
- Tampilan gelap sebagai default tanpa alasan identitas atau kebutuhan pengguna.
- Meniru tampilan produk populer tertentu.

### Sumber desain

Spesifikasi visual ini mengikuti mockup dan design system di folder `UI-design/`:

- `siakuliah_lms_design_system.md` — token warna, tipografi, spasi, radius, dan motion.
- `01._login/` sampai `18._mahasiswa_nilai_kelas/` — sticker sheet HTML per halaman (`code.html`) untuk pola sidebar, header, tabel, form, badge, kalender, dan presensi.
- `prd_7dc8db.md` — salinan PRD yang dipakai sebagai acuan mockup.

Mockup memakai Tailwind CDN dengan konfigurasi token di atas. Implementasi Blade memakai token yang sama lewat Tailwind v4. Nama produk di UI: **SiaKuliah**. Bahasa: Bahasa Indonesia.

## 10. Acceptance Criteria Kunci

| ID | Skenario | Hasil yang diharapkan |
|---|---|---|
| AC-01 | Membuka halaman registrasi | 404 |
| AC-02 | Akun nonaktif login | Ditolak |
| AC-03 | Dosen membuka kelas dosen lain lewat URL | 403 |
| AC-04 | Mahasiswa mengunduh materi kelas yang tidak diikuti | 403 |
| AC-05 | Menekan "Hadir" dua kali | Hanya satu catatan tersimpan |
| AC-06 | Presensi pada sesi Closed | Ditolak |
| AC-07 | Membuka sesi kedua saat masih ada sesi Open | Ditolak |
| AC-08 | Upload file lebih dari 5 MB | Ditolak dengan pesan jelas |
| AC-09 | Tugas esai dengan 11 pertanyaan | Ditolak |
| AC-10 | Submit setelah deadline | Ditolak |
| AC-11 | Mahasiswa melihat tugas yang dinilai tetapi belum dipublikasikan | Nilai tidak tampil |
| AC-12 | Admin mencoba menilai tugas | 403 |
| AC-13 | Dosen membuat tugas | Deadline muncul di kalender mahasiswa kelas itu |
| AC-14 | Dosen mengubah event buatan Admin | 403 |

## 11. Di Luar Scope

Pilihan ganda, kuis, penilaian otomatis, feedback teks, revisi tugas terstruktur, presensi foto/GPS/QR/biometrik, video conference, live streaming, registrasi mandiri, impor massal, SIAKAD/KRS/KHS/transkrip, analitik, integrasi pihak ketiga, notifikasi (email, WhatsApp, SMS, push), aplikasi native, laporan kustom, editor layout, multi-tenant, migrasi data, dan fitur AI.

## 12. Tahapan Pengembangan

| Tahap | Cakupan | Selesai jika |
|---|---|---|
| M1 Fondasi | Setup, Fortify, Spatie, manajemen pengguna | AC-01, AC-02 lulus |
| M2 Kelas | Periode, mata kuliah, kelas, peserta | AC-03 lulus |
| M3 Pembelajaran | Materi, presensi | AC-04 sampai AC-07 lulus, AC-08 untuk materi |
| M4 Tugas | Tugas, submission, penilaian | AC-08 sampai AC-12 lulus |
| M5 Rilis | Kalender, dashboard, uji menyeluruh, deployment | AC-13, AC-14 dan seluruh AC lulus |
