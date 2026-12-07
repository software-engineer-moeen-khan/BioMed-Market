<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $guarded = [];

    protected $casts = ['is_offer' => 'boolean', 'call_for_price' => 'boolean', 'price' => 'float', 'manufactured_on' => 'date:Y-m-d', 'published_at' => 'datetime'];

    /** Published ads of approved stores: what buyers can see. */
    public function scopeLive($q)
    {
        return $q->where('status', 'published')->whereHas('store', fn ($s) => $s->where('status', 'approved'));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function images()
    {
        return $this->hasMany(AdImage::class)->orderBy('sort_order');
    }

    public function properties()
    {
        return $this->hasMany(AdProperty::class);
    }

    public function sections()
    {
        return $this->hasMany(AdSection::class);
    }

    public function reports()
    {
        return $this->hasMany(AdReport::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
