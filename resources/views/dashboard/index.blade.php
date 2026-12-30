@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page_title', 'Tableau de bord')
@section('page_subtitle', 'Synthèse et statistiques des courriers enregistrés')

@section('topbar_actions')
    <a href="{{ Route::has('courriers.depart') ? route('courriers.depart') : '#' }}" class="btn btn-depart btn-sm">+ Courrier Départ</a>
    <a href="{{ Route::has('courriers.arrivee') ? route('courriers.arrivee') : '#' }}" class="btn btn-arrivee btn-sm">+ Courrier Arrivée</a>
@endsection

@section('content')
    <section class="grid-4">
        <div class="kpi-card kpi-depart">
            <div>
                <div class="kpi-label">Courriers Départ</div>
                <div class="kpi-value">{{ $totalDepart }}</div>
                <div class="kpi-hint">Total des courriers émis</div>
            </div>
            <div class="kpi-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
            </div>
        </div>

        <div class="kpi-card kpi-arrivee">
            <div>
                <div class="kpi-label">Courriers Arrivée</div>
                <div class="kpi-value">{{ $totalArrivee }}</div>
                <div class="kpi-hint">Total des courriers reçus</div>
            </div>
            <div class="kpi-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </div>
        </div>

        <div class="kpi-card kpi-navy">
            <div>
                <div class="kpi-label">Total Courriers</div>
                <div class="kpi-value">{{ $totalCourriers }}</div>
                <div class="kpi-hint">Départ et Arrivée confondus</div>
            </div>
            <div class="kpi-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </div>
        </div>

        <div class="kpi-card kpi-indigo">
            <div>
                <div class="kpi-label">Utilisateurs</div>
                <div class="kpi-value">{{ $totalUsers }}</div>
                <div class="kpi-hint">{{ $totalAdmins }} admin &bull; {{ $totalAgents }} agent(s)</div>
            </div>
            <div class="kpi-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
    </section>

    <section class="grid-2">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Types de courriers — Départ &amp; Arrivée</h2>
                    <p class="card-subtitle">Comparaison par catégorie de document</p>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="chartTypes"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Courriers par division</h2>
                    <p class="card-subtitle">Répartition entre les divisions concernées</p>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="chartDivisions"></canvas>
                </div>
            </div>
        </div>
    </section>

    <section class="grid-2">
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Répartition Départ / Arrivée</h2>
                    <p class="card-subtitle">Volume global des flux du bureau d'ordre</p>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="chartDirections"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Répartition des utilisateurs</h2>
                    <p class="card-subtitle">Administrateurs et agents bureau d'ordre</p>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="chartUsers"></canvas>
                </div>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Derniers courriers enregistrés</h2>
                <p class="card-subtitle">Activité récente du bureau d'ordre</p>
            </div>
            <a href="{{ Route::has('courriers.search') ? route('courriers.search') : '#' }}" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrap">
            @if ($recentCourriers->isEmpty())
                <div class="empty-state">Aucun courrier enregistré pour le moment.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>N° Courrier</th>
                            <th>Direction</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Division</th>
                            <th>Correspondant</th>
                            <th>Objet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentCourriers as $courrier)
                            <tr>
                                <td><strong>{{ $courrier->numero_courrier }}</strong></td>
                                <td>
                                    @if ($courrier->isDepart())
                                        <span class="badge badge-depart">Départ</span>
                                    @else
                                        <span class="badge badge-arrivee">Arrivée</span>
                                    @endif
                                </td>
                                <td><span class="badge badge-type">{{ $courrier->typeCourrier?->libelle ?? '—' }}</span></td>
                                <td>{{ $courrier->date_courrier?->format('d/m/Y') }}</td>
                                <td><span class="badge badge-division">{{ $courrier->division?->code ?? '—' }}</span></td>
                                <td>{{ $courrier->correspondant }}</td>
                                <td>{{ $courrier->objet }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const stats = @json($chartData);

        new Chart(document.getElementById('chartTypes'), {
            type: 'bar',
            data: {
                labels: stats.typeLabels,
                datasets: [
                    {
                        label: 'Départ',
                        data: stats.typeDepart,
                        backgroundColor: '#0f766e',
                        borderRadius: 6,
                    },
                    {
                        label: 'Arrivée',
                        data: stats.typeArrivee,
                        backgroundColor: '#d97706',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('chartDivisions'), {
            type: 'bar',
            data: {
                labels: stats.divisionLabels,
                datasets: [
                    {
                        label: 'Départ',
                        data: stats.divisionDepart,
                        backgroundColor: '#1d4ed8',
                        borderRadius: 6,
                    },
                    {
                        label: 'Arrivée',
                        data: stats.divisionArrivee,
                        backgroundColor: '#38bdf8',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        new Chart(document.getElementById('chartDirections'), {
            type: 'doughnut',
            data: {
                labels: ['Courriers Départ', 'Courriers Arrivée'],
                datasets: [{
                    data: [stats.totalDepart, stats.totalArrivee],
                    backgroundColor: ['#0f766e', '#d97706'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'bottom' } }
            }
        });

        new Chart(document.getElementById('chartUsers'), {
            type: 'pie',
            data: {
                labels: ['Administrateurs', 'Agents bureau d\'ordre'],
                datasets: [{
                    data: [stats.totalAdmins, stats.totalAgents],
                    backgroundColor: ['#0f2547', '#60a5fa'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
@endpush
