<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $guarded = [];

    protected $casts = ['is_archived' => 'boolean'];

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }
}
