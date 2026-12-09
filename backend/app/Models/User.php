<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'is_admin' => 'boolean', 'banned_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $user->referral_code ??= static::newReferralCode();
        });
    }

    /** A random code like BM7KQ2XA; letters that look alike (0/O, 1/I) are left out. */
    public static function newReferralCode(): string
    {
        do {
            $code = 'BM';
            for ($i = 0; $i < 6; $i++) {
                $code .= 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[random_int(0, 31)];
            }
        } while (static::where('referral_code', $code)->exists());

        return $code;
    }

    public function store()
    {
        return $this->hasOne(Store::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Ad::class, 'favorites')->withTimestamps();
    }

    public function engineer()
    {
        return $this->hasOne(Engineer::class);
    }

    public function buyerRequests()
    {
        return $this->hasMany(BuyerRequest::class);
    }

    public function userPackages()
    {
        return $this->hasMany(UserPackage::class);
    }

    public function currentPackage()
    {
        return $this->hasOne(UserPackage::class)->ofMany(['ends_on' => 'max'], fn ($q) => $q->where('starts_on', '<=', today())->where('ends_on', '>=', today()));
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
