@extends('layouts.app')
@section('title', 'Étudiants')
@section('page-title', 'Étudiants')

@section('content')

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-user-graduate text-primary"></i>
                Étudiants
            </div>
            <small style="font-size:12px;color:#6b7280;font-weight:400;">
                Liste de tous les étudiants
            </small>
        </div>
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>Ajouter un étudiant
        </a>
    </div>

    <div class="card-body">
        {{-- Barre de recherche --}}
        <form method="GET" action="{{ route('etudiants.index') }}" class="mb-4">
            <div class="input-group" style="max-width:400px;">
                <span class="input-group-text" style="border-radius:8px 0 0 8px;border:1.5px solid #e5e7eb;">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Rechercher un étudiant..."
                       value="{{ request('search') }}"
                       style="border-radius:0 8px 8px 0;">
            </div>
        </form>

        {{-- Tableau --}}
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Moyenne</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiants as $etudiant)
                    <tr>
                        <td style="color:#9ca3af;">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $etudiant->nom }}</td>
                        <td>{{ $etudiant->prenom }}</td>
                        <td style="color:#6b7280;">{{ $etudiant->email }}</td>
                        <td>{{ $etudiant->telephone ?? '—' }}</td>
                        <td>
                            @if($etudiant->moyenne !== null)
                                <span class="badge text-bg-{{ $etudiant->couleur_mention }} badge-mention">
                                    {{ $etudiant->moyenne }}
                                </span>
                            @else
                                <span style="color:#9ca3af;font-size:13px;">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('etudiants.show', $etudiant) }}"
                                   class="btn btn-sm"
                                   style="color:#3b82f6;background:#eff6ff;border:none;"
                                   title="Voir">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('etudiants.edit', $etudiant) }}"
                                   class="btn btn-sm"
                                   style="color:#f59e0b;background:#fffbeb;border:none;"
                                   title="Modifier">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('etudiants.destroy', $etudiant) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer cet étudiant et toutes ses notes ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm"
                                            style="color:#ef4444;background:#fef2f2;border:none;"
                                            title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fa-solid fa-user-slash fa-2x text-muted mb-3 d-block"></i>
                            <span class="text-muted">Aucun étudiant trouvé</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($etudiants->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small style="color:#6b7280;">
                Affichage {{ $etudiants->firstItem() }} à {{ $etudiants->lastItem() }}
                sur {{ $etudiants->total() }} étudiants
            </small>
            {{ $etudiants->links() }}
        </div>
        @endif
    </div>
</div>

@endsection