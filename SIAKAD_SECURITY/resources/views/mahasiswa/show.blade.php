@extends('layouts.app')
@section('title','Detail Mahasiswa')
@section('content')
<div class="mb-4"><a href="{{ route('mahasiswa.index') }}" class="muted text-decoration-none">← Kembali</a><h2 class="fw-bold mt-2">Detail Mahasiswa</h2></div>
<div class="panel p-4"><div class="d-flex align-items-center gap-3 mb-4">@if($mahasiswa->foto)<img src="{{ asset('storage/'.$mahasiswa->foto) }}" class="avatar" style="width:90px;height:90px" alt="Foto mahasiswa">@else<div class="avatar d-flex align-items-center justify-content-center" style="width:90px;height:90px;font-size:30px">♙</div>@endif<div><h4 class="fw-bold mb-1">{{ $mahasiswa->nama_lengkap }}</h4><div class="muted">{{ $mahasiswa->nim }}</div></div></div>
<div class="row g-3"><div class="col-md-6"><div class="muted small">PROGRAM STUDI</div>{{ $mahasiswa->program_studi }}</div><div class="col-md-6"><div class="muted small">ANGKATAN</div>{{ $mahasiswa->angkatan }}</div><div class="col-12"><div class="muted small">CATATAN / BIO</div><div style="white-space:pre-wrap">{{ $mahasiswa->catatan ?: '-' }}</div></div></div>
<a href="{{ route('mahasiswa.edit',$mahasiswa) }}" class="btn btn-primary mt-4">Edit Data</a></div>
@endsection
