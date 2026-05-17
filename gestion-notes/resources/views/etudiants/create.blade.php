@extends('layouts.app')
@section('title', 'Ajouter un étudiant')
@section('page-title', 'Ajouter un étudiant')

@section('content')

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('etudiants.index') }}" style="color:var(--primary);">Étudiants</a>
        </li>
        <li class="breadcrumb-item active">Ajouter</li>
    </ol>
</nav>

<div class="card" style="max-width:800px;">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fa-solid fa-user-plus text-primary"></i>
        Ajouter un étudiant
    </div>
    <div class="card-body p-4">
        <form action="{{ route('etudiants.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom"
                           class="form-control @error('nom') is-invalid @enderror"
                           placeholder="Entrez le nom"
                           value="{{ old('nom') }}">
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom"
                           class="form-control @error('prenom') is-invalid @enderror"
                           placeholder="Entrez le prénom"
                           value="{{ old('prenom') }}">
                    @error('prenom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="exemple@email.com"
                           value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone"
                           class="form-control"
                           placeholder="77 123 45 67"
                           value="{{ old('telephone') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="date_naissance"
                           class="form-control @error('date_naissance') is-invalid @enderror"
                           value="{{ old('date_naissance') }}">
                    @error('date_naissance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse"
                           class="form-control"
                           placeholder="Entrez l'adresse"
                           value="{{ old('adresse') }}">
                </div>
            </div>

            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">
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