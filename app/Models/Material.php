<?php

namespace App\Models;

use App\Models\Concerns\HasFormattedFileSize;
use App\Services\DashboardCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
    use HasFactory, HasFormattedFileSize;

    protected $fillable = [
        'course_id',
        'uploaded_by',
        'title',
        'description',
        'type',
        'file_path',
        'original_name',
        'file_size',
        'mime_type',
        'external_url',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by')->withTrashed();
    }

    protected static function booted(): void
    {
        static::deleting(function (Material $material) {
            if ($material->file_path && Storage::disk('local')->exists($material->file_path)) {
                Storage::disk('local')->delete($material->file_path);
            }
        });

        // [ACCPT-PERF-CACHE] Pembersihan otomatis cache dashboard saat materi baru diunggah atau dihapus
        static::saved(fn () => DashboardCacheService::clearGlobalStats());
        static::deleted(fn () => DashboardCacheService::clearGlobalStats());
    }
}
