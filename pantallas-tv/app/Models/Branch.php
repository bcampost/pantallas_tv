<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'token',
        'is_active',
        'reload_version','first_seen_at',
        'last_online_started_at',
        'last_offline_at',
        'total_online_seconds',



        // monitoreo (si ya existen en tu tabla)
        'playlist_version',
        'last_seen_at',
        'last_seen_ip',
        'last_user_agent',
        'last_video_id',
        'last_error',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'playlist_version' => 'integer',
        'last_seen_at' => 'datetime',
        'last_video_id' => 'integer',
        'reload_version' => 'integer',
        'first_seen_at' => 'datetime',
        'last_online_started_at' => 'datetime',
        'last_offline_at' => 'datetime',
        'total_online_seconds' => 'integer',


    ];

    protected static function booted()
    {
        static::creating(function (Branch $branch) {
            if (empty($branch->token)) {
                $branch->token = (string) Str::uuid();
            }
        });
    }

    public function videos()
    {
        return $this->belongsToMany(\App\Models\Video::class, 'branch_video')
            ->withPivot(['sort_order', 'is_active'])
            ->withTimestamps()
            ->orderBy('branch_video.sort_order');
    }

    public function lastVideo()
    {
        return $this->belongsTo(\App\Models\Video::class, 'last_video_id');
    }

    public function events()
    {
        return $this->hasMany(\App\Models\ScreenEvent::class);
    }

}
