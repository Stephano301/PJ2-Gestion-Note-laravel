<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    // ─── Table associée ───────────────────────────────────────
    protected $table = 'notes';

    // ─── Champs autorisés à l'insertion en masse ──────────────
    protected $fillable = [
        'etudiant_id',
        'matiere',
        'note',
        'coefficient',
        'date_note',
    ];

    // ─── Conversion automatique des types ─────────────────────
    protected $casts = [
        'note'        => 'float',
        'coefficient' => 'integer',
        'date_note'   => 'date',
    ];

    // ══════════════════════════════════════════════════════════
    //  RELATION inverse (Many-to-One)
    //  Une note appartient à un seul étudiant
    // ══════════════════════════════════════════════════════════
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id');
    }

    // ══════════════════════════════════════════════════════════
    //  ACCESSEURS
    // ══════════════════════════════════════════════════════════

    /**
     * Retourne la note formatée sur 20
     */
    public function getNoteFormateeAttribute(): string
    {
        return number_format($this->note, 2) . ' / 20';
    }

    /**
     * Retourne la couleur selon la note
     */
    public function getCouleurNoteAttribute(): string
    {
        if ($this->note >= 16) return 'success';
        if ($this->note >= 14) return 'primary';
        if ($this->note >= 12) return 'info';
        if ($this->note >= 10) return 'warning';
        return 'danger';
    }
}