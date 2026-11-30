### Nama : Indriani Anwar

#### NIM : 10241036

---

# MINGGU 15 — Integrasi Proyek dan Perapian Akhir

**Sub-CPMK:** Mahasiswa mampu mengevaluasi dan mengintegrasikan seluruh komponen aplikasi web menjadi sistem yang utuh (C4), menunjukkan sikap bertanggung jawab atas kualitas produk akhir (A5), serta membangun aplikasi web terintegrasi yang siap dipresentasikan (P4).

**Target akhir minggu:** KampusLMS utuh, rapi, terdokumentasi, dan siap dipresentasikan. Tidak ada fitur baru.

---

## BAGIAN 1: READ — Membaca Kode Anggota Lain

### 1. Pembagian Peran dan Sesi Silang Baca Kode

Pada sesi evaluasi Minggu 15, setiap anggota kelompok wajib mempelajari dan menguasai alur fitur yang dibangun oleh rekan sekelompoknya. Hal ini bertujuan agar setiap pengembang memahami arsitektur aplikasi secara menyeluruh dan memiliki kesiapan penuh untuk menjelaskan integrasi sistem pada evaluasi akhir / Ujian Akhir Semester (UAS).

Saya berpasangan dengan **Fatika Rizki Syahada (10241030)** secara bergantian:
- **Fitur yang saya jelaskan ke Fatika :** Caching Statistik Global Dashboard (`app/Services/DashboardCacheService.php`), mencakup strategi pembungkusan 6 kueri agregasi database dalam `Cache::remember()` selama 1 jam (3600 detik) dan mekanisme *auto-invalidation* (`Cache::forget()`) saat terjadi mutasi data mata kuliah, materi, atau tugas.
- **Fitur yang saya pelajari dari Fatika :** Alur Pengumpulan Tugas dan Rekap Nilai per Mata Kuliah (`app/Http/Controllers/SubmissionController.php` dan `app/Http/Controllers/CourseController.php:show`), mencakup validasi batas waktu objektif di server, penyimpanan berkas privat, mekanisme idempoten `updateOrCreate`, serta proteksi otorisasi pengunduhan berkas.

### 2. Alur dan Analisis Fitur yang Dipelajari

#### A. Validasi Batas Waktu dan Penolakan Keterlambatan (`SubmissionController@store`)
Evaluasi keterlambatan tugas dihitung secara objektif oleh server menggunakan waktu sistem `now()`, sehingga tidak dapat dimanipulasi melalui perubahan jam lokal pada peramban mahasiswa:
```php
$isLate = $assignment->due_at ? now()->gt($assignment->due_at) : false;
```
Apabila pengumpulan dilakukan melewati tenggat waktu dan pengajar menonaktifkan izin keterlambatan (`! $assignment->allow_late`), sistem secara otomatis menolak request dan mengembalikan pesan galat:
```php
if ($isLate && ! $assignment->allow_late) {
    return back()->with('error', 'Batas waktu pengumpulan telah lewat dan tugas ini tidak mengizinkan keterlambatan.');
}
```

#### B. Penyimpanan Berkas Privat dan Pengumpulan Ulang (`updateOrCreate`)
Berkas jawaban mahasiswa disimpan ke dalam direktori lokal privat (`storage/app/submissions/{assignment_id}/`), bukan pada folder publik, sehingga berkas tidak dapat diakses secara langsung oleh pihak luar melalui URL publik.

Untuk mencegah terjadinya duplikasi rekaman saat mahasiswa mengumpulkan ulang tugasnya sebelum dinilai, sistem menerapkan metode `updateOrCreate` berbasis kunci komposit `assignment_id` dan `user_id`. Berkas fisik lama yang tersimpan pada harddisk dihapus terlebih dahulu sebelum berkas baru disimpan:
```php
if ($existing && $existing->file_path && Storage::disk('local')->exists($existing->file_path)) {
    Storage::disk('local')->delete($existing->file_path);
}

Submission::updateOrCreate(
    [
        'assignment_id' => $assignment->id,
        'user_id' => auth()->id(),
    ],
    [
        'file_path' => $path,
        'original_name' => $uploadedFile->getClientOriginalName(),
        'file_size' => $uploadedFile->getSize(),
        'note' => $request->note,
        'submitted_at' => now(),
        'is_late' => $isLate,
    ]
);
```

#### C. Rekapitulasi Nilai per Mata Kuliah (`CourseController@show`)
Struktur data rekapitulasi nilai disajikan secara spesifik berdasarkan peran pengguna untuk mencegah kebocoran informasi (*information disclosure*):
- **Bagi Dosen Pengampu :** Menghitung total pengumpulan, jumlah berkas yang telah dinilai, dan nilai rata-rata kelas per tugas.
- **Bagi Mahasiswa :** Sistem menyaring data sehingga mahasiswa hanya dapat melihat baris tugas miliknya sendiri beserta status penilaian dan nilai rata-rata pribadinya.
- **Pencegahan Galat :** Perhitungan rata-rata nilai dilindungi oleh pengecekan `$graded->isNotEmpty()` atau `$totalGraded > 0`, sehingga aman dari potensi galat *Division by Zero*.

#### D. Proteksi Akses dan Unduhan Berkas Jawaban (`SubmissionPolicy@view`)
Aksi pengunduhan (`download`) dan pratinjau dokumen langsung di peramban (`preview`) dilindungi secara ketat oleh `SubmissionPolicy@view`. Hak akses hanya diberikan kepada:
1. Administrator sistem,
2. Dosen pengampu mata kuliah terkait, atau
3. Mahasiswa pemilik sah berkas submission tersebut.

Percobaan akses oleh mahasiswa lain maupun pengguna tanpa autentikasi secara konsisten menghasilkan respons status HTTP `403 Forbidden`.

### 3. Diskusi Teknis dan Pertanyaan Lanjutan

Berdasarkan analisis kode dan sesi diskusi bersama Fatika, dicatat dua topik teknis lanjutan:
1. **Mitigasi Kondisi Perlombaan (*Race Condition*) pada Detik Terakhir Batas Waktu :**  
   Jika mahasiswa memulai proses unggah berkas ukuran besar (5 MB) tepat beberapa detik sebelum batas waktu, terdapat kemungkinan request selesai diproses server setelah batas waktu terlewati akibat latensi jaringan. Untuk pengembangan lanjutan, sistem dapat mempertimbangkan toleransi waktu jaringan (*grace period*) singkat atau mencatat *timestamp* inisiasi pengunggahan yang divalidasi secara kriptografis.
2. **Abstraksi Logika Rekapitulasi ke Service Layer :**  
   Saat ini kalkulasi agregasi rekap nilai diproses langsung di controller memanfaatkan fungsi manipulasi koleksi Laravel. Jika di kemudian hari ditambahkan fitur ekspor transkrip PDF atau Excel, logika perhitungan rata-rata dan persentase kelulusan ini sebaiknya diekstrak ke dalam `GradeReportService` tersendiri agar logika bisnis tidak terduplikasi.

---

## BAGIAN 2: BREAK — Pengujian Ketahanan dalam Kondisi Ekstrem

Pengujian ketahanan (*break testing*) dilakukan untuk memastikan aplikasi tetap stabil, aman, dan tidak menampilkan galat fatal saat dijalankan dalam kondisi yang tidak ideal atau kondisi batas (*edge cases*).

### 1. Migrasi Bersih Tanpa Seeder (`migrate:fresh`)

**Percobaan :**  
Menjalankan migrasi basis data bersih tanpa data seeder (`php artisan migrate:fresh`), kemudian membuka seluruh halaman daftar aplikasi.

**Hal yang diamati :**  
Memeriksa penanganan kondisi kosong (*empty state*) pada tampilan Blade, apakah memicu *null pointer exception* (HTTP 500) atau menampilkan informasi yang memadai.

**Hasil Pengamatan pada KampusLMS :**  
Seluruh tampilan Blade menggunakan konstruksi `@forelse ... @empty`. Saat basis data dalam kondisi kosong, tidak terjadi *null pointer exception* maupun galat HTTP 500. Seluruh halaman menampilkan pesan informatif yang terarah (misalnya: *"Belum ada mata kuliah yang terdaftar"* atau *"Belum ada tugas aktif pada mata kuliah ini"*).

**Analisis :**  
Penerapan *empty state* yang terstruktur pada seluruh tabel menjamin antarmuka tetap informatif dan tidak membingungkan pengguna saat data belum tersedia.

### 2. Pemeriksaan Pembagian dengan Nol (*Division by Zero*)

**Percobaan :**  
Membuat mata kuliah baru tanpa mahasiswa terdaftar, kemudian membuka halaman rekapitulasi nilai.

**Hal yang diamati :**  
Memeriksa apakah fungsi perhitungan nilai rata-rata memicu galat pembagian dengan nol saat jumlah data bernilai 0.

**Hasil Pengamatan pada KampusLMS :**  
Pada `CourseController.php` (baris 119 dan 146) serta `SubmissionController.php` (baris 28), rata-rata nilai dihitung setelah memeriksa `$graded->isNotEmpty()` dan `$totalGraded > 0`. Jika data belum tersedia, sistem mengembalikan nilai `null` yang dirender sebagai tanda strip (`-`), sehingga aplikasi aman dari galat *Division by Zero*.

**Analisis :**  
Validasi ketersediaan data sebelum melakukan operasi pembagian agregasi merupakan keharusan untuk menjamin ketahanan sistem analitik.

### 3. Pengumpulan Tugas Melewati Batas Waktu (*Deadline Enforcement*)

**Percobaan :**  
Membuat tugas perkuliahan dengan batas waktu kemarin, kemudian mencoba mengumpulkan berkas pada dua kondisi: `allow_late = false` dan `allow_late = true`.

**Hal yang diamati :**  
Memeriksa konsistensi penolakan formulir dan pelabelan status keterlambatan di antarmuka.

**Hasil Pengamatan pada KampusLMS :**  
Ketika `allow_late = false`, pengiriman formulir langsung ditolak dengan pesan peringatan sesi flash. Ketika `allow_late = true`, berkas berhasil disimpan dengan penanda `is_late = true`, dan label peringatan merah *"Terlambat"* muncul secara konsisten pada antarmuka mahasiswa maupun dosen.

**Analisis :**  
Penegakan aturan batas waktu di sisi server memastikan integritas data akademik tidak dapat dimanipulasi oleh klien.

### 4. Penanganan Karakter Panjang dan Nama Berkas Ekstrem

**Percobaan :**  
Memasukkan judul mata kuliah sepanjang 200 karakter dan mengunggah berkas dengan nama file yang sangat panjang.

**Hal yang diamati :**  
Memeriksa apakah susunan tata letak tabel atau kartu informasi rusak akibat teks yang melebihi batas kontainer.

**Hasil Pengamatan pada KampusLMS :**  
Elemen tabel dan kartu antarmuka dibungkus utilitas Tailwind `truncate` dan batas lebar maksimal `max-w-[200px]`. Teks yang terlalu panjang secara otomatis dipotong dengan elipsis (`...`) tanpa merusak lebar kontainer maupun memecah tata letak grid.

**Analisis :**  
Penggunaan proteksi overflow berbasis CSS mencegah degradasi antarmuka saat pengguna memasukkan input data dengan panjang yang tidak wajar.

### 5. Aksesibilitas Tampilan pada Perangkat Seluler (*Mobile Viewport*)

**Percobaan :**  
Membuka seluruh halaman aplikasi pada viewport perangkat seluler dengan lebar 360px hingga 412px.

**Hal yang diamati :**  
Memeriksa apakah tabel data melebar keluar layar (*horizontal overflow*) dan merusak tampilan navigasi.

**Hasil Pengamatan pada KampusLMS :**  
Seluruh tabel rekapitulasi dan daftar data dibungkus dalam kontainer `<div class="overflow-x-auto">`. Tabel dapat digeser secara horizontal dengan lancar tanpa menyebabkan halaman utama melebar keluar layar perangkat seluler.

**Analisis :**  
Desain responsif yang adaptif memastikan aplikasi dapat digunakan dengan nyaman pada berbagai ukuran layar perangkat.

### 6. Akses Rute Terproteksi Tanpa Autentikasi

**Percobaan :**  
Mengakses rute internal seperti `/dashboard` atau `/courses` secara langsung pada peramban tanpa melakukan login terlebih dahulu.

**Hal yang diamati :**  
Memeriksa respon aplikasi apakah memicu galat otorisasi tidak tertangani atau mengarahkan ke halaman login.

**Hasil Pengamatan pada KampusLMS :**  
Seluruh rute internal dilindungi oleh middleware `auth`. Request tanpa sesi aktif dialihkan otomatis (HTTP 302) kembali ke rute `/login`, dengan menyimpan URL tujuan pada sesi untuk kenyamanan pengalihan setelah pengguna berhasil login.

**Analisis :**  
Penyaringan di lapisan middleware menjamin bahwa data akademik tidak dapat diakses tanpa sesi autentikasi yang sah.

### 7. Perubahan Konfigurasi Zona Waktu (`APP_TIMEZONE`)

**Percobaan :**  
Mengubah nilai `APP_TIMEZONE` pada file `.env` (misalnya dari WITA ke WIB), kemudian memeriksa representasi tanggal dan jam tugas.

**Hal yang diamati :**  
Memeriksa konsistensi tampilan waktu pengumpulan dan batas waktu tugas pada seluruh antarmuka.

**Hasil Pengamatan pada KampusLMS :**  
Seluruh waktu diformat secara seragam menggunakan pustaka Carbon dengan metode `translatedFormat('d M Y, H:i')`. Seluruh batas waktu dan jam pengumpulan menyesuaikan pergeseran jam secara serentak di semua halaman.

**Analisis :**  
Penyeragaman fungsi formatting tanggal berbasis zona waktu terpusat pada file konfigurasi menjamin konsistensi representasi waktu di seluruh modul.

### 8. Penonaktifan Queue Worker Latar Belakang

**Percobaan :**  
Menghentikan proses daemon queue worker (`supervisor` / `queue:work`), kemudian mempublikasikan tugas baru dan memberikan nilai pada submission.

**Hal yang diamati :**  
Memeriksa apakah aplikasi utama mengalami penurunan respons atau kegagalan saat worker dalam keadaan nonaktif.

**Hasil Pengamatan pada KampusLMS :**  
Aplikasi utama tetap merespons dengan cepat dan proses penyimpanan tugas/nilai berhasil dilakukan secara instan. Job pengiriman notifikasi tersimpan dengan aman pada tabel basis data `jobs`. Ketika worker dihidupkan kembali, seluruh notifikasi yang tertahan langsung diproses berurutan tanpa ada data yang hilang.

**Analisis :**  
Pemisahan proses notifikasi ke antrean latar belakang (*asynchronous queue*) menjamin ketahanan aplikasi utama dari gangguan atau kelambatan pemrosesan eksternal.

---

## BAGIAN 3: BUILD — Perapian Akhir dan Integrasi Sistem

Sebagai penanggung jawab Backend, Keamanan, dan Pengujian Sistem, kegiatan perapian akhir yang saya laksanakan meliputi:

### 1. Eliminasi N+1 Query dan Pelanggaran Lazy Loading
Menelusuri dan menyelesaikan potensi galat `LazyLoadingViolationException` pada `AssignmentController@index` dan `MaterialController@index`. Dengan menambahkan pemuatan eager loading eksplisit `->with('course')` dan `->with(['uploader', 'course'])`, seluruh kueri database pada modul tersebut dieksekusi dalam kompleksitas konstan O(1) tanpa memicu kebocoran kueri.

### 2. Penyusunan Feature Test Alur Kritis (22 Skenario)
Menyusun rangkaian pengujian fungsional terintegrasi pada `tests/Feature/CriticalFlowsTest.php` yang mencakup 22 skenario pengujian alur perkuliahan:
- **Autentikasi :** Verifikasi login valid, penolakan password salah, dan pengalihan tamu.
- **CRUD Mata Kuliah :** Verifikasi hak akses Admin dan penolakan keras bagi Dosen maupun Mahasiswa.
- **Enrollment :** Verifikasi pembatasan akses data hanya bagi mahasiswa terdaftar.
- **Materi Perkuliahan :** Pengunggahan berkas privat oleh dosen pengampu dan penolakan dosen lain.
- **Pengumpulan Tugas :** Pengujian submit berkas, penolakan saat melewati batas waktu (`allow_late = false`), dan penolakan mahasiswa tidak terdaftar.
- **Unduhan dan Pratinjau Berkas :** Isolasi dokumen dari akses mahasiswa lain dan pemberian izin bagi pemilik serta dosen pengampu.
- **Penilaian Tugas :** Input nilai oleh dosen pengampu dan penolakan dosen lain.
- **Notifikasi Asinkron :** Pemicuan event dan pengiriman notifikasi basis data saat tugas dipublikasikan serta saat nilai diberikan.

Seluruh 22 skenario alur kritis dan total **108 automated tests** pada repositori berhasil lulus pengujian dengan status hijau (100% *passed*).

### 3. Standarisasi Format Kode dan Penanganan Metadata PHPUnit 12
- Memperbarui penamaan method pengujian pada `MaterialAssignmentAccessTest.php` dari anotasi docblock usang (`/** @test */`) menjadi penamaan method deklaratif modern (`test_*`), sehingga kompatibel penuh dengan standar PHPUnit 12 tanpa menghasilkan warning deprecation.
- Menjalankan pembersihan gaya penulisan kode PHP di seluruh repositori menggunakan Laravel Pint untuk menjamin kepatuhan terhadap standar PSR-12.

### 4. Finalisasi Dokumentasi Teknis Sistem
Menuntaskan dan menyinkronkan seluruh dokumen teknis pada direktori `docs/`:
- `docs/api.md` : Kontrak spesifikasi REST API v1.
- `docs/keamanan.md` : Analisis RBAC, mitigasi IDOR, CSRF, XSS, dan security headers.
- `docs/performa.md` : Pengukuran kueri N+1, latensi caching dashboard, dan indeks database.
- `docs/deployment.md` : Arsitektur Docker, Supervisor worker, dan penanganan cloud Railway.
- `docs/debugging.md` : Laporan investigasi 3 bug teknis nyata sistem.
- `docs/integrasi.md` : Laporan hasil pengujian alur penuh 8 tahapan pada server produksi.
- `docs/testing.md` : Matriks pengujian otomatis dan alur verifikasi sistem.
- `docs/laporan-proyek.md` : Laporan proyek akhir 10 bab lengkap beserta bagian refleksi.

---

## BAGIAN 4: Ringkasan Evaluasi untuk UAS

1. **Pemahaman Fitur Fatika (Pengumpulan & Rekap Nilai) :**  
   Mahasiswa mengumpulkan berkas ke disk privat `local` menggunakan `updateOrCreate` untuk mencegah data ganda. Batas waktu divalidasi secara objektif di server (`now()->gt($due_at)`). Rekap nilai dihitung dengan fungsi agregasi yang dilindungi pengecekan data kosong guna mencegah galat *Division by Zero*, serta unduhan berkas diproteksi oleh `SubmissionPolicy@view` agar tidak dapat diakses pihak lain.

2. **Kontribusi Integrasi dan Perapian Akhir (Indriani Anwar) :**  
   Mengeliminasi masalah lazy loading pada daftar materi dan tugas, menyusun 22 skenario feature test terintegrasi pada `CriticalFlowsTest.php` (seluruh suite 108 tests hijau tanpa peringatan), merapikan kode dengan Laravel Pint, memvalidasi efisiensi caching dashboard, dan menyelesaikan seluruh dokumentasi teknis sistem di direktori `docs/`.
