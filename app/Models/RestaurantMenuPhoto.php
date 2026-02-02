<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantMenuPhoto extends Model
{
    protected $fillable = ['restaurant_menu_id', 'photo_path', 'description', 'order'];

    public function menu()
    {
        return $this->belongsTo(RestaurantMenu::class, 'restaurant_menu_id');
    }
}
