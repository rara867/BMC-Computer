@extends('layouts.admin')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap"><h1>Kategori Produk</h1><a class="btn" href="{{ route('admin.categories.create') }}">+ Tambah Kategori</a></div>
<table class="tbl"><thead><tr><th>Nama</th><th>Produk</th><th>Aksi</th></tr></thead><tbody>
@forelse($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->products_count }}</td><td><div class="inline"><a class="btn sm" href="{{ route('admin.categories.edit', $c) }}">Edit</a><form method="post" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori dan seluruh produknya?')">@csrf @method('DELETE')<button class="btn sm" style="background:#555">Hapus</button></form></div></td></tr>@empty<tr><td colspan="3">Belum ada kategori.</td></tr>@endforelse
</tbody></table>
@endsection
