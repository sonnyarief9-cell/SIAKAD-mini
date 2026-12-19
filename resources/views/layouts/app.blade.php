<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD Mini')</title>
    <style>
        :root{--navy:#172b4d;--blue:#315efb;--blue-dark:#2448d8;--ink:#1d2939;--muted:#667085;--line:#eaecf0;--bg:#f4f7fb;--white:#fff}
        *{box-sizing:border-box} body{margin:0;font-family:Inter,"Segoe UI",Arial,sans-serif;color:var(--ink);background:var(--bg)}
        a{color:var(--blue);text-decoration:none} button,input,textarea,select{font:inherit}
        .app-shell{min-height:100vh;display:grid;grid-template-columns:248px 1fr}
        .sidebar{background:linear-gradient(180deg,#172b4d 0%,#10213d 100%);color:#fff;padding:26px 18px;display:flex;flex-direction:column;position:fixed;width:248px;height:100vh}
        .brand{display:flex;align-items:center;gap:11px;padding:0 8px 28px;font-size:19px;font-weight:750}.brand-mark{width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,#6d8cff,#315efb);display:grid;place-items:center;font-weight:800}
        .side-label{color:#98a9c5;text-transform:uppercase;font-size:11px;font-weight:700;letter-spacing:.12em;padding:8px 12px}.side-nav{display:flex;flex-direction:column;gap:5px}
        .side-nav a{color:#d6deea;padding:11px 12px;border-radius:9px;display:flex;align-items:center;gap:10px}.side-nav a:hover,.side-nav a.active{background:rgba(255,255,255,.11);color:#fff}
        .side-bottom{margin-top:auto}.side-user{border-top:1px solid rgba(255,255,255,.12);padding:18px 8px 12px}.side-user strong,.side-user small{display:block}.side-user small{color:#98a9c5;margin-top:3px;text-transform:capitalize}
        .logout-btn{width:100%;border:0;border-radius:8px;background:rgba(255,255,255,.1);color:#fff;padding:9px;cursor:pointer}.logout-btn:hover{background:rgba(255,255,255,.18)}
        .main{grid-column:2;min-width:0}.topbar{height:70px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:flex-end;padding:0 38px}.role-pill{background:#eef3ff;color:#315efb;border-radius:99px;padding:7px 12px;font-size:13px;font-weight:700;text-transform:capitalize}
        .content{max-width:1180px;margin:0 auto;padding:32px 38px 48px}.page-heading{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:24px}.page-heading h1{margin:0 0 6px;font-size:28px;letter-spacing:-.03em}.page-heading p{margin:0;color:var(--muted)}
        .card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 3px 14px rgba(16,24,40,.04)}.card-pad{padding:22px}
        .flash{border:1px solid #abefc6;background:#ecfdf3;color:#067647;padding:12px 15px;border-radius:10px;margin-bottom:18px}.errors{background:#fff1f3;border:1px solid #fecdd6;color:#b42318;padding:12px 15px;border-radius:10px;margin-bottom:18px}.errors ul{margin:0;padding-left:18px}
        .btn{border:0;border-radius:9px;background:var(--blue);color:#fff;padding:10px 15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center}.btn:hover{background:var(--blue-dark)}.btn-secondary{background:#fff;color:#344054;border:1px solid #d0d5dd}.btn-danger{background:#d92d20}.btn-sm{padding:7px 10px;font-size:13px}
        .toolbar{display:flex;justify-content:space-between;gap:12px;margin-bottom:16px}.toolbar form{display:flex;gap:8px}.toolbar input{width:260px}
        input,textarea,select{width:100%;border:1px solid #d0d5dd;border-radius:8px;background:#fff;padding:10px 12px;color:var(--ink);outline:none}input:focus,textarea:focus,select:focus{border-color:#7a96ff;box-shadow:0 0 0 3px #edf2ff}textarea{min-height:95px}
        label.field{display:block;margin-bottom:16px;font-weight:650;font-size:14px}label.field input,label.field textarea,label.field select{display:block;margin-top:7px;font-weight:400}
        .table-wrap{overflow-x:auto}.table-wrap table{width:100%;border-collapse:collapse}.table-wrap th{background:#f9fafb;color:#475467;text-align:left;font-size:12px;text-transform:uppercase;letter-spacing:.04em;padding:12px 15px}.table-wrap td{padding:13px 15px;border-top:1px solid var(--line)}.table-wrap tbody tr:hover{background:#fafbff}.actions{display:flex;gap:7px}.actions form{display:inline}.actions button{border:0}
        .pagination{margin-top:18px}.guest-shell{min-height:100vh;display:grid;grid-template-columns:1fr 1fr}.guest-brand{background:linear-gradient(145deg,#172b4d,#315efb);color:#fff;padding:70px;display:flex;flex-direction:column;justify-content:center}.guest-brand h1{font-size:42px;margin:18px 0 10px}.guest-brand p{max-width:480px;color:#dbe4f5;line-height:1.7}.guest-panel{display:grid;place-items:center;padding:40px}.auth-card{width:min(430px,100%)}.auth-card h1{margin:0 0 8px}.auth-card>p{color:var(--muted);margin:0 0 24px}.auth-card .btn{width:100%;margin-top:4px}.auth-link{text-align:center;margin-top:18px!important}.guest-brand .brand-mark{width:48px;height:48px}
        @media(max-width:850px){.app-shell{display:block}.sidebar{position:static;width:auto;height:auto}.side-bottom{margin-top:18px}.main{display:block}.topbar{height:58px;padding:0 20px}.content{padding:24px 20px}.guest-shell{grid-template-columns:1fr}.guest-brand{display:none}.guest-panel{min-height:100vh}.toolbar{flex-direction:column}.toolbar input{width:100%}.page-heading{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
@auth
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand"><span class="brand-mark">S</span>SIAKAD Mini</div>
        <div class="side-label">Menu Utama</div>
        <nav class="side-nav">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ &nbsp; Dashboard</a>
            @if(in_array(auth()->user()->role,['admin','dosen']))
            <a class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">♙ &nbsp; Mahasiswa</a>
            <a class="{{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}" href="{{ route('mata-kuliah.index') }}">▤ &nbsp; Mata Kuliah</a>
            @endif
        </nav>
        <div class="side-bottom">
            <div class="side-user"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role }}</small></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-btn">Keluar</button></form>
        </div>
    </aside>
    <div class="main">
        <header class="topbar"><span class="role-pill">{{ auth()->user()->role }}</span></header>
        <main class="content">
            @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
@else
<div class="guest-shell">
    <section class="guest-brand">
        <div class="brand-mark">S</div>
        <h1>SIAKAD Mini</h1>
        <p>Sistem akademik terpadu untuk mengelola data mahasiswa, mata kuliah, kelas, dan proses perkuliahan.</p>
    </section>
    <main class="guest-panel">
        <div class="auth-card">
            @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="errors"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
    </main>
</div>
@endauth
</body>
</html>
