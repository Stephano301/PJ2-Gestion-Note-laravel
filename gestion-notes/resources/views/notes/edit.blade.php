@extends('layouts.app')
@section('title', 'Modifier une note')
@section('page-title', 'Modifier une note')

@section('content')

<div class="card" style="max-width:600px;">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fa-solid fa-pen text-primary"></i>
        Modifier la note — {{ $etudiant->nom_complet }}
    </div>
    <div class="card-body p-4">
        <form action="{{ route('notes.update', $note) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Matière <span class="text-danger">*</span></label>
                    <select name="matiere" class="form-select @error('matiere') is-invalid @enderror">
                        @foreach($matieres as $m)
                            <option value="{{ $m }}" {{ old('matiere', $note->matiere) == $m ? 'selected' : '' }}>
                                {{ $m }}
                            </option>
                        @endforeach
                    </select>
                    @error('matiere') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Note <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="note" step="0.25" min="0" max="20"
                               class="form-control @error('note') is-invalid @enderror"
                               value="{{ old('note', $note->note) }}">
                        <span class="input-group-text">/20</span>
                    </div>
                    @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Coefficient <span class="text-danger">*</span></label>
                    <select name="coefficient" class="form-select">
                        @for($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}" {{ old('coefficient', $note->coefficient) == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date_note"
                           class="form-control"
                           value="{{ old('date_note', $note->date_note->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('etudiants.show', $etudiant) }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-xmark me-2"></i>Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

@endsection