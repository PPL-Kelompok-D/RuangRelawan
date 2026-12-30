<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $table = 'aktivitas';

    protected $primaryKey = 'id_aktivitas';

    public $incrementing = false;

    protected $keyType = 'string';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'batas_pendaftaran' => 'datetime',
            'donasi_aktif' => 'boolean',
            'kuota_relawan' => 'integer',
            'target_donasi' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Activity $activity): void {
            if (empty($activity->title) && ! empty($activity->judul)) {
                $activity->title = $activity->judul;
            }
        });
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class, 'community_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'id_kategori',
            'id_kategori'
        );
    }
}
