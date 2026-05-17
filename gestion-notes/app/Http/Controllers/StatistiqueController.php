<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Note;

class StatistiqueController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with('notes')->get();

        $moyennes = $etudiants
            ->filter(fn($e) => $e->moyenne !== null)
            ->map(fn($e) => $e->moyenne);

        $stats = [
            'moyenne_generale' => $moyennes->isNotEmpty() ? round($moyennes->avg(), 2) : 0,
            'moyenne_haute'    => $moyennes->isNotEmpty() ? $moyennes->max() : 0,
            'moyenne_basse'    => $moyennes->isNotEmpty() ? $moyennes->min() : 0,
            'taux_reussite'    => $etudiants->count() > 0
                ? round(($etudiants->filter(fn($e) => $e->est_admis)->count() / $etudiants->count()) * 100)
                : 0,
        ];

        // Top 5 meilleurs étudiants
        $topEtudiants = $etudiants
            ->filter(fn($e) => $e->moyenne !== null)
            ->sortByDesc(fn($e) => $e->moyenne)
            ->take(5);

        // Moyennes par matière
        $moyennesParMatiere = Note::selectRaw('matiere, AVG(note) as moyenne, COUNT(*) as total')
            ->groupBy('matiere')
            ->orderByDesc('moyenne')
            ->get();

        return view('statistiques.index', compact(
            'stats',
            'topEtudiants',
            'moyennesParMatiere',
            'etudiants',
        ));
    }
}