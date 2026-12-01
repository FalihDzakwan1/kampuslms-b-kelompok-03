### Nama : Falih Dzakwan

#### NIM : 10241028

---

# MINGGU 15 — Integrasi Proyek dan Perapian Akhir

Laporan praktikum Minggu 15 ini mendokumentasikan kegiatan **READ, BREAK, FIX, BUILD**, dan **Checkpoint Minggu 15** pada proyek **KampusLMS** oleh Kelompok B-03 (*Indriani Anwar*, *Fatika Rizki Syahada*, *Elsya Nur Aulia Handayani*, dan *Falih Dzakwan*), dengan fokus pada integrasi menyeluruh tanpa penambahan fitur di luar lingkup dan kesiapan presentasi UAS.

---

## BAGIAN 1: READ — Membaca Kode Anggota Lain (45 Menit)

### 1. Sesi Silang Baca Kode (Berpasangan)
Pada sesi Minggu 15, saya berpasangan dengan **Elsya Nur Aulia Handayani (`10241026`)** secara bergantian:
* **Fitur yang saya jelaskan ke Elsya:** Arsitektur notifikasi asinkron dari controller ke queue listener (`AssignmentPublished`, `GradeGiven`, `SendAssignmentNotification` dengan *chunking* 100 mahasiswa, serta endpoint `/notifications/poll`).
* **Fitur yang saya pelajari dari Elsya:** **Konfigurasi Worker Produksi (`supervisord.conf` & `Dockerfile`), Mekanisme Polling Lonceng Navbar (`resources/views/components/layout.blade.php`), serta Penanganan Error & Empty State (`resources/views/errors/`)**.

---

### 2. Alur Fitur yang Dipelajari (Siap Dijelaskan Saat UAS)

#### A. Penjagaan Background Queue Worker di Produksi (`supervisord.conf` & `Dockerfile`)
Di lingkungan lokal, worker dijalankan manual via `php artisan queue:work`. Agar antrean notifikasi di server produksi Railway tidak berhenti saat container menyala ulang, Elsya mengonfigurasi **Supervisor** di dalam container Docker (`php:8.4-apache`) untuk menjalankan dua proses utama sekaligus:
1. **`[program:apache2]`** (`apache2-foreground`) — melayani seluruh request HTTP web & REST API aplikasi.
2. **`[program:laravel-worker]`** (`php /var/www/html/artisan queue:work database --sleep=3 --tries=3 --max-time=3600`) — berjalan dengan `numprocs=2`, `autostart=true`, dan `autorestart=true`. Jika salah satu proses worker berhenti atau mencapai batas waktu `3600` detik, Supervisor otomatis menyalakannya kembali agar job notifikasi di tabel `jobs` tidak menumpuk.

#### B. Polling AJAX Lonceng Notifikasi pada Navbar (`resources/views/components/layout.blade.php`)
Agar mahasiswa dan dosen menerima pembaruan notifikasi tanpa me-refresh halaman:
1. Script JavaScript di `layout.blade.php` memanggil `fetchNotifs()` saat halaman dimuat dan mengulanginya setiap **8 detik** (`setInterval(fetchNotifs, 8000)`) ke route `GET /notifications/poll`.
2. Respons JSON (`unread_count` dan `notifications`) memperbarui badge angka merah pada ikon lonceng (dibatasi tampilan `99+` bila melebihi 99) serta merender isi dropdown secara dinamis melalui `renderNotifs()`.
3. Setiap item di dropdown mengarah ke `/notifications/{id}/open` (`NotificationController@open`), yang menandai `read_at` dan melakukan validasi URL tujuan agar hanya redirect ke rute/host internal yang aman (*anti-Open Redirect*).
4. Tombol **Tandai dibaca** mengirimkan request `POST` ke `/notifications/mark-as-read/all` dengan header `X-CSRF-TOKEN`, lalu langsung memanggil ulang `fetchNotifs()`.

#### C. Halaman Error Kustom & Empty State (`resources/views/errors/`)
Untuk menjaga konsistensi tampilan saat pengguna menemui kondisi gagal, disiapkan empat halaman error statis mandiri (`403.blade.php`, `404.blade.php`, `419.blade.php`, dan `500.blade.php`) dengan gaya visual seragam dan tombol kembali tanpa membocorkan stack trace ke pengguna.

---

### 3. Pertanyaan Lanjutan Hasil Tanya Jawab
1. **Apa risiko menjalankan `numprocs=2` pada `laravel-worker` jika satu kelas berisi ribuan mahasiswa?**  
   Karena `SendAssignmentNotification` melakukan *chunking* 100 mahasiswa per iterasi dalam satu job `ShouldQueue`, dua worker paralel aman mengambil job berbeda secara bersamaan (misalnya notifikasi tugas baru dan notifikasi nilai keluar sekaligus) tanpa berebut baris `jobs` yang sama berkat mekanisme *database row locking* Laravel. Namun bila satu job gagal terus hingga `tries=3` habis, job dipindahkan ke `failed_jobs` dan perlu diperiksa lewat `php artisan queue:failed`.
2. **Apa dampak polling setiap 8 detik jika tab browser dibiarkan terbuka berjam-jam di sisi klien?**  
   Jika sesi login pengguna berakhir (`401`/`302` ke `/login`), pengecekan `if (!res.ok) return;` pada `fetchNotifs()` mencegah error JS beruntun di konsol, tetapi request tetap dikirim setiap 8 detik. Ke depan, polling dapat dijeda otomatis menggunakan `document.hidden` (Page Visibility API) saat tab tidak aktif agar beban server produksi lebih hemat.

---

## BAGIAN 2: BREAK — Uji Ketahanan dalam Kondisi Tidak Nyaman (40 Menit)

Hasil pemeriksaan ketahanan aplikasi pada 8 kondisi ekstrem sesuai Modul 15.3:

| # | Skenario Uji | Kondisi & Mekanisme Kode di KampusLMS | Hasil Pengamatan |
|:-:|:---|:---|:---|
| **1** | `migrate:fresh` tanpa seeder, lalu buka seluruh halaman daftar | Halaman daftar (`courses`, `materials`, `assignments`, `submissions`, `notifications`, `users`, `enrollments`) memakai `@if(...->count()) ... @else` dengan ikon dan teks arahan (plus tombol aksi di daftar materi & tugas). | **Lolos.** Tidak ada halaman kosong melompong atau error null; pengguna langsung paham data belum tersedia. |
| **2** | Buat mata kuliah tanpa mahasiswa, lalu buka rekap nilai | Di `CourseController@show` baris 118–121 (dosen) dan baris 144–151 (mahasiswa), rata-rata hanya dihitung saat `$graded->isNotEmpty()` / `$totalGraded > 0`; jika 0 nilainya `null` dan tampil `-`. | **Lolos.** Bebas dari galat *Division by Zero*. |
| **3** | Buat tugas dengan deadline kemarin, lalu coba kumpulkan | `SubmissionController@store` mengecek `now()->gt($assignment->due_at)` di server. Jika `allow_late = false`, request ditolak dengan flash `error`; jika `allow_late = true`, submission disimpan dengan `is_late = true`. | **Lolos.** Penolakan dan label status *"Terlambat"* konsisten di tampilan mahasiswa maupun dosen. |
| **4** | Judul mata kuliah 200 karakter & nama berkas sangat panjang | Sel tabel dibatasi `truncate` dan `max-w-[...]` sehingga teks panjang terpotong dengan elipsis tanpa mendorong lebar tabel. | **Lolos.** Tata letak kartu dan kolom tabel tetap utuh. |
| **5** | Akses aplikasi dari layar HP (360px–412px) | Tabel data dibungkus kontainer `overflow-x-auto` / `.course-table-wrapper`, sedangkan grid kartu dashboard responsif (`grid-cols-1 md:grid-cols-2 lg:grid-cols-4`). | **Lolos.** Tabel bisa digeser horizontal tanpa merusak lebar halaman. |
| **6** | Akses `/dashboard` atau rute privat langsung tanpa login | Kelompok rute terproteksi dibungkus middleware `auth` pada `routes/web.php` baris 80. | **Lolos.** Tamu langsung dialihkan (`302`) ke `/login`, bukan error 500. |
| **7** | Ubah `APP_TIMEZONE` lalu periksa tampilan tanggal | Default konfigurasi `config/app.php` memakai `env('APP_TIMEZONE', 'Asia/Jakarta')` dan tampilan tanggal memakai Carbon `translatedFormat('d M Y, H:i')`. | **Lolos.** Seluruh jadwal deadline dan waktu submit bergeser seragam mengikuti zona waktu aktif. |
| **8** | Matikan queue worker lalu kumpulkan tugas / beri nilai | `AssignmentPublished` dan `GradeGiven` memicu listener `ShouldQueue` ke tabel database `jobs`. | **Lolos.** Aksi dosen/mahasiswa tetap cepat selesai tanpa hang; notifikasi tertunda sementara di tabel `jobs` dan terkirim otomatis begitu worker menyala lagi. |
