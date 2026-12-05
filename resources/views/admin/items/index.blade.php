@extends('layouts.admin')
@section('content')
<h1>{{ $label }}</h1>
<form class="f" method="post" action="{{ route('admin.items.store', $type) }}" style="margin-bottom:24px">@csrf
<h3>Tambah {{ $label }}</h3><label>Judul</label><input name="title" required maxlength="150">
@if($type !== 'mission')<label>Deskripsi</label><textarea name="body" rows="3"></textarea>@endif<button class="btn" style="margin-top:16px">Tambah</button>
</form>
@forelse($items as $item)
<form class="f" method="post" action="{{ route('admin.items.update', [$type, $item]) }}" style="margin-bottom:16px">@csrf @method('PUT')
<label>Judul</label><input name="title" value="{{ $item->title }}" required maxlength="150">@if($type !== 'mission')<label>Deskripsi</label><textarea name="body" rows="3">{{ $item->body }}</textarea>@endif
<div class="inline" style="margin-top:16px"><button class="btn sm">Simpan</button></form><form method="post" action="{{ route('admin.items.destroy', [$type, $item]) }}" onsubmit="return confirm('Hapus poin ini?')">@csrf @method('DELETE')<button class="btn sm" style="background:#555">Hapus</button></form></div>
@empty<p>Belum ada data.</p>@endforelse
@endsection
