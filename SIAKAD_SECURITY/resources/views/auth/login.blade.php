@extends('layouts.app')
@section('title','Login Admin')
@section('content')
<div class="row justify-content-center"><div class="col-md-5 col-lg-4">
<div class="panel p-4 p-md-5">
<div class="text-center mb-4"><div class="fs-1">◈</div><h3 class="fw-bold mt-2">SIAKAD SECURITY</h3><p class="muted small">Sistem Informasi Akademik Mahasiswa</p></div>
<form method="POST" action="{{ route('login.process') }}">@csrf
<div class="mb-3"><label class="form-label">Email Admin</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
<div class="mb-4"><label class="form-label">Kata Sandi</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary w-100 py-2 fw-semibold">Masuk ke Dashboard</button>
</form><p class="muted small text-center mt-4 mb-0">Akses khusus administrator</p>
</div></div></div>
@endsection
