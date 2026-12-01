<x-layout title="Dashboard | KampusLMS">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 flex flex-col">
        {{-- Atmospheric Hero Section --}}
        <section class="relative w-full overflow-hidden rounded-3xl shadow-2xl border border-blue-900/40"
                 style="background: linear-gradient(125deg, #071b34 0%, #0d2f5e 52%, #1a408c 100%);">
            {{-- Campus Architecture Texture (visible on the right, faded behind text on the left) --}}
            <div class="absolute inset-0 bg-cover bg-center opacity-40 scale-105 transition-transform duration-1000 ease-out hover:scale-100"
                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCUzdctJKq8ITACC1ZzkMsJ8VYNJEE8JXOgaPiK7z8ktVj-9XgcjV3nSyRgrqAfm1TZxGaGFTZJZuHDPU0Bwz8MXw0w7SzQIwMrHWH5gwd8vuikTmvCr-OkI2qqKsJaiXizSz4KKrdmK2C3ZVxS1WAvpNUXeBpR9c2NiBW7CmwQ3FQfIgODAFy50Bemivbxm1izY3UX4JCiOmo2lqr6n5iW__OmUzJCs42LTSEN3QgvvtuUYFAmXHdESVdSlvvqW0Iwufc')"></div>
            {{-- Glow Accents --}}
            <div class="absolute -top-24 -left-20 w-96 h-96 rounded-full bg-cyan-400/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 right-10 w-96 h-96 rounded-full bg-blue-500/30 blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(90deg, rgba(7, 27, 52, 0.95) 0%, rgba(10, 37, 74, 0.84) 48%, rgba(15, 52, 96, 0.35) 100%);"></div>

            {{-- Hero Content --}}
            <div class="relative z-10 px-6 py-12 sm:px-10 sm:py-16 lg:px-14 lg:py-20 max-w-4xl flex flex-col gap-5">
                <div class="flex flex-col gap-3">
                    <span class="text-sm sm:text-base font-semibold tracking-wide" style="color: #bfdbfe;">
                        @auth
                            Selamat Datang Kembali, {{ auth()->user()->name }}
                        @else
                            Selamat Datang di Portal Akademik KampusLMS
                        @endauth
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.12]"
                        style="color: #ffffff; font-weight: 800; letter-spacing: -0.025em; font-size: clamp(2.25rem, 4.2vw, 3.6rem);">
                        Untuk Sang Pencipta <br>
                        <span style="color: #5eead4; font-weight: 800;">
                            dan Bumi Etam
                        </span>
                    </h1>
                </div>

                <p class="text-base sm:text-lg max-w-2xl leading-relaxed font-normal" style="color: #dbeafe;">
                    Akses cepat materi perkuliahan, jadwal praktikum interaktif, tenggat tugas terintegrasi, dan pantau progres akademik Anda dalam satu portal terpadu.
                </p>
            </div>
        </section>

        {{-- Primary Bento Cards (Placed cleanly below hero without overlapping) --}}
        <section class="relative z-20 mt-8 grid grid-cols-1 {{ auth()->check() && auth()->user()->role === 'admin' ? 'md:grid-cols-2' : (auth()->check() && auth()->user()->role === 'mahasiswa' ? 'md:grid-cols-2 lg:grid-cols-4' : 'md:grid-cols-3') }} gap-6">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.users.index') }}"
                       class="group flex items-center justify-between gap-5 p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl hover:border-blue-300 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-blue-100 border border-blue-200/70 flex items-center justify-center text-blue-600 shadow-sm shrink-0 transition-transform duration-300 group-hover:scale-105">
                                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                            </div>
                            <div class="flex flex-col gap-1 min-w-0">
                                <span class="self-start px-3 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200/70 text-[11px] font-semibold">Administrasi Akun</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Manajemen Pengguna</h2>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Kelola data dosen, mahasiswa, dan admin sistem.</p>
                            </div>
                        </div>
                        <span class="shrink-0 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-blue-600 group-hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-blue-600/25 transition-colors">
                            <span class="hidden sm:inline">Lihat Pengguna</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </span>
                    </a>

                    <a href="{{ route('admin.courses.index') }}"
                       class="group flex items-center justify-between gap-5 p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl hover:border-amber-300 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-amber-100 border border-amber-200/70 flex items-center justify-center text-amber-600 shadow-sm shrink-0 transition-transform duration-300 group-hover:scale-105">
                                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg>
                            </div>
                            <div class="flex flex-col gap-1 min-w-0">
                                <span class="self-start px-3 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200/70 text-[11px] font-semibold">Kurikulum Aktif</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Semua Mata Kuliah</h2>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Daftar mata kuliah, dosen pengampu, dan peserta kelas.</p>
                            </div>
                        </div>
                        <span class="shrink-0 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-blue-600 group-hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-blue-600/25 transition-colors">
                            <span class="hidden sm:inline">Kelola MK</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </span>
                    </a>

                @elseif(auth()->user()->role === 'dosen')
                    <div class="group relative flex flex-col justify-between p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-blue-50 border border-blue-100/80 flex items-center justify-center text-blue-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold">Semester Aktif</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Mata Kuliah Diampu</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Akses kelas, kelola peserta, dan pantau aktivitas mahasiswa.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('dosen.courses.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Buka Mata Kuliah</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>

                    <div class="group relative flex flex-col justify-between p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-100 text-xs font-semibold">Evaluasi Akademik</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Tugas &amp; Penilaian</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Buat tugas baru, periksa berkas pengumpulan, dan berikan nilai.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('dosen.courses.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Kelola Tugas</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>

                    <div class="group relative flex flex-col justify-between p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold">Repository Silabus</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Materi Perkuliahan</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Unggah modul ajar, slide materi, dan dokumen referensi kelas.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('dosen.courses.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Unggah &amp; Kelola Materi</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                            </a>
                        </div>
                    </div>

                @elseif(auth()->user()->role === 'mahasiswa')
                    <div class="group relative flex flex-col justify-between p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-blue-50 border border-blue-100/80 flex items-center justify-center text-blue-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold">Semester Aktif</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Mata Kuliah Saya</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Lihat mata kuliah yang diambil, materi belajar, dan silabus.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('mahasiswa.courses.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Buka Kelas Saya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>

                    <div class="group relative flex flex-col justify-between p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-100 text-xs font-semibold">Praktikum &amp; Kuis</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Tugas &amp; Pengumpulan</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Pantau status pengerjaan tugas, deadline, dan riwayat nilai.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('mahasiswa.submissions.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Buka Tugas Saya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>

                    <div class="group relative flex flex-col justify-between p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold">Repository Silabus</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Materi Perkuliahan</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Unduh modul, slide presentasi dosen, dan arsip referensi.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('mahasiswa.courses.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Akses Materi</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            </a>
                        </div>
                    </div>

                    <div class="group relative flex flex-col justify-between p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/80 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm transition-transform duration-300 group-hover:scale-110">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-semibold">Rekap &amp; PDF</span>
                            <div class="flex flex-col gap-2">
                                <h2 class="text-xl font-bold text-slate-900">Transkrip Nilai (PDF)</h2>
                                <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Lihat rekap kehadiran tugas, nilai kumulatif, dan unduh PDF.</p>
                            </div>
                        </div>
                        <div class="pt-6 w-full">
                            <a href="{{ route('mahasiswa.transcript.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all duration-200">
                                <span>Buka Transkrip</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>
                @endif
            @else
                <div class="group relative flex flex-col justify-between p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xl text-center items-center">
                    <div class="flex flex-col items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-blue-50 border border-blue-100/80 flex items-center justify-center text-blue-600 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold">Portal Akademik</span>
                        <h2 class="text-xl font-bold text-slate-900">Sistem Perkuliahan</h2>
                        <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Akses materi kuliah dan aktivitas akademik secara terpadu.</p>
                    </div>
                    <div class="pt-6 w-full">
                        <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/30 transition-all">Masuk ke Sistem</a>
                    </div>
                </div>
                <div class="group relative flex flex-col justify-between p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xl text-center items-center">
                    <div class="flex flex-col items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-100 text-xs font-semibold">Penugasan</span>
                        <h2 class="text-xl font-bold text-slate-900">Penugasan Terjadwal</h2>
                        <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Pengumpulan tugas tepat waktu dengan evaluasi transparan.</p>
                    </div>
                    <div class="pt-6 w-full">
                        <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center px-6 py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-sm transition-all">Masuk Sekarang</a>
                    </div>
                </div>
                <div class="group relative flex flex-col justify-between p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-xl text-center items-center">
                    <div class="flex flex-col items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold">Informasi</span>
                        <h2 class="text-xl font-bold text-slate-900">Tentang Aplikasi</h2>
                        <p class="text-sm text-slate-500 max-w-xs leading-relaxed">Informasi pengembang dan spesifikasi sistem LMS.</p>
                    </div>
                    <div class="pt-6 w-full">
                        <a href="{{ route('tentang') }}" class="w-full inline-flex items-center justify-center px-6 py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-sm transition-all">Buka Halaman Tentang</a>
                    </div>
                </div>
            @endauth
        </section>

        {{-- Metric Strip & Academic Snapshot (2-Column Strip) --}}
        <section class="mt-12">
            <span class="sr-only">Ringkasan Sistem Akademik Cached • Ringkasan Cepat</span>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="flex items-center gap-4 p-5 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-slate-900">{{ $totalSks ?? 0 }}</span>
                            <span class="text-xs font-semibold text-slate-500">
                                @auth
                                    {{ auth()->user()->role === 'mahasiswa' ? 'SKS Diambil' : (auth()->user()->role === 'dosen' ? 'SKS Diampu' : 'Total SKS Aktif') }}
                                @else
                                    Total SKS Aktif
                                @endauth
                            </span>
                        </div>
                        <span class="text-xs text-slate-400">
                            {{ $stats['active_courses'] ?? 0 }} Mata Kuliah Aktif • {{ $stats['total_materials'] ?? 0 }} Materi Tersedia
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-5 rounded-3xl bg-white border border-slate-200/70 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-rose-600">{{ str_pad((string) ($activeAssignmentsCount ?? 0), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-xs font-semibold text-slate-500">Tugas Aktif</span>
                        </div>
                        <span class="text-xs text-slate-400">
                            Mendekati Tenggat Waktu • {{ $stats['total_assignments'] ?? 0 }} Total Tugas Sistem
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Course Enrollment Catalog Section --}}
        @auth
            <section class="mt-12 flex flex-col gap-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                            Database Perkuliahan Aktif
                        </span>
                        <h2 class="text-2xl font-bold text-slate-900">
                            Mata Kuliah Semester Ini
                        </h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <form action="{{ route(auth()->user()->role . '.courses.index') }}" method="GET" class="flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 shadow-sm text-slate-400 focus-within:text-blue-600 focus-within:border-blue-400 transition-all">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            <input name="search" class="bg-transparent border-0 p-0 text-slate-800 placeholder:text-slate-400 text-xs focus:ring-0 focus:outline-none w-36 sm:w-48" placeholder="Cari mata kuliah..." type="text">
                        </form>
                        <a href="{{ route(auth()->user()->role . '.courses.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200 shadow-sm text-slate-700 font-semibold text-xs transition-colors">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <span>Lihat Semua</span>
                        </a>
                    </div>
                </div>

                @if(isset($courses) && $courses->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($courses as $index => $course)
                            @php
                                $badgeStyles = [
                                    'bg-blue-50 text-blue-700 border-blue-100',
                                    'bg-cyan-50 text-cyan-800 border-cyan-100',
                                    'bg-indigo-50 text-indigo-700 border-indigo-100',
                                ];
                                $badgeClass = $badgeStyles[$index % 3];
                            @endphp
                            <div class="flex flex-col justify-between p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-lg transition-all duration-200">
                                <div class="flex flex-col gap-4">
                                    <div class="flex items-center justify-between">
                                        <span class="px-3 py-1 rounded-full border text-xs font-bold {{ $badgeClass }}">
                                            {{ $course->code }}
                                        </span>
                                        <span class="text-xs font-semibold text-slate-500">
                                            {{ $course->sks }} SKS
                                        </span>
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <h3 class="text-lg font-bold text-slate-900">{{ $course->name }}</h3>
                                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                            {{ $course->description ?: 'Deskripsi mata kuliah dan silabus perkuliahan tersedia di dalam kelas.' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="pt-6 flex flex-col gap-3">
                                    <div class="flex items-center gap-2 text-slate-600 text-xs font-medium">
                                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        <span class="truncate">{{ $course->lecturer->name ?? 'Dosen Pengampu' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between pt-3 bg-slate-50 px-4 py-2.5 rounded-2xl border border-slate-100">
                                        <div class="flex items-center gap-1.5">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span class="text-xs font-semibold text-emerald-700">Sedang Berlangsung</span>
                                        </div>
                                        <a href="{{ route(auth()->user()->role . '.courses.show', $course) }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                            <span>Masuk</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-10 rounded-3xl bg-white border border-slate-200/80 text-center text-slate-500">
                        <p class="text-base font-semibold text-slate-700">Belum ada mata kuliah aktif yang ditampilkan.</p>
                        <p class="text-xs text-slate-400 mt-1">Mata kuliah yang Anda ikuti atau kelola akan muncul di sini.</p>
                    </div>
                @endif
            </section>

            {{-- Upcoming Deadlines & Activity Banner --}}
            @if(isset($upcomingAssignment) && $upcomingAssignment)
                <section class="mt-10 p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-amber-500/10 via-orange-500/5 to-blue-500/5 border border-amber-200/60 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-amber-100 border border-amber-200 flex items-center justify-center text-amber-600 shadow-sm shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Tenggat Waktu Terdekat</span>
                            <h4 class="text-lg font-bold text-slate-900">{{ $upcomingAssignment->title }}</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Batas akhir: {{ \Carbon\Carbon::parse($upcomingAssignment->due_at)->translatedFormat('d M Y, H:i') }} • {{ $upcomingAssignment->course->name ?? 'Mata Kuliah' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0 w-full sm:w-auto">
                        <a href="{{ route(auth()->user()->role . '.assignments.show', $upcomingAssignment) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition-colors shadow-md shadow-blue-600/30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                            <span>{{ auth()->user()->role === 'mahasiswa' ? 'Kumpulkan Tugas' : 'Lihat Detail Tugas' }}</span>
                        </a>
                    </div>
                </section>
            @endif
        @endauth
    </div>
</x-layout>
