<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title', 'Admin BMC')</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body><div class="adm"><aside class="side">
<a href="{{ route('home') }}" class="logo"><b>BMC</b>Admin</a>
<a class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
<hr><small>Katalog</small>
<a href="{{ route('admin.products.index') }}">Produk</a><a href="{{ route('admin.categories.index') }}">Kategori</a>
<hr><small>Konten</small>
<a href="{{ route('admin.settings.edit', 'home') }}">Beranda</a>
<a href="{{ route('admin.settings.edit', 'about') }}">Tentang Kami</a>
<a href="{{ route('admin.settings.edit', 'contact') }}">Alamat &amp; Kontak</a>
<a href="{{ route('admin.settings.edit', 'support') }}">Cara Pembelian &amp; WhatsApp</a>
<hr><small>Daftar Poin</small>
@foreach(\App\Models\Item::TYPES as $t => $label)<a class="{{ request()->is('admin/items/'.$t) ? 'on' : '' }}" href="{{ route('admin.items.index', $t) }}">{{ $label }}</a>@endforeach
<hr><a href="{{ route('home') }}">Lihat Website ↗</a>
<form method="post" action="{{ route('admin.logout') }}">@csrf<button>Keluar</button></form>
</aside><main class="main">
@if(session('ok'))<div class="alert">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert" style="background:#fff0f0;color:#85201f">Periksa kembali input. @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')
</main></div></body></html>
