<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Banner advertisement shown on Home or on every ad page. */
class Promo extends Model
{
    protected $guarded = [];

    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }
}
