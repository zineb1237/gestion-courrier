@extends('layouts.app')

@php
    $isDepart = $direction === \App\Models\Courrier::DIRECTION_DEPART;
    $pageLabel = $isDepart ? 'Courriers Départ' : 'Courriers Arrivée';
    $accentBtn = $isDepart ? 'btn-depart' : 'btn-arrivee';
    $routeList = $isDepart ? route('courriers.depart') : route('courriers.arrivee');
    $correspondantLabel = $isDepart ? 'Destinataire' : 'Expéditeur';
    $dateLabel = $isDepart ? 'Date de départ' : "Date d'arrivée";
@endphp

@section('title', $pageLabel)
@section('page_title', 'Gestion des ' . $pageLabel)
@section('page_subtitle', $isDepart ? 'Enregistrement et suivi des courriers émis par la Wilaya' : 'Réception, numérotation et suivi des courriers entrants')

@section('topbar_actions')
    <a href="{{ route('courriers.search', ['direction' => $direction]) }}" class="btn btn-secondary btn-sm">
        Recherche avancée
    </a>
@endsection

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    {{ $editing ? 'Modifier le courrier : ' . $editing->numero_courrier : 'Nouveau courrier ' . ($isDepart ? 'Départ' : 'Arrivée') }}
                </h2>
                <p class="card-subtitle">
                    {{ $editing ? 'Mettez à jour les informations puis validez.' : 'Remplissez les champs ci-dessous pour enregistrer un courrier.' }}
                </p>
            </div>
            @if ($editing)
                <a href="{{ $routeList }}" class="btn btn-secondary btn-sm">Annuler la modification</a>
            @endif
        </div>

        <div class="card-body">
            <form
                method="POST"
                action="{{ $editing ? route('courriers.update', $editing) : route('courriers.store') }}"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($editing)
                    @method('PUT')
                @else
                    <input type="hidden" name="direction" value="{{ $direction }}">
                @endif

                <div class="form-grid">
                    <div class="form-group">
                        <label for="numero_courrier">N° du courrier *</label>
                        <input
                            type="text"
                            id="numero_courrier"
                            name="numero_courrier"
                            value="{{ old('numero_courrier', $editing?->numero_courrier) }}"
                            placeholder="{{ $isDepart ? 'ex: CD-2026-007' : 'ex: CA-2026-006' }}"
                            required
                        >
                    </div>

                    @if (! $isDepart)
                        <div class="form-group">
                            <label for="numero_arrivee">N° d'arrivée</label>
                            <input
                                type="text"
                                id="numero_arrivee"
                                name="numero_arrivee"
                                value="{{ old('numero_arrivee', $editing?->numero_arrivee) }}"
                                placeholder="ex: 106"
                            >
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="type_courrier_id">Type de courrier *</label>
                        <div class="input-with-btn">
                            <select id="type_courrier_id" name="type_courrier_id" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach ($types as $type)
                                    <option
                                        value="{{ $type->id }}"
                                        {{ (string) old('type_courrier_id', $editing?->type_courrier_id) === (string) $type->id ? 'selected' : '' }}
                                    >
                                        {{ $type->libelle }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary btn-icon" data-open-modal="modalType" title="Ajouter un type">+</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="date_courrier">{{ $dateLabel }} *</label>
                        <input
                            type="date"
                            id="date_courrier"
                            name="date_courrier"
                            value="{{ old('date_courrier', $editing?->date_courrier?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="division_id">Division concernée *</label>
                        <div class="input-with-btn">
                            <select id="division_id" name="division_id" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach ($divisions as $division)
                                    <option
                                        value="{{ $division->id }}"
                                        {{ (string) old('division_id', $editing?->division_id) === (string) $division->id ? 'selected' : '' }}
                                    >
                                        {{ $division->code }} — {{ $division->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary btn-icon" data-open-modal="modalDivision" title="Ajouter une division">+</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="correspondant">{{ $correspondantLabel }} *</label>
                        <input
                            type="text"
                            id="correspondant"
                            name="correspondant"
                            value="{{ old('correspondant', $editing?->correspondant) }}"
                            placeholder="{{ $isDepart ? 'Nom du destinataire' : 'Nom de l\'expéditeur' }}"
                            required
                        >
                    </div>

                    <div class="form-group col-span-2">
                        <label for="objet">Objet du courrier *</label>
                        <input
                            type="text"
                            id="objet"
                            name="objet"
                            value="{{ old('objet', $editing?->objet) }}"
                            placeholder="Objet succinct du courrier"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="fichier">Document scanné (PDF / Image)</label>
                        <input type="file" id="fichier" name="fichier" accept=".pdf,.jpg,.jpeg,.png">
                        <span class="form-hint">
                            @if ($editing?->fichier_path)
                                Fichier actuel :
                                <a href="{{ route('courriers.download', $editing) }}">{{ $editing->fichier_nom_original ?? 'Télécharger' }}</a>
                            @else
                                Formats acceptés : PDF, JPG, PNG (max 10 Mo)
                            @endif
                        </span>
                    </div>

                    <div class="form-group col-span-full">
                        <label for="observation">Observation</label>
                        <textarea id="observation" name="observation" placeholder="Remarques ou suivi interne (optionnel)">{{ old('observation', $editing?->observation) }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn {{ $accentBtn }}">
                        {{ $editing ? 'Enregistrer les modifications' : 'Enregistrer le courrier' }}
                    </button>
                    <a href="{{ $routeList }}" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Liste des {{ $pageLabel }}</h2>
                <p class="card-subtitle">{{ $courriers->total() }} courrier(s) trouvé(s)</p>
            </div>
            <form method="GET" action="{{ $routeList }}" class="quick-search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher N°, objet, correspondant...">
                <button type="submit" class="btn btn-secondary btn-sm">Filtrer</button>
                @if (request('q'))
                    <a href="{{ $routeList }}" class="btn btn-ghost btn-sm">Effacer</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            @if ($courriers->isEmpty())
                <div class="empty-state">Aucun courrier trouvé dans ce registre.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>N° Courrier</th>
                            @if (! $isDepart)
                                <th>N° Arrivée</th>
                            @endif
                            <th>Type</th>
                            <th>Date</th>
                            <th>Division</th>
                            <th>{{ $correspondantLabel }}</th>
                            <th>Objet</th>
                            <th>Observation</th>
                            <th>Document</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courriers as $courrier)
                            <tr>
                                <td><strong>{{ $courrier->numero_courrier }}</strong></td>
                                @if (! $isDepart)
                                    <td>{{ $courrier->numero_arrivee ?? '—' }}</td>
                                @endif
                                <td><span class="badge badge-type">{{ $courrier->typeCourrier?->libelle ?? '—' }}</span></td>
                                <td>{{ $courrier->date_courrier?->format('d/m/Y') }}</td>
                                <td><span class="badge badge-division" title="{{ $courrier->division?->nom }}">{{ $courrier->division?->code ?? '—' }}</span></td>
                                <td>{{ $courrier->correspondant }}</td>
                                <td>{{ $courrier->objet }}</td>
                                <td>{{ $courrier->observation ?: '—' }}</td>
                                <td>
                                    @if ($courrier->fichier_path)
                                        <a href="{{ route('courriers.download', $courrier) }}" class="btn btn-secondary btn-sm" title="{{ $courrier->fichier_nom_original }}">
                                            Télécharger
                                        </a>
                                    @else
                                        <span class="form-hint">—</span>
                                    @endif
                                </td>
                                <td class="col-actions">
                                    <div class="table-actions">
                                        <a href="{{ $routeList }}?edit={{ $courrier->id }}" class="btn btn-secondary btn-sm">Modifier</a>
                                        <form method="POST" action="{{ route('courriers.destroy', $courrier) }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ce courrier ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{ $courriers->links('partials.pagination') }}
    </section>

    {{-- Modal: Ajouter un type --}}
    <div class="modal-backdrop" id="modalType">
        <div class="modal">
            <div class="modal-header">
                <h3>Ajouter un type de courrier</h3>
                <button type="button" class="btn btn-ghost btn-sm" data-close-modal="modalType">&times;</button>
            </div>
            <form method="POST" action="{{ route('types.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="libelle">Libellé du type *</label>
                        <input type="text" id="libelle" name="libelle" placeholder="ex: Décision, Procès-verbal..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-close-modal="modalType">Annuler</button>
                    <button type="submit" class="btn btn-primary btn-sm">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Ajouter une division --}}
    <div class="modal-backdrop" id="modalDivision">
        <div class="modal">
            <div class="modal-header">
                <h3>Ajouter une division</h3>
                <button type="button" class="btn btn-ghost btn-sm" data-close-modal="modalDivision">&times;</button>
            </div>
            <form method="POST" action="{{ route('divisions.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="division_code">Code *</label>
                        <input type="text" id="division_code" name="code" placeholder="ex: DRH, COM, JUR" required>
                    </div>
                    <div class="form-group">
                        <label for="division_nom">Nom complet *</label>
                        <input type="text" id="division_nom" name="nom" placeholder="ex: Division Juridique" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-close-modal="modalDivision">Annuler</button>
                    <button type="submit" class="btn btn-primary btn-sm">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-open-modal]').forEach(btn => {
            btn.addEventListener('click', () => {
                const modal = document.getElementById(btn.dataset.openModal);
                if (modal) modal.classList.add('open');
            });
        });

        document.querySelectorAll('[data-close-modal]').forEach(btn => {
            btn.addEventListener('click', () => {
                const modal = document.getElementById(btn.dataset.closeModal);
                if (modal) modal.classList.remove('open');
            });
        });

        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) backdrop.classList.remove('open');
            });
        });
    </script>
@endpush
