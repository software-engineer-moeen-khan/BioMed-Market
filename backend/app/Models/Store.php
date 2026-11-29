<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $guarded = [];

    protected $hidden = ['id_card_front', 'id_card_back'];

    protected $appends = ['logo_url', 'banner_url'];

    protected $casts = ['is_verified' => 'boolean', 'hide_contact' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function getBannerUrlAttribute()
    {
        return $this->banner ? asset('storage/'.$this->banner) : null;
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }
}
