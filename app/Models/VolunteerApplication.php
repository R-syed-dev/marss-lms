<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerApplication extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_SUBMITTED = 'submitted';

    protected $table = 'volunteers';

    protected $fillable = [
        'user_id',
        'status',
        'application_data',
        'volunteer_signature_path',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'application_data' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isSubmitted(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
