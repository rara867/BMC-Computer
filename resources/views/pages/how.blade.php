@extends('layouts.app')
@section('title', 'Cara Pembelian - BMC Computer')
@section('content')
<section class="bg-slate-50 py-14 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="max-w-3xl mb-12">
      <div class="text-xs font-bold tracking-widest uppercase text-bmc-red mb-2">Panduan Transaksi</div>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-bmc-navy tracking-tight mb-4">Cara Pembelian di BMC Computer</h1>
      <p class="text-slate-600 text-base leading-relaxed">Kami memudahkan proses pemesanan perangkat keras maupun konsultasi teknis, baik melalui pemesanan online via WhatsApp maupun kunjungan langsung ke toko kami di Sukawati, Bali.</p>
    </div>

    @php
      $d = \App\Models\Setting::DEFAULTS;
      $steps = array_map(fn ($n) => [
        $s["step{$n}_title"] ?? $d["step{$n}_title"],
        $s["step{$n}_body"] ?? $d["step{$n}_body"],
      ], [1, 2, 3, 4]);
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border border-slate-200 bg-white mb-14">
      @foreach($steps as [$title, $body])
      <article class="p-6 sm:p-8 lg:p-10 border-b border-slate-200 lg:border-b-0 {{ $loop->iteration < 4 ? 'lg:border-r' : '' }} {{ $loop->iteration % 2 === 1 ? 'sm:border-r lg:border-r' : 'sm:border-r-0' }}">
        <span class="inline-flex items-center rounded {{ in_array($loop->iteration, [2, 4]) ? 'bg-bmc-red' : 'bg-bmc-navy' }} text-white px-3 py-2 text-sm font-semibold mb-7">LANGKAH {{ sprintf('%02d', $loop->iteration) }}</span>
        <h3 class="font-heading text-lg sm:text-xl font-semibold text-bmc-navy mb-3">{{ $title }}</h3>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{ $body }}</p>
      </article>
      @endforeach
    </div>

    @php
      $groups = [
        'Metode Pembayaran' => [
          ['Transfer Bank', 'BCA, BRI, BNI, dan Bank Mandiri a.n. BMC Computer.'],
          ['Pembayaran di Toko', 'Tunai, Kartu Debit/Kredit, dan QRIS.'],
          ['Instansi / Pengadaan', 'Mendukung faktur pajak & pembayaran termin sesuai kesepakatan.'],
        ],
        'Pengiriman & Pengecekan' => [
          ['Ambil di Toko', 'Gratis instalasi aplikasi standar & pengecekan fisik unit di tempat.'],
          ['Kurir Lokal Bali', 'Pengiriman hari yang sama (Same-Day) untuk area Gianyar, Denpasar, & Badung.'],
          ['Luar Bali', 'Packing kayu aman & asuransi pengiriman penuh.'],
        ],
      ];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      @foreach($groups as $heading => $rows)
      <div class="bg-white border border-slate-200 rounded-md p-6">
        <h3 class="text-base font-bold text-bmc-navy mb-3 flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-bmc-red"></span>{{ $heading }}</h3>
        <ul class="space-y-2.5 text-sm text-slate-600">
          @foreach($rows as [$label, $text])
          <li class="flex items-start gap-2"><span class="text-bmc-navy font-bold">•</span><span><strong>{{ rtrim($label, ':') }}:</strong> {{ $text }}</span></li>
          @endforeach
        </ul>
      </div>
      @endforeach

    </div>

    <div class="mt-8 relative overflow-hidden bg-bmc-navy text-white rounded-2xl px-6 sm:px-10 py-8 flex flex-col lg:flex-row items-center justify-between gap-6">
      <div class="absolute top-0 right-0 w-72 h-72 bg-bmc-red/20 rounded-full blur-3xl"></div>
      <div class="relative text-center lg:text-left">
        <h3 class="font-heading text-xl sm:text-2xl font-extrabold">Bingung Menentukan Spesifikasi Laptop atau PC Rakitan?</h3>
        <p class="text-slate-300 text-sm sm:text-base mt-1.5">Hubungi tim BMC Computer via WhatsApp untuk konsultasi gratis.</p>
      </div>
      <a href="{{ $wa }}?text={{ rawurlencode('Halo BMC Computer, saya ingin bertanya mengenai cara pembelian produk.') }}" target="_blank" rel="noopener noreferrer" class="relative shrink-0 inline-flex items-center gap-2 bg-bmc-red hover:bg-bmc-redDark text-white font-heading font-extrabold text-xs sm:text-sm uppercase tracking-wider px-8 py-4 rounded-md shadow-lg transition-all"><i data-lucide="message-circle" class="w-4 h-4"></i>Konsultasi via WhatsApp</a>
    </div>

  </div>
</section>
@endsection
