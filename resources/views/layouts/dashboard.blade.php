<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1.5.10/css/pico.min.css">
    <style>
        :root {
            --sidebar-width: 240px;
            --ring: 0 0 0 .2rem rgba(99,102,241,.25);
        }
        body { margin: 0; background:#f8fafc; }
        .layout { display: grid; grid-template-columns: var(--sidebar-width) 1fr; min-height: 100vh; }
        .sidebar { padding: 1.25rem; border-right: 1px solid #e5e7eb; background: #ffffff; }
        .brand { font-weight: 800; letter-spacing:.2px; margin-bottom: 1rem; }
        .nav a { display: block; padding: .5rem .75rem; border-radius: .5rem; color: inherit; text-decoration: none; }
        .nav a:hover { background:#f3f4f6; }
        .nav a.active { background: #e5e7eb; font-weight:600; }
        .content { padding: 1.5rem; }
        header.topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom: 1rem; }
        .muted { color:#6b7280; }
        @media (max-width: 960px) { .layout { grid-template-columns: 1fr; } .sidebar { display:none; } }
        footer { margin-top: 2rem; color:#6b7280; font-size:.9rem; }
        .grid-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem; }
        .card { padding: 1rem; border: 1px solid #e5e7eb; border-radius: 14px; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
        .breadcrumbs { font-size:.9rem; margin-bottom:.5rem; }
        .flash { padding:.75rem 1rem; border:1px solid #d1fae5; background:#ecfdf5; color:#065f46; border-radius:.5rem; margin-bottom:1rem; }
        .empty { padding:2rem; border:1px dashed #e5e7eb; border-radius:12px; text-align:center; color:#6b7280; background:#fff; }
        input, select, textarea { border-radius:.5rem; }
        input:focus, select:focus, textarea:focus, button:focus { outline: none; box-shadow: var(--ring); }
        form label { display:block; margin:.5rem 0; }
        form [role="button"], button { border-radius:.5rem; }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">My App</div>
        <nav class="nav">
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="/products" class="{{ request()->is('products*') ? 'active' : '' }}">Products</a>
            <a href="/profile" class="{{ request()->is('profile') ? 'active' : '' }}">Profile</a>
            <a href="/plans" class="{{ request()->is('plans*') ? 'active' : '' }}">Plans</a>
        </nav>
    </aside>
    <main class="content">
        <header class="topbar">
            <div>
                <div class="breadcrumbs">@yield('breadcrumbs')</div>
                <h2 style="margin:0">@yield('heading', 'Dashboard')</h2>
                <p class="muted" style="margin:.25rem 0 0">@yield('subheading')</p>
            </div>
            <div>
                @auth
                    <form method="POST" action="{{ route('auth.logout') }}" style="display:flex; align-items:center; gap:.5rem;">
                        @csrf
                        <small class="muted">{{ auth()->user()->name }}</small>
                        <button type="submit" class="secondary">Logout</button>
                    </form>
                @endauth
            </div>
        </header>

        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @yield('content')

        <footer>
            <hr>
            <div>© {{ date('Y') }} My App</div>
        </footer>
    </main>
</div>
</body>
</html>


