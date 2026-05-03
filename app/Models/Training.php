<?php

namespace App\Models;

use App\Support\PublicDiskUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class Training extends Model
{
    use HasFactory;

    const TYPE_EXTERNAL_LINK = 'external_link';

    const TYPE_INTERNAL = 'internal';

    const TYPE_PHYSICAL = 'physical';

    protected $fillable = [
        'title',
        'description',
        'type',
        'external_url',
        'document_path',
        'document_original_name',
        'location',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class)->orderBy('sort_order');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(TrainingModule::class)->orderBy('order');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TrainingAssignment::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'training_assignments')
            ->withPivot(['assigned_at', 'due_date'])
            ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Ordered modules for step-by-step volunteer progress (internal trainings use sessions).
     *
     * @return Collection<int, TrainingModule>
     */
    public function orderedModulesForStepProgress(): Collection
    {
        if ($this->type === self::TYPE_INTERNAL) {
            $this->loadMissing(['sessions.modules']);

            return $this->sessions->sortBy('sort_order')->values()
                ->flatMap(function (TrainingSession $session) {
                    return $session->modules->sortBy('order')->values();
                });
        }

        return $this->modules()->orderBy('order')->get();
    }

    public function isPhysical(): bool
    {
        return $this->type === self::TYPE_PHYSICAL;
    }

    /**
     * Trainings the volunteer may still join (catalog): active, not ended, not already enrolled.
     * Includes trainings that have already started but are still within the enrollment window (before ends_at).
     *
     * @param  Builder<Training>  $query
     * @return Builder<Training>
     */
    public function scopeForVolunteerCatalog(Builder $query, int $userId): Builder
    {
        $enrolledIds = TrainingAssignment::query()
            ->where('user_id', $userId)
            ->pluck('training_id');

        $query->where('is_active', true);

        if ($enrolledIds->isNotEmpty()) {
            $query->whereNotIn('id', $enrolledIds);
        }

        return $query->where(function (Builder $q) {
            $q->whereNull('ends_at')
                ->orWhere('ends_at', '>=', now());
        });
    }

    /**
     * Whether a new volunteer may enroll (self-service or validation).
     * Open until ends_at; may enroll before or after starts_at (content access still gated by learningContentAvailable()).
     */
    public function enrollmentOpenForVolunteer(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->ends_at !== null && now()->gt($this->ends_at)) {
            return false;
        }

        return true;
    }

    /**
     * Learning materials may be viewed (schedule: on or after starts_at; null start means no schedule gate).
     */
    public function learningContentAvailable(): bool
    {
        if ($this->starts_at === null) {
            return true;
        }

        return now()->gte($this->starts_at);
    }

    public function hasDocument(): bool
    {
        return $this->document_path !== null && $this->document_path !== '';
    }

    public function documentUrl(): ?string
    {
        if (! $this->hasDocument()) {
            return null;
        }

        return PublicDiskUrl::make($this->document_path);
    }

    public function purgeDocumentFromDisk(): void
    {
        if (! $this->hasDocument()) {
            return;
        }

        Storage::disk('public')->delete($this->document_path);
    }

    protected static function booted(): void
    {
        static::deleting(function (Training $training) {
            $training->purgeDocumentFromDisk();
            foreach (TrainingModule::query()->where('training_id', $training->id)->cursor() as $module) {
                $module->purgeFileFromDisk();
            }
        });
    }
}
