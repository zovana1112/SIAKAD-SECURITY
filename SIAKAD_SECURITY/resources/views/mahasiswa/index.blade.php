@extends('layouts.app')
@section('title','Data Mahasiswa')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><p class="muted small mb-1">MANAJEMEN AKADEMIK</p><h2 class="fw-bold mb-0">Data Mahasiswa</h2></div><a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">＋ Tambah Data</a></div>
<div class="panel p-3 p-md-4">
<form method="GET" class="row g-2 mb-3"><div class="col"><input class="form-control" name="search" value="{{ $keyword }}" placeholder="Cari nama, NIM, atau program studi..."></div><div class="col-auto"><button class="btn btn-outline-light h-100">Cari</button></div><div class="col-auto"><a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-light h-100">Reset</a></div></form>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Mahasiswa</th><th>NIM</th><th>Program Studi</th><th>Angkatan</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($mahasiswa as $m)<tr><td><div class="d-flex align-items-center gap-2">@if($m->foto)<img class="avatar" src="{{ asset('storage/'.$m->foto) }}" alt="Foto mahasiswa">@else<div class="avatar d-flex align-items-center justify-content-center">♙</div>@endif<div>{{ $m->nama_lengkap }}</div></div></td><td>{{ $m->nim }}</td><td>{{ $m->program_studi }}</td><td>{{ $m->angkatan }}</td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-info" href="{{ route('mahasiswa.show',$m) }}">Detail</a> <a class="btn btn-sm btn-outline-light" href="{{ route('mahasiswa.edit',$m) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('mahasiswa.destroy',$m) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="5" class="text-center muted py-5">Data mahasiswa tidak ditemukan.</td></tr>@endforelse
</tbody></table></div><div class="mt-3">{{ $mahasiswa->links() }}</div>
</div>
@endsection
