@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')

{{-- ── Cartes statistiques ── --}}
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card stat-bg-violet">
            <div class="stat-value">{{ $totalEtudiants }}</div>
            <div class="stat-label">Étudiants</div>
            <div class="stat-sub">Total des étudiants</div>
            <i class="fa-solid fa-user-graduate stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card stat-bg-blue">
            <div class="stat-value">{{ $totalNotes }}</div>
            <div class="stat-label">Notes</div>
            <div class="stat-sub">Total des notes</div>
            <i class="fa-solid fa-file-pen stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card stat-bg-green">
            <div class="stat-value">{{ $moyenneGenerale }}</div>
            <div class="stat-label">Moyenne générale</div>
            <div class="stat-sub">Sur 20</div>
            <i class="fa-solid fa-chart-bar stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card stat-bg-orange">
            <div class="stat-value">{{ $etudiantsAdmis }}</div>
            <div class="stat-label">Étudiants admis</div>
            <div class="stat-sub">{{ $tauxReussite }}% des étudiants</div>
            <i class="fa-solid fa-trophy stat-icon"></i>
        </div>
    </div>
</div>

{{-- ── Graphique + Derniers étudiants ── --}}
<div class="row g-4">

    {{-- Graphique répartition --}}
    <div class="col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fa-solid fa-chart-pie text-primary"></i>
                Répartition des moyennes
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="repartitionChart" style="max-height:220px;"></canvas>
                <div class="mt-3 w-100">
                    @php
                        $legendes = [
                            ['label' => '0 - 9.99 (Échec)',      'color' => '#ef4444', 'key' => 'echec'],
                            ['label' => '10 - 11.99 (Passable)',  'color' => '#f59e0b', 'key' => 'passable'],
                            ['label' => '12 - 13.99 (Assez bien)','color' => '#3b82f6', 'key' => 'assez_bien'],
                            ['label' => '14 - 15.99 (Bien)',      'color' => '#6c63ff', 'key' => 'bien'],
                            ['label' => '16 - 20 (Très bien)',    'color' => '#22c55e', 'key' => 'tres_bien'],
                        ];
                    @endphp
                    @foreach($legendes as $l)
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <span style="width:12px;height:12px;border-radius:50%;background:{{ $l['color'] }};display:inline-block;"></span>
                            <small style="font-size:12px;">{{ $l['label'] }}</small>
                        </div>
                        <small class="fw-600" style="font-size:12px;">
                            {{ $totalEtudiants > 0 ? round(($repartition[$l['key']] / max($totalEtudiants,1)) * 100) : 0 }}%
                        </small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Derniers étudiants --}}
    <div class="col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-primary"></i>
                    Derniers étudiants ajoutés
                </div>
                <a href="{{ route('etudiants.index') }}" class="btn btn-sm btn-outline-primary">
                    Voir tous <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Inscrit le</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($derniersEtudiants as $etudiant)
                            <tr>
                                <td class="fw-600">{{ $etudiant->nom }}</td>
                                <td>{{ $etudiant->prenom }}</td>
                                <td style="color:#6b7280;">{{ $etudiant->email }}</td>
                                <td>
                                    <small style="color:#6b7280;">
                                        {{ $etudiant->created_at->format('d/m/Y') }}
                                    </small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Aucun étudiant pour le moment
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
const ctx = document.getElementById('repartitionChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Échec','Passable','Assez bien','Bien','Très bien'],
        datasets: [{
            data: [
                {{ $repartition['echec'] }},
                {{ $repartition['passable'] }},
                {{ $repartition['assez_bien'] }},
                {{ $repartition['bien'] }},
                {{ $repartition['tres_bien'] }},
            ],
            backgroundColor: ['#ef4444','#f59e0b','#3b82f6','#6c63ff','#22c55e'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        cutout: '70%',
        plugins: { legend: { display: false } },
    }
});
</script>
@endsection