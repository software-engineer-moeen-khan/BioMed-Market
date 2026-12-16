<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = [];

    protected $casts = ['is_featured' => 'boolean', 'is_subscribable' => 'boolean', 'needs_details' => 'boolean'];
}
