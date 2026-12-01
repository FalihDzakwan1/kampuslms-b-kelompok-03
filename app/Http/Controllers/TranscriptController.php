<?php

namespace App\Http\Controllers;

use App\Models\Transcript;
use App\Services\TranscriptService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class TranscriptController extends Controller
{
    /**
     * Tampilkan pratinjau transkrip nilai, rekap kehadiran tugas, dan riwayat ekspor mahasiswa.
     */
    public function index(TranscriptService $transcriptService)
    {
        $student = auth()->user();

        Gate::authorize('create', [Transcript::class, $student]);

        $summary = $transcriptService->buildSummary($student);

        $history = Transcript::where('user_id', $student->id)
            ->latest()
            ->take(10)
            ->get();

        return view('transcripts.index', compact('student', 'summary', 'history'));
    }

    /**
     * Buat berkas PDF transkrip terbaru ke disk privat 'local', catat di tabel transcripts, lalu unduh.
     */
    public function export(TranscriptService $transcriptService)
    {
        $student = auth()->user();

        Gate::authorize('create', [Transcript::class, $student]);

        $transcript = Transcript::create([
            'user_id' => $student->id,
            'requested_by' => $student->id,
            'status' => 'processing',
        ]);

        try {
            $summary = $transcriptService->buildSummary($student);
            $pdfContent = $transcriptService->renderPdf($student, $summary);

            $fileName = 'transkrip_'.Str::slug($student->nim_nip ?: $student->name, '_').'_'.now()->format('Ymd_His').'.pdf';
            $path = "transcripts/{$student->id}/{$fileName}";

            Storage::disk('local')->put($path, $pdfContent);

            $transcript->update([
                'file_path' => $path,
                'status' => 'completed',
            ]);

            return Storage::disk('local')->download(
                $path,
                $fileName,
                ['Content-Type' => 'application/pdf']
            );
        } catch (Throwable $e) {
            $transcript->update(['status' => 'failed']);

            throw $e;
        }
    }

    /**
     * Unduh ulang berkas PDF transkrip dari riwayat dengan proteksi anti-IDOR via TranscriptPolicy.
     */
    public function download(Transcript $transcript)
    {
        Gate::authorize('view', $transcript);

        abort_unless(
            $transcript->file_path && Storage::disk('local')->exists($transcript->file_path),
            404,
            'Berkas transkrip tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $transcript->file_path,
            basename($transcript->file_path),
            ['Content-Type' => 'application/pdf']
        );
    }
}
