@extends('layouts.app')
@section('title', 'Notes')
@section('page-title', 'Gestion des Notes')

@section('content')

{{-- En-tête + bouton ajout --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h5 style="font-family:'Poppins',sans-serif;font-weight:700;margin:0;">
                    Toutes les notes
                </h5>
                <small style="color:#6b7280;">
                    {{ $notes->total() }} note(s) au total
                </small>
            </div>
            {{-- Bouton qui ouvre le modal de sélection d'étudiant --}}
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalChoixEtudiant">
                <i class="fa-solid fa-plus me-2"></i>Ajouter une note
            </button>
        </div>
    </div>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('notes.index') }}"
              class="d-flex flex-wrap gap-3 align-items-end">
            <div>
                <label class="form-label mb-1">Rechercher un étudiant</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nom ou prénom..."
                           value="{{ request('search') }}"
                           style="min-width:200px;">
                </div>
            </div>
            <div>
                <label class="form-label mb-1">Filtrer par matière</label>
                <select name="matiere" class="form-select" style="min-width:180px;">
                    <option value="">Toutes les matières</option>
                    @foreach($matieres as $m)
                        <option value="{{ $m }}" {{ request('matiere') == $m ? 'selected' : '' }}>
                            {{ $m }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-filter me-1"></i>Filtrer
                </button>
                <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tableau des notes --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Étudiant</th>
                        <th>Matière</th>
                        <th>Note</th>
                        <th>Coefficient</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notes as $note)
                    <tr>
                        <td style="color:#9ca3af;">{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('etudiants.show', $note->etudiant) }}"
                               class="text-decoration-none fw-semibold"
                               style="color:#1a1f36;">
                                {{ $note->etudiant->nom_complet }}
                            </a>
                        </td>
                        <td>{{ $note->matiere }}</td>
                        <td>
                            <span class="badge text-bg-{{ $note->couleur_note }} badge-mention">
                                {{ $note->note }} / 20
                            </span>
                        </td>
                        <td>
                            <span style="background:#f3f4f6;padding:3px 10px;
                                         border-radius:20px;font-size:13px;">
                                {{ $note->coefficient }}
                            </span>
                        </td>
                        <td style="color:#6b7280;font-size:13px;">
                            {{ $note->date_note->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('etudiants.show', $note->etudiant) }}"
                                   class="btn btn-sm"
                                   style="color:#3b82f6;background:#eff6ff;border:none;"
                                   title="Voir l'étudiant">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('notes.edit', $note) }}?redirect=notes"
                                   class="btn btn-sm"
                                   style="color:#f59e0b;background:#fffbeb;border:none;"
                                   title="Modifier">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('notes.destroy', $note) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer cette note ?')">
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
                            <i class="fa-solid fa-file-circle-xmark fa-2x text-muted mb-3 d-block"></i>
                            <span class="text-muted">Aucune note trouvée</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($notes->hasPages())
        <div class="d-flex justify-content-between align-items-center p-3">
            <small style="color:#6b7280;">
                Affichage {{ $notes->firstItem() }} à {{ $notes->lastItem() }}
                sur {{ $notes->total() }} notes
            </small>
            {{ $notes->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

{{-- ══ MODAL : Choisir un étudiant avant d'ajouter une note ══ --}}
<div class="modal fade" id="modalChoixEtudiant" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid #f1f3f5;">
                <h5 class="modal-title" style="font-family:'Poppins',sans-serif;font-weight:600;">
                    <i class="fa-solid fa-user-graduate text-primary me-2"></i>
                    Choisir un étudiant
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p style="font-size:14px;color:#6b7280;">
                    Sélectionnez l'étudiant pour lequel vous souhaitez ajouter une note :
                </p>

                {{-- Recherche dans le modal --}}
                <input type="text" id="searchEtudiantModal"
                       class="form-control mb-3"
                       placeholder="Rechercher un étudiant...">

                <div id="listeEtudiants" style="max-height:300px;overflow-y:auto;">
                    @foreach($etudiants as $etudiant)
                    <a href="{{ route('notes.create', $etudiant) }}?redirect=notes"
                       class="d-flex align-items-center gap-3 p-3 text-decoration-none etudiant-item"
                       style="border-radius:10px;transition:background .15s;color:#1a1f36;
                              border:1px solid #f1f3f5;margin-bottom:8px;">
                        <div style="width:38px;height:38px;border-radius:50%;
                                    background:var(--primary);display:flex;
                                    align-items:center;justify-content:center;
                                    color:#fff;font-weight:700;font-size:14px;flex-shrink:0;">
                            {{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold etudiant-nom">
                                {{ $etudiant->nom_complet }}
                            </div>
                            <div style="font-size:12px;color:#6b7280;">
                                {{ $etudiant->email }}
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right ms-auto"
                           style="color:#d1d5db;font-size:12px;"></i>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Recherche dans le modal
    document.getElementById('searchEtudiantModal').addEventListener('input', function () {
        const search = this.value.toLowerCase();
        document.querySelectorAll('.etudiant-item').forEach(item => {
            const nom = item.querySelector('.etudiant-nom').textContent.toLowerCase();
            item.style.display = nom.includes(search) ? 'flex' : 'none';
        });
    });

    // Hover sur les items du modal
    document.querySelectorAll('.etudiant-item').forEach(item => {
        item.addEventListener('mouseenter', () => item.style.background = '#f8f9ff');
        item.addEventListener('mouseleave', () => item.style.background = '');
    });
</script>
@endsection