@extends('layouts.app')
@section('title', 'Ajouter une note')
@section('page-title', 'Ajouter une note')

@section('content')

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('etudiants.index') }}" style="color:var(--primary);">Étudiants</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('etudiants.show', $etudiant) }}" style="color:var(--primary);">
                {{ $etudiant->nom_complet }}
            </a>
        </li>
        <li class="breadcrumb-item active">Ajouter une note</li>
    </ol>
</nav>

<div class="card" style="max-width:600px;">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fa-solid fa-plus-circle text-primary"></i>
        Ajouter une note pour :
        <strong class="ms-1">{{ $etudiant->nom_complet }}</strong>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('notes.store') }}" method="POST">
            @csrf

            {{-- Champs cachés --}}
            <input type="hidden" name="etudiant_id" value="{{ $etudiant->id }}">
            <input type="hidden" name="redirect" value="{{ request('redirect', 'etudiant') }}">

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">
                        Matière <span class="text-danger">*</span>
                    </label>
                    <select name="matiere"
                            class="form-select @error('matiere') is-invalid @enderror">
                        <option value="">Sélectionnez la matière</option>
                        @foreach($matieres as $m)
                            <option value="{{ $m }}"
                                {{ old('matiere') == $m ? 'selected' : '' }}>
                                {{ $m }}
                            </option>
                        @endforeach
                    </select>
                    @error('matiere')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Note <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="number" name="note"
                               step="0.25" min="0" max="20"
                               class="form-control @error('note') is-invalid @enderror"
                               placeholder="0.00"
                               value="{{ old('note') }}">
                        <span class="input-group-text">/20</span>
                    </div>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Coefficient <span class="text-danger">*</span>
                    </label>
                    <select name="coefficient"
                            class="form-select @error('coefficient') is-invalid @enderror">
                        @for($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}"
                                {{ old('coefficient', 1) == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('coefficient')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">
                        Date <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="date_note"
                           class="form-control @error('date_note') is-invalid @enderror"
                           value="{{ old('date_note', date('Y-m-d')) }}">
                    @error('date_note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                {{-- Annuler retourne au bon endroit selon le contexte --}}
                @if(request('redirect') === 'notes')
                    <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-xmark me-2"></i>Annuler
                    </a>
                @else
                    <a href="{{ route('etudiants.show', $etudiant) }}"
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-xmark me-2"></i>Annuler
                    </a>
                @endif

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

@endsection