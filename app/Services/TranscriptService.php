<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Collection;

class TranscriptService
{
    /**
     * Susun ringkasan transkrip nilai dan rekap kehadiran tugas mahasiswa tanpa N+1 query.
     */
    public function buildSummary(User $student): array
    {
        $courses = $student->courses()
            ->with('lecturer')
            ->orderBy('code')
            ->get();

        if ($courses->isEmpty()) {
            return [
                'rows' => collect(),
                'totals' => [
                    'total_courses' => 0,
                    'total_sks' => 0,
                    'total_assignments' => 0,
                    'total_submitted' => 0,
                    'total_on_time' => 0,
                    'total_late' => 0,
                    'total_missing' => 0,
                    'attendance_rate' => 0.0,
                    'total_graded' => 0,
                    'cumulative_avg' => null,
                    'cumulative_letter' => '-',
                ],
            ];
        }

        $courseIds = $courses->pluck('id');

        $assignmentsByCourse = Assignment::whereIn('course_id', $courseIds)
            ->where('status', 'published')
            ->orderBy('due_at')
            ->get()
            ->groupBy('course_id');

        $allAssignmentIds = $assignmentsByCourse->flatten()->pluck('id');

        $submissionsByAssignment = $allAssignmentIds->isNotEmpty()
            ? Submission::where('user_id', $student->id)
                ->whereIn('assignment_id', $allAssignmentIds)
                ->with('grade')
                ->get()
                ->keyBy('assignment_id')
            : collect();

        $rows = $courses->map(function ($course) use ($assignmentsByCourse, $submissionsByAssignment) {
            return $this->summarizeCourse(
                $course,
                $assignmentsByCourse->get($course->id, collect()),
                $submissionsByAssignment
            );
        });

        $totalAssignments = $rows->sum('total_assignments');
        $totalOnTime = $rows->sum('on_time_count');
        $totalLate = $rows->sum('late_count');
        $totalSubmitted = $totalOnTime + $totalLate;
        $totalMissing = $rows->sum('missing_count');
        $attendanceRate = $totalAssignments > 0
            ? round(($totalSubmitted / $totalAssignments) * 100, 1)
            : 0.0;

        $gradedScores = $rows->flatMap(fn (array $row) => $row['scores']);
        $totalGraded = $gradedScores->count();
        $cumulativeAvg = $totalGraded > 0 ? round($gradedScores->avg(), 1) : null;

        return [
            'rows' => $rows,
            'totals' => [
                'total_courses' => $courses->count(),
                'total_sks' => $courses->sum('sks'),
                'total_assignments' => $totalAssignments,
                'total_submitted' => $totalSubmitted,
                'total_on_time' => $totalOnTime,
                'total_late' => $totalLate,
                'total_missing' => $totalMissing,
                'attendance_rate' => $attendanceRate,
                'total_graded' => $totalGraded,
                'cumulative_avg' => $cumulativeAvg,
                'cumulative_letter' => $this->toLetterGrade($cumulativeAvg),
            ],
        ];
    }

    /**
     * Hasilkan biner PDF (%PDF-1.4) transkrip nilai dan rekap kehadiran tugas mahasiswa.
     */
    public function renderPdf(User $student, array $summary): string
    {
        $totals = $summary['totals'];
        $rows = $summary['rows'];
        $printedAt = now()->translatedFormat('d M Y, H:i').' WIB';

        $pages = [];
        $commands = [];

        $addHeader = function (array &$cmds) use ($student, $totals, $printedAt): float {
            // Header banner biru tua (A4 = 595 x 842 pt)
            $cmds[] = '0.039 0.145 0.251 rg 36 742 523 64 re f';
            $cmds[] = $this->pdfText(50, 782, 15, 'F2', 'KAMPUSLMS - TRANSKRIP NILAI AKADEMIK', [1, 1, 1]);
            $cmds[] = $this->pdfText(50, 762, 9.5, 'F1', 'Laporan Capaian Nilai dan Rekap Kehadiran Tugas Mahasiswa', [0.82, 0.90, 0.98]);

            // Kotak identitas mahasiswa
            $cmds[] = '0.96 0.97 0.99 rg 36 664 523 68 re f';
            $cmds[] = '0.85 0.88 0.92 RG 0.8 w 36 664 523 68 re S';

            $cmds[] = $this->pdfText(48, 714, 9, 'F2', 'Nama Mahasiswa', [0.2, 0.25, 0.33]);
            $cmds[] = $this->pdfText(135, 714, 9, 'F1', ': '.$this->truncate($student->name, 34), [0.1, 0.14, 0.2]);
            $cmds[] = $this->pdfText(48, 697, 9, 'F2', 'NIM / ID', [0.2, 0.25, 0.33]);
            $cmds[] = $this->pdfText(135, 697, 9, 'F1', ': '.($student->nim_nip ?: '-'), [0.1, 0.14, 0.2]);
            $cmds[] = $this->pdfText(48, 680, 9, 'F2', 'Email', [0.2, 0.25, 0.33]);
            $cmds[] = $this->pdfText(135, 680, 9, 'F1', ': '.$this->truncate($student->email, 34), [0.1, 0.14, 0.2]);

            $avgText = $totals['cumulative_avg'] !== null
                ? number_format($totals['cumulative_avg'], 1).' ('.$totals['cumulative_letter'].')'
                : '-';

            $cmds[] = $this->pdfText(340, 714, 9, 'F2', 'Tanggal Cetak', [0.2, 0.25, 0.33]);
            $cmds[] = $this->pdfText(420, 714, 9, 'F1', ': '.$printedAt, [0.1, 0.14, 0.2]);
            $cmds[] = $this->pdfText(340, 697, 9, 'F2', 'Total MK / SKS', [0.2, 0.25, 0.33]);
            $cmds[] = $this->pdfText(420, 697, 9, 'F1', ': '.$totals['total_courses'].' MK / '.$totals['total_sks'].' SKS', [0.1, 0.14, 0.2]);
            $cmds[] = $this->pdfText(340, 680, 9, 'F2', 'Rata-rata / Hadir', [0.2, 0.25, 0.33]);
            $cmds[] = $this->pdfText(420, 680, 9, 'F1', ': '.$avgText.' | '.$totals['attendance_rate'].'%', [0.1, 0.14, 0.2]);

            return 642.0;
        };

        $addTableHeader = function (array &$cmds, float $y): float {
            $cmds[] = '0.92 0.94 0.97 rg 36 '.($y - 20).' 523 22 re f';
            $cmds[] = '0.78 0.82 0.88 RG 0.6 w 36 '.($y - 20).' 523 22 re S';
            $cmds[] = $this->pdfText(42, $y - 12, 8.5, 'F2', 'No', [0.15, 0.2, 0.28]);
            $cmds[] = $this->pdfText(64, $y - 12, 8.5, 'F2', 'Kode', [0.15, 0.2, 0.28]);
            $cmds[] = $this->pdfText(120, $y - 12, 8.5, 'F2', 'Mata Kuliah & Pengampu', [0.15, 0.2, 0.28]);
            $cmds[] = $this->pdfText(312, $y - 12, 8.5, 'F2', 'SKS', [0.15, 0.2, 0.28]);
            $cmds[] = $this->pdfText(346, $y - 12, 8.5, 'F2', 'Hadir Tugas', [0.15, 0.2, 0.28]);
            $cmds[] = $this->pdfText(450, $y - 12, 8.5, 'F2', 'Rata-rata', [0.15, 0.2, 0.28]);
            $cmds[] = $this->pdfText(515, $y - 12, 8.5, 'F2', 'Mutu', [0.15, 0.2, 0.28]);

            return $y - 20;
        };

        $y = $addHeader($commands);
        $y = $addTableHeader($commands, $y);

        if ($rows->isEmpty()) {
            $commands[] = '0.85 0.88 0.92 RG 0.6 w 36 '.($y - 34).' 523 34 re S';
            $commands[] = $this->pdfText(48, $y - 20, 9, 'F1', 'Belum terdapat mata kuliah yang diikuti untuk dicetak pada transkrip.', [0.35, 0.4, 0.48]);
            $y -= 34;
        } else {
            foreach ($rows as $index => $row) {
                if ($y < 110) {
                    $pages[] = implode("\n", $commands);
                    $commands = [];
                    $y = $addHeader($commands);
                    $y = $addTableHeader($commands, $y);
                }

                $rowHeight = 28;
                $commands[] = '0.86 0.89 0.93 RG 0.5 w 36 '.($y - $rowHeight).' 523 '.$rowHeight.' re S';

                $course = $row['course'];
                $attendanceLabel = $row['submitted_count'].'/'.$row['total_assignments'].' ('.$row['attendance_rate'].'%)';
                if ($row['late_count'] > 0) {
                    $attendanceLabel .= ' *'.$row['late_count'].' telat';
                }
                $avgLabel = $row['avg_score'] !== null ? number_format($row['avg_score'], 1) : '-';

                $commands[] = $this->pdfText(43, $y - 12, 8.5, 'F1', (string) ($index + 1), [0.2, 0.24, 0.3]);
                $commands[] = $this->pdfText(64, $y - 12, 8.5, 'F2', $this->truncate($course->code, 10), [0.1, 0.25, 0.5]);
                $commands[] = $this->pdfText(120, $y - 11, 8.5, 'F2', $this->truncate($course->name, 33), [0.1, 0.14, 0.2]);
                $commands[] = $this->pdfText(120, $y - 22, 7.5, 'F1', 'Dosen: '.$this->truncate($course->lecturer->name ?? '-', 30), [0.42, 0.47, 0.55]);
                $commands[] = $this->pdfText(316, $y - 12, 8.5, 'F1', (string) ($course->sks ?? 0), [0.2, 0.24, 0.3]);
                $commands[] = $this->pdfText(346, $y - 12, 8, 'F1', $this->truncate($attendanceLabel, 22), [0.2, 0.24, 0.3]);
                $commands[] = $this->pdfText(458, $y - 12, 8.5, 'F2', $avgLabel, [0.1, 0.14, 0.2]);
                $commands[] = $this->pdfText(522, $y - 12, 8.5, 'F2', $row['grade_letter'], [0.1, 0.14, 0.2]);

                $y -= $rowHeight;
            }
        }

        // Ringkasan bawah tabel
        $y -= 18;
        if ($y < 95) {
            $pages[] = implode("\n", $commands);
            $commands = [];
            $y = 770;
        }

        $commands[] = '0.96 0.98 1.0 rg 36 '.($y - 46).' 523 46 re f';
        $commands[] = '0.82 0.87 0.94 RG 0.6 w 36 '.($y - 46).' 523 46 re S';
        $commands[] = $this->pdfText(48, $y - 16, 8.5, 'F2', 'Ringkasan Kehadiran Tugas:', [0.15, 0.22, 0.32]);
        $commands[] = $this->pdfText(
            48,
            $y - 31,
            8.5,
            'F1',
            sprintf(
                'Tepat Waktu: %d | Terlambat: %d | Belum Kumpul: %d | Total Tugas Terpublikasi: %d (%s%% hadir)',
                $totals['total_on_time'],
                $totals['total_late'],
                $totals['total_missing'],
                $totals['total_assignments'],
                $totals['attendance_rate']
            ),
            [0.25, 0.3, 0.38]
        );

        $commands[] = $this->pdfText(36, 42, 7.5, 'F1', 'Dokumen ini diterbitkan secara otomatis oleh sistem KampusLMS | Skala Mutu: A>=85, B>=75, C>=65, D>=55, E<55', [0.45, 0.5, 0.58]);
        $pages[] = implode("\n", $commands);

        return $this->compilePdfDocument($pages);
    }

    private function summarizeCourse($course, Collection $assignments, Collection $submissionsByAssignment): array
    {
        $totalAssignments = $assignments->count();
        $onTimeCount = 0;
        $lateCount = 0;
        $scores = collect();

        foreach ($assignments as $assignment) {
            $submission = $submissionsByAssignment->get($assignment->id);
            if (! $submission) {
                continue;
            }

            if ($submission->is_late) {
                $lateCount++;
            } else {
                $onTimeCount++;
            }

            if ($submission->grade !== null) {
                $scores->push((float) $submission->grade->score);
            }
        }

        $submittedCount = $onTimeCount + $lateCount;
        $missingCount = max(0, $totalAssignments - $submittedCount);
        $attendanceRate = $totalAssignments > 0
            ? round(($submittedCount / $totalAssignments) * 100, 1)
            : 0.0;

        $gradedCount = $scores->count();
        $avgScore = $gradedCount > 0 ? round($scores->avg(), 1) : null;

        return [
            'course' => $course,
            'total_assignments' => $totalAssignments,
            'submitted_count' => $submittedCount,
            'on_time_count' => $onTimeCount,
            'late_count' => $lateCount,
            'missing_count' => $missingCount,
            'attendance_rate' => $attendanceRate,
            'graded_count' => $gradedCount,
            'scores' => $scores,
            'avg_score' => $avgScore,
            'grade_letter' => $this->toLetterGrade($avgScore),
        ];
    }

    private function toLetterGrade(?float $score): string
    {
        if ($score === null) {
            return '-';
        }

        return match (true) {
            $score >= 85 => 'A',
            $score >= 75 => 'B',
            $score >= 65 => 'C',
            $score >= 55 => 'D',
            default => 'E',
        };
    }

    private function pdfText(float $x, float $y, float $size, string $font, string $text, array $rgb): string
    {
        $clean = $this->sanitizePdfText($text);
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);

        return sprintf(
            '%.3f %.3f %.3f rg BT /%s %.2f Tf %.2f %.2f Td (%s) Tj ET',
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $font,
            $size,
            $x,
            $y,
            $escaped
        );
    }

    private function sanitizePdfText(string $text): string
    {
        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        $clean = $ascii !== false ? $ascii : $text;

        return preg_replace('/[^\x20-\x7E]/', ' ', $clean) ?? '';
    }

    private function truncate(string $text, int $limit): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, max(1, $limit - 3)).'...';
    }

    /**
     * Susun file biner PDF 1.4 lengkap beserta tabel offset xref agar valid di semua PDF reader.
     *
     * @param  array<int, string>  $pageStreams
     */
    private function compilePdfDocument(array $pageStreams): string
    {
        $objects = [];
        // 1: Catalog, 2: Pages, 3: Helvetica, 4: Helvetica-Bold
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $pageObjectIds = [];
        $nextId = 5;

        foreach ($pageStreams as $stream) {
            $contentId = $nextId++;
            $pageId = $nextId++;

            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $pageObjectIds[] = $pageId.' 0 R';
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $pageObjectIds).'] /Count '.count($pageObjectIds).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjects}\n0000000000 65535 f \n";

        for ($i = 1; $i < $totalObjects; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjects} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
