### Nama : Fatika Rizki Syahada
#### NIM : 10241030

---
## Minggu 15 Integrasi Proyek dan Perapian Akhir

---

### READ — Baca Kode Anggota Lain (45 Menit)

Pada sesi Minggu 15 ini, saya berpasangan dengan **Indriani Anwar (`10241036`)** secara bergantian (bertukar peran):
1. **Indri menjelaskan ke saya** fitur yang ia tulis: **Caching Statistik Dashboard (`app/Services/DashboardCacheService.php`)**, lalu saya bertanya sampai bisa menjelaskan ulang alurnya sendiri tanpa bantuan Indri.
2. **Bertukar peran — Saya menjelaskan ke Indri** alur fitur **Pengumpulan Tugas & Rekap Nilai per Mata Kuliah** (`SubmissionController` & `CourseController@show`), termasuk mekanisme `updateOrCreate` dan validasi batas waktu (*deadline*).

---

#### 1. Alur Fitur yang Saya Pelajari dari Indri (Siap Dijelaskan Saat UAS)

**Caching Statistik Global Dashboard (`app/Services/DashboardCacheService.php`):**
* **Masalah Sebelumnya:** Setiap kali pengguna membuka halaman Dashboard, server harus menjalankan 6 query hitung (`COUNT(*)`) berulang-ulang ke database (jumlah mata kuliah, mata kuliah aktif, dosen, mahasiswa, materi, dan tugas). Kalau banyak pengguna membuka dashboard bersamaan, database jadi kerja keras menghitung angka yang sama terus-menerus.
* **Solusi (`getGlobalStats()`):** Indri membungkus 6 query hitung tersebut menggunakan `Cache::remember()`:
  ```php
  return Cache::remember(self::CACHE_KEY_GLOBAL_STATS, self::CACHE_TTL_SECONDS, function () {
      return [
          'total_courses' => Course::count(),
          'active_courses' => Course::where('status', 'active')->count(),
          'total_lecturers' => User::where('role', 'dosen')->count(),
          'total_students' => User::where('role', 'mahasiswa')->count(),
          'total_materials' => Material::count(),
          'total_assignments' => Assignment::count(),
          'cached_at' => now()->toIso8601String(),
      ];
  });
  ```
* **Cara Kerja:** Saat pertama kali dibuka, hasilnya dihitung sekali lalu disimpan di cache selama **1 jam (`3600` detik)**. Pengunjung berikutnya yang membuka dashboard langsung mengambil angka dari cache tanpa menyentuh database.
* **Auto-Invalidation (`clearGlobalStats()`):** Supaya angka di dashboard tidak basi kalau ada data baru, method `DashboardCacheService::clearGlobalStats()` (`Cache::forget(...)`) otomatis dipanggil saat mata kuliah, materi, atau tugas ditambah, diubah, atau dihapus.

---

#### 2. Pertanyaan yang Belum Terjawab & Diskusi Lanjutan

Dari sesi tanya jawab bersama Indri, ada dua hal yang dicatat sebagai bahan diskusi lanjutan:

1. **Bagaimana jika data pengguna (`User`) ditambah atau dihapus oleh Admin, apakah cache statistiknya ikut di-reset otomatis?**  
   Saat ini `clearGlobalStats()` sudah otomatis dipanggil saat data `Course`, `Material`, dan `Assignment` berubah (dan diuji di `PaginationAndDashboardCacheTest`). Jika Admin menambah/menghapus dosen atau mahasiswa di `UserController`, angka `total_lecturers` dan `total_students` perlu dipastikan ikut di-reset atau menunggu masa berlaku cache 1 jam habis.
2. **Apa yang terjadi kalau cache driver di server tiba-tiba dibersihkan manual?**  
   Tidak ada error yang muncul. `Cache::remember()` cukup menghitung ulang 6 angka tersebut sekali dari database, lalu menyimpannya lagi ke cache untuk 1 jam berikutnya.

---

### BUILD — Perapian Akhir (Bagian 4–6)

Melanjutkan pekerjaan integrasi, empty state, dan halaman error kustom (Bagian 1–3), saya menyelesaikan tahap perapian akhir pada Bagian 4–6:

1. **Konsistensi Bahasa, Istilah, Format Tanggal, dan Pesan (Poin 4):**
   * Menyeragamkan zona waktu default aplikasi di `config/app.php` menjadi `env('APP_TIMEZONE', 'Asia/Jakarta')` dan `env('APP_LOCALE', 'id')` agar seluruh tampilan waktu dan nama bulan/hari berbahasa Indonesia berjalan serentak.
   * Menyeragamkan format tampilan tanggal pada view Blade (`resources/views/assignments/show.blade.php`, `resources/views/submissions/show.blade.php`, dan `resources/views/users/show.blade.php`) agar konsisten menggunakan `translatedFormat('d M Y, H:i')` (dan `translatedFormat('d M Y')` untuk tanggal tanpa jam).
   * Memverifikasi seluruh flash message controller (`->with('success', ...)` / `->with('error', ...)`) dan seluruh tombol hapus (`@method('DELETE')`) sudah konsisten berbahasa Indonesia, berwarna merah, dan memiliki dialog konfirmasi `confirm()`.

2. **Pembersihan Kode dengan Laravel Pint & Audit Kode Mati (Poin 5):**
   * Menjalankan audit pencarian `dd()`, `dump()`, `console.log()`, `TODO`, dan `FIXME` di `app/`, `resources/`, `routes/`, dan `config/` (hasil bersih: 0 temuan tertinggal).
   * Memverifikasi daftar 98 route aktif melalui `php artisan route:list --except-vendor` (seluruh route aktif terpakai).
   * Menjalankan `./vendor/bin/pint` untuk merapikan standar penulisan kode PHP (PSR-12 / Laravel preset) di seluruh proyek.

3. **Pembaruan `README.md` Lengkap dan Jujur (Poin 6):**
   * Memperbarui tabel **Anggota & Pembagian Tugas** di `README.md` agar jumlah commit (`Indri6`: 133, `FalihDzakwan1`: 117, `elsyanrr`/`Elsyanrr`: 85, `Fatika`/`Fatika Rizki Syahada`: 57) dan rincian kontribusi cocok 100% dengan `git shortlog -sn --all`.
   * Melengkapi bagian **Fitur (Wajib & Diferensiasi)**, **Teknologi**, **Instalasi Lokal**, **Deployment**, dan **Struktur Dokumentasi (`docs/`)**.

---

### Catatan Singkat untuk UAS
* **Fitur Indri (`DashboardCacheService`):** Dashboard tidak mengulang 6 query `COUNT(*)` setiap kali dibuka karena hasilnya disimpan di `Cache::remember` selama 1 jam (`3600` detik) dan otomatis di-reset (`Cache::forget`) saat data mata kuliah, materi, atau tugas berubah.
* **Perapian Akhir (Build 4–6):** Zona waktu diseragamkan ke `Asia/Jakarta` (`id`), format tanggal seragam di seluruh view, kode dirapikan dengan Laravel Pint tanpa debug code tertinggal, dan `README.md` disinkronkan dengan `git shortlog`.
