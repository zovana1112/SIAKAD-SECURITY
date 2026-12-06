@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><p class="muted small mb-1">RINGKASAN AKADEMIK</p><h2 class="fw-bold mb-1">Dashboard</h2><p class="muted mb-0">Selamat datang, {{ auth()->user()->name }}.</p></div><a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">＋ Tambah Mahasiswa</a></div>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="stat"><div class="muted small">TOTAL MAHASISWA</div><div class="display-5 fw-bold mt-2">{{ number_format($total) }}</div><div class="muted small mt-2">Data terdaftar dalam sistem</div></div></div><div class="col-md-8"><div class="stat h-100 d-flex flex-column justify-content-center"><div class="muted small">STATUS SISTEM</div><h4 class="mt-2 mb-1"><span class="text-success">●</span> Sistem Berjalan</h4><div class="muted small">Autentikasi aktif · CSRF aktif · Validasi input aktif · Security headers aktif</div></div></div></div>
<div class="panel p-4"><div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Mahasiswa Terbaru</h5><a href="{{ route('mahasiswa.index') }}" class="link-info text-decoration-none">Lihat semua →</a></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Nama</th><th>NIM</th><th>Program Studi</th><th>Angkatan</th></tr></thead><tbody>
@forelse($terbaru as $m)<tr><td>{{ $m->nama_lengkap }}</td><td>{{ $m->nim }}</td><td>{{ $m->program_studi }}</td><td>{{ $m->angkatan }}</td></tr>@empty<tr><td colspan="4" class="text-center muted py-4">Belum ada data mahasiswa.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
