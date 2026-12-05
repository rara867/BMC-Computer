@extends('layouts.app')
@section('title', $product->name.' - BMC Computer')
@section('content')
<section class="py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <a href="{{ route('products') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-bmc-red hover:text-bmc-redDark mb-6"><i data-lucide="arrow-left" class="w-4 h-4"></i>Kembali ke katalog</a>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
      <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden flex items-center justify-center min-h-[320px]">
        @if($product->image)<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full object-cover">@else<i data-lucide="laptop" class="w-20 h-20 text-bmc-navy"></i>@endif
      </div>
      <div>
        <span class="px-3 py-1 rounded bg-bmc-navy text-white text-xs font-bold uppercase tracking-wider">{{ $product->category->name }}</span>
        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-bmc-navy mt-4">{{ $product->name }}</h1>
        <div class="mt-5 p-5 rounded-xl bg-slate-50 border border-slate-100">
          <p class="text-xs font-bold text-bmc-navy uppercase tracking-wider mb-2">Deskripsi</p>
          <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
        </div>
        <a href="{{ $wa }}?text={{ rawurlencode('Halo BMC Computer, saya ingin menanyakan / memesan produk: '.$product->name) }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 bg-bmc-red hover:bg-bmc-redDark text-white font-bold uppercase tracking-wider text-xs py-3.5 px-6 rounded-md shadow-lg shadow-bmc-red/25 transition-all"><i data-lucide="message-circle" class="w-4 h-4"></i>Tanya / Pesan via WhatsApp</a>
      </div>
    </div>
  </div>
</section>
@endsection
