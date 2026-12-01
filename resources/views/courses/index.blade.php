<x-layout>

    <x-slot:title>
        Daftar Mata Kuliah | KampusLMS
    </x-slot:title>

    <div class="page-container">

        @php
            $courseTotal = method_exists($courses, 'total') ? $courses->total() : (is_countable($courses) ? count($courses) : $courses->count());
        @endphp

        {{-- Flash message ditangani oleh layout global --}}

        {{-- Hero Banner --}}
        <section class="relative w-full overflow-hidden rounded-3xl shadow-2xl border border-blue-900/40 mb-8"
                 style="background: linear-gradient(125deg, #071b34 0%, #0d2f5e 52%, #1a408c 100%);">
            {{-- Campus Architecture Texture (sama seperti Dashboard) --}}
            <div class="absolute inset-0 bg-cover bg-center opacity-40 scale-105 transition-transform duration-1000 ease-out hover:scale-100"
                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCUzdctJKq8ITACC1ZzkMsJ8VYNJEE8JXOgaPiK7z8ktVj-9XgcjV3nSyRgrqAfm1TZxGaGFTZJZuHDPU0Bwz8MXw0w7SzQIwMrHWH5gwd8vuikTmvCr-OkI2qqKsJaiXizSz4KKrdmK2C3ZVxS1WAvpNUXeBpR9c2NiBW7CmwQ3FQfIgODAFy50Bemivbxm1izY3UX4JCiOmo2lqr6n5iW__OmUzJCs42LTSEN3QgvvtuUYFAmXHdESVdSlvvqW0Iwufc')"></div>
            <div class="absolute -top-24 -left-20 w-80 h-80 rounded-full bg-cyan-400/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 right-10 w-80 h-80 rounded-full bg-blue-500/25 blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(90deg, rgba(7, 27, 52, 0.95) 0%, rgba(10, 37, 74, 0.84) 48%, rgba(15, 52, 96, 0.35) 100%);"></div>

            <div class="relative z-10 px-6 py-10 sm:px-10 sm:py-12 flex flex-col gap-7">
                <div class="flex flex-col gap-3.5 max-w-3xl">
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-[1.12]"
                        style="color: #ffffff; font-weight: 800; letter-spacing: -0.025em; font-size: clamp(2.25rem, 4vw, 3.25rem);">
                        Daftar Mata Kuliah
                    </h1>

                    <p class="text-base sm:text-lg leading-relaxed" style="color: #dbeafe;">
                        Kelola, jelajahi, dan ikuti mata kuliah aktif di lingkungan Institut Teknologi Kalimantan semester ini secara terpadu.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl">
                    <div class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-lg shrink-0">📚</div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold uppercase tracking-wider" style="color: #93c5fd;">Total Mata Kuliah</span>
                            <span class="text-base font-bold" style="color: #ffffff;">{{ $courseTotal }} Mata Kuliah</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-lg shrink-0">🎓</div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold uppercase tracking-wider" style="color: #93c5fd;">Periode</span>
                            <span class="text-base font-bold" style="color: #ffffff;">Semester Ganjil</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                        <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-lg shrink-0">⭐</div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold uppercase tracking-wider" style="color: #93c5fd;">Beban Maksimal</span>
                            <span class="text-base font-bold" style="color: #ffffff;">24 SKS</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Floating Toolbar --}}
        <form
            action="{{ auth()->check() ? route(auth()->user()->role . '.courses.index') : route('courses.index') }}"
            method="GET"
            class="floating-toolbar"
        >
            <div class="course-search">
                <span class="course-search-icon">🔍</span>
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari kode mata kuliah, nama kelas, atau dosen..."
                >
            </div>

            <div class="toolbar-actions">
                <select
                    name="status"
                    class="status-filter"
                    onchange="this.form.submit()"
                >
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>

                @can('create', App\Models\Course::class)
                    <a
                        href="{{ route('admin.courses.create') }}"
                        class="btn-primary"
                    >
                        + Tambah Mata Kuliah
                    </a>
                @endcan
            </div>
        </form>

        {{-- Table Card --}}
        <section class="table-card">
            <div class="table-card-header">
                <div class="table-card-heading">
                    <div class="table-card-title">
                        <span class="table-card-title-dot"></span>
                        Mata Kuliah
                    </div>
                    <p class="table-card-subtitle">
                        Daftar mata kuliah yang tersedia di sistem KampusLMS
                    </p>
                </div>

                <span class="table-card-count">
                    {{ $courseTotal }} Mata Kuliah
                </span>
            </div>

            @if ($courses->count())
                <div class="course-table-wrapper">
                    <table class="course-table">
                        <thead>
                            <tr>
                                <th>KODE</th>
                                <th>MATA KULIAH</th>
                                <th>BOBOT</th>
                                <th>DOSEN PENGAMPU</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $course)
                                <tr>
                                    {{-- Kode --}}
                                    <td>
                                        <span class="course-code">
                                            {{ $course->code }}
                                        </span>
                                    </td>

                                    {{-- Mata Kuliah --}}
                                    <td>
                                        <div class="course-name">
                                            <a href="{{ route(auth()->user()->role . '.courses.show', $course->id) }}">
                                                {{ $course->name }}
                                            </a>
                                        </div>
                                        {{-- [ACCPT-PERF-COUNT] Gunakan properti withCount agar tidak memicu N+1 query --}}
                                        <div class="course-badges">
                                            <a href="{{ route(auth()->user()->role . '.courses.materials.index', $course->id) }}" class="badge-materi">
                                                <span>📂</span> {{ $course->materials_count ?? $course->materials()->count() }} Materi
                                            </a>
                                            <a href="{{ route(auth()->user()->role . '.courses.assignments.index', $course->id) }}" class="badge-tugas">
                                                <span>✏️</span> {{ $course->assignments_count ?? $course->assignments()->count() }} Tugas
                                            </a>
                                        </div>
                                    </td>

                                    {{-- Bobot --}}
                                    <td>
                                        <span class="sks-badge">
                                            {{ $course->sks ?? $course->credits ?? 3 }} SKS
                                        </span>
                                    </td>

                                    {{-- Dosen Pengampu --}}
                                    <td>
                                        <div class="lecturer-info">
                                            <div class="lecturer-avatar">
                                                {{ strtoupper(substr($course->lecturer->name ?? 'DO', 0, 2)) }}
                                            </div>
                                            <div class="lecturer-details">
                                                <span class="lecturer-name">
                                                    {{ $course->lecturer->name ?? 'Dosen Pengampu' }}
                                                </span>
                                                <span class="lecturer-role">
                                                    Dosen Pengampu
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        @if ($course->status === 'active')
                                            <span class="status-active">
                                                <span class="status-active-dot"></span>
                                                Aktif
                                            </span>
                                        @elseif ($course->status === 'archived')
                                            <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;background:#f3f4f6;color:#6b7280;border:1px solid #e5e7eb;">
                                                <span style="width:6px;height:6px;border-radius:50%;background:#9ca3af;display:inline-block;"></span>
                                                Arsip
                                            </span>
                                        @else
                                            <span class="status-draft">
                                                <span class="status-draft-dot"></span>
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td>
                                        <div class="table-actions">
                                            @if(auth()->user()->role === 'mahasiswa')
                                                <a href="{{ route('mahasiswa.courses.show', $course->id) }}" class="btn-buka-kelas">
                                                    <span>Buka Kelas</span>
                                                    <span>&rarr;</span>
                                                </a>
                                            @elseif(auth()->user()->role === 'dosen')
                                                <a href="{{ route('dosen.courses.show', $course->id) }}" class="btn-buka-kelas">
                                                    <span>Buka Kelas</span>
                                                    <span>&rarr;</span>
                                                </a>
                                            @elseif(auth()->user()->role === 'admin')
                                                <a href="{{ route('admin.courses.show', $course->id) }}" class="btn-buka-kelas">
                                                    <span>Buka Kelas</span>
                                                    <span>&rarr;</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if (is_object($courses) && method_exists($courses, 'hasPages') && $courses->hasPages())
                    <div class="pagination-wrapper">
                        {{ $courses->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">📚</div>
                    <h3 class="empty-title">Belum Ada Mata Kuliah</h3>
                    <p class="empty-description">Belum terdapat data mata kuliah yang tersedia.</p>
                    @can('create', App\Models\Course::class)
                        <a href="{{ route('admin.courses.create') }}" class="btn-primary">
                            + Tambah Mata Kuliah
                        </a>
                    @endcan
                </div>
            @endif
        </section>

    </div>

</x-layout>