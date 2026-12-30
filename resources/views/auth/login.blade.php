<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Gestion des Courriers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-body">
    <main class="auth-wrapper">
        <section class="auth-brand-panel">
            <div class="auth-brand-badge">GEC</div>
            <h1 class="auth-brand-title">Système de Gestion des Courriers</h1>
            <p class="auth-brand-subtitle">
                Wilaya de la Région de Laâyoune<br>Sakia El Hamra
            </p>
            <ul class="auth-feature-list">
                <li>Suivi centralisé des courriers Départ &amp; Arrivée</li>
                <li>Archivage et téléchargement des pièces jointes (PDF / Images)</li>
                <li>Recherche avancée multi-critères et impression</li>
                <li>Tableau de bord statistique pour l'administrateur</li>
            </ul>
            <p class="auth-brand-footer">Bureau d'Ordre &bull; Division des Systèmes d'Information</p>
        </section>

        <section class="auth-form-panel">
            <div class="auth-card">
                <h2>Authentification</h2>
                <p class="auth-card-desc">Connectez-vous pour accéder à l'espace bureau d'ordre.</p>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="username">Nom d'utilisateur</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="ex: admin ou agent"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label>Profil d'accès</label>
                        <div class="role-toggle">
                            <label class="role-option">
                                <input type="radio" name="role" value="admin" {{ old('role', 'admin') === 'admin' ? 'checked' : '' }}>
                                <span>Administrateur</span>
                            </label>
                            <label class="role-option">
                                <input type="radio" name="role" value="agent" {{ old('role') === 'agent' ? 'checked' : '' }}>
                                <span>Agent Bureau d'ordre</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="auth-options">
                        <label class="checkbox-label">
                            <input type="checkbox" id="show-password">
                            <span>Afficher le mot de passe</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" value="1">
                            <span>Rester connecté</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
                </form>

                <div class="auth-demo-box">
                    <strong>Comptes de démonstration :</strong>
                    <div class="auth-demo-grid">
                        <div><code>admin</code> / <code>admin1234</code> <span>(Administrateur)</span></div>
                        <div><code>agent</code> / <code>agent1234</code> <span>(Agent)</span></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const toggle = document.getElementById('show-password');
        const pwd = document.getElementById('password');
        if (toggle && pwd) {
            toggle.addEventListener('change', () => {
                pwd.type = toggle.checked ? 'text' : 'password';
            });
        }
    </script>
</body>
</html>
