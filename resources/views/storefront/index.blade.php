@extends('layouts.storefront')

@section('content')
@php
    $featured = $products->where('is_featured', true)->take(3)->values();
    $rest     = $products->where('is_featured', false);
@endphp

{{-- ═══════════════════════════════════════════════
     SECTION 1: Full-bleed Nike-style Hero Slider
═══════════════════════════════════════════════ --}}
@php
    $customSlides = $heroSlides ?? collect();
    $slidesList = collect();

    if ($customSlides->isNotEmpty()) {
        foreach ($customSlides as $cs) {
            $slidesList->push([
                'type' => 'custom',
                'title' => $cs->title,
                'subtitle' => $cs->subtitle,
                'cta_text' => $cs->cta_text ?: 'Belanja Sekarang',
                'cta_url' => $cs->cta_url ?: '#katalog',
                'image_url' => $cs->image_url,
                'video_url' => $cs->video_url,
                'show_text' => $cs->show_text,
            ]);
        }
    } else {
        $productSlides = $featured->isNotEmpty() ? $featured : $products->take(5)->values();
        foreach ($productSlides as $ps) {
            $slidesList->push([
                'type' => 'product',
                'title' => $ps->name,
                'subtitle' => $ps->tagline ?: ($settings['hero_subtitle'] ?? 'Pakaian harian yang dirancang nyaman dan tahan lama.'),
                'cta_text' => 'Lihat Produk',
                'cta_url' => route('storefront.show', $ps->slug),
                'image_url' => $ps->image_url ?: '/images/products/baki-kuningan.svg',
                'video_url' => $ps->video_url,
                'show_text' => true,
                'sku' => $ps->sku,
                'price' => $ps->formattedPrice(),
            ]);
        }
    }
@endphp

<section id="hero-slider" class="relative bg-ink text-cream overflow-hidden h-[420px] sm:h-[540px] md:h-[620px] lg:h-[680px] flex items-end select-none">
    {{-- Full-bleed background media --}}
    @if($slidesList->isNotEmpty())
        @foreach($slidesList as $i => $slide)
            <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $i === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}" data-index="{{ $i }}">
                {{-- Media container with responsive smart-fit --}}
                <div class="w-full h-full relative overflow-hidden bg-ink flex items-center justify-center">
                    @if(!empty($slide['video_url']))
                        <video src="{{ $slide['video_url'] }}"
                               autoplay muted loop playsinline
                               class="w-full h-full object-cover object-center"></video>
                    @elseif(!empty($slide['image_url']))
                        <img src="{{ $slide['image_url'] }}"
                             alt="{{ $slide['title'] ?? 'Hero Slide' }}"
                             loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                             class="w-full h-full object-cover object-center">
                    @else
                        <div class="w-full h-full bg-[#181614]"></div>
                    @endif
                </div>

                {{-- Vignette overlay --}}
                @if($slide['show_text'])
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/40 to-ink/20 pointer-events-none"></div>
                @else
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/50 via-transparent to-transparent pointer-events-none"></div>
                @endif

                {{-- Optional Overlay Content for this specific slide --}}
                @if($slide['show_text'])
                    <div class="absolute inset-0 flex items-end justify-center pb-12 sm:pb-16 md:pb-20 px-4 sm:px-8 text-center pointer-events-auto">
                        <div class="w-full max-w-4xl mx-auto flex flex-col items-center">
                            <span class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-gold mb-2 sm:mb-3">Studio Jahit · Bandung</span>

                            @if(!empty($slide['title']))
                                <h1 class="font-display italic text-3xl sm:text-5xl md:text-6xl lg:text-7xl leading-[1.05] sm:leading-[0.98] text-cream max-w-3xl drop-shadow-sm">
                                    {!! nl2br(e($slide['title'])) !!}
                                </h1>
                            @endif

                            @if(!empty($slide['subtitle']))
                                <p class="text-xs sm:text-sm leading-relaxed text-cream/90 max-w-xl mt-2 sm:mt-4 font-light line-clamp-2 px-2">
                                    {{ $slide['subtitle'] }}
                                </p>
                            @endif

                            @if(!empty($slide['price']))
                                <p class="font-mono text-[11px] sm:text-xs text-gold mt-1.5 sm:mt-2">{{ $slide['sku'] }} · {{ $slide['price'] }}</p>
                            @endif

                            <div class="mt-4 sm:mt-6 flex flex-wrap items-center justify-center gap-3">
                                <a href="{{ $slide['cta_url'] }}"
                                   class="inline-flex items-center gap-2 bg-cream text-ink hover:bg-terracotta hover:text-cream px-6 sm:px-8 py-2 sm:py-2.5 rounded-full font-sans text-xs sm:text-sm font-semibold tracking-wide transition-colors shadow-lg active:scale-95">
                                    {{ $slide['cta_text'] }}
                                </a>
                            </div>
                        </div>
                    </div>
                @elseif(!empty($slide['cta_url']) && $slide['cta_url'] !== '#')
                    {{-- Clickable full banner if text is disabled --}}
                    <a href="{{ $slide['cta_url'] }}" class="absolute inset-0 z-10" aria-label="Buka promo"></a>
                @endif
            </div>
        @endforeach
    @else
        <div class="absolute inset-0 bg-ink flex items-center justify-center text-center p-8">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-[0.25em] text-gold mb-2 block">Etalase Toko</span>
                <p class="font-display italic text-2xl sm:text-3xl text-cream/80 mb-2">Koleksi Segera Hadir</p>
                <p class="font-sans text-xs text-cream/50 max-w-xs mx-auto">Tambahkan slide promosi atau produk melalui panel admin.</p>
            </div>
        </div>
    @endif

    {{-- Large Left & Right Navigation Arrows (Desktop & Mobile) --}}
    @if($slidesList->count() > 1)
        <button type="button" id="hero-prev-btn" aria-label="Slide sebelumnya"
                class="absolute left-2 sm:left-4 md:left-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-ink/50 hover:bg-ink/80 active:bg-terracotta border border-cream/30 text-cream flex items-center justify-center transition-all cursor-pointer backdrop-blur-sm shadow-md hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" id="hero-next-btn" aria-label="Slide berikutnya"
                class="absolute right-2 sm:right-4 md:right-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-ink/50 hover:bg-ink/80 active:bg-terracotta border border-cream/30 text-cream flex items-center justify-center transition-all cursor-pointer backdrop-blur-sm shadow-md hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>

        {{-- Bottom-center dots --}}
        <div class="absolute bottom-3 sm:bottom-5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-1.5 sm:gap-2 bg-ink/40 px-3 py-1.5 rounded-full backdrop-blur-sm border border-cream/15">
            @foreach($slidesList as $i => $slide)
                <button type="button"
                        class="hero-dot h-1.5 sm:h-2 rounded-full transition-all cursor-pointer {{ $i === 0 ? 'w-5 sm:w-6 bg-cream' : 'w-1.5 sm:w-2 bg-cream/40 hover:bg-cream/75' }}"
                        data-index="{{ $i }}"
                        aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
            <button type="button" id="hero-toggle" aria-label="Jeda/Putar slide"
                    class="ml-1 text-[10px] text-cream/70 hover:text-cream cursor-pointer px-1">
                ❚❚
            </button>
        </div>

        <script>
            (function () {
                const slider = document.getElementById('hero-slider');
                const slides = Array.from(slider.querySelectorAll('.hero-slide'));
                const dots = Array.from(slider.querySelectorAll('.hero-dot'));
                const prev = document.getElementById('hero-prev-btn');
                const next = document.getElementById('hero-next-btn');
                const toggle = document.getElementById('hero-toggle');
                let current = 0;
                let timer = null;
                let paused = false;

                function goTo(idx) {
                    current = (idx + slides.length) % slides.length;
                    slides.forEach((s, i) => {
                        if (i === current) {
                            s.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                            s.classList.add('opacity-100', 'z-10');
                        } else {
                            s.classList.remove('opacity-100', 'z-10');
                            s.classList.add('opacity-0', 'pointer-events-none', 'z-0');
                        }
                    });
                    dots.forEach((d, i) => {
                        d.classList.toggle('w-5', i === current);
                        d.classList.toggle('sm:w-6', i === current);
                        d.classList.toggle('bg-cream', i === current);
                        d.classList.toggle('w-1.5', i !== current);
                        d.classList.toggle('sm:w-2', i !== current);
                        d.classList.toggle('bg-cream/40', i !== current);
                    });
                }

                function startAuto() {
                    stopAuto();
                    if (!paused) {
                        timer = setInterval(() => goTo(current + 1), 5000);
                    }
                }
                function stopAuto() {
                    if (timer) clearInterval(timer);
                }

                if (prev) prev.addEventListener('click', (e) => { e.stopPropagation(); goTo(current - 1); startAuto(); });
                if (next) next.addEventListener('click', (e) => { e.stopPropagation(); goTo(current + 1); startAuto(); });
                dots.forEach(d => d.addEventListener('click', (e) => { e.stopPropagation(); goTo(parseInt(d.dataset.index, 10)); startAuto(); }));
                if (toggle) {
                    toggle.addEventListener('click', (e) => {
                        e.stopPropagation();
                        paused = !paused;
                        toggle.textContent = paused ? '▶' : '❚❚';
                        if (paused) stopAuto(); else startAuto();
                    });
                }

                // Touch swipe support for smartphone users
                let touchStartX = 0;
                let touchEndX = 0;
                slider.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });

                slider.addEventListener('touchend', (e) => {
                    touchEndX = e.changedTouches[0].screenX;
                    const diff = touchEndX - touchStartX;
                    if (Math.abs(diff) > 40) {
                        if (diff < 0) {
                            goTo(current + 1); // Geser ke kiri -> slide berikutnya
                        } else {
                            goTo(current - 1); // Geser ke kanan -> slide sebelumnya
                        }
                        startAuto();
                    }
                }, { passive: true });

                startAuto();
            })();
        </script>
    @endif
</section>

{{-- ═══════════════════════════════════════════════
     SECTION 2.5: Dedicated Pre-Order (PO) Spotlight
═══════════════════════════════════════════════ --}}
@if(($poProducts ?? collect())->isNotEmpty() && ($activeType ?? '') !== 'po' && $activeCategory === '' && $search === '')
<section id="pre-order" class="max-w-7xl mx-auto px-5 sm:px-8 pt-6 pb-4">
    <div class="border border-gold/60 bg-warm p-6 sm:p-8 rounded-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 border-b border-parch pb-4">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 bg-gold text-ink px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-widest rounded-full">
                    <span class="w-2 h-2 rounded-full bg-terracotta animate-pulse"></span>
                    Pre-Order Dibuka
                </span>
                <h2 class="font-display italic text-2xl sm:text-3xl text-ink">Batch Pre-Order (PO)</h2>
            </div>
            <a href="{{ route('storefront.index', ['tipe' => 'po']) }}#katalog" class="font-mono text-[10px] uppercase tracking-widest text-terracotta hover:underline">
                Lihat Semua PO ({{ $poProducts->count() }}) &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($poProducts->take(3) as $po)
                <article class="flex flex-col bg-cream border border-parch rounded-sm overflow-hidden hover:border-terracotta transition-colors">
                    <a href="{{ route('storefront.show', $po->slug) }}" class="relative block aspect-[16/10] bg-warm border-b border-parch overflow-hidden group">
                        <img src="{{ $po->image_url ?: '/images/products/baki-kuningan.svg' }}" alt="{{ $po->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                        <span class="absolute top-3 left-3 bg-gold text-ink px-2.5 py-1 font-mono text-[9px] font-semibold uppercase tracking-widest rounded-full">
                            Pre-Order
                        </span>
                    </a>
                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <h3 class="font-display italic text-lg text-ink leading-snug">
                                <a href="{{ route('storefront.show', $po->slug) }}" class="hover:text-terracotta">{{ $po->name }}</a>
                            </h3>
                            <div class="mt-1.5 space-y-0.5 font-mono text-[10px] text-muted">
                                @if($po->preorder_deadline)
                                    <p>Tutup PO: <span class="text-ink">{{ $po->preorder_deadline->format('d M Y') }}</span></p>
                                @endif
                                @if($po->estimated_delivery)
                                    <p>Estimasi: <span class="text-ink">{{ $po->estimated_delivery }}</span></p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-parch">
                            <span class="font-mono text-sm font-medium text-ink">{{ $po->formattedPrice() }}</span>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $po->id }}">
                                <button type="submit" class="bg-olive text-cream px-3.5 py-2 font-mono text-[10px] uppercase tracking-widest hover:bg-ink transition-colors cursor-pointer">
                                    + Pre-Order
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════
     SECTION 3: Filter & catalog header
═══════════════════════════════════════════════ --}}
<section id="katalog" class="max-w-7xl mx-auto px-5 sm:px-8 pt-14 pb-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-terracotta">Koleksi Aktif</span>
            <h2 class="font-display italic text-4xl sm:text-5xl mt-1 text-ink">Katalog Produk</h2>
        </div>

        <form action="{{ route('storefront.index') }}#katalog" method="GET" class="flex flex-wrap sm:flex-nowrap gap-2">
            @if($activeCategory !== '')
                <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <input type="search" name="cari" value="{{ $search }}"
                   placeholder="Cari produk…"
                   class="flex-1 min-w-0 border border-parch bg-warm px-3.5 py-2.5 text-sm placeholder:text-muted focus:outline-none focus:border-terracotta transition-colors">
            <select name="urut" onchange="this.form.submit()"
                    class="border border-parch bg-warm px-3.5 py-2.5 font-mono text-[10px] uppercase tracking-wider text-muted focus:outline-none focus:border-terracotta">
                <option value="unggulan" @selected($sort==='unggulan')>Unggulan</option>
                <option value="terbaru"  @selected($sort==='terbaru')>Terbaru</option>
                <option value="termurah" @selected($sort==='termurah')>Termurah</option>
                <option value="termahal" @selected($sort==='termahal')>Termahal</option>
            </select>
            <button type="submit"
                    class="border border-parch bg-warm px-4 py-2.5 font-mono text-[10px] uppercase tracking-wider text-muted hover:border-ink hover:text-ink cursor-pointer transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- Category (Jenis Baju) & PO pills --}}
    <div class="space-y-2.5">
        <p class="font-mono text-[10px] uppercase tracking-widest text-muted">Pilih Jenis Baju</p>
        <div class="flex flex-wrap gap-2">
        <a href="{{ route('storefront.index', array_filter(['cari' => $search, 'urut' => $sort !== 'unggulan' ? $sort : null])) }}#katalog"
           class="px-4 py-1.5 font-mono text-[10px] uppercase tracking-wider rounded-full border transition-colors {{ $activeCategory === '' && ($activeType ?? '') === '' ? 'bg-ink text-cream border-ink' : 'border-parch text-muted hover:border-ink hover:text-ink bg-cream' }}">
            Semua
        </a>
        <a href="{{ route('storefront.index', array_filter(['tipe' => 'po', 'cari' => $search, 'urut' => $sort !== 'unggulan' ? $sort : null])) }}#katalog"
           class="px-4 py-1.5 font-mono text-[10px] uppercase tracking-wider rounded-full border transition-colors {{ ($activeType ?? '') === 'po' ? 'bg-gold text-ink border-gold font-semibold' : 'border-gold/60 text-ink hover:border-gold bg-warm' }}">
            Pre-Order (PO)
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('storefront.index', array_filter(['kategori' => $cat->slug, 'cari' => $search, 'urut' => $sort !== 'unggulan' ? $sort : null])) }}#katalog"
               class="px-4 py-1.5 font-mono text-[10px] uppercase tracking-wider rounded-full border transition-colors {{ $activeCategory === $cat->slug ? 'bg-ink text-cream border-ink' : 'border-parch text-muted hover:border-ink hover:text-ink bg-cream' }}">
                {{ $cat->name }}
            </a>
        @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════
     SECTION 4: Product grid — masonry-style
═══════════════════════════════════════════════ --}}
<section class="max-w-7xl mx-auto px-5 sm:px-8 pb-20">
    @if($products->isEmpty())
        <div class="border border-parch bg-warm py-20 text-center rounded-sm">
            <p class="font-display italic text-3xl text-muted mb-2">Produk tidak ditemukan</p>
            <p class="font-mono text-xs text-muted mb-6">Coba ubah kata kunci atau pilih kategori lain.</p>
            <a href="{{ route('storefront.index') }}#katalog" class="btn-ghost inline-block">Reset Filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
            <article class="group flex flex-col bg-cream rounded-sm overflow-hidden border border-parch hover:border-terracotta transition-colors duration-200 hover:shadow-[0_4px_24px_rgba(26,23,20,0.08)]">

                {{-- Image --}}
                <a href="{{ route('storefront.show', $product->slug) }}"
                   class="relative block overflow-hidden bg-warm border-b border-parch aspect-square">
                    <img src="{{ $product->image_url ?: '/images/products/baki-kuningan.svg' }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-center group-hover:scale-[1.04] transition-transform duration-500 ease-out">

                    {{-- Badge --}}
                    @if($product->is_preorder)
                        <span class="absolute top-3.5 left-3.5 bg-gold text-ink px-2.5 py-1 font-mono text-[9px] font-semibold uppercase tracking-widest">
                            Pre-Order
                        </span>
                    @elseif($product->badge)
                        <span class="absolute top-3.5 left-3.5 bg-terracotta text-cream px-2.5 py-1 font-mono text-[9px] uppercase tracking-widest">
                            {{ $product->badge }}
                        </span>
                    @endif

                    {{-- Sold out overlay --}}
                    @if(!$product->is_preorder && $product->stock < 1)
                        <div class="absolute inset-0 bg-cream/70 flex items-center justify-center">
                            <span class="font-mono text-xs uppercase tracking-widest text-muted border border-muted px-3 py-1">Stok Habis</span>
                        </div>
                    @endif

                    {{-- Hover quick-view pill --}}
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <span class="bg-ink text-cream font-mono text-[10px] uppercase tracking-widest px-4 py-2">Lihat Detail →</span>
                    </div>
                </a>

                {{-- Content --}}
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[9px] uppercase tracking-widest text-muted">{{ $product->category?->name ?? '—' }}</span>
                            <span class="font-mono text-[9px] text-muted/70">{{ $product->sku }}</span>
                        </div>
                        <h2 class="font-display italic text-xl leading-snug text-ink group-hover:text-terracotta transition-colors min-h-[1.75rem]">
                            <a href="{{ route('storefront.show', $product->slug) }}">{{ $product->name }}</a>
                        </h2>
                        <p class="font-sans text-xs text-muted leading-relaxed line-clamp-2 min-h-[2rem]">
                            {{ $product->tagline ?: ' ' }}
                        </p>
                    </div>

                    {{-- Price + action --}}
                    <div class="flex items-center justify-between gap-3 pt-4 border-t border-parch mt-auto">
                        <div>
                            <p class="font-mono text-sm font-medium text-ink tabular-nums">
                                {{ $product->formattedPrice() }}
                            </p>
                            @if($product->compare_at_price)
                                <p class="font-mono text-[10px] text-muted line-through tabular-nums">
                                    {{ $product->formattedCompareAtPrice() }}
                                </p>
                            @endif
                        </div>

                        @if($product->is_preorder || $product->stock > 0)
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit"
                                        class="shrink-0 {{ $product->is_preorder ? 'bg-olive' : 'bg-terracotta' }} text-cream px-4 py-2.5 font-mono text-[10px] uppercase tracking-widest hover:bg-ink transition-colors cursor-pointer">
                                    {{ $product->is_preorder ? '+ Pre-Order' : '+ Pesan' }}
                                </button>
                            </form>
                        @else
                            <span class="font-mono text-[10px] text-muted uppercase tracking-wider">Stok Habis</span>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    @endif
</section>

{{-- ═══════════════════════════════════════════════
     SECTION 5: Brand strip / closing manifesto
═══════════════════════════════════════════════ --}}
<section class="bg-warm border-y border-parch py-16 overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 items-center">
        <div class="space-y-5">
            <span class="font-mono text-[10px] uppercase tracking-[0.25em] text-gold">Filosofi Jahitan</span>
            <p class="font-display italic text-3xl sm:text-4xl leading-snug text-ink">
                "Buat lebih sedikit,<br>buat lebih baik."
            </p>
            <p class="text-sm text-muted leading-relaxed">
                Setiap potongan baju dirancang agar nyaman dipakai bertahun-tahun dengan bahan yang awet.
                Tidak ada produksi massal berlebih, hanya kualitas yang terjaga.
            </p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            @foreach($products->where('is_active', true)->take(4) as $p)
                <a href="{{ route('storefront.show', $p->slug) }}"
                   class="group block border border-parch overflow-hidden aspect-square bg-cream hover:border-terracotta transition-colors">
                    <img src="{{ $p->image_url ?: '/images/products/baki-kuningan.svg' }}"
                         alt="{{ $p->name }}"
                         class="w-full h-full object-cover opacity-90 group-hover:opacity-100 group-hover:scale-[1.04] transition-all duration-500">
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Floating PO Bubble --}}
@if(($poProducts ?? collect())->isNotEmpty())
    <a href="#pre-order"
       class="fixed bottom-4 sm:bottom-5 left-3 sm:left-5 z-20 inline-flex items-center gap-2 sm:gap-2.5 bg-ink/90 backdrop-blur-sm text-cream border border-gold/60 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full shadow-xl hover:bg-terracotta hover:border-terracotta transition-colors text-[9px] sm:text-[10px]">
        <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-gold animate-pulse"></span>
        <span class="font-mono uppercase tracking-widest font-medium">
            PO · {{ $poProducts->count() }} Produk
        </span>
    </a>
@endif
@endsection
