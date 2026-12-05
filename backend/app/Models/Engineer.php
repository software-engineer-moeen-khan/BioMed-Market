<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Engineer extends Model
{
    protected $guarded = [];

    protected $casts = ['emergency' => 'boolean', 'is_verified' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
