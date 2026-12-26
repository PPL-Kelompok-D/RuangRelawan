<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityDocumentation extends Model
{
    protected $table = 'dokumentasi_aktivitas';

    protected $fillable = ['community_id', 'activity_id', 'file_dokumentasi', 'keterangan'];
}
