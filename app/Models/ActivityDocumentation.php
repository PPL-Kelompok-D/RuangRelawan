<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityDocumentation extends Model
{
    protected $table = 'dokumentasi_aktivitas';

    protected $fillable = ['community_id', 'activity_id', 'file_dokumentasi', 'keterangan'];

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
