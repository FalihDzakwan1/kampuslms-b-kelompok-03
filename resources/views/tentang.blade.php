<x-layout title="Tentang Kami | KampusLMS">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 flex flex-col gap-10">
        {{-- Hero Banner Ocean --}}
        <section class="relative w-full overflow-hidden rounded-3xl shadow-2xl border border-blue-900/40"
                 style="background: linear-gradient(125deg, #071b34 0%, #0d2f5e 52%, #1a408c 100%);">
            <div class="absolute inset-0 bg-cover bg-center opacity-40 scale-105 transition-transform duration-1000 ease-out hover:scale-100"
                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCUzdctJKq8ITACC1ZzkMsJ8VYNJEE8JXOgaPiK7z8ktVj-9XgcjV3nSyRgrqAfm1TZxGaGFTZJZuHDPU0Bwz8MXw0w7SzQIwMrHWH5gwd8vuikTmvCr-OkI2qqKsJaiXizSz4KKrdmK2C3ZVxS1WAvpNUXeBpR9c2NiBW7CmwQ3FQfIgODAFy50Bemivbxm1izY3UX4JCiOmo2lqr6n5iW__OmUzJCs42LTSEN3QgvvtuUYFAmXHdESVdSlvvqW0Iwufc')"></div>
            <div class="absolute -top-24 -left-20 w-80 h-80 rounded-full bg-cyan-400/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 right-10 w-80 h-80 rounded-full bg-blue-500/25 blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(90deg, rgba(7, 27, 52, 0.95) 0%, rgba(10, 37, 74, 0.84) 48%, rgba(15, 52, 96, 0.35) 100%);"></div>

            <div class="relative z-10 px-6 py-12 sm:px-10 sm:py-14 max-w-4xl flex flex-col gap-4">
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-[1.12]"
                    style="color: #ffffff; font-weight: 800; letter-spacing: -0.025em; font-size: clamp(2.25rem, 4vw, 3.25rem);">
                    Tentang <span style="color: #5eead4;">KampusLMS</span>
                </h1>
                <p class="text-base sm:text-lg leading-relaxed max-w-2xl" style="color: #dbeafe;">
                    Portal Learning Management System ringan berbasis Laravel 12 yang dirancang untuk mendukung proses perkuliahan terpadu di lingkungan Institut Teknologi Kalimantan.
                </p>
            </div>
        </section>

        {{-- Penjelasan KampusLMS & Profil ITK --}}
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Kartu 1: Tentang KampusLMS --}}
            <div class="p-7 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Platform Pembelajaran</span>
                        <h2 class="text-xl font-bold text-slate-900">Apa itu KampusLMS?</h2>
                    </div>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">
                    <strong>KampusLMS</strong> dikembangkan oleh <strong>Kelompok 03 (Kelas B)</strong> pada mata kuliah <em>SI2514024 — Pemrograman Web</em> sebagai alternatif LMS kampus yang cepat, ringan, dan terfokus pada alur akademik inti.
                </p>
                <ul class="text-sm text-slate-600 space-y-2 list-disc list-inside">
                    <li>Pengelolaan mata kuliah, dosen pengampu, dan peserta kelas terpadu.</li>
                    <li>Distribusi materi privat (PDF, PPTX, DOCX, tautan) dengan pratinjau langsung di browser.</li>
                    <li>Pengumpulan tugas berbatas waktu, penilaian dosen, notifikasi antrean, serta ekspor <strong>Transkrip Nilai PDF</strong>.</li>
                </ul>
            </div>

            {{-- Kartu 2: Profil Institut Teknologi Kalimantan (ITK) --}}
            <div class="p-7 sm:p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-cyan-700">Untuk Sang Pencipta dan Bumi Etam</span>
                        <h2 class="text-xl font-bold text-slate-900">Institut Teknologi Kalimantan (ITK)</h2>
                    </div>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">
                    <strong>Institut Teknologi Kalimantan (ITK)</strong> adalah perguruan tinggi negeri berfokus pada bidang sains dan teknologi yang berlokasi di <strong>Jl. Soekarno-Hatta Km. 15, Karang Joang, Balikpapan, Kalimantan Timur</strong>.
                </p>
                <p class="text-sm text-slate-600 leading-relaxed">
                    ITK mulai menyelenggarakan kegiatan akademik sejak tahun 2012 dengan pendampingan Institut Teknologi Sepuluh Nopember (ITS) Surabaya, dan diresmikan secara hukum melalui <strong>Peraturan Presiden Nomor 125 Tahun 2014</strong> pada tanggal <strong>6 Oktober 2014</strong>.
                </p>
                <div class="pt-1">
                    <a href="https://itk.ac.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700">
                        <span>Kunjungi Situs Resmi ITK (itk.ac.id)</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    </a>
                </div>
            </div>
        </section>

        {{-- Tim Pengembang (4 Kolom Sejajar dengan Slot Foto) --}}
        <section class="flex flex-col gap-6 pb-6">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Tim Pengembang • Kelompok 03</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Anggota &amp; Pembagian Peran</h2>
                <p class="text-sm text-slate-500">Kolaborasi pengembangan fitur, keamanan, performa, infrastruktur produksi, dan antarmuka KampusLMS.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $members = [
                        [
                            'name' => 'Indriani Anwar',
                            'nim' => '10241036',
                            'initials' => 'IA',
                            'role' => 'Backend, Security & DevOps Engineer',
                            'badge_class' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'avatar_bg' => 'from-blue-600 to-indigo-600',
                            'photo' => null, // Ganti dengan asset('images/team/indri.jpg') jika foto sudah tersedia
                            'tasks' => 'Paginasi daftar, eliminasi N+1 query, caching dashboard, SecurityHeadersMiddleware, CriticalFlowsTest, dan audit performa.',
                        ],
                        [
                            'name' => 'Falih Dzakwan',
                            'nim' => '10241028',
                            'initials' => 'FD',
                            'role' => 'Lead Backend Developer & Release Manager',
                            'badge_class' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'avatar_bg' => 'from-indigo-600 to-purple-600',
                            'photo' => null, // Ganti dengan asset('images/team/falih.jpg') jika foto sudah tersedia
                            'tasks' => 'Arsitektur model, migrasi, REST API v1, Policies & Gate, sistem antrean notifikasi, pratinjau berkas, serta manajemen rilis & CI.',
                        ],
                        [
                            'name' => 'Elsya Nur Aulia Handayani',
                            'nim' => '10241026',
                            'initials' => 'EN',
                            'role' => 'DevOps, Integrasi & Frontend Support',
                            'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'avatar_bg' => 'from-emerald-600 to-teal-600',
                            'photo' => null, // Ganti dengan asset('images/team/elsya.jpg') jika foto sudah tersedia
                            'tasks' => 'Konfigurasi Dockerfile & Supervisor queue worker, uji integrasi produksi, empty state, halaman error kustom, dan polling notifikasi.',
                        ],
                        [
                            'name' => 'Fatika Rizki Syahada',
                            'nim' => '10241030',
                            'initials' => 'FR',
                            'role' => 'Frontend UI/UX & Full-Stack Feature Developer',
                            'badge_class' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'avatar_bg' => 'from-amber-500 to-orange-600',
                            'photo' => null, // Ganti dengan asset('images/team/fatika.jpg') jika foto sudah tersedia
                            'tasks' => 'Desain antarmuka Blade & Tailwind, fitur pengumpulan tugas & rekap nilai, penutupan celah IDOR, indeks database, dan konsistensi UI.',
                        ],
                    ];
                @endphp

                @foreach($members as $member)
                    <div class="group flex flex-col justify-between p-6 rounded-3xl bg-white border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-center items-center">
                        <div class="flex flex-col items-center gap-3.5 w-full">
                            {{-- Slot Foto Anggota --}}
                            <div class="w-24 h-24 rounded-2xl overflow-hidden shadow-md border-2 border-white ring-2 ring-slate-100 shrink-0 flex items-center justify-center bg-gradient-to-br {{ $member['avatar_bg'] }}">
                                @if($member['photo'])
                                    <img src="{{ $member['photo'] }}" alt="Foto {{ $member['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl font-extrabold text-white tracking-wider">{{ $member['initials'] }}</span>
                                @endif
                            </div>

                            <div class="flex flex-col gap-1">
                                <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $member['name'] }}</h3>
                                <span class="text-xs font-semibold text-slate-500">NIM {{ $member['nim'] }}</span>
                            </div>

                            <span class="px-3 py-1 rounded-full border text-[11px] font-bold leading-snug {{ $member['badge_class'] }}">
                                {{ $member['role'] }}
                            </span>

                            <p class="text-xs text-slate-500 leading-relaxed pt-1">
                                {{ $member['tasks'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layout>
