<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>expenses Records</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #f0f4f8; margin: 0; padding: 40px 16px; }
        .card { max-width: 860px; margin: auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { margin: 0; color: #0f172a; }
        .btn, button { padding: 8px 14px; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; text-decoration: none; color: #fff; }
        .btn-primary { background: #0d9488; }
        .btn-edit { background: #f59e0b; }
        .btn-delete { background: #ef4444; }
        .btn-gray { background: #64748b; }
        .btn:hover, button:hover { opacity: .85; }
        .alert { background: #d1fae5; color: #065f46; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #0d9488; color: #fff; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
        tr:hover td { background: #f8fafc; }
        .year { background: #ccfbf1; color: #115e59; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .actions { display: flex; gap: 6px; }
        .empty { text-align: center; color: #64748b; padding: 24px; }
        label { display: block; margin: 14px 0 6px; font-weight: 600; color: #334155; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; }

        /* Navbar + auth */
        .nav { max-width: 860px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; color: #334155; }
        .nav form { display: inline; }
        .auth-box { max-width: 420px; margin: auto; }
        .link { color: #0d9488; text-decoration: none; font-weight: 600; }

        .summary { display: flex; gap: 14px; margin-bottom: 20px; flex-wrap: wrap; }
        .stat { flex: 1; min-width: 180px; background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 12px; padding: 14px 18px; }
        .stat small { color: #64748b; }
        .stat strong { display: block; font-size: 24px; color: #115e59; margin-top: 4px; }
                
    </style>
</head>
<body>
    @auth
<div class="nav">
    <span>
        👋 Hi, {{ auth()->user()->name }} &nbsp;|&nbsp;
        <a class="link" href="{{ route('expenses.index') }}">Expenses</a>
        @if (auth()->user()->is_admin) &nbsp; 
        <a class="link" href="{{ route('admin.expenses') }}">All Expenses</a>
@endif
    </span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-delete">Logout</button>

    </form>
</div>
@endauth

    <div class="card">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>