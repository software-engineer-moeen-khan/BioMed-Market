<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Engineer extends Model
{
    protected $guarded = [];

    protected $casts = ['emergency' => 'boolean', 'is_verified' => 'boolean'];

    protected $hidden = ['id_card_front', 'id_card_back'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
