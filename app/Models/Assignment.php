<?php

namespace App\Models;

use App\Services\DashboardCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'created_by',
        'title',
        'instructions',
        'due_at',
        'max_score',
        'allow_late',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'max_score' => 'integer',
            'allow_late' => 'boolean',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function grades()
    {
        return $this->hasManyThrough(Grade::class, Submission::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Assignment $assignment) {
            $assignment->submissions->each->delete();
        });

        // [ACCPT-PERF-CACHE] Pembersihan otomatis cache dashboard saat penugasan dibuat, diubah, atau dihapus
        static::saved(fn () => DashboardCacheService::clearGlobalStats());
        static::deleted(fn () => DashboardCacheService::clearGlobalStats());
    }
}
