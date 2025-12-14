<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;
    public function users()
    {
        return $this->belongsToMany(User::class, "user_subscription");
    }
    protected $fillable = [
        'name',
        'price',
        'day_time',
        // هر ستون دیگه که میخوای کاربر پر کنه
    ];
}
