<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuyerRequest extends Model
{
    protected $guarded = [];

    /** Requests live for the number of days the admin sets (default 7), then are deleted. */
    public static function purgeExpired(): void
    {
        $days = (int) (Setting::find('request_days')?->value ?: 7);
        static::where('created_at', '<', now()->subDays($days))->delete();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
