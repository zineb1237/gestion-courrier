@extends('layouts.app')

@section('title', 'Recherche Avancée')
@section('page_title', 'Recherche Avancée')
@section('page_subtitle', 'Filtrer, consulter, télécharger et imprimer la liste des courriers')

@section('topbar_actions')
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
        Imprimer
    </button>
@endsection

@section('content')
    <div class="print-header">
        <h1>Wilaya de la Région de Laâyoune Sakia El Hamra — Registre des Courriers</h1>
        <p>État généré le {{ now()->format('d/m/Y à H:i') }} &bull; {{ $courriers->total() }} résultat(s)</p>
    </div>

    <section class="card no-print">
        <div class="card-header">
            <div>
                <h2 class="card-title">Critères de recherche</h2>
                <p class="card-subtitle">Combinez un ou plusieurs filtres pour affiner les résultats.</p>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('courriers.search') }}">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="numero_courrier">N° du courrier</label>
                        <input type="text" id="numero_courrier" name="numero_courrier" value="{{ request('numero_courrier') }}" placeholder="ex: CD-2026-001">
                    </div>

                    <div class="form-group">
                        <label for="direction">Direction</label>
                        <select id="direction" name="direction">
                            <option value="">-- Tous (Départ &amp; Arrivée) --</option>
                            <option value="depart" {{ request('direction') === 'depart' ? 'selected' : '' }}>Courrier Départ</option>
                            <option value="arrivee" {{ request('direction') === 'arrivee' ? 'selected' : '' }}>Courrier Arrivée</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="type_courrier_id">Type de courrier</label>
                        <select id="type_courrier_id" name="type_courrier_id">
                            <option value="">-- Tous les types --</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}" {{ (string) request('type_courrier_id') === (string) $type->id ? 'selected' : '' }}>
                                    {{ $type->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="division_id">Division concernée</label>
                        <select id="division_id" name="division_id">
                            <option value="">-- Toutes les divisions --</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" {{ (string) request('division_id') === (string) $division->id ? 'selected' : '' }}>
                                    {{ $division->code }} — {{ $division->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date_debut">Date début</label>
                        <input type="date" id="date_debut" name="date_debut" value="{{ request('date_debut') }}">
                    </div>

                    <div class="form-group">
                        <label for="date_fin">Date fin</label>
                        <input type="date" id="date_fin" name="date_fin" value="{{ request('date_fin') }}">
                    </div>

                    <div class="form-group col-span-full">
                        <label for="q">Mot-clé (objet, correspondant, observation, N° arrivée)</label>
                        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Saisissez un mot-clé...">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Rechercher</button>
                    <a href="{{ route('courriers.search') }}" class="btn btn-secondary">Réinitialiser</a>
                    <button type="button" onclick="window.print()" class="btn btn-secondary">Imprimer la liste</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Résultats de la recherche</h2>
                <p class="card-subtitle">{{ $courriers->total() }} courrier(s) correspondant(s)</p>
            </div>
        </div>

        <div class="table-wrap">
            @if ($courriers->isEmpty())
                <div class="empty-state">Aucun courrier ne correspond aux critères sélectionnés.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>N° Courrier</th>
                            <th>Direction</th>
                            <th>N° Arrivée</th>
                            <th>Date</th>
                            <th>Division</th>
                            <th>Type</th>
                            <th>Correspondant</th>
                            <th>Objet</th>
                            <th>Observation</th>
                            <th class="col-actions">Document</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courriers as $courrier)
                            <tr>
                                <td><strong>{{ $courrier->numero_courrier }}</strong></td>
                                <td>
                                    @if ($courrier->isDepart())
                                        <span class="badge badge-depart">Départ</span>
                                    @else
                                        <span class="badge badge-arrivee">Arrivée</span>
                                    @endif
                                </td>
                                <td>{{ $courrier->numero_arrivee ?? '—' }}</td>
                                <td>{{ $courrier->date_courrier?->format('d/m/Y') }}</td>
                                <td><span class="badge badge-division">{{ $courrier->division?->code ?? '—' }}</span></td>
                                <td><span class="badge badge-type">{{ $courrier->typeCourrier?->libelle ?? '—' }}</span></td>
                                <td>{{ $courrier->correspondant }}</td>
                                <td>{{ $courrier->objet }}</td>
                                <td>{{ $courrier->observation ?: '—' }}</td>
                                <td class="col-actions">
                                    @if ($courrier->fichier_path)
                                        <a href="{{ route('courriers.download', $courrier) }}" class="btn btn-secondary btn-sm">Télécharger</a>
                                    @else
                                        <span class="form-hint">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{ $courriers->links('partials.pagination') }}
    </section>
@endsection
