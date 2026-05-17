@extends('layouts.app')
@section('title', 'Statistiques')
@section('page-title', 'Statistiques')

@section('content')

{{-- Cartes stats --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-center p-3">
            <div style="color:#6b7280;font-size:13px;margin-bottom:8px;">Moyenne générale</div>
            <div style="font-family:'Poppins',sans-serif;font-size:28px;font-weight:700;color:var(--primary);">
                {{ $stats['moyenne_generale'] }}
            </div>
            <small style="color:#9ca3af;">Sur 20</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <div style="color:#6b7280;font-size:13px;margin-bottom:8px;">Moyenne la plus haute</div>
            <div style="font-family:'Poppins',sans-serif;font-size:28px;font-weight:700;color:#22c55e;">
                {{ $stats['moyenne_haute'] }}
            </div>
            <small style="color:#9ca3af;">Sur 20</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <div style="color:#6b7280;font-size:13px;margin-bottom:8px;">Moyenne la plus basse</div>
            <div style="font-family:'Poppins',sans-serif;font-size:28px;font-weight:700;color:#ef4444;">
                {{ $stats['moyenne_basse'] }}
            </div>
            <small style="color:#9ca3af;">Sur 20</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <div style="color:#6b7280;font-size:13px;margin-bottom:8px;">Taux de réussite</div>
            <div style="font-family:'Poppins',sans-serif;font-size:28px;font-weight:700;color:#f59e0b;">
                {{ $stats['taux_reussite'] }}%
            </div>
            <small style="color:#9ca3af;">Étudiants admis</small>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Top étudiants --}}
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fa-solid fa-ranking-star text-primary"></i>
                Top 5 meilleurs étudiants
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>#</th><th>Étudiant</th><th>Moyenne</th><th>Mention</th></tr>
                    </thead>
                    <tbody>
                        @foreach($topEtudiants as $i => $etudiant)
                        <tr>
                            <td>
                                @if($i == 0)
                                    <i class="fa-solid fa-trophy" style="color:#f59e0b;"></i>
                                @elseif($i == 1)
                                    <i class="fa-solid fa-trophy" style="color:#9ca3af;"></i>
                                @elseif($i == 2)
                                    <i class="fa-solid fa-trophy" style="color:#f97316;"></i>
                                @else
                                    <span style="color:#9ca3af;">{{ $i+1 }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('etudiants.show', $etudiant) }}"
                                   class="text-decoration-none fw-semibold" style="color:#1a1f36;">
                                    {{ $etudiant->nom_complet }}
                                </a>
                            </td>
                            <td>
                                <span class="badge text-bg-{{ $etudiant->couleur_mention }} badge-mention">
                                    {{ $etudiant->moyenne }}
                                </span>
                            </td>
                            <td style="font-size:13px;">{{ $etudiant->mention }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Moyennes par matière --}}
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fa-solid fa-chart-bar text-primary"></i>
                Moyennes par matière
            </div>
            <div class="card-body">
                <canvas id="matiereChart" style="max-height:280px;"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
const ctx = document.getElementById('matiereChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($moyennesParMatiere->pluck('matiere')) !!},
        datasets: [{
            label: 'Moyenne',
            data: {!! json_encode($moyennesParMatiere->map(fn($m) => round($m->moyenne, 2))) !!},
            backgroundColor: '#6c63ff',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, max: 20 }
        }
    }
});
</script>
@endsection