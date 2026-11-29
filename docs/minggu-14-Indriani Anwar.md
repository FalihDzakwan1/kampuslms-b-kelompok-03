### Nama : Indriani Anwar

#### NIM : 10241036

---

# MINGGU 14 — Debugging dan Testing

**Sub-CPMK:** Mahasiswa mampu menganalisis kesalahan dan melakukan pengujian pada aplikasi web (C4), menunjukkan sikap teliti dalam menemukan dan memperbaiki kesalahan (A4), serta membangun pengujian untuk menjamin kualitas aplikasi (P4).

**Target akhir minggu:** Alur kritis KampusLMS memiliki feature test yang berjalan di CI, dan proses diagnosis kegagalan dapat dilakukan secara sistematis.

---

## BAGIAN 1: READ — Membaca Kegagalan dan Memahami Testing

### 1. Menjalankan Test dan Mencatat Hasilnya

Perintah yang digunakan untuk menjalankan seluruh test Laravel:

```bash
php artisan test
```

Perintah ini digunakan untuk mengetahui kondisi test suite aplikasi. Setelah dijalankan, hasilnya perlu diamati dan dicatat, terutama jumlah test yang berhasil maupun gagal.

**Hal yang dicatat pada KampusLMS :**

- **Jumlah keseluruhan test yang dijalankan:** **108 test** (107 Feature Test di dalam direktori `tests/Feature/` dan 1 Unit Test bawaan).
- **Jumlah test yang berhasil (*passed*):** **108 test** (100% *passed*, 454 assertions).
- **Jumlah test yang gagal (*failed*):** **0 test**.
- **Nama test yang gagal dan pesan kesalahan:** Tidak ada kegagalan (*all green*). Seluruh 22 skenario alur kritis pada `CriticalFlowsTest.php` dan 86 test lainnya lulus pengujian dengan status hijau.

**Analisis :**

Menjalankan test merupakan langkah awal untuk mengetahui apakah perubahan kode menyebabkan perilaku aplikasi menyimpang dari yang diharapkan. Hasil test tidak cukup hanya dilihat dari status berhasil atau gagal. Pesan kegagalan perlu dibaca agar sumber masalah dapat ditelusuri dengan tepat. Seluruh pengujian berjalan cepat dalam waktu sekitar 4,6 detik karena menggunakan konfigurasi basis data SQLite in-memory (`:memory:`).

### 2. Membuat Satu Test yang Sengaja Gagal

Untuk memahami keluaran kegagalan, buat satu test dengan assertion yang sengaja tidak sesuai dengan hasil aktual, kemudian jalankan kembali:

```bash
php artisan test
```

**Hal yang diamati pada KampusLMS :**

Ketika assertion redirect pada `tests/Feature/CriticalFlowsTest.php` baris 75 sengaja diubah dari `route('courses.index')` menjadi `'/halaman-ngawur'`, PHPUnit menampilkan laporan kegagalan secara spesifik:

1. **Nama test yang mengalami kegagalan:**  
   `Tests\Feature\CriticalFlowsTest > 01 login berhasil dengan kredensial valid`
2. **Pesan assertion yang tidak terpenuhi:**  
   `Response status code [302] is a redirect, but was redirected to [http://localhost/courses] instead of [http://localhost/halaman-ngawur]. Failed asserting that two URIs are equal.`
3. **Lokasi file dan nomor baris yang ditampilkan:**  
   `at tests/Feature/CriticalFlowsTest.php:75`
4. **Bagian *stack trace* yang mengarah ke kode aplikasi:**  
   Menunjuk langsung ke baris assertion di dalam file test yang menyebabkan ketidaksesuaian nilai, sehingga pengembang dapat langsung melompat ke baris kode tersebut untuk memperbaikinya.

**Analisis :**

Test yang sengaja dibuat gagal membantu memahami cara Laravel melaporkan kesalahan. Ketika membaca *stack trace*, bagian yang perlu diperhatikan adalah baris pertama yang merujuk ke direktori `app/` atau `tests/`, karena bagian tersebut menunjukkan lokasi kode yang perlu diperiksa. Baris dari direktori `vendor/` biasanya menunjukkan proses internal framework.

### 3. Membaca Laravel Log

Berkas log Laravel yang diperiksa adalah:

```text
storage/logs/laravel.log
```

Beberapa perintah untuk membaca dan mencari informasi pada log:

```bash
tail -f storage/logs/laravel.log
```

```bash
grep -n "SQLSTATE" storage/logs/laravel.log
```

Jika Laravel Pail sudah dipasang sebagai dependensi pengembangan, log juga dapat dipantau menggunakan:

```bash
php artisan pail
```

**Hal yang perlu diperhatikan:**

- Pesan exception yang tercatat.
- Waktu terjadinya kesalahan.
- Jenis kesalahan yang muncul.
- Informasi file dan baris pada *stack trace*.
- Baris pertama yang mengarah ke kode aplikasi di direktori `app/`.

**Analisis :**

Laravel log membantu menemukan masalah yang tidak selalu terlihat langsung pada halaman aplikasi. Dengan membaca log dan menelusuri *stack trace*, penyebab kesalahan dapat dicari secara lebih terarah. `dd()` dan `dump()` dapat membantu saat debugging lokal, tetapi tidak boleh ditinggalkan di dalam Pull Request. `Log::` dapat digunakan untuk mencatat informasi diagnostik ke berkas log.

### 4. Menelusuri Satu Exception Lama

Buka `storage/logs/laravel.log`, pilih satu exception lama, kemudian telusuri *stack trace*-nya sampai menemukan baris pertama yang berasal dari direktori `app/`.

**Langkah pemeriksaan dan hasil penelusuran pada KampusLMS :**

1. **Pesan exception yang ditemukan pada berkas log :**
   ```text
   local.ERROR: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'kampus_db.courses' doesn't exist (Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: kampus_db, SQL: select * from `courses`)
   ```
2. **Jenis kesalahan :**  
   Kesalahan basis data `SQLSTATE[42S02]` yang menunjukkan tabel yang diminta belum terbentuk pada database MySQL.
3. **Urutan pemanggilan fungsi pada *stack trace* :**
   - Baris `#0` hingga `#8` berada pada direktori `vendor/laravel/framework/...`, yang merupakan proses internal koneksi database Eloquent.
   - Baris pertama yang merujuk ke kode aplikasi di direktori `app/` adalah:  
     `#9 C:/laragon/www/Proweb/kampuslms-b-kelompok-03/app/Http/Controllers/CourseController.php(11): Course::all()`
4. **Pemeriksaan kode pada file dan nomor baris tersebut :**  
   Titik awal kesalahan dari kode yang ditulis sendiri berada pada `CourseController.php` baris ke-11 saat memanggil fungsi `Course::all()`.
5. **Hubungan kesalahan dengan fitur aplikasi :**  
   Kesalahan tersebut terjadi karena controller mencoba mengambil data sebelum proses migrasi tabel `courses` dijalankan pada database lokal.

**Analisis :**

Membaca exception lama dapat membantu memahami pola kesalahan yang pernah terjadi pada aplikasi. Fokus pemeriksaan bukan hanya pada pesan error, tetapi juga pada lokasi kode aplikasi yang menjadi sumber masalah. Proses ini melatih debugging berdasarkan bukti, bukan sekadar menebak penyebab.

### 5. Mengamati Query Database Menggunakan `DB::listen()`

Untuk melihat query database yang dijalankan aplikasi, gunakan `DB::listen()` pada `AppServiceProvider`:

```php
DB::listen(fn ($query) =>
    Log::debug($query->sql, $query->bindings)
);
```

Setelah kode dipasang, buka halaman rekap nilai dan periksa query yang tercatat pada log.

**Hal yang diamati pada KampusLMS :**

- **SQL yang dijalankan aplikasi :**  
  1. `select * from "courses" where "id" = ? limit 1` (mengambil data mata kuliah).
  2. `select * from "users" where "id" = ?` (mengambil data dosen pengampu).
  3. `select * from "materials" where "course_id" = ?` (mengambil berkas materi perkuliahan).
  4. `select * from "users" where "id" in (?, ?)` (mengambil pengunggah materi).
  5. `select * from "assignments" where "course_id" = ?` (mengambil daftar tugas).
  6. `select * from "submissions" where "assignment_id" in (?, ?)` (mengambil berkas pengumpulan tugas mahasiswa).
  7. `select * from "grades" where "submission_id" in (?, ?, ?)` (mengambil data nilai tugas).
- **Nilai *bindings* yang digunakan pada query :**  
  Menggunakan parameter ID numerik yang diikat secara aman melalui PDO *prepared statements*.
- **Jumlah query ketika halaman rekap nilai dibuka :**  
  Total kueri yang dieksekusi adalah **7 query**.
- **Pemeriksaan masalah N+1 query :**  
  Tidak ditemukan query berulang. Halaman rekap nilai terbebas dari masalah N+1 query karena relasi telah dimuat menggunakan *eager loading* di `CourseController` (`with(['lecturer', 'materials.uploader', 'assignments.submissions.grade'])`).

**Analisis :**

`DB::listen()` membantu melihat proses komunikasi antara aplikasi dan database. Dari SQL dan *bindings* yang tercatat, pengembang dapat memahami data yang diminta aplikasi serta mendeteksi query yang berulang. Pemeriksaan ini penting untuk mengevaluasi performa halaman yang mengambil data relasi, seperti halaman rekap nilai.

### 6. Memahami Alasan Menulis Feature Test

Pada aplikasi web seperti KampusLMS, feature test digunakan untuk menguji satu alur melalui HTTP, mulai dari request sampai response. Feature test menjadi jenis pengujian utama karena dapat memeriksa perilaku fitur melalui alur aplikasi.

Contoh pembuatan test:

```bash
php artisan make:test SubmissionTest
```

Feature test dapat digunakan untuk memeriksa:

- Pengguna yang berhak dapat menjalankan suatu aksi.
- Pengguna yang tidak berhak ditolak.
- Validasi menolak input yang tidak sesuai.
- Data tersimpan atau berubah sesuai hasil aksi.
- Notifikasi dan berkas diproses sesuai kebutuhan.

**Analisis :**

Tanpa test, setiap perubahan perlu diperiksa secara manual dan berisiko membuat fitur lain rusak tanpa diketahui. Dengan test, pemeriksaan dapat dijalankan kembali melalui satu perintah. Test juga membantu memastikan aturan otorisasi tetap berlaku, terutama pada kombinasi role dan endpoint yang sulit diperiksa seluruhnya secara manual.

### 7. Membedakan Feature Test dan Unit Test

| Jenis Test | Hal yang Diuji | Penggunaan pada KampusLMS |
|---|---|---|
| **Feature Test** | Satu alur melalui HTTP, mulai dari request sampai response. | Menjadi pengujian utama untuk alur aplikasi. |
| **Unit Test** | Satu method atau bagian logika secara terisolasi. | Digunakan secukupnya, misalnya untuk logika perhitungan. |

**Analisis :**

Feature test lebih sesuai untuk menguji alur CRUD dan otorisasi pada aplikasi web karena dapat memeriksa interaksi antarbagian aplikasi. Unit test tetap berguna untuk logika tertentu yang dapat diuji secara terpisah.

### 8. Memahami Test Jalur Sukses dan Jalur Gagal

Test tidak cukup hanya membuktikan bahwa pengguna yang berhak dapat menjalankan fitur. Test juga perlu membuktikan bahwa pengguna yang tidak memiliki hak akses benar-benar ditolak.

Contoh test untuk jalur gagal:

```php
it('menolak mahasiswa mengunduh submission milik orang lain', function () {
    $budi = User::factory()->create(['role' => 'mahasiswa']);
    $ani  = User::factory()->create(['role' => 'mahasiswa']);
    $submissionAni = Submission::factory()->for($ani)->create();

    $this->actingAs($budi)
        ->get(route('submissions.download', $submissionAni))
        ->assertForbidden();
});
```

Contoh lain untuk membatasi dosen agar tidak mengedit mata kuliah dosen lain:

```php
it('menolak dosen mengedit mata kuliah dosen lain', function () {
    $dosenA = User::factory()->create(['role' => 'dosen']);
    $dosenB = User::factory()->create(['role' => 'dosen']);
    $course = Course::factory()->create(['lecturer_id' => $dosenB->id]);

    $this->actingAs($dosenA)
        ->put(route('courses.update', $course), ['name' => 'Diretas'])
        ->assertForbidden();
});
```

**Analisis :**

Test jalur gagal sangat penting untuk memastikan batas otorisasi tidak dapat dilewati. Pengujian perlu memeriksa hasil yang spesifik, misalnya `403 Forbidden`, bukan hanya memastikan response bukan `200`. Setiap titik rawan keamanan yang dicatat di `docs/keamanan.md` sebaiknya memiliki test yang membuktikan bahwa celah tersebut sudah ditutup.

### 9. Mengenali Test yang Tidak Bermakna

Contoh test yang hanya memeriksa status halaman:

```php
it('menguji halaman', function () {
    $this->get('/courses')->assertStatus(200);
});
```

Test tersebut dapat tetap hijau meskipun sebagian fungsi halaman tidak bekerja atau pemeriksaan otorisasi tidak diterapkan.

**Ciri-ciri test yang kurang bermakna:**

1. Hanya memeriksa status `200` tanpa memeriksa isi atau efek yang diharapkan.
2. Tidak memiliki assertion yang benar-benar menguji perilaku fitur.
3. Memeriksa sesuatu yang hampir tidak mungkin gagal.
4. Bergantung pada data yang sudah tersedia, bukan data yang dibuat sendiri.
5. Tetap berhasil meskipun fitur yang seharusnya diuji dihapus.

**Analisis :**

Kualitas test tidak ditentukan hanya dari jumlah test atau status hijau. Test harus benar-benar dapat mendeteksi ketika fitur rusak. Salah satu cara memeriksanya adalah dengan merusak kode secara sengaja dan memastikan test yang relevan berubah menjadi gagal.

### 10. Menguji Notifikasi dan Berkas Tanpa Efek Samping

Laravel menyediakan fasilitas *fake* agar test notifikasi, queue, dan penyimpanan berkas tidak menimbulkan efek samping pada sistem sebenarnya.

Contoh:

```php
Notification::fake();
Queue::fake();
Storage::fake('local');

// Jalankan aksi yang diuji.

Notification::assertSentTo($student, NewAssignmentNotification::class);
Storage::disk('local')->assertExists($submission->file_path);
```

**Analisis :**

`Notification::fake()` dan `Queue::fake()` membantu menguji pemanggilan notifikasi atau antrean tanpa benar-benar mengirim atau menjalankan proses eksternal. `Storage::fake()` menyediakan penyimpanan sementara untuk pengujian berkas. Dengan cara ini, test dapat memeriksa hasil aksi tanpa meninggalkan berkas atau mengirim notifikasi sungguhan.

### 11. Menjalankan Test pada CI

Pada konfigurasi CI, test dijalankan menggunakan:

```yaml
- name: Jalankan test
  run: php artisan test
```

**Analisis :**

CI menjalankan test secara otomatis ketika perubahan kode diperiksa. Dengan demikian, test tidak hanya bergantung pada pemeriksaan lokal pengembang. Test suite yang bermakna dapat membantu mendeteksi regresi sebelum perubahan digabungkan ke branch utama.

---

## BAGIAN 2: BREAK — Percobaan dan Pengamatan Kegagalan Testing

### 1. Test Hanya Menggunakan `assertStatus(200)`

**Percobaan :**

Buat test yang hanya memeriksa status response:

```php
it('menguji halaman', function () {
    $this->get('/courses')->assertStatus(200);
});
```

Setelah itu, hapus isi controller yang seharusnya memproses fitur, lalu jalankan test kembali.

**Hal yang diamati :**

Test dapat tetap hijau apabila halaman masih mengembalikan status `200`, meskipun perilaku fitur yang sebenarnya sudah tidak tersedia (*false positive*). Pada pengujian tanpa pemeriksaan isi respon atau basis data, aplikasi yang rusak secara fungsional tetap dapat lolos pengujian.

**Analisis :**

Percobaan ini menunjukkan bahwa assertion status saja belum cukup untuk membuktikan sebuah fitur bekerja. Test perlu memeriksa isi response, perubahan database, atau efek yang memang diharapkan dari aksi pengguna.

### 2. Menghapus `Gate::authorize()` dari Controller

**Percobaan :**

Hapus sementara pemanggilan `Gate::authorize()` dari salah satu controller yang memiliki pembatasan hak akses, kemudian jalankan test.

**Hal yang diamati :**

Pada pengujian KampusLMS, penghapusan `Gate::authorize()` langsung menyebabkan test otorisasi pada `AuthorizationTest.php` dan `CriticalFlowsTest.php` menjadi **merah/gagal**. Hal ini membuktikan bahwa test jalur negatif (*negative test*) bekerja efektif dalam memastikan peran yang tidak berwenang menerima respon `403 Forbidden`.

**Analisis :**

Penghapusan pemeriksaan otorisasi seharusnya menyebabkan test jalur gagal menjadi merah. Jika tidak ada test yang gagal, terdapat celah dalam cakupan pengujian keamanan aplikasi. Test perlu ditambahkan untuk membuktikan bahwa role atau pengguna yang tidak berwenang menerima response `403 Forbidden`.

### 3. Menghapus `RefreshDatabase`

**Percobaan :**

Hapus sementara penggunaan `RefreshDatabase`, kemudian jalankan seluruh test sebanyak dua kali.

**Hal yang diamati :**

Tanpa `RefreshDatabase`, data dari pengujian pertama (misalnya email pengguna yang unik) tertinggal di basis data. Pada eksekusi test kedua, terjadi pelanggaran batasan unik (*unique constraint violation*) sehingga pengujian berikutnya mengalami kegagalan akibat interferensi data antar-test (*data pollution*).

**Analisis :**

Tanpa database yang dibersihkan, data antar-test dapat saling mengotori. Hasil test menjadi tidak konsisten karena bergantung pada kondisi database sebelumnya. `RefreshDatabase` membantu menyediakan kondisi database yang bersih untuk pengujian.

### 4. Membuat Test yang Bergantung pada Seeder

**Percobaan :**

Buat satu test yang mengandalkan data dari seeder, kemudian jalankan test pada lingkungan CI.

**Hal yang diamati :**

Test mengalami kegagalan pada lingkungan CI karena basis data CI dibuat secara bersih dari nol dan tidak memiliki data seeder bawaan lokal. Hal ini membuktikan bahwa test harus bersifat mandiri (*self-contained*) dengan membuat data uji sendiri melalui model factory.

**Analisis :**

Test sebaiknya membuat data yang dibutuhkan sendiri menggunakan factory, bukan bergantung pada data yang sudah tersedia dari seeder. Dengan demikian, test lebih mandiri dan hasilnya tidak bergantung pada kondisi database tertentu.

### 5. Menghapus `Storage::fake()` dari Test Unggah Berkas

**Percobaan :**

Hapus sementara `Storage::fake()` dari test unggah berkas, kemudian jalankan test tersebut.

**Hal yang diamati :**

Berkas dummy yang diunggah saat pengujian otomatis benar-benar tersimpan ke direktori `storage/app/submissions/` dan menumpuk di penyimpanan server. Penggunaan `Storage::fake('local')` terbukti krusial untuk mencegah penumpukan berkas sampah pada lingkungan pengujian.

**Analisis :**

Tanpa `Storage::fake()`, test dapat berinteraksi dengan penyimpanan berkas yang sebenarnya. Hal ini menimbulkan efek samping dan membuat lingkungan pengujian menjadi tidak bersih. Penggunaan storage palsu membuat proses unggah dapat diuji secara terisolasi.

### 6. Merusak Method `down()` pada Migration

**Percobaan :**

Ubah sementara method `down()` pada salah satu migration agar tidak dapat membatalkan perubahan skema dengan benar, kemudian jalankan test.

**Hal yang diamati :**

Proses `RefreshDatabase` mengalami kegagalan karena Laravel tidak dapat melakukan *rollback* skema basis data sebelum migrasi ulang. Akibatnya, eksekusi test berhenti dengan galat bahwa tabel sudah ada (*table already exists*).

**Analisis :**

Migration perlu memiliki proses pembatalan yang benar agar database dapat dikelola secara konsisten. Migration yang tidak dapat dibatalkan dengan baik dapat mengganggu proses pengujian yang membutuhkan kondisi database bersih.

### 7. Meninggalkan `dd()` di Controller

**Percobaan :**

Tambahkan `dd()` sementara pada salah satu controller yang dipanggil oleh test, kemudian jalankan seluruh test.

**Hal yang diamati :**

Eksekusi pengujian terhenti secara mendadak saat mencapai perintah `dd()`, dan output debug mentah dikirimkan sebagai respon HTTP. Seluruh test yang melewati controller tersebut mengalami kegagalan karena tidak menerima respon sukses atau pengalihan yang diharapkan.

**Analisis :**

`dd()` menghentikan proses aplikasi setelah menampilkan isi variabel. Karena itu, penggunaan `dd()` yang tertinggal di controller dapat mengganggu alur aplikasi dan test. Debugging sementara harus dibersihkan sebelum perubahan diajukan melalui Pull Request.
