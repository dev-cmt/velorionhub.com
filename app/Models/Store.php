<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'name',
        'code',
        'prefix',
        'store_type',
        'phone',
        'email',
        'website',
        'owner_name',
        'address',
        'logo',
        'status',

        'fb_pixels',
        'google_trackings',
    ];

    protected $casts = [
        'fb_pixels' => 'array',
        'google_trackings' => 'array',
    ];

    // One store has many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // If you want store -> products relationship
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function couriers()
    {
        return $this->hasMany(Courier::class);
    }
}
