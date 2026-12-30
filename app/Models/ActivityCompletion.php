<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityCompletion extends Model
{
    protected $fillable = [
        'activity_id',
        'submitted_by',
        'summary',
        'hasil_aktual',
        'documentation_path',
        'submitted_at'
    ];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime'];
    }

    public function getRingkasanPelaksanaanAttribute(): ?string
    {
        return $this->summary;
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}