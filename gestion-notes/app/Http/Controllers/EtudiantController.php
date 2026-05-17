<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Notification;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    // ── Liste de tous les étudiants (+ recherche) ──────────────
    public function index(Request $request)
    {
        $query = Etudiant::with('notes');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom',    'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email',  'like', "%{$search}%");
            });
        }

        $etudiants = $query->latest()->paginate(10);

        return view('etudiants.index', compact('etudiants'));
    }

    // ── Formulaire création ────────────────────────────────────
    public function create()
    {
        return view('etudiants.create');
    }

    // ── Enregistrement d'un nouvel étudiant ───────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'email'          => 'required|email|unique:etudiants,email',
            'telephone'      => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date|before:today',
            'adresse'        => 'nullable|string|max:255',
        ], [
            'nom.required'          => 'Le nom est obligatoire.',
            'prenom.required'       => 'Le prénom est obligatoire.',
            'email.required'        => 'L\'email est obligatoire.',
            'email.email'           => 'L\'email n\'est pas valide.',
            'email.unique'          => 'Cet email est déjà utilisé.',
            'date_naissance.before' => 'La date de naissance doit être dans le passé.',
        ]);

        $etudiant = Etudiant::create($validated);

        // ── Notification automatique ──
        Notification::create([
            'titre'   => 'Nouvel étudiant ajouté',
            'message' => "{$etudiant->prenom} {$etudiant->nom} a été ajouté avec succès.",
            'type'    => 'success',
            'icone'   => 'fa-user-graduate',
            'lien'    => route('etudiants.show', $etudiant),
        ]);

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant ajouté avec succès !');
    }

    // ── Profil d'un étudiant + ses notes ──────────────────────
    public function show(Etudiant $etudiant)
    {
        $etudiant->load('notes');
        return view('etudiants.show', compact('etudiant'));
    }

    // ── Formulaire modification ────────────────────────────────
    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    // ── Mise à jour d'un étudiant ─────────────────────────────
    public function update(Request $request, Etudiant $etudiant)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'email'          => 'required|email|unique:etudiants,email,' . $etudiant->id,
            'telephone'      => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date|before:today',
            'adresse'        => 'nullable|string|max:255',
        ], [
            'nom.required'          => 'Le nom est obligatoire.',
            'prenom.required'       => 'Le prénom est obligatoire.',
            'email.required'        => 'L\'email est obligatoire.',
            'email.email'           => 'L\'email n\'est pas valide.',
            'email.unique'          => 'Cet email est déjà utilisé.',
            'date_naissance.before' => 'La date de naissance doit être dans le passé.',
        ]);

        $etudiant->update($validated);

        // ── Notification automatique ──
        Notification::create([
            'titre'   => 'Étudiant modifié',
            'message' => "{$etudiant->prenom} {$etudiant->nom} a été modifié.",
            'type'    => 'info',
            'icone'   => 'fa-user-pen',
            'lien'    => route('etudiants.show', $etudiant),
        ]);

        return redirect()
            ->route('etudiants.show', $etudiant)
            ->with('success', 'Étudiant modifié avec succès !');
    }

    // ── Suppression d'un étudiant ─────────────────────────────
    public function destroy(Etudiant $etudiant)
    {
        $nomComplet = "{$etudiant->prenom} {$etudiant->nom}";

        $etudiant->delete(); // Les notes sont supprimées en cascade

        // ── Notification automatique ──
        Notification::create([
            'titre'   => 'Étudiant supprimé',
            'message' => "{$nomComplet} a été supprimé de la liste.",
            'type'    => 'danger',
            'icone'   => 'fa-user-minus',
            'lien'    => null,
        ]);

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant supprimé avec succès !');
    }

    // ── Recherche rapide ──────────────────────────────────────
    public function recherche(Request $request)
    {
        $search    = $request->get('q', '');
        $etudiants = collect();

        if (strlen($search) >= 2) {
            $etudiants = Etudiant::with('notes')
                ->where('nom',    'like', "%{$search}%")
                ->orWhere('prenom', 'like', "%{$search}%")
                ->orWhere('email',  'like', "%{$search}%")
                ->get();
        }

        return view('etudiants.recherche', compact('etudiants', 'search'));
    }
}