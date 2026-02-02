<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ChambrePhoto;

class Chambre extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'numero_chambre',
        'type_chambre',
        'capacite',
        'prix_nuit',
        'description',
        'disponibilite',
        'equipements',
        'politiques',
    ];

    protected $casts = [
        'disponibilite' => 'boolean',
        'prix_nuit' => 'decimal:2',
        'equipements' => 'array',
        'politiques' => 'array',
    ];

    public function photos()
    {
        return $this->hasMany(ChambrePhoto::class);
    }
}
