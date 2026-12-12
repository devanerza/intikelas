# Task List: LMS Perguruan Tinggi (Paket Standard)

Sumber: `PRD.md` v1.0. Status PRD masih menunggu konfirmasi 8 asumsi (A1-A8).

## Catatan awal

- Konfirmasi A1-A8 sebelum mulai M1. Asumsi yang belum dikunci: struktur periode, status presensi, aturan deadline, format file, kelas paralel, dashboard tanpa grafik, hosting, dan tidak ada notifikasi.
- Empat item di luar dokumen scope tapi masuk kebutuhan: nomor induk (NIM/NIDN), nonaktifkan akun, wajib ganti password pertama kali, nilai 0-100. Pastikan semua masuk implementasi dan acceptance test.
- Satu instalasi, satu database, satu institusi. Tidak ada `tenant_id`.
- Setiap akun tepat satu role. Pakai `syncRoles()`. Jangan pakai `Gate::before` yang meloloskan Admin untuk semua aksi.

## M1 Fondasi

Selesai jika: AC-01, AC-02 lulus.

- [ ] Setup proyek Laravel 13 + PHP 8.4, Blade, MySQL 8 InnoDB `utf8mb4`, zona waktu `Asia/Jakarta`.
- [ ] Konfigurasi PHP: `upload_max_filesize` minimal 6M, `post_max_size` minimal 8M.
- [ ] Install dan konfigurasi `laravel/fortify`: hanya `Features::updatePasswords()`, login/logout via Blade, `Fortify::loginView()`, `Fortify::authenticateUsing()`.
- [ ] Nonaktifkan registrasi mandiri dan reset password via email. Hapus migration two-factor bawaan Fortify.
- [ ] Buat field `users`: `identity_number`, `is_active`, `must_change_password`.
- [ ] Middleware: tolak login akun `is_active = false`, akhiri sesi aktif saat akun dinonaktifkan, paksa ganti password saat `must_change_password = true` (login pertama dan setelah reset oleh Admin).
- [ ] Rate limit login: 5 percobaan per menit per email dan IP (AUTH-06).
- [ ] Install `spatie/laravel-permission` v8, jalankan migration, definisi permission dan role `admin`, `dosen`, `mahasiswa` sesuai tabel hak akses.
- [ ] Seeder / perintah Artisan untuk membuat admin pertama (USR-05).
- [ ] Admin membuat dan mengubah akun dosen serta mahasiswa (USR-01).
- [ ] Admin menetapkan satu role per akun; role terkunci saat akun sudah punya data akademik (USR-02).
- [ ] Admin menonaktifkan akun tanpa menghapus permanen (USR-03).
- [ ] Daftar pengguna: pencarian nama, email, nomor induk; filter per role; paginasi (USR-04).
- [ ] Halaman registrasi tidak tersedia, hasil 404 (AC-01).
- [ ] Uji akun nonaktif ditolak saat login (AC-02).

## M2 Kelas

Selesai jika: AC-03 lulus.

- [ ] Migration sesuai DDL bagian 8.2, urutan foreign key dijaga.
- [ ] `academic_periods`: kelola periode, satu periode aktif, `active_marker` unique. Ganti periode aktif: nonaktifkan lama + aktifkan baru dalam satu transaksi.
- [ ] `courses`: kelola kode dan nama mata kuliah, kode unik (CLS-02).
- [ ] `course_classes`: buat kelas dengan mata kuliah, periode, nama kelas, satu dosen pengampu; validasi `lecturer_id` ber-role `dosen` (CLS-03).
- [ ] `class_student`: masukkan dan keluarkan mahasiswa; `removed_at` menandai keluar; data presensi dan tugas lama tetap tersimpan; validasi `student_id` ber-role `mahasiswa` (CLS-04).
- [ ] Policy/scope: dosen hanya lihat kelas diampu, mahasiswa hanya lihat kelas diikuti, admin lihat semua (CLS-05).
- [ ] Cegah hapus kelas yang sudah punya aktivitas: presensi, materi, tugas, peserta, atau event (CLS-06).
- [ ] Uji dosen buka kelas dosen lain lewat URL mendapat 403 (AC-03).

## M3 Pembelajaran

Selesai jika: AC-04 sampai AC-07 lulus, AC-08 untuk materi.

### Presensi

- [ ] Dosen buka sesi presensi: judul, `opened_at` otomatis (ATT-01).
- [ ] Database + aplikasi: maksimal satu sesi Open per kelas via `open_class_id` unique dan validasi (ATT-02).
- [ ] Mahasiswa klik "Hadir" sekali per sesi selama sesi Open (ATT-03).
- [ ] Check-in dalam satu transaksi: `lockForUpdate()` baris sesi, cek `closed_at` masih NULL, cek mahasiswa masih terdaftar (ATT-03, ATT-06).
- [ ] Dosen tutup sesi; sesi Closed tidak bisa dibuka lagi (ATT-04).
- [ ] Rekap presensi: dosen per kelas, mahasiswa milik sendiri, admin semua kelas (ATT-05).
- [ ] Mahasiswa baru masuk setelah sesi ditutup tidak dihitung pada sesi itu (ATT-06).
- [ ] Uji double check-in hanya satu catatan (AC-05), check-in sesi Closed ditolak (AC-06), buka sesi kedua saat masih Open ditolak (AC-07).

### Materi

- [ ] Dosen unggah materi: judul, deskripsi, satu file (MAT-01).
- [ ] Validasi file `mimes:pdf,docx,pptx,xlsx,jpg,jpeg,png,zip` dan `max:5120` (A4, bagian 9).
- [ ] Simpan file di disk privat dengan nama acak; simpan `file_path`, `original_name`, `mime_type`, `file_size`; constraint `file_size <= 5242880`.
- [ ] Dosen ubah judul/deskripsi dan hapus materi beserta filenya (MAT-02).
- [ ] Download lewat controller yang menjalankan Policy: anggota kelas dan Admin boleh, pengguna lain 403 (MAT-03).
- [ ] Uji upload lebih dari 5 MB ditolak dengan pesan jelas (AC-08), mahasiswa non-anggota download materi mendapat 403 (AC-04).

## M4 Tugas

Selesai jika: AC-08 sampai AC-12 lulus.

- [ ] Dosen buat tugas: judul, instruksi, jenis `essay` atau `file`, deadline (ASG-01).
- [ ] Tugas esai: 1 sampai 10 pertanyaan, validasi `position` 1-10 dan minimal 1 pertanyaan (ASG-02, bagian 8.3).
- [ ] Jenis tugas dan pertanyaan terkunci setelah ada submission (ASG-03).
- [ ] Mahasiswa kirim jawaban teks (esai) atau satu file, boleh ubah sampai deadline (ASG-04).
- [ ] Validasi server: waktu server belum melewati `due_at`; isi sesuai jenis tugas; `assignment_question_id` milik tugas yang sama (ASG-05, bagian 8.3).
- [ ] File submission: format dan batas 5 MB sama seperti materi.
- [ ] Uji submit setelah deadline ditolak (AC-10), tugas esai 11 pertanyaan ditolak (AC-09), upload lebih dari 5 MB ditolak (AC-08).
- [ ] Dosen beri nilai 0-100 per submission hanya setelah deadline lewat (ASG-06).
- [ ] Dosen publikasi nilai per tugas; sebelum publikasi mahasiswa tidak melihat nilai (ASG-07).
- [ ] Perubahan nilai setelah publikasi langsung terlihat (ASG-08).
- [ ] Deadline tidak bisa diubah setelah nilai dipublikasikan (ASG-09).
- [ ] Policy: hanya dosen pengampu yang menilai dan melihat submission/nilai; Admin tidak boleh menilai atau melihat nilai (AC-12).
- [ ] Uji mahasiswa melihat tugas dinilai tapi belum dipublikasikan: nilai tidak tampil (AC-11).

## M5 Rilis

Selesai jika: AC-13, AC-14, dan seluruh AC lulus.

### Kalender Akademik

- [ ] Admin kelola semua event: `akademik`, `perkuliahan`, `uts`, `uas`, `pengumuman` (CAL-01).
- [ ] Dosen hanya buat event `perkuliahan` untuk kelasnya dan kelola buatannya sendiri (CAL-02).
- [ ] Deadline tugas dan sesi presensi tampil otomatis dari tabel sumber, bukan disalin (CAL-03).
- [ ] Event tanpa kelas tampil untuk semua; event kelas hanya untuk anggota kelas dan Admin (CAL-04).
- [ ] Tampilan bulanan dan daftar kegiatan hari ini (CAL-05).
- [ ] Uji dosen buat tugas: deadline muncul di kalender mahasiswa kelas itu (AC-13).
- [ ] Uji dosen ubah event buatan Admin mendapat 403 (AC-14).

### Dashboard

- [ ] Admin: jumlah dosen, mahasiswa, kelas pada periode aktif; shortcut buat akun dan kelas. Tanpa grafik (A6).
- [ ] Dosen: kelas diampu, sesi masih Open, submission belum dinilai.
- [ ] Mahasiswa: kelas diikuti, presensi Open, tugas mendekati deadline.

### Kualitas & deployment

- [ ] CSRF aktif, output Blade di-escape dengan `{{ }}`, validasi via Form Request, otorisasi di setiap route.
- [ ] Daftar dipaginasi, eager loading untuk hindari N+1.
- [ ] Tampilan responsif, nyaman di ponsel terutama presensi, bahasa Indonesia.
- [ ] Terapkan ketentuan UI bagian 9.1 PRD: dial ENERGY 1 / RHYTHM 1 / MOTION 1, satu fokus per halaman, hierarki jelas, palet 2-3 warna netral + 1 aksen, tanpa dekorasi generik.
- [ ] Setiap halaman data punya keadaan kosong, memuat, dan gagal.
- [ ] Cek kontras WCAG AA, navigasi keyboard, indikator fokus, dan tidak ada scroll horizontal di ponsel.
- [ ] Uji menyeluruh seluruh AC-01 sampai AC-14.
- [ ] Deployment sesuai ketentuan komersial (A7, di luar PRD).

## Acceptance Criteria (ringkasan)

| ID | Skenario | Hasil |
|---|---|---|
| AC-01 | Buka halaman registrasi | 404 |
| AC-02 | Akun nonaktif login | Ditolak |
| AC-03 | Dosen buka kelas dosen lain lewat URL | 403 |
| AC-04 | Mahasiswa download materi kelas tak diikuti | 403 |
| AC-05 | Klik "Hadir" dua kali | Satu catatan |
| AC-06 | Presensi sesi Closed | Ditolak |
| AC-07 | Buka sesi kedua saat masih ada Open | Ditolak |
| AC-08 | Upload file lebih dari 5 MB | Ditolak, pesan jelas |
| AC-09 | Tugas esai 11 pertanyaan | Ditolak |
| AC-10 | Submit setelah deadline | Ditolak |
| AC-11 | Lihat nilai belum dipublikasikan | Nilai tidak tampil |
| AC-12 | Admin mencoba menilai tugas | 403 |
| AC-13 | Dosen buat tugas | Deadline muncul di kalender mahasiswa kelas itu |
| AC-14 | Dosen ubah event buatan Admin | 403 |

## Di luar scope

Pilihan ganda, kuis, penilaian otomatis, feedback teks, revisi tugas terstruktur, presensi foto/GPS/QR/biometrik, video conference, live streaming, registrasi mandiri, impor massal, SIAKAD/KRS/KHS/transkrip, analitik, integrasi pihak ketiga, notifikasi (email, WhatsApp, SMS, push), aplikasi native, laporan kustom, editor layout, multi-tenant, migrasi data, fitur AI.
