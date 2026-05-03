<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\PublicDiskUrl;
use Illuminate\Support\Facades\Storage;

class TrainingModule extends Model
{
    use HasFactory;

    const TYPE_VIDEO = 'video';

    const TYPE_YOUTUBE = 'youtube';

    const TYPE_PDF = 'pdf';

    const TYPE_PPT = 'ppt';

    protected $fillable = [
        'training_id',
        'training_session_id',
        'title',
        'order',
        'type',
        'file_path',
        'youtube_url',
        'content',
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TrainingSession::class, 'training_session_id');
    }

    public function hasFile(): bool
    {
        return $this->file_path !== null && $this->file_path !== '';
    }

    public function fileUrl(): ?string
    {
        if (! $this->hasFile()) {
            return null;
        }

        return PublicDiskUrl::make($this->file_path);
    }

    public function purgeFileFromDisk(): void
    {
        if (! $this->hasFile()) {
            return;
        }

        Storage::disk('public')->delete($this->file_path);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(TrainingProgress::class, 'training_module_id');
    }
}
