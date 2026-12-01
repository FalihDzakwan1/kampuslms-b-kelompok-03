### Nama : Falih Dzakwan

#### NIM : 10241028

---

# MINGGU 14 — Debugging dan Testing

Laporan praktikum Minggu 14 ini disusun berdasarkan modul pembelajaran ([06-modul-minggu-13-16.md](file:///c:/Users/ASUS/Documents/Mata%20Kuliah/Semester%206/Proweb/Modul/06-modul-minggu-13-16.md#L337)) serta melengkapi bagian **BUILD Minggu 14** bersama Kelompok 03 (*Indriani Anwar*, *Fatika Rizki Syahada*, dan *Elsya Nur Aulia Handayani*).

---

## BAGIAN 1: READ — Baca Kegagalan dan Jejak Sistem

### 1. Eksekusi `php artisan test` dan Jumlah Test
Pengujian seluruh suite aplikasi dijalankan melalui terminal pada direktori repositori `kampuslms-b-kelompok-03`:
```bash
php artisan test
```
* **Hasil Eksekusi Aktual:**
  * **Unit Test (`tests/Unit/`):** 1 test (`ExampleTest`)
  * **Feature Test (`tests/Feature/`):** 107 test (`AuthorizationTest` 22, `CriticalFlowsTest` 22, `DeploymentHardeningTest` 4, `ExampleTest` 1, `FileSizeDisplayTest` 5, `FlashMessageTest` 5, `MaterialAssignmentAccessTest` 21, `NotificationQueueTest` 14, `PaginationAndDashboardCacheTest` 4, `PerformanceOptimizationTest` 5 — total seluruh assertion: **453 assertions**)
  * **Total:** **108 passed (453 assertions)** — 100% lulus tanpa failure maupun deprecation warning.

### 2. Membaca Keluaran Kegagalan PHPUnit
Ketika sebuah assertion pada feature test tidak terpenuhi, PHPUnit menampilkan:
1. Header `FAILED <TestClass> > <test name>` beserta ringkasan perbedaan antara *Expected* dan *Actual* (misalnya kode status HTTP `403` vs `200`, atau target URL `assertRedirect`).
2. Baris penunjuk lokasi tepat pada berkas test (`at tests/Feature/<NamaTest>.php:<nomor_baris>`), disertai cuplikan kode dan tanda panah (`➜`) pada assertion yang gagal. Dengan begitu, diagnosa langsung tertuju ke baris berkas uji yang bermasalah tanpa harus menelusuri seluruh `vendor/`.

### 3. Penelusuran Stack Trace di `storage/logs/laravel.log`
Pada pemeriksaan historis berkas log aplikasi (`storage/logs/laravel.log` baris 493–520), ditemukan pencatatan exception nyata berikut:
```text
[previous exception] [object] (Illuminate\Database\LazyLoadingViolationException(code: 0):
Attempted to lazy load [course] on model [App\Models\Assignment] but lazy loading is disabled.
at .../vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php:610)
[stacktrace]
#0 .../vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php(569): Illuminate/Database/Eloquent/Model->handleLazyLoadingViolation('course')
#1 .../vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php(494): Illuminate/Database/Eloquent/Model->getRelationValue('course')
#2 .../vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php(2427): Illuminate/Database/Eloquent/Model->getAttribute('course')
#3 .../app/Policies/AssignmentPolicy.php(66): Illuminate/Database/Eloquent/Model->__get('course')
```
* **Baris Pertama yang Menyebut Kode di `app/`:** Frame **`#3 app/Policies/AssignmentPolicy.php(66)`**.
* **Interpretasi Teknis:** Frame `#0`–`#2` adalah mekanisme internal framework (`vendor/laravel/...`) yang melempar `LazyLoadingViolationException`. Titik pemicu di kode proyek ada pada frame `#3` saat `AssignmentPolicy` membaca relasi `$assignment->course` untuk mengecek `lecturer_id` pada halaman yang memanggil `@can('update', $assignment)` tanpa eager loading `course` sebelumnya.

### 4. Pemantauan Query SQL pada Halaman Rekap Nilai (`DB::listen()` / Query Log)
Pada `app/Providers/AppServiceProvider.php`, proteksi performa `Model::preventLazyLoading(! $this->app->isProduction())` aktif di lingkungan pengembangan/pengujian. Selain itu, pengukuran query menggunakan `DB::enableQueryLog()` (dan pola serupa `DB::listen()` untuk mencatat SQL ke `laravel.log`) pada halaman rekap nilai (`dosen.courses.show` dan `mahasiswa.courses.show`) diverifikasi dalam `PerformanceOptimizationTest::test_halaman_rekap_nilai_berjalan_di_bawah_15_query`:
* Controller melakukan eager loading pada relasi `lecturer`, `materials.uploader`, dan `assignments.submissions.grade` sehingga jumlah kueri tetap berada di bawah ambang **15 query** (dan halaman katalog `courses.index` diuji tidak melebihi **5 query** untuk 10 mata kuliah beserta count materi dan tugas).

---

## BAGIAN 2: BREAK — Tujuh Percobaan Kegagalan

Ringkasan tujuh percobaan pengujian sesuai panduan Modul 14.3 untuk membuktikan risiko konfigurasi pengujian yang keliru:

| # | Percobaan | Dampak yang Diamati | Pelajaran Teknis |
|:-:|:---|:---|:---|
| **1** | Menulis test yang hanya memeriksa `$this->get(...)->assertStatus(200)` lalu mengosongkan logika controller | **Test tetap hijau (false positive)** meskipun fitur dan datanya rusak | `assertStatus(200)` saja tidak membuktikan kebenaran respons; test harus memverifikasi konten (`assertSee`/`assertDontSee`) atau perubahan database (`assertDatabaseHas`). |
| **2** | Menghapus `Gate::authorize()` dari controller otorisasi lalu menjalankan suite test | Test jalur negatif di `AuthorizationTest` / `CriticalFlowsTest` menjadi **merah (gagal 403 expected, 200 received)** | Jika menghapus `Gate::authorize()` tidak membuat satu pun test merah, artinya endpoint tersebut belum terjaga otomatis terhadap celah IDOR/otorisasi. |
| **3** | Menghapus trait `RefreshDatabase` lalu menjalankan test suite dua kali | Data dummy test sebelumnya tertinggal dan memicu **error duplikasi/kontaminasi data antar test** | `RefreshDatabase` mengisolasi tiap test agar idempotent dan bersih sebelum skenario berikutnya berjalan. |
| **4** | Menulis test yang bergantung pada data seeder tertentu (`Course::find(1)`) di CI | **Gagal di CI** karena database test baru (`:memory:` atau DB kosong) tidak selalu identik dengan data lokal | Setiap test wajib membuat prasyarat datanya sendiri via Model Factory (`User::factory()`, `Course::factory()`). |
| **5** | Menghapus `Storage::fake('local')` pada test unggah berkas | Berkas dummy hasil test **benar-benar menumpuk di folder `storage/app/`** | `Storage::fake('local')` menjaga sistem berkas disk tetap bersih selama eksekusi test lokal maupun CI. |
| **6** | Merusak method `down()` pada salah satu berkas migrasi | **`RefreshDatabase` / `migrate:refresh` gagal** (seperti insiden MySQL Error 1553 pada `idx_materials_course_created`) | Migrasi wajib *reversible* agar reset database di pengujian maupun CI selalu berhasil. |
| **7** | Meninggalkan `dd()` pada controller lalu menjalankan test | Eksekusi PHP **terhenti mendadak**, menyebabkan request test berikutnya tidak mendapatkan respons HTTP valid | `dd()` dan `dump()` dilarang masuk PR; gunakan `Log::info()` agar pencatatan tetap masuk berkas log tanpa memutus respons. |

---