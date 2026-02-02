<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['cle', 'valeur', 'description', 'logo_path', 'favicon_path'];

    /**
     * Récupérer une valeur par clé
     */
    public static function get($cle, $default = null)
    {
        $setting = self::where('cle', $cle)->first();
        return $setting ? $setting->valeur : $default;
    }

    /**
     * Définir une valeur
     */
    public static function set($cle, $valeur, $description = null)
    {
        return self::updateOrCreate(
            ['cle' => $cle],
            ['valeur' => $valeur, 'description' => $description]
        );
    }

    /**
     * Récupérer le logo
     */
    public static function getLogo()
    {
        $logo = self::where('cle', 'logo')->first();
        return $logo && $logo->logo_path ? $logo->logo_path : 'asset/img/Logo.png';
    }

    /**
     * Récupérer le favicon
     */
    public static function getFavicon()
    {
        $favicon = self::where('cle', 'favicon')->first();
        return $favicon && $favicon->favicon_path ? $favicon->favicon_path : 'asset/img/favicon.png';
    }
}
