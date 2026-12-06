<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') - SIAKAD SECURITY</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#090e1a;--panel:#111a2b;--panel2:#162238;--line:#26344b;--muted:#91a0b8;--blue:#5b8cff}
*{font-family:Inter,system-ui,sans-serif}body{background:var(--bg);color:#edf3ff}.sidebar{width:250px;min-height:100vh;background:#0d1525;border-right:1px solid var(--line);position:fixed;inset:0 auto 0 0;padding:28px 18px}.brand{font-weight:800;letter-spacing:.4px;font-size:18px}.brand small{display:block;color:var(--muted);font-size:10px;letter-spacing:1.5px;margin-top:5px}.nav-link{color:#9eacc2;border-radius:10px;padding:12px 14px;margin:5px 0}.nav-link:hover,.nav-link.active{background:#1a2a45;color:#fff}.main{margin-left:250px;padding:30px;max-width:1600px}.panel,.stat{background:var(--panel);border:1px solid var(--line);border-radius:16px}.stat{padding:22px}.muted{color:var(--muted)}.form-control,.form-select{background:#0b1424;border:1px solid var(--line);color:#fff;border-radius:10px;padding:11px}.form-control:focus,.form-select:focus{background:#0b1424;color:#fff;border-color:var(--blue);box-shadow:0 0 0 .2rem #5b8cff22}.table{--bs-table-bg:transparent;--bs-table-color:#dce6f6;--bs-table-border-color:var(--line)}.table thead th{color:#91a0b8;font-size:12px;text-transform:uppercase;letter-spacing:.6px}.btn-primary{background:var(--blue);border-color:var(--blue)}.btn-outline-light{border-color:var(--line)}.avatar{width:42px;height:42px;object-fit:cover;border-radius:12px;background:#24334b}.content{max-width:1250px}.alert{border-radius:12px}@media(max-width:800px){.sidebar{position:static;width:auto;min-height:auto}.main{margin:0;padding:18px}}
</style>
</head>
<body>
@auth
<aside class="sidebar">
 <div class="brand mb-5">◈ SIAKAD SECURITY<small>SISTEM INFORMASI AKADEMIK</small></div>
 <div class="muted small mb-2 px-3">MENU UTAMA</div>
 <nav class="nav flex-column">
  <a class="nav-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}">▦ &nbsp; Dashboard</a>
  <a class="nav-link {{ request()->routeIs('mahasiswa.*')?'active':'' }}" href="{{ route('mahasiswa.index') }}">♙ &nbsp; Data Mahasiswa</a>
 </nav>
 <div class="position-absolute bottom-0 start-0 end-0 p-3">
  <div class="muted small mb-2">{{ auth()->user()->email }}</div>
  <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light w-100">Keluar ↗</button></form>
 </div>
</aside>
@endauth
<main class="@auth main @else min-vh-100 d-flex align-items-center justify-content-center p-3 @endauth">
<div class="@auth content w-100 @else w-100 @endauth">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
