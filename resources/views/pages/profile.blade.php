@extends('layouts.app')
@section('title', 'Tentang Kami - BMC Computer')
@section('content')
<section class="py-12 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <figure class="relative overflow-hidden rounded-2xl shadow-soft border border-slate-100">
      <img src="{{ asset('images/storefront.jpg') }}" alt="Tampak depan toko BMC Computer di Sukawati" class="w-full h-64 sm:h-96 lg:h-[540px] object-cover object-center" fetchpriority="high">
      <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-bmc-navy/90 via-bmc-navy/35 to-transparent px-6 py-6 sm:px-9 sm:py-8">
        <span class="inline-flex items-center gap-2 rounded bg-bmc-red px-3 py-1 text-xs font-bold uppercase tracking-wider text-white"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i>Sukawati • Gianyar • Bali</span>
        <p class="font-heading text-xl sm:text-2xl font-extrabold text-white mt-2">Kunjungi toko BMC Computer</p>
      </figcaption>
    </figure>
  </div>
</section>

<section class="py-16 bg-white">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="font-heading text-2xl sm:text-4xl font-bold uppercase text-bmc-navy leading-tight">Tentang BMC Computer</h2>
    <p class="text-slate-600 leading-relaxed whitespace-pre-line mt-6">{{ $s['about'] ?? '' }}</p>
  </div>
</section>

<section class="pt-8 pb-16 sm:pt-10 sm:pb-20 bg-bmc-navy">
  @php
    $steps = array_values(array_filter(array_map('trim', preg_split('/\R+/', $s['journey'] ?? ''))));
    $colors = ['bg-yellow-400', 'bg-orange-400', 'bg-green-500', 'bg-sky-500', 'bg-purple-500'];
    $icons = ['search', 'message-square', 'play', 'map-pin', 'credit-card'];
  @endphp
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-0">
    <h3 class="font-heading text-xl sm:text-2xl font-bold uppercase tracking-widest text-white text-center">Perjalanan BMC Computer</h3>
    <div class="w-16 h-1 bg-white mx-auto mt-3 mb-12"></div>
    <div class="relative flex flex-col md:flex-row gap-10 md:gap-0">
      <div class="hidden md:block absolute left-0 right-0 top-1/2 h-0.5 bg-slate-400"></div>
      @foreach($steps as $step)
      @php $up = $loop->odd; @endphp
      <div class="relative flex-1 flex flex-col items-center md:grid md:grid-rows-[8rem_auto_8rem] gap-4 md:gap-0">
        <div class="{{ $up ? '' : 'md:invisible' }} md:self-end text-left w-full max-w-xs md:pb-4 order-2 md:order-none">
          @if($up)
          <div class="font-heading font-extrabold text-2xl text-white">{{ sprintf('%02d', $loop->iteration) }}</div>
          @if($loop->first)<div class="text-sm font-bold text-white mt-1">2004</div>@endif
          <p class="text-white text-sm leading-relaxed mt-1">{{ $step }}</p>
          @endif
        </div>
        <div class="relative z-10 w-14 h-14 rounded-full {{ $colors[$loop->index % 5] }} text-white flex items-center justify-center order-1 md:order-none mx-auto"><i data-lucide="{{ $icons[$loop->index % 5] }}" class="w-6 h-6"></i></div>
        <div class="{{ $up ? 'hidden md:block md:invisible' : '' }} md:self-start text-left w-full max-w-xs md:pt-4 order-3 md:order-none">
          @unless($up)
          <div class="font-heading font-extrabold text-2xl text-white">{{ sprintf('%02d', $loop->iteration) }}</div>
          <p class="text-white text-sm leading-relaxed mt-1">{{ $step }}</p>
          @endunless
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2">
    <div class="bg-white p-8 sm:p-12 flex flex-col justify-center order-1">
      <span class="text-xs font-bold text-bmc-red uppercase tracking-widest">Misi Perusahaan</span>
      <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-bmc-navy mt-1 mb-5">Misi BMC Computer</h2>
      <ul class="space-y-4">
        @foreach($missions as $m)
        <li class="flex items-start gap-3.5"><span class="w-6 h-6 rounded bg-bmc-red text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">{{ $loop->iteration }}</span><p class="text-slate-600 leading-relaxed">{{ $m->title }}</p></li>
        @endforeach
      </ul>
    </div>
    <img src="{{ asset('images/misi.png') }}" alt="Misi BMC Computer" class="w-full aspect-[4/3] object-cover order-2" loading="lazy">
    <img src="{{ asset('images/motto.png') }}" alt="Motto BMC Computer" class="w-full aspect-[4/3] object-cover order-4 md:order-3" loading="lazy">
    <div class="bg-white p-8 sm:p-12 flex flex-col justify-center order-3 md:order-4">
      <i data-lucide="quote" class="w-8 h-8 text-bmc-red mb-4"></i>
      <span class="text-xs font-bold text-bmc-red uppercase tracking-widest">Motto Kami</span>
      <blockquote class="font-heading text-xl sm:text-2xl font-extrabold leading-snug text-bmc-navy mt-3">“{{ $s['motto'] ?? '' }}”</blockquote>
    </div>
  </div>
</section>

<section class="py-16 bg-bmc-navy">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
    <div>
      <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-white text-center mb-10">Layanan Inti</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($services as $v)
        <div class="p-7 rounded-2xl bg-white/10 border border-white/10 text-center"><h3 class="font-heading font-bold text-lg text-white">{{ $v->title }}</h3><p class="text-slate-300 text-sm mt-2 leading-relaxed">{{ $v->body }}</p></div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div>
      <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-bmc-navy text-center mb-10">Nilai-Nilai Perusahaan</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($values as $v)
        @php $dark = $loop->odd; @endphp
        <div class="p-7 rounded-2xl border text-center {{ $dark ? 'bg-bmc-navy border-bmc-navy' : 'bg-slate-50 border-slate-100' }}">
          <div class="w-14 h-14 mx-auto rounded-xl bg-bmc-redLight text-bmc-red flex items-center justify-center mb-4"><i data-lucide="{{ ['shield','handshake','award'][$loop->index % 4] }}" class="w-7 h-7"></i></div>
          <h3 class="font-heading font-bold text-lg {{ $dark ? 'text-white' : 'text-bmc-navy' }}">{{ $v->title }}</h3><p class="text-sm mt-2 leading-relaxed {{ $dark ? 'text-slate-300' : 'text-slate-500' }}">{{ $v->body }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="bg-slate-50 border-t border-slate-100">
  <div class="grid grid-cols-1 lg:grid-cols-2">
    <a href="https://maps.app.goo.gl/RjmvQjGnvYY19YPRA" target="_blank" rel="noopener" aria-label="Buka lokasi di Google Maps" class="relative block h-80 lg:h-auto lg:min-h-[28rem]">
      {{-- ponytail: embed by address query; swap for exact-pin embed URL if the pin is off --}}
      <iframe src="https://maps.google.com/maps?q={{ urlencode(str_replace("\n", ' ', $s['address'] ?? 'BMC Computer Sukawati')) }}&output=embed" class="absolute inset-0 w-full h-full pointer-events-none" loading="lazy" title="Peta lokasi BMC Computer"></iframe>
    </a>
    <div class="bg-white p-8 sm:p-12 lg:p-16 flex flex-col justify-center">
      <span class="text-bmc-red font-bold text-xs uppercase tracking-widest">Lokasi &amp; Kontak</span>
      <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-bmc-navy mt-1.5 mb-6">Kunjungi Toko Kami</h2>
      <div class="space-y-5 text-slate-600">
        <div class="flex gap-4"><i data-lucide="map-pin" class="w-5 h-5 text-bmc-red shrink-0"></i><span class="whitespace-pre-line">{{ $s['address'] ?? '' }}</span></div>
        <div class="flex gap-4"><i data-lucide="phone" class="w-5 h-5 text-bmc-red shrink-0"></i><span>{{ $s['phone'] ?? '-' }}</span></div>
      </div>
      <a href="{{ $wa }}" target="_blank" rel="noopener" class="mt-8 self-start inline-flex items-center gap-2 bg-bmc-red hover:bg-bmc-redDark text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-md shadow-md transition-all"><i data-lucide="message-circle" class="w-4 h-4"></i>Hubungi via WhatsApp</a>
    </div>
  </div>
</section>
@endsection
