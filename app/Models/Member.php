<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name', 
        'email', 
        'phone', 
        'face_descriptor'
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    } 

    public function lastSubscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }
}
