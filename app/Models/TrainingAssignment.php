<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['training_id', 'user_id', 'assigned_at', 'due_date', 'completed_at'];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'due_date' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(TrainingProgress::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'training_assignment_id');
    }

    public function isComplete(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Approximate completion 0–100 for progress bars (by training type).
     */
    public function progressPercent(): int
    {
        if ($this->isComplete()) {
            return 100;
        }

        $training = $this->training;
        $this->loadMissing(['progressRecords', 'certificates']);

        return match ($training->type) {
            Training::TYPE_INTERNAL => $this->internalProgressPercent($training),
            Training::TYPE_EXTERNAL_LINK => $this->externalProgressPercent(),
            Training::TYPE_PHYSICAL => 0,
            default => 0,
        };
    }

    private function internalProgressPercent(Training $training): int
    {
        $mods = $training->orderedModulesForStepProgress();
        $total = $mods->count();
        if ($total === 0) {
            return 0;
        }

        $moduleIds = $mods->pluck('id')->map(fn ($id) => (int) $id)->all();
        $done = $this->progressRecords->filter(function ($p) use ($moduleIds) {
            return in_array((int) $p->training_module_id, $moduleIds, true)
                && ($p->completed_at !== null || (int) $p->progress_percent >= 100);
        })->count();

        return (int) floor(($done / $total) * 100);
    }

    private function externalProgressPercent(): int
    {
        $proofs = $this->certificates->where('kind', Certificate::KIND_EXTERNAL_PROOF);
        if ($proofs->where('status', Certificate::STATUS_APPROVED)->isNotEmpty()) {
            return 100;
        }
        if ($proofs->where('status', Certificate::STATUS_PENDING)->isNotEmpty()) {
            return 50;
        }

        return 0;
    }
}
