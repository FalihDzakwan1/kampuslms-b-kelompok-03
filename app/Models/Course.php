<?php

namespace App\Models;

use App\Services\DashboardCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'sks',
        'lecturer_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sks' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id')->withTrashed();
    }

    public function students()
    {
        return $this->belongsToMany(User::class)->withPivot('enrolled_at')->withTimestamps();
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (Course $course) {
            $course->materials->each->delete();
            $course->assignments->each->delete();
        });

        // [ACCPT-PERF-CACHE] Pembersihan otomatis cache dashboard saat data mata kuliah bertambah, berubah, atau dihapus
        static::saved(fn () => DashboardCacheService::clearGlobalStats());
        static::deleted(fn () => DashboardCacheService::clearGlobalStats());
    }
}
