<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPackage extends Model
{
    protected $guarded = [];

    protected $casts = ['starts_on' => 'date:Y-m-d', 'ends_on' => 'date:Y-m-d'];

    protected $appends = ['is_active'];

    public function getIsActiveAttribute(): bool
    {
        return $this->ends_on->endOfDay()->isFuture();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
