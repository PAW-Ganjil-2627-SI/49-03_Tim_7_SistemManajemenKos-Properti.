<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kos Manager')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root { --brand: #0f766e; --brand-soft: #ccfbf1; --ink: #0f172a; --muted: #64748b; --line: #e2e8f0; --bg: #f6f8fa; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); }
        .brand { display: flex; align-items: center; gap: .6rem; font-weight: 700; font-size: 1.1rem; color: var(--ink); text-decoration: none; }
        .brand-icon { width: 36px; height: 36px; border-radius: 10px; background: var(--brand); color: #fff; display: grid; place-items: center; }
        .card-clean { background: #fff; border: 1px solid var(--line); border-radius: 16px; }
        .btn-brand { background: var(--brand); color: #fff; border: 0; border-radius: 10px; padding: .55rem 1.1rem; font-weight: 600; }
        .btn-brand:hover { background: #0b5f59; color: #fff; }
        .table > :not(caption) > * > * { padding: .9rem 1rem; border-color: var(--line); }
        .table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); background: #fafbfc; font-weight: 600; }
        .pill { padding: .25rem .65rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; background: var(--brand-soft); color: var(--brand); }
        .room-img { width: 100%; height: 100%; min-height: 200px; object-fit: cover; border-radius: 16px 0 0 16px; }
        @media (max-width: 768px) { .room-img { border-radius: 16px 16px 0 0; min-height: 180px; } }
    </style>
</head>
<body>
    <nav class="bg-white border-bottom">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <a href="{{ route('kamar.index') }}" class="brand">
                <span class="brand-icon"><i class="bi bi-house-door-fill"></i></span>
                Kos Manager
            </a>
           <a href="{{ route('kamar.admin') }}" class="btn btn-brand btn-sm">
                <i class="bi bi-gear me-1"></i> Kelola Data
            </a>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>
</body>
</html>
