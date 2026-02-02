<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PiscinePhoto extends Model
{
    protected $table = 'piscine_photos';

    protected $fillable = [
        'piscine_id',
        'photo_path',
    ];

    public function piscine()
    {
        return $this->belongsTo(Piscine::class);
    }
}
