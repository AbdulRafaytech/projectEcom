<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['name', 'city', 'address', 'image', 'description', 'rating'];

    public function foodItems()
    {
        return $this->hasMany(FoodItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
