<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Académie de Langues — Tableau de bord</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #0056b3;
            --color-primary-dark: #004085;
            --color-text: #1f2937;
            --color-bg: #f4f7f9;
            --color-card-bg: #ffffff;
            --color-border: #e5e7eb;
            --radius-default: 10px;
            --spacing-md: 16px;
            --spacing-lg: 24px;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--color-bg);
            color: var(--color-text);
            margin: 0;
        }
        .app-layout {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: var(--color-card-bg);
            border-right: 1px solid var(--color-border);
            padding: var(--spacing-lg) var(--spacing-md);
            box-shadow: 2px 0 6px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar h3 {
            margin-top: 0;
            font-size: 1.1rem;
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--color-border);
        }
        .nav-link {
            display: block;
            padding: 10px;
            border-radius: var(--radius-default);
            text-decoration: none;
            color: var(--color-text);
            margin-bottom: 6px;
            transition: 0.2s;
        }
        .nav-link:hover {
            background: #eef4f8;
            color: var(--color-primary);
        }
        .main-content {
            flex: 1;
            padding: var(--spacing-lg);
        }
        header {
            background: var(--color-card-bg);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-default);
            padding: var(--spacing-md);
            margin-bottom: var(--spacing-lg);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .user-info {
            font-size: 0.9rem;
            color: #4b5563;
        }
        .logout-form {
            display: inline;
        }
        .btn-logout {
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: var(--radius-default);
            padding: 8px 14px;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: var(--color-primary-dark);
        }
        @media (max-width: 992px) {
            .app-layout {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                flex-direction: row;
                overflow-x: auto;
                gap: 8px;
            }
        }
    </style>
</head>
<body>

<div class="app-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div>
            <h3>Tableau de bord</h3>
            <nav>
                <a class="nav-link" href="{{ route('students.index') }}">Étudiants</a>
                <a class="nav-link" href="{{ route('levels.index') }}">Niveaux</a>
                <a class="nav-link" href="{{ route('enrollments.create') }}">Nouvelle inscription</a>
                <a class="nav-link" href="{{ route('payments.index') }}">Paiements</a>
                <a class="nav-link" href="{{ route('needs.index') }}">Besoins</a>
                <a class="nav-link" href="{{ route('reports.levels') }}">Rapport par niveau</a>
                <a class="nav-link" href="{{ route('reports.balances') }}">Soldes restants</a>
            </nav>
        </div>

        <div class="user-info">
            @auth
                <p><strong>{{ Auth::user()->name }}</strong></p>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn-logout">Déconnexion</button>
                </form>
            @endauth
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header>
            <h2>@yield('title', 'Tableau de bord')</h2>
        </header>

        @if (session('ok'))
            <div style="background:#d1fae5;border:1px solid #10b981;color:#065f46;padding:12px;border-radius:var(--radius-default);margin-bottom:var(--spacing-md);">
                {{ session('ok') }}
            </div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </main>
</div>

<footer>
    <style>
        footer {
            text-align: center;
            padding: 12px;
            font-size: 0.9rem;
            color: #6b7280;
            border-top: 1px solid var(--color-border);
            margin-top: var(--spacing-lg);
        }
    </style>
    <p>&copy; {{ date('Y') }} Académie de Langues. Tous droits réservés.</p>
</footer>

</body>
</html>
