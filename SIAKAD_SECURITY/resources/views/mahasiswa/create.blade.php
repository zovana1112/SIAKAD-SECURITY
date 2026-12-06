@extends('layouts.app')
@section('title','Tambah Mahasiswa')
@section('content')
<div class="mb-4"><a href="{{ route('mahasiswa.index') }}" class="muted text-decoration-none">← Kembali</a><h2 class="fw-bold mt-2">Tambah Mahasiswa</h2></div>
<div class="panel p-4"><form method="POST" action="{{ route('mahasiswa.store') }}" enctype="multipart/form-data">@csrf @include('mahasiswa._form')<div class="mt-4"><button class="btn btn-primary">Simpan Data</button> <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-light">Batal</a></div></form></div>
@endsection
