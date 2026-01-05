<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreenEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'video_id',
        'event_type',
        'message',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function video()
    {
        return $this->belongsTo(\App\Models\Video::class);
    }
}
