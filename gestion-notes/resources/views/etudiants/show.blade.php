@extends('layouts.app')
@section('title', 'Notes de ' . $etudiant->nom_complet)
@section('page-title', 'Notes de ' . $etudiant->nom_complet)

@section('content')

{{-- En-tête profil --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-4">
                <div style="width:64px;height:64px;border-radius:50%;background:var(--primary);
                            display:flex;align-items:center;justify-content:center;
                            color:#fff;font-size:24px;font-family:'Poppins',sans-serif;font-weight:700;">
                    {{ strtoupper(substr($etudiant->nom,0,1)) }}
                </div>
                <div>
                    <h4 style="font-family:'Poppins',sans-serif;font-weight:700;margin:0;">
                        {{ $etudiant->nom_complet }}
                    </h4>
                    <div style="color:#6b7280;font-size:14px;">{{ $etudiant->email }}</div>
                    @if($etudiant->telephone)
                        <div style="color:#6b7280;font-size:13px;">
                            <i class="fa-solid fa-phone me-1"></i>{{ $etudiant->telephone }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                @if($etudiant->moyenne !== null)
                    <div class="text-center">
                        <div style="font-family:'Poppins',sans-serif;font-size:28px;font-weight:700;color:var(--primary);">
                            {{ $etudiant->moyenne }}<span style="font-size:16px;color:#6b7280;">/20</span>
                        </div>
                        <span class="badge text-bg-{{ $etudiant->couleur_mention }} badge-mention">
                            {{ $etudiant->mention }}
                        </span>
                    </div>
                @endif
                <a href="{{ route('notes.create', $etudiant) }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus me-2"></i>Ajouter une note
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Tableau des notes --}}
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fa-solid fa-list-check text-primary"></i>
        Notes de {{ $etudiant->prenom }}
        <span class="badge" style="background:var(--primary-light);color:var(--primary);margin-left:6px;">
            {{ $etudiant->notes->count() }} note(s)
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Matière</th>
                        <th>Note</th>
                        <th>Coefficient</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiant->notes as $note)
                    <tr>
                        <td class="fw-semibold">{{ $note->matiere }}</td>
                        <td>
                            <span class="badge text-bg-{{ $note->couleur_note }} badge-mention">
                                {{ $note->note }} / 20
                            </span>
                        </td>
                        <td>
                            <span style="background:#f3f4f6;padding:3px 10px;border-radius:20px;font-size:13px;">
                                {{ $note->coefficient }}
                            </span>
                        </td>
                        <td style="color:#6b7280;font-size:13px;">
                            {{ $note->date_note->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('notes.edit', $note) }}"
                                   class="btn btn-sm"
                                   style="color:#f59e0b;background:#fffbeb;border:none;">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('notes.destroy', $note) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer cette note ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm"
                                            style="color:#ef4444;background:#fef2f2;border:none;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-file-circle-xmark fa-2x mb-2 d-block"></i>
                            Aucune note pour cet étudiant
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection