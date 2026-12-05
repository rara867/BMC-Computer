@extends('layouts.app')
@section('title', 'Katalog Produk - BMC Computer')
@section('content')
<section class="pt-10 pb-10 bg-slate-50 border-b border-slate-200/70">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
      <div>
        <span class="inline-flex px-3 py-1 rounded bg-bmc-red text-white text-xs font-bold uppercase tracking-wider mb-3">Katalog Produk</span>
        <h1 class="font-heading text-3xl sm:text-4xl font-black text-bmc-navy uppercase tracking-tight">Katalog Lengkap <span class="text-bmc-red">BMC Computer</span></h1>
        <p class="text-slate-600 text-sm sm:text-base mt-2 max-w-2xl">Pilih kategori perangkat. Klik produk untuk detail dan pesan via WhatsApp.</p>
      </div>
    </div>
    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
      @php $on = 'bg-bmc-red text-white shadow-sm'; $off = 'bg-white border border-slate-200 text-bmc-navy hover:border-bmc-navy'; @endphp
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('products', array_filter(['q' => $q])) }}" class="px-4 py-2.5 rounded-md text-xs font-bold uppercase tracking-wider transition-all {{ request('kategori') ? $off : $on }}">Semua Produk</a>
        @foreach($categories as $c)
        <a href="{{ route('products', array_filter(['q' => $q, 'kategori' => $c->id])) }}" class="px-4 py-2.5 rounded-md text-xs font-bold uppercase tracking-wider transition-all {{ request('kategori') == $c->id ? $on : $off }}">{{ $c->name }}</a>
        @endforeach
      </div>
      <p class="text-xs sm:text-sm font-semibold text-slate-500">Menampilkan {{ $products->total() }} produk</p>
    </div>
  </div>
</section>
<section class="py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @if($products->count())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">@foreach($products as $p) @include('pages._product', ['p' => $p]) @endforeach</div>
    <div class="mt-10">{{ $products->links() }}</div>
    @else
    <div class="text-center py-16 px-4 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
      <div class="w-14 h-14 mx-auto rounded-xl bg-bmc-redLight text-bmc-red flex items-center justify-center mb-4"><i data-lucide="search-x" class="w-7 h-7"></i></div>
      <h3 class="font-heading font-bold text-lg text-bmc-navy">Produk tidak ditemukan</h3>
      <p class="text-slate-500 text-sm mt-1">Reset filter atau tanyakan stok via WhatsApp.</p>
      <div class="mt-6 flex flex-wrap justify-center gap-3">
        <a href="{{ route('products') }}" class="px-6 py-2.5 rounded-md bg-bmc-navy text-white text-xs font-bold uppercase tracking-wider hover:bg-bmc-red transition-colors">Tampilkan Semua Produk</a>
        <a href="{{ $wa }}" target="_blank" rel="noopener" class="px-6 py-2.5 rounded-md bg-bmc-red text-white text-xs font-bold uppercase tracking-wider hover:bg-bmc-redDark transition-colors">Tanya Stok via WhatsApp</a>
      </div>
    </div>
    @endif
  </div>
</section>
@endsection
