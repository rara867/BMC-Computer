@extends('layouts.admin')
@section('content')
<h1>{{ $product->exists ? 'Ubah' : 'Tambah' }} Produk</h1>
<form class="f" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
@csrf @if($product->exists) @method('PUT') @endif
<label>Nama Produk</label><input name="name" value="{{ old('name', $product->name) }}" required maxlength="150">
<label>Kategori</label><select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select>
<label>Deskripsi / Spesifikasi</label><textarea name="description" rows="5">{{ old('description', $product->description) }}</textarea>
<label>Gambar (JPG, PNG, WebP, maks. 2 MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">@if($product->image)<img style="width:140px;margin-top:12px;border-radius:8px" src="{{ $product->imageUrl() }}" alt="Gambar produk">@endif
<div style="margin-top:20px"><button class="btn">Simpan</button> <a href="{{ route('admin.products.index') }}">Batal</a></div>
</form>
@endsection
