<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name', 
        'slug', 
        'duration_in_days', 
        'price', 
    ];

    public function subscriptions(){
        return $this->hasMany(Subscription::class);
    }
}
