<div class="group bg-white rounded-2xl border border-slate-100 shadow-card hover:shadow-soft hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden">
  <a href="{{ route('product', $p) }}">
    <div class="relative bg-slate-50 p-6 flex items-center justify-center h-44 border-b border-slate-100 overflow-hidden">
      <span class="absolute top-3.5 left-3.5 px-2.5 py-1 rounded bg-bmc-navy text-white text-[10px] font-bold uppercase tracking-wider">{{ $p->category->name }}</span>
      @if($p->image)<img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
      @else<div class="w-16 h-16 rounded-xl bg-white text-bmc-navy group-hover:bg-bmc-red group-hover:text-white shadow-sm flex items-center justify-center transition-colors duration-300"><i data-lucide="laptop" class="w-8 h-8"></i></div>@endif
    </div>
    <div class="p-5 pb-3">
      <h3 class="font-heading font-bold text-base text-bmc-navy line-clamp-2 group-hover:text-bmc-red transition-colors">{{ $p->name }}</h3>
      <p class="text-slate-500 text-xs mt-2 leading-relaxed line-clamp-2">{{ $p->description }}</p>
    </div>
  </a>
  <div class="p-5 pt-3 border-t border-slate-50 mt-2 flex items-center gap-2">
    <a href="{{ route('product', $p) }}" class="flex-1 py-2.5 px-3 rounded-md border border-slate-300 hover:border-bmc-navy text-bmc-navy text-xs font-bold uppercase tracking-wider text-center transition-colors">Detail</a>
    <a href="{{ $wa }}?text={{ rawurlencode('Halo BMC Computer, saya tertarik dengan produk: '.$p->name) }}" target="_blank" rel="noopener" class="flex-1 py-2.5 px-3 rounded-md bg-bmc-red hover:bg-bmc-redDark text-white text-xs font-bold uppercase tracking-wider text-center shadow-sm transition-colors">Pesan WA</a>
  </div>
</div>
