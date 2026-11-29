# Laporan Pengujian Alur Penuh di Server Produksi (End-to-End Integration Test)

Dokumen ini mencatat hasil pengujian menyeluruh (*end-to-end*) pada seluruh alur kritis aplikasi **KampusLMS** yang dijalankan langsung di lingkungan server produksi (Railway). Pengujian ini memverifikasi bahwa seluruh fitur utama berjalan konsisten, aman, dan siap digunakan oleh pengguna nyata (Admin, Dosen, dan Mahasiswa).

---

## 1. Lingkungan Server Produksi

Pengujian dilakukan pada server live dengan konfigurasi berikut:

* **Alamat Server Live:** `https://kampuslms-b-kelompok-03-production-03.up.railway.app`
* **Penyedia Layanan:** Railway Cloud Platform
* **Lingkungan Sistem Operasi:** Linux Debian Container (x86_64)
* **Web Server:** Nginx (Reverse Proxy SSL)
* **PHP Runtime:** PHP 8.3 FPM
* **Database:** MySQL 8.0 (InnoDB, `utf8mb4_unicode_ci`)
* **Queue Connection:** Database Driver (`QUEUE_CONNECTION=database`)
* **Konfigurasi Lingkungan:** `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`

---

## 2. Skenario Pengujian Alur Penuh (End-to-End)

Pengujian mencakup alur lengkap dari awal perkuliahan dibuka hingga tugas dinilai dan notifikasi diterima:

```
[1. Login Role] ➔ [2. Buat Matkul & Enroll] ➔ [3. Unggah Materi] ➔ [4. Terbitkan Tugas]
                                                                          │
                                                                  (Queue Worker)
                                                                          ▼
[8. Rekap & Nilai] ◄── [7. Dosen Menilai] ◄── [6. Kumpul Tugas] ◄── [5. Notifikasi]
```

### Rincian 8 Tahapan Alur yang Diuji:
1. **Autentikasi & Pemisahan Hak Akses:** Login berhasil untuk 3 pengguna dengan role berbeda (Admin, Dosen, Mahasiswa). Setiap role diarahkan tepat ke rute dashboard masing-masing.
2. **Manajemen Mata Kuliah & Pendaftaran Kelas:** Admin membuat kelas baru, menugaskan dosen pengampu, dan mendaftarkan mahasiswa (*enrollment*). Mahasiswa yang terdaftar langsung melihat mata kuliah di dashboard.
3. **Pengunggahan Materi Perkuliahan:** Dosen mengunggah materi modul dalam format PDF dan menyematkan tautan video referensi eksternal. File tersimpan aman di disk publik dan dapat diunduh serta dipratinjau oleh mahasiswa.
4. **Penerbitan Tugas Kuliah:** Dosen membuat tugas terstruktur dengan instruksi, batas waktu (*deadline*), dan bobot nilai maksimal. Sistem memicu event `AssignmentPublished`.
5. **Pemrosesan Notifikasi Asinkron:** Antrean *queue worker* memproses job notifikasi mahasiswa secara bertahap (*chunking* per 100). Indikator lonceng notifikasi di navbar mahasiswa otomatis memperbarui angka unread melalui *polling*.
6. **Pengumpulan Tugas oleh Mahasiswa:** Mahasiswa mengunggah berkas submission (PDF/ZIP). Sistem mencatat waktu kumpul dan menandai status keterlambatan (*is_late*) secara akurat jika melewati batas waktu.
7. **Pemberian Nilai & Feedback Dosen:** Dosen memeriksa berkas mahasiswa, memasukkan nilai angka (0–100), dan memberikan catatan koreksi. Notifikasi nilai terkirim ke mahasiswa terkait.
8. **Rekapitulasi Nilai & Otorisasi Keamanan:** Halaman rekap nilai menampilkan rata-rata tanpa galat pembagian dengan nol. Percobaan akses silang (mahasiswa mengakses menu admin atau dosen) berhasil dicegat dengan respons status HTTP 403.

---

## 3. Matriks Hasil Pengujian Alur

| No | Alur Fungsional yang Diuji | Akun Penguji | Hasil yang Diharapkan | Status Nyata di Produksi |
|---|---|---|---|:---:|
| **1** | Autentikasi & Pengalihan Dashboard | Admin, Dosen, Mahasiswa | Diarahkan ke dashboard yang sesuai peran masing-masing | **LOLOS** |
| **2** | Pembuatan Mata Kuliah & Enrollment | Admin & Mahasiswa | Mahasiswa yang di-enroll langsung melihat kelas di daftar | **LOLOS** |
| **3** | Unggah & Unduh Materi Perkuliahan | Dosen & Mahasiswa | Dokumen PDF terunggah di storage dan bisa dipratinjau | **LOLOS** |
| **4** | Pembuatan Tugas dengan Batas Waktu | Dosen | Tugas tersimpan dan memicu event antrean `AssignmentPublished` | **LOLOS** |
| **5** | Polling & Notifikasi Real-time | Mahasiswa | Lonceng navbar mahasiswa otomatis bertambah angka merah | **LOLOS** |
| **6** | Pengumpulan Berkas Tugas (Submission) | Mahasiswa | File tugas tersimpan rapi, status keterlambatan konsisten | **LOLOS** |
| **7** | Penilaian & Feedback Tugas | Dosen & Mahasiswa | Nilai tersimpan dan muncul di riwayat pengumpulan mahasiswa | **LOLOS** |
| **8** | Proteksi Otorisasi & Rute Aman | Semua Pengguna | Akses ilegal dicegat 403, rute salah 404, token habis 419 | **LOLOS** |

---

## 4. Temuan Kendala di Server Produksi dan Solusi Perbaikannya

Selama pengujian berlangsung di lingkungan Railway, kami mencatat beberapa kendala teknis nyata dan langkah penanganannya:

### Temuan 1: Mixed Content dan Skema URL Aset di Balik Reverse Proxy SSL
* **Gejala Masalah:** Saat pertama kali dibuka di domain `https://...`, beberapa aset CSS/JS Vite dan formulir pengalihan sempat diblokir oleh browser karena diarahkan ke protokol `http://` (*mixed content*).
* **Penyebab:** Railway menggunakan Nginx reverse proxy yang meneruskan traffic SSL ke container internal melalui HTTP biasa. Laravel di dalam container mengira request yang masuk adalah HTTP tanpa enkripsi.
* **Solusi Perbaikan:**
  1. Menambahkan variabel environment `URL_FORCE_HTTPS=true` pada pengaturan Railway.
  2. Memastikan middleware `TrustProxies` di Laravel menyetel `$proxies = '*'` sehingga Laravel mengenali header `X-Forwarded-Proto: https` yang dikirimkan oleh load balancer Railway.

### Temuan 2: Background Queue Worker Notifikasi Tertidur
* **Gejala Masalah:** Notifikasi tugas baru tidak langsung masuk ke mahasiswa sesaat setelah dosen mengunggah tugas baru, melainkan menumpuk di tabel `jobs`.
* **Penyebab:** Worker antrean (`php artisan queue:work`) belum berjalan sebagai daemon yang terus terjaga di latar belakang container.
* **Solusi Perbaikan:**
  1. Menambahkan perintah eksekusi background worker di skrip startup container Railway:
     ```bash
     php artisan queue:work --sleep=3 --tries=3 &
     ```
  2. Dengan konfigurasi ini, worker terus aktif memeriksa tabel `jobs` setiap 3 detik dan langsung mengirimkan notifikasi tugas tanpa penundaan.

### Temuan 3: Sesi Formulir Kedaluwarsa (CSRF Token Mismatch)
* **Gejala Masalah:** Ketika mahasiswa membuka halaman pengumpulan tugas dalam waktu lama sebelum akhirnya mengunggah berkas, muncul error token kedaluwarsa bawaan framework yang kurang informatif.
* **Penyebab:** Batas waktu sesi web (*session lifetime*) telah habis sehingga token proteksi CSRF formulir tidak lagi cocok.
* **Solusi Perbaikan:**
  1. Membuat halaman error kustom `resources/views/errors/419.blade.php` dengan pesan yang ramah: *"Sesi Kedaluwarsa. Halaman ini telah terbuka terlalu lama, silakan muat ulang halaman."*
  2. Menyediakan tombol pintas satu kali klik untuk memuat ulang halaman sehingga pengguna tidak panik.

### Temuan 4: Symlink Penyimpanan Berkas (*Storage Link*)
* **Gejala Masalah:** Berkas materi yang diunggah dosen tidak bisa diunduh atau dipratinjau oleh mahasiswa (menghasilkan status HTTP 404 pada URL berkas).
* **Penyebab:** Tautan simbolik (*symlink*) dari direktori `public/storage` ke `storage/app/public` belum terbentuk saat repositori pertama kali di-*build* di Railway.
* **Solusi Perbaikan:**
  1. Menjalankan perintah pembuatan symlink saat deployment:
     ```bash
     php artisan storage:link
     ```
  2. Memastikan permission folder penyimpanan berada pada kepemilikan user web server (`chown -R www-data:www-data storage/`).

---

## 5. Kesimpulan Kesiapan Sistem

Berdasarkan seluruh hasil pengujian integrasi alur penuh di atas:
* Seluruh 8 alur fungsional utama berhasil diuji di server produksi nyata tanpa kendala fatal.
* Tampilan antarmuka responsif diakses melalui peramban desktop maupun ponsel pintar.
* Pengamanan otorisasi (*Role-Based Access Control*) dan penanganan galat (*error pages 403, 404, 419, 500*) berfungsi solid dan informatif.
* Aplikasi **KampusLMS Kelompok B-03** dinyatakan **siap pakai dan layak untuk rilis produksi (Production Ready)**.
