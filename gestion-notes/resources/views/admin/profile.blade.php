@extends('layouts.app')
@section('title', 'Mon Profil')
@section('page-title', 'Mon Profil')

@section('content')

<div class="row g-4" style="max-width: 800px;">

    {{-- Carte Photo de profil --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fa-solid fa-camera text-primary"></i>
                Photo de profil
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-4 flex-wrap">

                    {{-- Aperçu photo actuelle --}}
                    <div class="position-relative">
                        @if($admin->photo_url)
                            <img id="preview-img"
                                 src="{{ $admin->photo_url }}"
                                 alt="Photo de profil"
                                 style="width:110px;height:110px;border-radius:50%;object-fit:cover;
                                        border:3px solid var(--primary);box-shadow:0 4px 15px rgba(99,102,241,.3);">
                        @else
                            <div id="preview-avatar"
                                 style="width:110px;height:110px;border-radius:50%;
                                        background:linear-gradient(135deg,var(--primary),var(--secondary));
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:2rem;font-weight:700;color:#fff;
                                        box-shadow:0 4px 15px rgba(99,102,241,.3);">
                                {{ $admin->initiales }}
                            </div>
                            <img id="preview-img" src="" alt=""
                                 style="width:110px;height:110px;border-radius:50%;object-fit:cover;
                                        border:3px solid var(--primary);display:none;">
                        @endif
                    </div>

                    {{-- Formulaire upload --}}
                    <div class="flex-grow-1">
                        <form action="{{ route('admin.photo.upload') }}"
                              method="POST" enctype="multipart/form-data" id="form-photo">
                            @csrf

                            <label class="form-label fw-semibold">Changer la photo</label>
                            <div class="input-group mb-2">
                                <input type="file" name="photo" id="input-photo"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="form-control @error('photo') is-invalid @enderror"
                                       onchange="previewPhoto(this)">
                                <button type="submit" class="btn btn-primary" id="btn-upload" disabled>
                                    <i class="fa-solid fa-upload me-1"></i> Enregistrer
                                </button>
                            </div>
                            @error('photo')
                                <div class="text-danger small mb-2">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <div class="text-muted small">
                                <i class="fa-solid fa-circle-info me-1"></i>
                                Formats : JPG, PNG, WEBP — Max : 2 Mo
                            </div>
                        </form>

                        {{-- Bouton supprimer photo --}}
                        @if($admin->photo)
                            <form action="{{ route('admin.photo.delete') }}"
                                  method="POST" class="mt-2"
                                  onsubmit="return confirm('Supprimer la photo et remettre l\'avatar ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash me-1"></i> Supprimer la photo
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Carte Informations --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fa-solid fa-user-pen text-primary"></i>
                Informations du profil
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Nom complet <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nom"
                                   class="form-control @error('nom') is-invalid @enderror"
                                   value="{{ old('nom', $admin->nom) }}"
                                   placeholder="Ex : Jean Dupont">
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $admin->email) }}"
                                   placeholder="Ex : admin@ecole.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
function previewPhoto(input) {
    const btn = document.getElementById('btn-upload');
    const previewImg = document.getElementById('preview-img');
    const previewAvatar = document.getElementById('preview-avatar');

    if (input.files && input.files[0]) {
        const file = input.files[0];

        // Vérification taille côté client
        if (file.size > 2 * 1024 * 1024) {
            alert('La photo ne doit pas dépasser 2 Mo.');
            input.value = '';
            btn.disabled = true;
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
            if (previewAvatar) previewAvatar.style.display = 'none';
        };
        reader.readAsDataURL(file);
        btn.disabled = false;
    } else {
        btn.disabled = true;
    }
}
</script>
@endpush