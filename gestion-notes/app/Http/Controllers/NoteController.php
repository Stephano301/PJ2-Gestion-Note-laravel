<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Notification;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    private array $matieres = [
        'Mathématiques',
        'Physique',
        'Chimie',
        'Français',
        'Anglais',
        'Informatique',
        'Histoire-Géographie',
        'SVT',
        'Philosophie',
        'Économie',
    ];

    // ── Liste de toutes les notes ──────────────────────────
    public function index(Request $request)
    {
        $query = Note::with('etudiant')->latest();

        if ($request->filled('matiere')) {
            $query->where('matiere', $request->matiere);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('etudiant', function ($q) use ($search) {
                $q->where('nom',    'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        $notes     = $query->paginate(15);
        $matieres  = $this->matieres;
        $etudiants = Etudiant::orderBy('nom')->get();

        return view('notes.index', compact('notes', 'matieres', 'etudiants'));
    }

    // ── Formulaire ajout de note ───────────────────────────
    public function create(Etudiant $etudiant)
    {
        $matieres = $this->matieres;
        return view('notes.create', compact('etudiant', 'matieres'));
    }

    // ── Enregistrement d'une note ──────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'matiere'     => 'required|string|max:100',
            'note'        => 'required|numeric|min:0|max:20',
            'coefficient' => 'required|integer|min:1|max:10',
            'date_note'   => 'required|date',
        ], [
            'note.required'        => 'La note est obligatoire.',
            'note.numeric'         => 'La note doit être un nombre.',
            'note.min'             => 'La note ne peut pas être négative.',
            'note.max'             => 'La note ne peut pas dépasser 20.',
            'matiere.required'     => 'La matière est obligatoire.',
            'coefficient.min'      => 'Le coefficient minimum est 1.',
            'date_note.required'   => 'La date est obligatoire.',
            'etudiant_id.required' => 'Veuillez sélectionner un étudiant.',
            'etudiant_id.exists'   => 'Cet étudiant n\'existe pas.',
        ]);

        $note     = Note::create($validated);
        $etudiant = Etudiant::find($validated['etudiant_id']);

        // ── Notification automatique ──
        Notification::create([
            'titre'   => 'Nouvelle note ajoutée',
            'message' => "{$validated['matiere']} : {$validated['note']}/20 pour {$etudiant->prenom} {$etudiant->nom}.",
            'type'    => 'info',
            'icone'   => 'fa-file-pen',
            'lien'    => route('etudiants.show', $validated['etudiant_id']),
        ]);

        // Redirection selon d'où on vient
        $redirect = $request->get('redirect', 'etudiant');

        if ($redirect === 'notes') {
            return redirect()
                ->route('notes.index')
                ->with('success', 'Note ajoutée avec succès !');
        }

        return redirect()
            ->route('etudiants.show', $validated['etudiant_id'])
            ->with('success', 'Note ajoutée avec succès !');
    }

    // ── Formulaire modification ────────────────────────────
    public function edit(Note $note)
    {
        $matieres = $this->matieres;
        $etudiant = $note->etudiant;
        return view('notes.edit', compact('note', 'etudiant', 'matieres'));
    }

    // ── Mise à jour ────────────────────────────────────────
    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'matiere'     => 'required|string|max:100',
            'note'        => 'required|numeric|min:0|max:20',
            'coefficient' => 'required|integer|min:1|max:10',
            'date_note'   => 'required|date',
        ]);

        $ancienneNote = $note->note; // valeur avant modification
        $note->update($validated);

        $etudiant = $note->etudiant;

        // ── Notification automatique ──
        Notification::create([
            'titre'   => 'Note modifiée',
            'message' => "{$validated['matiere']} de {$etudiant->prenom} {$etudiant->nom} : {$ancienneNote}/20 → {$validated['note']}/20.",
            'type'    => 'warning',
            'icone'   => 'fa-pen-to-square',
            'lien'    => route('etudiants.show', $note->etudiant_id),
        ]);

        $redirect = $request->get('redirect', 'etudiant');

        if ($redirect === 'notes') {
            return redirect()
                ->route('notes.index')
                ->with('success', 'Note modifiée avec succès !');
        }

        return redirect()
            ->route('etudiants.show', $note->etudiant_id)
            ->with('success', 'Note modifiée avec succès !');
    }

    // ── Suppression ────────────────────────────────────────
    public function destroy(Note $note)
    {
        $etudiantId  = $note->etudiant_id;
        $etudiant    = $note->etudiant;
        $matiere     = $note->matiere;
        $valeurNote  = $note->note;

        $note->delete();

        // ── Notification automatique ──
        Notification::create([
            'titre'   => 'Note supprimée',
            'message' => "{$matiere} ({$valeurNote}/20) de {$etudiant->prenom} {$etudiant->nom} supprimée.",
            'type'    => 'danger',
            'icone'   => 'fa-trash',
            'lien'    => route('etudiants.show', $etudiantId),
        ]);

        $previousUrl = url()->previous();
        if (str_contains($previousUrl, '/notes')) {
            return redirect()
                ->route('notes.index')
                ->with('success', 'Note supprimée avec succès !');
        }

        return redirect()
            ->route('etudiants.show', $etudiantId)
            ->with('success', 'Note supprimée avec succès !');
    }
}