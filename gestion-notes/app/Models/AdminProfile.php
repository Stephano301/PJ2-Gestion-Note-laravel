<?php

namespace App\Models;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Eloquent\Model;

class AdminProfile extends Model
{
    protected $table = 'admin_profile';

    protected $fillable = ['nom', 'email', 'photo'];

    /**
     * Retourne l'URL de la photo ou null si pas de photo
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo && file_exists(storage_path('app/public/' . $this->photo))) {
            return asset('storage/' . $this->photo);
        }
        return null;
    }

    /**
     * Retourne les initiales pour l'avatar par défaut
     */
    public function getInitialesAttribute(): string
    {
        $mots = explode(' ', trim($this->nom));
        $initiales = '';
        foreach (array_slice($mots, 0, 2) as $mot) {
            $initiales .= strtoupper(mb_substr($mot, 0, 1));
        }
        return $initiales ?: 'AD';
    }

    /**
     * Récupère ou crée le profil admin unique
     */
    public static function getInstance(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'nom'   => 'Administrateur',
                'email' => 'admin@gestion-notes.com',
                'photo' => null,
            ]
        );
    }
}