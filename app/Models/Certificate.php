<?php

namespace App\Models;

use App\Support\PublicDiskUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Certificate extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';

    const STATUS_APPROVED = 'approved';

    const STATUS_REJECTED = 'rejected';

    const KIND_EXTERNAL_PROOF = 'external_proof';

    const KIND_APP_COMPLETION = 'app_completion';

    protected $fillable = [
        'user_id',
        'training_id',
        'training_assignment_id',
        'title',
        'kind',
        'file_path',
        'original_filename',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TrainingAssignment::class, 'training_assignment_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function fileUrl(): string
    {
        return PublicDiskUrl::make($this->file_path) ?? '';
    }

    protected static function booted(): void
    {
        static::deleting(function (Certificate $certificate) {
            if ($certificate->file_path !== null && $certificate->file_path !== '') {
                Storage::disk('public')->delete($certificate->file_path);
            }
        });
    }
}
