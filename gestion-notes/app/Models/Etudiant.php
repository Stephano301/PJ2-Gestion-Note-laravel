<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Etudiant extends Model
{
    // ─── Table associée ───────────────────────────────────────
    protected $table = 'etudiants';

    // ─── Champs autorisés à l'insertion en masse ──────────────
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'date_naissance',
        'adresse',
    ];

    // ─── Conversion automatique des types ─────────────────────
    protected $casts = [
        'date_naissance' => 'date',
    ];

    // ══════════════════════════════════════════════════════════
    //  RELATION One-to-Many
    //  Un étudiant possède plusieurs notes
    // ══════════════════════════════════════════════════════════
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'etudiant_id');
    }

    // ══════════════════════════════════════════════════════════
    //  ACCESSEURS — Calculs automatiques
    // ══════════════════════════════════════════════════════════

    /**
     * Calcule la moyenne pondérée de l'étudiant
     * Formule : Σ(note × coefficient) / Σ(coefficients)
     */
    public function getMoyenneAttribute(): float|null
    {
        $notes = $this->notes;

        if ($notes->isEmpty()) {
            return null;
        }

        $totalPondere    = $notes->sum(fn($n) => $n->note * $n->coefficient);
        $totalCoefficient = $notes->sum('coefficient');

        return round($totalPondere / $totalCoefficient, 2);
    }

    /**
     * Retourne la mention selon la moyenne
     */
    public function getMentionAttribute(): string
    {
        $moyenne = $this->moyenne;

        if ($moyenne === null)     return 'Aucune note';
        if ($moyenne >= 16)        return 'Très bien';
        if ($moyenne >= 14)        return 'Bien';
        if ($moyenne >= 12)        return 'Assez bien';
        if ($moyenne >= 10)        return 'Passable';
        return                            'Échec';
    }

    /**
     * Retourne la couleur Bootstrap associée à la mention
     */
    public function getCouleurMentionAttribute(): string
    {
        $moyenne = $this->moyenne;

        if ($moyenne === null)  return 'secondary';
        if ($moyenne >= 16)     return 'success';
        if ($moyenne >= 14)     return 'primary';
        if ($moyenne >= 12)     return 'info';
        if ($moyenne >= 10)     return 'warning';
        return                         'danger';
    }

    /**
     * Retourne le nom complet de l'étudiant
     */
    public function getNomCompletAttribute(): string
    {
        return $this->nom . ' ' . $this->prenom;
    }

    /**
     * Vérifie si l'étudiant est admis (moyenne >= 10)
     */
    public function getEstAdmisAttribute(): bool
    {
        return $this->moyenne !== null && $this->moyenne >= 10;
    }
}