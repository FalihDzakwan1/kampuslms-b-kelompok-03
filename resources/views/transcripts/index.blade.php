<x-layout title="Transkrip Nilai & Kehadiran Tugas | KampusLMS">
    <div class="page-container">
        @php
            $totals = $summary['totals'];
            $rows = $summary['rows'];
        @endphp

        {{-- Hero Banner --}}
        <section class="ocean-banner">
            <div class="ocean-banner-content">
                <div class="ocean-banner-left">
                    <div class="academic-badge">
                        <span class="academic-badge-dot"></span>
                        TRANSKRIP AKADEMIK • {{ $student->nim_nip ?? 'MAHASISWA' }}
                    </div>

                    <h1 class="ocean-title">
                        Transkrip Nilai & Rekap Kehadiran Tugas
                    </h1>

                    <p class="ocean-description">
                        Pantau ringkasan nilai mata kuliah, tingkat ketepatan pengumpulan tugas, dan unduh dokumen transkrip resmi dalam format PDF.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <form action="{{ route('mahasiswa.transcript.export') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary inline-flex items-center gap-2 cursor-pointer">
                            <span>⬇</span>
                            <span>Unduh Transkrip PDF</span>
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Ringkasan Statistik --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 my-6">
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Mata Kuliah / SKS</p>
                <p class="text-2xl font-extrabold text-gray-800 mt-1">
                    {{ $totals['total_courses'] }} MK <span class="text-sm font-semibold text-blue-600">({{ $totals['total_sks'] }} SKS)</span>
                </p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Kehadiran Tugas</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                    {{ $totals['attendance_rate'] }}%
                </p>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $totals['total_submitted'] }} dari {{ $totals['total_assignments'] }} tugas
                </p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Ketepatan Waktu</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1">
                    {{ $totals['total_on_time'] }} Tepat
                </p>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $totals['total_late'] }} terlambat • {{ $totals['total_missing'] }} belum kumpul
                </p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Rata-rata Kumulatif</p>
                <p class="text-2xl font-extrabold text-indigo-700 mt-1">
                    {{ $totals['cumulative_avg'] !== null ? number_format($totals['cumulative_avg'], 1) : '—' }}
                    <span class="text-sm font-bold text-indigo-500">({{ $totals['cumulative_letter'] }})</span>
                </p>
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ $totals['total_graded'] }} tugas telah dinilai
                </p>
            </div>
        </div>

        {{-- Tabel Nilai & Kehadiran per Mata Kuliah --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center flex-wrap gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Rincian Nilai per Mata Kuliah</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Rekap nilai tugas yang telah dinilai serta persentase kehadiran pengumpulan.</p>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-50 text-blue-700">
                    {{ $totals['total_courses'] }} Mata Kuliah
                </span>
            </div>

            @if($rows->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-6">Kode</th>
                                <th class="py-3.5 px-6">Mata Kuliah & Dosen</th>
                                <th class="py-3.5 px-6">SKS</th>
                                <th class="py-3.5 px-6">Kehadiran Tugas</th>
                                <th class="py-3.5 px-6">Rata-rata</th>
                                <th class="py-3.5 px-6 text-right">Mutu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @foreach($rows as $row)
                                @php($course = $row['course'])
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-4 px-6 font-semibold text-blue-700 whitespace-nowrap">
                                        {{ $course->code }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <a href="{{ route('mahasiswa.courses.show', $course) }}" class="font-bold text-gray-900 hover:text-blue-600">
                                            {{ $course->name }}
                                        </a>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            Dosen: {{ $course->lecturer->name ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        {{ $course->sks }} SKS
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="font-semibold text-gray-800">
                                            {{ $row['submitted_count'] }}/{{ $row['total_assignments'] }} Tugas ({{ $row['attendance_rate'] }}%)
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            Tepat: {{ $row['on_time_count'] }} • Terlambat: {{ $row['late_count'] }} • Belum: {{ $row['missing_count'] }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 font-bold text-gray-900 whitespace-nowrap">
                                        {{ $row['avg_score'] !== null ? number_format($row['avg_score'], 1) : '—' }}
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $row['grade_letter'] === '-' ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $row['grade_letter'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-12 text-center text-gray-500">
                    <p class="text-4xl mb-2">📄</p>
                    <p class="font-medium text-gray-700">Anda belum terdaftar pada mata kuliah apa pun.</p>
                    <p class="text-xs text-gray-400 mt-1">Transkrip nilai akan terisi otomatis setelah Anda terdaftar dan mengumpulkan tugas.</p>
                </div>
            @endif
        </section>

        {{-- Riwayat Dokumen Transkrip PDF --}}
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800">Riwayat Ekspor Transkrip PDF</h2>
                <p class="text-xs text-gray-500 mt-0.5">Arsip dokumen transkrip PDF yang pernah Anda cetak sebelumnya.</p>
            </div>

            @if($history->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-6">Waktu Cetak</th>
                                <th class="py-3.5 px-6">Status</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @foreach($history as $item)
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-3.5 px-6 text-gray-700">
                                        {{ $item->created_at ? $item->created_at->translatedFormat('d M Y, H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-6">
                                        @if($item->status === 'completed')
                                            <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Selesai</span>
                                        @elseif($item->status === 'failed')
                                            <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Gagal</span>
                                        @else
                                            <span class="px-2.5 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Diproses</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-6 text-right">
                                        @if($item->status === 'completed' && $item->file_path)
                                            <a href="{{ route('transcripts.download', $item) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-xs">
                                                ⬇ Unduh Ulang PDF
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-10 text-center text-gray-500">
                    <p class="text-3xl mb-2">🗂️</p>
                    <p class="font-medium text-gray-700">Belum ada riwayat cetak transkrip PDF.</p>
                    <p class="text-xs text-gray-400 mt-1">Klik tombol "Unduh Transkrip PDF" di atas untuk mencetak transkrip pertama Anda.</p>
                </div>
            @endif
        </section>
    </div>
</x-layout>
