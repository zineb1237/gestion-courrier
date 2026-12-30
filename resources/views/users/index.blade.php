@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')
@section('page_title', 'Gestion des Utilisateurs')
@section('page_subtitle', 'Administration des comptes et des droits d\'accès (Administrateur uniquement)')

@section('content')
    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    {{ $editing ? 'Modifier l\'utilisateur : ' . $editing->username : 'Ajouter un utilisateur' }}
                </h2>
                <p class="card-subtitle">Renseignez les informations personnelles et les identifiants d'authentification.</p>
            </div>
            @if ($editing)
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Annuler la modification</a>
            @endif
        </div>

        <div class="card-body">
            <form method="POST" action="{{ $editing ? route('users.update', $editing) : route('users.store') }}">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom', $editing?->nom) }}" placeholder="ex: EL FARISSI" required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $editing?->prenom) }}" placeholder="ex: Zineb" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Adresse e-mail *</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $editing?->email) }}" placeholder="ex: utilisateur@wilaya.ma" required>
                    </div>

                    <div class="form-group">
                        <label for="username">Nom d'utilisateur *</label>
                        <input type="text" id="username" name="username" value="{{ old('username', $editing?->username) }}" placeholder="ex: zineb" required>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            Mot de passe {{ $editing ? '(laisser vide pour conserver)' : '*' }}
                        </label>
                        <input type="password" id="password" name="password" placeholder="Minimum 4 caractères" {{ $editing ? '' : 'required' }}>
                    </div>

                    <div class="form-group">
                        <label for="role">Rôle *</label>
                        <select id="role" name="role" required>
                            <option value="agent" {{ old('role', $editing?->role) === 'agent' ? 'selected' : '' }}>Agent bureau d'ordre</option>
                            <option value="admin" {{ old('role', $editing?->role) === 'admin' ? 'selected' : '' }}>Administrateur</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        {{ $editing ? 'Mettre à jour' : 'Ajouter l\'utilisateur' }}
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Liste des utilisateurs</h2>
                <p class="card-subtitle">{{ $users->total() }} compte(s) enregistré(s)</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>E-mail</th>
                        <th>Nom d'utilisateur</th>
                        <th>Rôle</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><strong>{{ $user->nom ?: '—' }}</strong></td>
                            <td>{{ $user->prenom ?: $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><code>{{ $user->username ?: '—' }}</code></td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="badge badge-admin">Administrateur</span>
                                @else
                                    <span class="badge badge-agent">Agent</span>
                                @endif
                            </td>
                            <td class="col-actions">
                                <div class="table-actions">
                                    <a href="{{ route('users.index', ['edit' => $user->id]) }}" class="btn btn-secondary btn-sm">Modifier</a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                        </form>
                                    @else
                                        <span class="form-hint">(Vous)</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links('partials.pagination') }}
    </section>
@endsection
