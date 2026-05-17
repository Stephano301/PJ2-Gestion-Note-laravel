@extends('layouts.app')
@section('title', 'Recherche')
@section('page-title', 'Recherche d\'étudiant')

@section('content')

<div class="card mb-4" style="max-width:600px;">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('etudiants.recherche') }}">
            <div class="input-group">
                <input type="text" name="q" class="form-control form-control-lg"
                       placeholder="Rechercher par nom, prénom ou email..."
                       value="{{ $search }}" autofocus>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
    </div>
</div>

@if($search)
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fa-solid fa-list text-primary"></i>
        Résultats pour "{{ $search }}"
        <span class="badge" style="background:var(--primary-light);color:var(--primary);">
            {{ $etudiants->count() }} résultat(s)
        </span>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Nom</th><th>Prénom</th>
                    <th>Email</th><th>Téléphone</th><th>Moyenne</th>
                </tr>
            </thead>
            <tbody>
                @forelse($etudiants as $etudiant)
                <tr>
                    <td>
                        <a href="{{ route('etudiants.show', $etudiant) }}"
                           class="fw-semibold text-decoration-none" style="color:#1a1f36;">
                            {{ $etudiant->nom }}
                        </a>
                    </td>
                    <td>{{ $etudiant->prenom }}</td>
                    <td style="color:#6b7280;">{{ $etudiant->email }}</td>
                    <td>{{ $etudiant->telephone ?? '—' }}</td>
                    <td>
                        @if($etudiant->moyenne !== null)
                            <span class="badge text-bg-{{ $etudiant->couleur_mention }} badge-mention">
                                {{ $etudiant->moyenne }}
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        Aucun étudiant trouvé pour "{{ $search }}"
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection