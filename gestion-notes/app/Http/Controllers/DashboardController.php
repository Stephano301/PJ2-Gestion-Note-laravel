<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Note;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistiques globales ──────────────────────────────
        $totalEtudiants = Etudiant::count();
        $totalNotes     = Note::count();

        // ── Étudiants avec leurs notes (pour calculer moyennes) ─
        $etudiants = Etudiant::with('notes')->get();

        // ── Moyenne générale de tous les étudiants ─────────────
        $moyennes = $etudiants
            ->filter(fn($e) => $e->moyenne !== null)
            ->map(fn($e) => $e->moyenne);

        $moyenneGenerale = $moyennes->isNotEmpty()
            ? round($moyennes->avg(), 2)
            : 0;

        // ── Étudiants admis (moyenne >= 10) ────────────────────
        $etudiantsAdmis  = $etudiants->filter(fn($e) => $e->est_admis)->count();
        $tauxReussite    = $totalEtudiants > 0
            ? round(($etudiantsAdmis / $totalEtudiants) * 100)
            : 0;

        // ── Répartition des mentions ────────────────────────────
        $repartition = [
            'echec'      => $etudiants->filter(fn($e) => $e->moyenne !== null && $e->moyenne < 10)->count(),
            'passable'   => $etudiants->filter(fn($e) => $e->moyenne !== null && $e->moyenne >= 10 && $e->moyenne < 12)->count(),
            'assez_bien' => $etudiants->filter(fn($e) => $e->moyenne !== null && $e->moyenne >= 12 && $e->moyenne < 14)->count(),
            'bien'       => $etudiants->filter(fn($e) => $e->moyenne !== null && $e->moyenne >= 14 && $e->moyenne < 16)->count(),
            'tres_bien'  => $etudiants->filter(fn($e) => $e->moyenne !== null && $e->moyenne >= 16)->count(),
        ];

        // ── 5 derniers étudiants ajoutés ───────────────────────
        $derniersEtudiants = Etudiant::latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalEtudiants',
            'totalNotes',
            'moyenneGenerale',
            'etudiantsAdmis',
            'tauxReussite',
            'repartition',
            'derniersEtudiants',
        ));
    }
}