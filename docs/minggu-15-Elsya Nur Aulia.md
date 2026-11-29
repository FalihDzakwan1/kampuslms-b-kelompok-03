# Catatan Individu Minggu - 15 - Elsya Nur Aulia Handayani (10241026)

## 15.3 Read → Break → Fix → Build

---

### READ — Baca kode anggota lain (45 menit)

Di sesi Minggu 15 ini, kami saling bertukar penjelasan kode agar setiap anggota paham alur fitur yang dibuat oleh teman sekelompoknya dan siap menjelaskannya saat Ujian Akhir Semester (UAS).

Saya berpasangan dengan **Falih Dzakwan** untuk mempelajari fitur yang ia buat: **Sistem Notifikasi Tugas dan Nilai (Event, Queue Worker, dan Polling Navbar)**.

---

#### 1. Alur Fitur yang Saya Pelajari dari Falih (Siap Dijelaskan Saat UAS)

Falih menjelaskan alurnya dari saat dosen menyimpan tugas sampai muncul di lonceng navbar mahasiswa:

1. **Dosen Simpan Tugas (`AssignmentController.php`):**
   * Saat dosen mempublikasikan tugas baru, controller cuma memanggil satu baris perintah event:
     ```php
     AssignmentPublished::dispatch($assignment);
     ```
   * Perintah ini cuma melempar info bahwa ada tugas baru, tanpa langsung mengirim notifikasi saat itu juga. Hasilnya, halaman dosen tidak macet (*loading* lama) dan tugas langsung tersimpan dalam hitungan milidetik.

2. **Diproses di Balik Layar oleh Worker (`SendAssignmentNotification.php`):**
   * Tugas mengirim notifikasi diserahkan ke antrean (*queue*) di latar belakang:
     ```php
     class SendAssignmentNotification implements ShouldQueue
     ```
   * Worker antrean mengambil mahasiswa per 100 orang (*chunking*):
     ```php
     $assignment->course->students()->chunk(100, function ($students) use ($assignment) {
         Notification::send($students, new NewAssignmentNotification($assignment));
     });
     ```
   * Tujuannya supaya memori RAM server tidak jebol kalau satu kelas isinya ada ratusan mahasiswa.

3. **Muncul Otomatis di Lonceng Navbar Mahasiswa (`NotificationController.php` & Blade):**
   * Data notifikasi disimpan rapi di tabel `notifications` database.
   * Di navbar website mahasiswa, ada script yang mengecek ke server setiap beberapa detik lewat URL:
     ```text
     GET /notifications/poll
     ```
   * Begitu ada tugas baru, angka merah di ikon lonceng mahasiswa langsung bertambah otomatis tanpa mahasiswa harus me-refresh halamannya.

---

#### 2. Pertanyaan yang Belum Terjawab & Diskusi Lanjutan

Dari sesi tanya jawab dengan Falih, ada 2 hal yang kami catat untuk pengembangan berikutnya:

1. **Gimana kalau antrean gagal kirim 3 kali berturut-turut?**  
   Sistem punya batas coba ulang 3 kali (`$tries = 3`). Kalau tetap gagal, datanya masuk ke tabel `failed_jobs`. Tapi saat ini belum ada pemberitahuan otomatis ke dosen kalau notifikasinya gagal terkirim, jadi admin masih harus mengecek manual lewat terminal.
2. **Apakah polling di navbar bikin server berat kalau mahasiswanya ribuan?**  
   Saat ini setiap browser mahasiswa mengirim request polling setiap beberapa detik. Kalau ada ribuan mahasiswa aktif bersamaan, request ke server bakal menumpuk. Solusi ke depannya bisa ditingkatkan memakai WebSocket agar lebih hemat koneksi.

---

### BREAK — Uji ketahanan dalam kondisi tidak nyaman (40 menit)

Dokumentasi hasil eksperimen saat aplikasi dijalankan dalam kondisi yang tidak ideal untuk memastikan web tetap aman dan tidak memunculkan error fatal ke pengguna:

| # | Yang dicoba | Yang harus Anda amati | Penjelasan Hasil Nyata di Proyek KampusLMS |
|---|---|---|---|
| **1** | `migrate:fresh` tanpa seeder, lalu buka seluruh halaman aplikasi | Empty state di mana-mana | **Tampilan Tetap Rapi & Tidak Error 500.** Di seluruh tampilan Blade, kami memakai `@forelse ... @empty`. Saat database kosong melompong tanpa data seeder, halaman tidak crash, melainkan memunculkan pesan ramah: *"Belum ada mata kuliah yang terdaftar"* atau *"Belum ada tugas aktif"*. |
| **2** | Buat mata kuliah tanpa mahasiswa, lalu buka halaman rekap nilai | Pembagian dengan nol? (*Division by zero*) | **Aman dari Crash Pembagian Nol.** Di `CourseController.php` baris 129 dan 154, rata-rata nilai dilindungi pengecekan data: `$graded->isNotEmpty() ? round($graded->avg(...), 1) : null`. Kalau mahasiswanya nol atau belum ada yang dinilai, sistem otomatis menampilkan tanda strip (`-`), jadi tidak pernah error pembagian nol. |
| **3** | Buat tugas dengan deadline kemarin, lalu coba kumpulkan berkas | Perilaku terlambat konsisten? | **Penolakan & Status Terlambat Sangat Konsisten.** Kalau opsi terlambat dimatikan (`allow_late = false`), form langsung ditolak dengan pesan peringatan. Kalau diizinkan (`allow_late = true`), tugas tetap masuk tapi otomatis ditandai `is_late = true`, dan label merah *"Terlambat"* muncul konsisten di layar mahasiswa maupun dosen. |
| **4** | Isi nama mata kuliah 200 karakter, dan unggah berkas dengan nama sangat panjang | Tata letak jebol? | **Tata Letak Tidak Berantakan.** Di tabel dan kartu antarmuka, teks panjang dibungkus class CSS `truncate` dan batas lebar `max-w-[180px]`. Teks yang terlalu panjang otomatis dipotong rapi dengan tanda titik-titik (`...`), dan nama aslinya tetap bisa dibaca saat kursor diarahkan ke teks tersebut. |
| **5** | Buka seluruh halaman aplikasi di layar HP (lebar 360px - 412px) | Tabel melebar keluar layar? | **Tabel Bisa Digeser ke Samping (*Scrollable*).** Semua tabel rekap nilai dan pengumpulan dibungkus container `<div class="overflow-x-auto">`. Tampilan web otomatis mengecil pas dengan layar HP, sementara tabelnya bisa digeser horizontal ke kanan dan kiri tanpa merusak tampilan layar. |
| **6** | Akses rute `/dashboard` langsung di browser tanpa login | Redirect ke login, bukan error | **Otomatis Dibelokkan ke Halaman Login.** Rute `/dashboard` dikunci middleware `auth`. Kalau ada orang luar yang mencoba masuk tanpa login, sistem langsung mengalihkan (HTTP 302) kembali ke halaman `/login`, bukan menampilkan layar error. |
| **7** | Ubah setelan `APP_TIMEZONE` di `.env` (misal dari WITA ke WIB), periksa tanggal | Konsisten? | **Semua Jam Bergeser Rapi & Serentak.** Karena semua tanggal diformat menggunakan fungsi Carbon (`translatedFormat('d M Y, H:i')`), begitu zona waktu diubah, seluruh batas waktu tugas dan jam submit otomatis menyesuaikan selisih jamnya secara serentak di semua halaman. |
| **8** | Matikan queue worker di terminal, lalu kumpulkan tugas atau beri nilai | Aplikasi tetap jalan, hanya notifikasi tertunda | **Aplikasi Tetap Berjalan Cepat Tanpa Macet.** Dosen dan mahasiswa tetap bisa menyimpan data dengan respon cepat, karena web tidak perlu menunggu notifikasi selesai dikirim. Job notifikasi cuma mengantre di tabel database `jobs`, dan begitu worker dinyalakan lagi, semua notifikasi langsung terkirim otomatis. |

---

### BUILD — Perapian Akhir

Pada tahap akhir ini, kami merapikan antarmuka dan memvalidasi kehandalan sistem sebelum evaluasi akhir:

1. **Uji Alur Penuh di Server Produksi (`docs/integrasi.md`):**
   * Menguji alur lengkap 8 tahapan di server Railway (`https://kampuslms-b-kelompok-03-production-03.up.railway.app`) mulai dari login, pembuatan mata kuliah, materi, tugas, pengumpulan, penilaian, hingga notifikasi antrean.
   * Mendokumentasikan kendala nyata yang ditemukan di server produksi (seperti reverse proxy HTTPS, background worker, dan session CSRF) beserta solusi perbaikannya di file `docs/integrasi.md`.

2. **Empty State di Seluruh Halaman Daftar:**
   * Memastikan setiap halaman tabel (*courses*, *materials*, *assignments*, *submissions*, *notifications*, dan *users*) menampilkan kondisi kosong yang ramah dan komunikatif ketika belum ada data.
   * Menambahkan tombol aksi cepat (seperti tombol *+ Tambah Materi* dan *+ Buat Tugas Baru*) sehingga pengguna tidak bingung saat pertama kali menggunakan sistem.

3. **Halaman Error Kustom yang Seragam & Informatif:**
   * Melengkapi 4 halaman error kustom di `resources/views/errors/`:
     * **403 (Akses Ditolak):** Mencegat akses tanpa hak akses dengan tombol kembali ke halaman sebelumnya.
     * **404 (Halaman Tidak Ditemukan):** Menangani tautan yang salah atau rute yang tidak tersedia dengan tombol kembali ke beranda.
     * **419 (Sesi Kedaluwarsa):** Menjelaskan jika token keamanan form habis masa berlakunya dengan tombol muat ulang cepat.
     * **500 (Kesalahan Server):** Menampilkan pesan ramah jika terjadi galat internal tanpa mengekspos rincian kode yang sensitif.

---

### Catatan Singkat untuk UAS:
* **Fitur Falih (Notifikasi Asinkron):** Pakai Event + Queue Worker biar dosen gak perlu nunggu loading saat simpan tugas. Mahasiswa terima notifikasi via polling di navbar.
* **Uji Ketahanan (Break):** Aplikasi terbukti aman dari pembagian nol, tabel responsif di HP, dan data tetap aman tersimpan meskipun antrean notifikasi latar belakang sedang mati.
* **Perapian Akhir (Build):** Alur produksi telah lolos uji end-to-end di Railway, seluruh halaman daftar memiliki empty state dengan tombol aksi, dan halaman error 403, 404, 419, serta 500 sudah tampil kustom dan informatif.
