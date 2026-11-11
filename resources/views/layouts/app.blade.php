<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Grand Horizon Digital Resort')</title>
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --surface-hover: #334155;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --gold: #f59e0b;
            --gold-light: #fbbf24;
            --emerald: #10b981;
            --danger: #ef4444;
            --info: #3b82f6;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: rgba(30, 41, 59, 0.95);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .nav-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gold);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
        }
        nav a {
            color: var(--text);
            text-decoration: none;
            padding: 0.45rem 0.85rem;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            transition: background 0.2s;
            border: 1px solid transparent;
        }
        nav a:hover {
            background-color: var(--surface-hover);
        }
        nav a.private-link {
            border-color: rgba(245, 158, 11, 0.35);
        }
        .user-status {
            max-width: 1100px;
            margin: 0.75rem auto 0;
            padding-top: 0.75rem;
            border-top: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            color: var(--muted);
            gap: 0.5rem;
        }
        .badge {
            display: inline-block;
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.35rem;
        }
        .badge-admin { background: rgba(245, 158, 11, 0.2); color: var(--gold-light); border: 1px solid var(--gold); }
        .badge-user { background: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid var(--info); }
        .badge-adult { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid var(--emerald); }
        .badge-minor { background: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid var(--danger); }
        main {
            max-width: 900px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }
        .card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        }
        h1 {
            font-size: 2rem;
            color: var(--gold-light);
            margin-bottom: 1rem;
        }
        p {
            margin-bottom: 1rem;
            color: #cbd5e1;
        }
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .alert-error {
            background-color: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: #fca5a5;
        }
        .alert-success {
            background-color: rgba(16, 185, 129, 0.15);
            border: 1px solid var(--emerald);
            color: #6ee7b7;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
            color: #e2e8f0;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border-radius: 0.375rem;
            border: 1px solid var(--border);
            background-color: var(--bg);
            color: var(--text);
            font-size: 1rem;
        }
        .btn {
            display: inline-block;
            padding: 0.65rem 1.25rem;
            border-radius: 0.375rem;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.9; }
        .btn-primary { background-color: var(--gold); color: #0f172a; }
        .btn-secondary { background-color: var(--surface-hover); color: var(--text); border: 1px solid var(--border); }
        .btn-danger { background-color: var(--danger); color: white; padding: 0.3rem 0.75rem; font-size: 0.8rem; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .zone-card {
            background-color: var(--bg);
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            padding: 1.25rem;
        }
        .zone-card h3 {
            color: var(--gold-light);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        footer {
            text-align: center;
            padding: 1.5rem;
            color: var(--muted);
            font-size: 0.85rem;
            border-top: 1px solid var(--border);
        }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="{{ route('home') }}" class="brand">🏝️ Grand Horizon Resort</a>
            <nav>
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Registro</a>
                <a href="{{ route('panel') }}" class="private-link">🛏️ Habitación (/panel)</a>
                <a href="{{ route('casino') }}" class="private-link">🎰 Casino +18 (/casino)</a>
                <a href="{{ route('admin') }}" class="private-link">🏢 Dirección (/admin)</a>
            </nav>
        </div>
        <div class="user-status">
            @auth
                <div>
                    Sesión activa: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
                    <span class="badge {{ auth()->user()->is_admin ? 'badge-admin' : 'badge-user' }}">
                        {{ auth()->user()->is_admin ? 'Administrador' : 'Cliente Normal' }}
                    </span>
                    <span class="badge {{ auth()->user()->age >= 18 ? 'badge-adult' : 'badge-minor' }}">
                        {{ auth()->user()->age }} años ({{ auth()->user()->age >= 18 ? 'Mayor de edad' : 'Menor de edad' }})
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
                </form>
            @else
                <div>Estado: <strong>Invitado (No autenticado)</strong> — Inicia sesión para acceder a las zonas privadas.</div>
            @endauth
        </div>
    </header>

    <main>
        @if (session('error'))
            <div class="alert alert-error" role="alert">
                ⚠️ {{ session('error') }}
            </div>
        @elseif (session('message'))
            <div class="alert alert-error" role="alert">
                ⚠️ {{ session('message') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success" role="status">
                ✅ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        Grand Horizon Digital Resort &mdash; Control de Accesos y Middlewares en Laravel
    </footer>
</body>
</html>
