<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;



class Video extends Model
{

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_video')
            ->withPivot(['sort_order', 'is_active'])
            ->withTimestamps();
    }


    protected $fillable = [
        'code',
        'name',
        'path',
        'original_name',
        'mime',
        'size_bytes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'size_bytes' => 'integer',
    ];

    public function getPublicUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
