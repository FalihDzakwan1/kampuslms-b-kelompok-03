<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Submission;
use App\Models\Transcript;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TranscriptTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createAssignment(Course $course, array $attrs = []): Assignment
    {
        return Assignment::create(array_merge([
            'course_id' => $course->id,
            'created_by' => $course->lecturer_id,
            'title' => 'Tugas Kuliah',
            'instructions' => 'Kerjakan sesuai instruksi.',
            'due_at' => now()->addDays(3),
            'max_score' => 100,
            'allow_late' => true,
            'status' => 'published',
        ], $attrs));
    }

    private function createSubmission(Assignment $assignment, User $student, bool $isLate = false): Submission
    {
        return Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
            'file_path' => "submissions/{$assignment->id}/uji_{$student->id}.pdf",
            'original_name' => 'tugas.pdf',
            'file_size' => 1024,
            'submitted_at' => now(),
            'is_late' => $isLate,
        ]);
    }

    public function test_mahasiswa_dapat_melihat_halaman_transkrip_dan_rekap_kehadiran_tugas(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa', 'nim_nip' => '10241099']);
        $course = Course::factory()->create([
            'code' => 'SI2514099',
            'name' => 'Pemrograman Web Lanjut',
            'sks' => 3,
            'lecturer_id' => $dosen->id,
            'status' => 'active',
        ]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        $assignmentOnTime = $this->createAssignment($course, ['title' => 'Tugas 1']);
        $assignmentLate = $this->createAssignment($course, ['title' => 'Tugas 2']);
        // Tugas ke-3 belum dikumpulkan untuk memastikan persentase kehadiran dihitung akurat (2/3 = 66.7%)
        $this->createAssignment($course, ['title' => 'Tugas 3']);

        $sub1 = $this->createSubmission($assignmentOnTime, $student, false);
        $sub2 = $this->createSubmission($assignmentLate, $student, true);

        Grade::create([
            'submission_id' => $sub1->id,
            'graded_by' => $dosen->id,
            'score' => 90,
            'graded_at' => now(),
        ]);
        Grade::create([
            'submission_id' => $sub2->id,
            'graded_by' => $dosen->id,
            'score' => 80,
            'graded_at' => now(),
        ]);

        $response = $this->actingAs($student)->get(route('mahasiswa.transcript.index'));

        $response->assertOk();
        $response->assertSee('SI2514099');
        $response->assertSee('Pemrograman Web Lanjut');
        $response->assertSee('2/3 Tugas (66.7%)');
        $response->assertSee('85.0');
    }

    public function test_halaman_transkrip_aman_saat_mahasiswa_belum_memiliki_mata_kuliah(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $response = $this->actingAs($student)->get(route('mahasiswa.transcript.index'));

        $response->assertOk();
        $response->assertSee('Anda belum terdaftar pada mata kuliah apa pun.');
    }

    public function test_mahasiswa_dapat_mengekspor_dan_mengunduh_transkrip_pdf(): void
    {
        Storage::fake('local');

        $dosen = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa', 'nim_nip' => '10241026']);
        $course = Course::factory()->create([
            'code' => 'SI2514024',
            'name' => 'Pemrograman Web',
            'sks' => 3,
            'lecturer_id' => $dosen->id,
        ]);
        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        $assignment = $this->createAssignment($course);
        $submission = $this->createSubmission($assignment, $student, false);
        Grade::create([
            'submission_id' => $submission->id,
            'graded_by' => $dosen->id,
            'score' => 88,
            'graded_at' => now(),
        ]);

        $response = $this->actingAs($student)->post(route('mahasiswa.transcript.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $content = $response->streamedContent();
        $this->assertStringStartsWith('%PDF-1.4', $content);
        $this->assertStringContainsString('SI2514024', $content);

        $transcript = Transcript::where('user_id', $student->id)->first();
        $this->assertNotNull($transcript);
        $this->assertSame('completed', $transcript->status);
        Storage::disk('local')->assertExists($transcript->file_path);
    }

    public function test_mahasiswa_lain_ditolak_mengunduh_transkrip_milik_orang_lain(): void
    {
        Storage::fake('local');

        $pemilik = User::factory()->create(['role' => 'mahasiswa']);
        $pengintip = User::factory()->create(['role' => 'mahasiswa']);

        $path = "transcripts/{$pemilik->id}/transkrip_test.pdf";
        Storage::disk('local')->put($path, '%PDF-1.4 dummy');

        $transcript = Transcript::create([
            'user_id' => $pemilik->id,
            'requested_by' => $pemilik->id,
            'file_path' => $path,
            'status' => 'completed',
        ]);

        $this->actingAs($pengintip)
            ->get(route('transcripts.download', $transcript))
            ->assertForbidden();

        $this->actingAs($pemilik)
            ->get(route('transcripts.download', $transcript))
            ->assertOk();
    }

    public function test_non_mahasiswa_dan_tamu_tidak_dapat_mengakses_rute_transkrip_mahasiswa(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);

        $this->get(route('mahasiswa.transcript.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($dosen)
            ->get(route('mahasiswa.transcript.index'))
            ->assertForbidden();
    }
}
