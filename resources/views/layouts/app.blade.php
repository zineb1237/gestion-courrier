<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion des Courriers') — Wilaya de Laâyoune</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">GEC</div>
                <div>
                    <div class="sidebar-title">Gestion des Courriers</div>
                    <div class="sidebar-subtitle">Wilaya Laâyoune Sakia El Hamra</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                @if (auth()->user()->isAdmin())
                    <div class="nav-section-label">Pilotage</div>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Tableau de bord</span>
                    </a>
                @endif

                <div class="nav-section-label">Bureau d'ordre</div>
                <a href="{{ Route::has('courriers.depart') ? route('courriers.depart') : '#' }}" class="nav-link {{ request()->routeIs('courriers.depart') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    <span>Courriers Départ</span>
                </a>

                <a href="{{ Route::has('courriers.arrivee') ? route('courriers.arrivee') : '#' }}" class="nav-link {{ request()->routeIs('courriers.arrivee') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Courriers Arrivée</span>
                </a>

                <a href="{{ Route::has('courriers.search') ? route('courriers.search') : '#' }}" class="nav-link {{ request()->routeIs('courriers.search') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>Recherche Avancée</span>
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="nav-section-label">Administration</div>
                    <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Utilisateurs</span>
                    </a>
                @endif
            </nav>

            <div class="sidebar-footer">
                <div class="user-chip">
                    <div class="user-avatar">{{ auth()->user()->initials }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth()->user()->display_name }}</div>
                        <div class="user-role">{{ auth()->user()->isAdmin() ? 'Administrateur' : 'Agent bureau d\'ordre' }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="menu-toggle" id="menuToggle" aria-label="Menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <div>
                        <h1 class="page-title">@yield('page_title', 'Tableau de bord')</h1>
                        @hasSection('page_subtitle')
                            <p class="page-subtitle">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>
                <div class="topbar-right">
                    @yield('topbar_actions')
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success no-print">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger no-print">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger no-print">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');

        if (menuToggle && sidebar && overlay) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');
            });
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
