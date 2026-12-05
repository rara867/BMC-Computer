@extends('layouts.app')
@section('content')
<section class="bg-white py-12 lg:py-16 border-b border-slate-100 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-0 items-center">
    <div class="lg:col-span-5 relative z-10">
      <img src="{{ asset('images/storefront.jpg') }}" alt="Tampak depan toko BMC Computer di Sukawati" fetchpriority="high" class="w-full h-64 sm:h-96 lg:h-[440px] object-cover object-center">
    </div>
    <div class="lg:col-span-7 lg:-ml-12 bg-white border border-slate-200 shadow-[0_2px_8px_rgba(0,0,0,0.25)] min-h-[360px] lg:min-h-[470px] flex items-center">
      <div class="px-6 py-10 sm:px-10 lg:pl-20 lg:pr-12 lg:py-16">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded bg-bmc-redLight text-bmc-red text-xs sm:text-sm font-bold uppercase tracking-wider"><span class="w-2 h-2 rounded-full bg-bmc-red"></span>{{ $s['hero_badge'] ?? 'BMC Computer • Sukawati, Gianyar, Bali' }}</span>
        <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-semibold text-bmc-navy uppercase tracking-tight leading-[1.1] mt-5">{{ $s['hero_title'] ?? 'BMC Computer' }}</h1>
        <p class="font-heading text-base sm:text-lg font-extrabold text-bmc-red uppercase tracking-wide mt-4">{{ $s['hero_tagline'] ?? 'Tangguh, Lengkap, Performa Tinggi' }}</p>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed mt-6">{{ \Illuminate\Support\Str::limit($s['home_intro'] ?? $s['about'] ?? '', 200) }}</p>
        <div class="pt-7 flex flex-wrap gap-3.5">
          <a href="{{ route('products') }}" class="bg-bmc-red hover:bg-bmc-redDark text-white font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider px-8 py-4 rounded-md shadow-lg shadow-bmc-red/25 hover:-translate-y-0.5 transition-all">Lihat Produk</a>
          <a href="{{ route('profile') }}" class="bg-bmc-navy hover:bg-bmc-navyLight text-white font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider px-7 py-4 rounded-md transition-all">Tentang Kami</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-16 bg-bmc-navy text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-8 lg:gap-14">
      <div>
        <h3 class="font-heading font-bold text-2xl sm:text-3xl text-white">Solusi Perangkat Komputer Terpadu</h3>
        <p class="text-slate-300 text-base sm:text-lg mt-4 leading-relaxed">BMC Computer menyediakan solusi lengkap untuk kebutuhan perangkat komputer Anda, mulai dari laptop, komputer, printer, hingga CCTV. Kami juga melayani perbaikan dan konsultasi dengan dukungan teknisi berpengalaman, agar kebutuhan rumah maupun bisnis Anda tertangani dengan tepat.</p>
        <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 mt-6 text-white font-bold hover:text-slate-300">Kenali layanan kami <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      </div>
      <img src="{{ asset('images/solusi-perangkat.jpg') }}" alt="Solusi perangkat komputer BMC Computer" class="w-full aspect-[4/3] object-cover rounded-xl bg-white/10" loading="lazy">
    </div>
  </div>
</section>

<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
      <div><span class="text-bmc-red font-bold text-xs uppercase tracking-widest">Keunggulan Kami</span><h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-bmc-navy mt-1">Mengapa Pelanggan Memilih BMC Computer?</h2></div>
      <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-bmc-red hover:text-bmc-redDark">Lihat Profil &amp; Motto <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
      @foreach($advantages as $a)
      <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
        <div class="w-10 h-10 rounded-lg {{ $loop->odd ? 'bg-bmc-red' : 'bg-bmc-navy' }} text-white flex items-center justify-center mb-4"><i data-lucide="{{ ['user-check','shield-check','map-pin'][$loop->index % 4] }}" class="w-5 h-5"></i></div>
        <h4 class="font-heading font-bold text-base text-bmc-navy">{{ $a->title }}</h4>
        <p class="text-slate-500 text-sm mt-1.5 leading-relaxed">{{ $a->body }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

<section class="py-16 bg-slate-50 border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div><span class="text-bmc-red font-bold text-xs uppercase tracking-widest">Etalase Pilihan</span><h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-bmc-navy mt-1">Produk Terbaru</h2></div>
      <a href="{{ route('products') }}" class="inline-flex items-center gap-2 bg-bmc-navy hover:bg-bmc-red text-white text-xs sm:text-sm font-bold uppercase tracking-wider px-6 py-3 rounded-md transition-colors self-start">Lihat Semua Katalog <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">@foreach($latest as $p) @include('pages._product', ['p' => $p]) @endforeach</div>
    <div class="mt-14 bg-bmc-navy rounded-2xl p-8 sm:p-10 text-white flex flex-col lg:flex-row items-center justify-between gap-6 relative overflow-hidden">
      <div class="absolute -right-10 -bottom-10 w-52 h-52 bg-bmc-red/35 rounded-full blur-2xl"></div>
      <div class="relative text-center lg:text-left"><h3 class="font-heading text-xl sm:text-2xl font-extrabold">Bingung Menentukan Spesifikasi Laptop atau PC Rakitan?</h3><p class="text-slate-300 text-sm sm:text-base mt-1.5">Hubungi tim BMC Computer via WhatsApp untuk konsultasi gratis.</p></div>
      <a href="{{ $wa }}" target="_blank" rel="noopener" class="relative shrink-0 inline-flex items-center gap-2.5 bg-bmc-red hover:bg-bmc-redDark text-white font-bold uppercase tracking-wider text-xs sm:text-sm px-7 py-4 rounded-md shadow-lg transition-all"><i data-lucide="message-circle" class="w-4 h-4"></i>Konsultasi via WhatsApp</a>
    </div>
  </div>
</section>
@endsection
