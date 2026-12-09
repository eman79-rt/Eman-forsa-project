<?php

namespace App\Models;

use App\Enums\JobStatus;
use App\Enums\WorkType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Job extends Model
{
    protected $fillable = ['company_id', 'title', 'description', 'city', 'specialty', 'salary_min', 'salary_max', 'work_type', 'status', 'expires_at', 'slug'];

    protected function casts(): array
    {
        return ['status' => JobStatus::class, 'work_type' => WorkType::class, 'expires_at' => 'date', 'salary_min' => 'integer', 'salary_max' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (Job $job): void {
            if (!$job->slug || $job->isDirty('title')) {
                $job->slug = Str::slug($job->title).'-'.Str::lower(Str::random(6));
            }
        });
    }

    public function company() { return $this->belongsTo(Company::class); }
    public function skills() { return $this->belongsToMany(Skill::class); }
    public function applications() { return $this->hasMany(JobApplication::class); }
    public function audits(): MorphMany { return $this->morphMany(AuditLog::class, 'auditable'); }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', JobStatus::Published)->where(fn ($q) => $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', today()));
    }

    public function scopeCity(Builder $query, ?string $value): Builder { return $value ? $query->where('city', $value) : $query; }
    public function scopeSpecialty(Builder $query, ?string $value): Builder { return $value ? $query->where('specialty', $value) : $query; }
    public function scopeWorkType(Builder $query, ?string $value): Builder { return $value ? $query->where('work_type', $value) : $query; }
    public function scopeSalaryAtLeast(Builder $query, ?int $value): Builder { return $value ? $query->where('salary_max', '>=', $value) : $query; }
    public function getRouteKeyName(): string { return 'slug'; }
}
