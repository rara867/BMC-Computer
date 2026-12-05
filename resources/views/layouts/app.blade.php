<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" type="image/png" href="{{ asset('images/logo-bmc.png') }}">
<title>@yield('title', 'BMC Computer — Pusat Laptop, PC Rakitan & Solusi IT | Sukawati, Bali')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
tailwind.config={theme:{extend:{fontFamily:{sans:['Poppins','sans-serif'],heading:['Poppins','sans-serif']},colors:{bmc:{red:'#A62B29',redDark:'#87201E',redLight:'#FDF2F2',navy:'#101B3A',navyDark:'#0A1229',navyLight:'#1B2C5C'}},boxShadow:{soft:'0 10px 40px -10px rgba(16,27,58,.12)',card:'0 4px 20px -2px rgba(16,27,58,.06)',float:'0 15px 35px -5px rgba(16,27,58,.18)'}}}}
</script>
<style>
body{font-family:'Poppins',sans-serif;color:#101B3A;background:#fff}
h1,h2,h3,h4,.font-heading{font-family:'Poppins',sans-serif}
.category-bar-trapezoid{clip-path:polygon(0 0,100% 0,98.2% 100%,1.8% 100%)}
@media(max-width:1024px){.category-bar-trapezoid{clip-path:none}}
::-webkit-scrollbar{width:8px;height:6px}::-webkit-scrollbar-track{background:#F8FAFC}::-webkit-scrollbar-thumb{background:#CBD5E1;border-radius:9999px}::-webkit-scrollbar-thumb:hover{background:#A62B29}
</style>
</head>
<body class="antialiased selection:bg-bmc-red selection:text-white flex flex-col min-h-screen">
@php
  $nav = ['home'=>['Beranda','home'],'profile'=>['Tentang Kami','profile'],'products'=>['Produk','product*'],'how'=>['Cara Pembelian','how']];@endphp
<header class="sticky top-0 z-50 bg-white shadow-sm">
  <div class="bg-bmc-red text-white text-[11px] sm:text-xs font-medium py-2 px-4"><div class="max-w-7xl mx-auto flex items-center justify-center gap-2 text-center"><i data-lucide="truck" class="w-3.5 h-3.5 shrink-0"></i><span>Pusat Laptop, PC Rakitan &amp; Servis Resmi Sukawati, Bali — Gratis Konsultasi Spesifikasi!</span></div></div>
  <div class="bg-bmc-navy text-white border-b border-white/10"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5"><div class="flex md:grid md:grid-cols-[1fr_auto_1fr] items-center justify-between gap-4">
    <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0"><img src="{{ asset('images/logo-bmc.png') }}" alt="BMC Computer" class="h-12 w-14 object-contain group-hover:scale-105 transition-transform"><div class="flex flex-col"><span class="font-heading font-black text-lg sm:text-xl tracking-tight uppercase leading-none">BMC <span class="text-bmc-red">COMPUTER</span></span><span class="text-[10px] font-semibold text-slate-300 tracking-[0.18em] uppercase mt-1">Solusi IT • Sukawati Bali</span></div></a>
    <nav class="hidden md:flex items-center justify-center gap-7">@foreach($nav as $r => [$label, $pat])<a href="{{ route($r) }}" class="text-xs font-bold uppercase tracking-wider py-1.5 border-b-2 transition-colors {{ request()->routeIs($pat) ? 'text-white border-bmc-red' : 'text-slate-300 hover:text-white border-transparent' }}">{{ $label }}</a>@endforeach</nav>
    <div class="flex items-center justify-end gap-2 shrink-0"><a href="{{ $wa }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-bmc-red hover:bg-bmc-redDark text-[11px] font-bold uppercase tracking-wider px-3 py-1.5 rounded shadow transition-colors"><i data-lucide="message-circle" class="w-3.5 h-3.5"></i><span class="hidden sm:inline">WhatsApp</span></a><button type="button" aria-label="Buka Menu" onclick="document.getElementById('mm').classList.toggle('hidden')" class="md:hidden p-2 rounded-md hover:bg-white/10"><i data-lucide="menu" class="w-5 h-5"></i></button></div>
  </div>
  <form method="get" action="{{ route('products') }}" class="mt-3.5"><div class="relative flex items-center"><i data-lucide="search" class="absolute left-3.5 w-4 h-4 text-bmc-red"></i><input name="q" value="{{ request('q') }}" placeholder="Cari produk (Laptop, PC Rakitan, SSD, Printer...)" class="w-full bg-white text-bmc-navy placeholder-slate-400 text-sm font-normal pl-11 pr-20 py-2 rounded-md border border-slate-200 focus:outline-none focus:ring-2 focus:ring-bmc-red"><button class="absolute right-1.5 bg-bmc-red hover:bg-bmc-redDark text-white text-[11px] font-bold uppercase tracking-wider px-3.5 py-1.5 rounded transition-colors">Cari</button></div></form>
  </div></div>
  <div id="mm" class="hidden md:hidden bg-bmc-navy border-t border-white/10 px-4 pt-3 pb-5 space-y-1.5 shadow-xl text-white">@foreach($nav as $r => [$label, $pat])<a href="{{ route($r) }}" class="block px-4 py-2.5 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs($pat) ? 'bg-bmc-red' : 'text-slate-200 hover:bg-white/10' }}">{{ $label }}</a>@endforeach</div>
</header>
<main class="flex-grow">@yield('content')</main>
<footer class="bg-bmc-navy text-white pt-14 pb-10 border-t border-white/10"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-white/10">
  <div class="lg:col-span-5 space-y-4"><div class="flex items-center gap-3"><img src="{{ asset('images/logo-bmc.png') }}" alt="BMC Computer" class="h-12 w-14 object-contain"><div><span class="font-heading font-black text-xl uppercase">BMC <span class="text-bmc-red">COMPUTER</span></span><p class="text-[11px] text-slate-400 uppercase tracking-wider">Sukawati • Gianyar • Bali</p></div></div><p class="text-slate-300 text-sm leading-relaxed max-w-md">{{ $s['motto'] ?? '' }}</p></div>
  <div class="lg:col-span-3 space-y-3"><h4 class="font-heading font-bold text-sm uppercase tracking-wider">Menu Website</h4><ul class="space-y-2 text-sm text-slate-300">@foreach($nav as $r => [$label])<li><a href="{{ route($r) }}" class="hover:text-bmc-red transition-colors">{{ $label }}</a></li>@endforeach</ul></div>
  <div class="lg:col-span-4 space-y-3"><h4 class="font-heading font-bold text-sm uppercase tracking-wider">Kontak &amp; Alamat</h4><ul class="space-y-2.5 text-sm text-slate-300"><li class="flex items-start gap-3"><i data-lucide="map-pin" class="w-4 h-4 text-bmc-red shrink-0 mt-1"></i><span class="whitespace-pre-line">{{ $s['address'] ?? '' }}</span></li><li class="flex items-center gap-3"><i data-lucide="phone" class="w-4 h-4 text-bmc-red shrink-0"></i><span>{{ $s['phone'] ?? '' }}</span></li></ul></div>
</div><div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400"><p>&copy; {{ date('Y') }} <strong class="text-white">BMC Computer Sukawati</strong>. Seluruh hak cipta dilindungi.</p><p>Harga &amp; ketersediaan stok dapat berubah sewaktu-waktu.</p></div></div></footer>
<a href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp BMC Computer" class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold uppercase tracking-wider text-xs px-5 py-3.5 rounded-md shadow-float hover:scale-105 transition-all"><i data-lucide="message-circle" class="w-5 h-5"></i><span class="hidden sm:inline">Chat WhatsApp</span></a>
<script>lucide.createIcons()</script>
</body>
</html>
