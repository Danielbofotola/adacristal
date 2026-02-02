<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SallePhoto extends Model
{
    protected $fillable = ['salle_id', 'photo_path', 'description', 'order'];

    public function salle()
    {
        return $this->belongsTo(SalleConference::class);
    }
}
