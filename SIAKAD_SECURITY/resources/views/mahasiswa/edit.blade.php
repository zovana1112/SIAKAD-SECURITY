@extends('layouts.app')
@section('title','Edit Mahasiswa')
@section('content')
<div class="mb-4"><a href="{{ route('mahasiswa.index') }}" class="muted text-decoration-none">← Kembali</a><h2 class="fw-bold mt-2">Edit Mahasiswa</h2></div>
<div class="panel p-4"><form method="POST" action="{{ route('mahasiswa.update',$mahasiswa) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('mahasiswa._form')<div class="mt-4"><button class="btn btn-primary">Simpan Perubahan</button> <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-light">Batal</a></div></form></div>
@endsection
