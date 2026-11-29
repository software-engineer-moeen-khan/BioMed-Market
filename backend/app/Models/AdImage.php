<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdImage extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $appends = ['url'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }

    public function getUrlAttribute()
    {
        return asset('storage/'.$this->path);
    }
}
