@extends('layouts.admin')
@section('content')
<h1>{{ $category->exists ? 'Ubah' : 'Tambah' }} Kategori</h1>
<form class="f" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
@csrf @if($category->exists) @method('PUT') @endif
<label>Nama Kategori</label><input name="name" value="{{ old('name', $category->name) }}" required maxlength="100">
<div style="margin-top:20px"><button class="btn">Simpan</button> <a href="{{ route('admin.categories.index') }}">Batal</a></div>
</form>
@endsection
