<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['titre', 'message', 'type', 'icone', 'lien', 'lu'];

    // Couleur selon le type
    public function getCouleurAttribute(): string
    {
        return match($this->type) {
            'success' => '#22c55e',
            'warning' => '#f59e0b',
            'danger'  => '#ef4444',
            default   => '#3b82f6',
        };
    }

    // Notifications non lues
    public static function nonLues(): int
    {
        return self::where('lu', false)->count();
    }

    // Dernières notifications (10 max)
    public static function dernieres(): \Illuminate\Database\Eloquent\Collection
    {
        return self::orderBy('created_at', 'desc')->limit(10)->get();
    }
}