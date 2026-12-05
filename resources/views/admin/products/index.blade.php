@extends('layouts.admin')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap"><h1>Produk</h1><a class="btn" href="{{ route('admin.products.create') }}">+ Tambah Produk</a></div>
<table class="tbl"><thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Deskripsi</th><th>Aksi</th></tr></thead><tbody>
@forelse($products as $p)<tr><td>@if($p->image)<img src="{{ $p->imageUrl() }}" alt="">@else — @endif</td><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>{{ \Illuminate\Support\Str::limit($p->description, 80) }}</td><td><div class="inline"><a class="btn sm" href="{{ route('admin.products.edit', $p) }}">Edit</a><form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn sm" style="background:#555">Hapus</button></form></div></td></tr>@empty<tr><td colspan="5">Belum ada produk.</td></tr>@endforelse
</tbody></table><div class="pg">{{ $products->links() }}</div>
@endsection
