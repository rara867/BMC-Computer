@extends('layouts.admin')
@section('title', 'Dashboard - BMC Admin')
@section('content')
<h1>Dashboard</h1>
<div class="stats">
    <div class="stat"><b>{{ $products }}</b>Produk</div><div class="stat"><b>{{ $categories }}</b>Kategori</div>
    @foreach(\App\Models\Item::TYPES as $t => $label)<div class="stat"><b>{{ $counts[$t] ?? 0 }}</b>{{ $label }}</div>@endforeach
</div>
<h2>Produk Terbaru</h2>
<table class="tbl" style="margin-top:14px"><thead><tr><th>Produk</th><th>Kategori</th><th>Aksi</th></tr></thead><tbody>
@forelse($latest as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td><a class="btn sm" href="{{ route('admin.products.edit', $p) }}">Edit</a></td></tr>@empty<tr><td colspan="3">Belum ada produk.</td></tr>@endforelse
</tbody></table>
@endsection
