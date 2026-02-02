<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestaurantMenu extends Model
{
    protected $table = 'restaurant_menu';
    protected $fillable = [
        'nom_article',
        'description',
        'prix',
        'type',
        'photo_article',
        'est_disponible',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(RestaurantMenuPhoto::class, 'restaurant_menu_id')->orderBy('order');
    }
}
