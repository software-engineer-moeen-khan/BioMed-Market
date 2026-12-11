<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $guarded = [];

    protected $hidden = ['id_card_front', 'id_card_back', 'business_card'];

    protected $appends = ['logo_url', 'has_business_card'];

    protected $casts = ['is_verified' => 'boolean', 'hide_contact' => 'boolean', 'is_banner' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }

    public function getHasBusinessCardAttribute(): bool
    {
        return (bool) $this->business_card;
    }
}
