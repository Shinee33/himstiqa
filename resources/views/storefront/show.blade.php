@extends('layouts.storefront')

@section('title', $product->name . ' — ' . ($settings['store_name'] ?? 'HIMSTIQA'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <nav class="text-xs font-mono uppercase tracking-wider text-muted mb-8 flex items-center gap-2">
            <a href="{{ route('storefront.index') }}" class="hover:text-ink">Katalog</a>
            <span>/</span>
            @if($product->category)
                <a href="{{ route('storefront.index', ['kategori' => $product->category->slug]) }}" class="hover:text-ink">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-ink">{{ $product->sku }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <!-- Product Visual with Interactive Cursor Zoom (E-commerce Style) -->
            <div class="lg:col-span-7">
                <div id="image-zoom-container"
                     class="relative w-full aspect-square sm:aspect-[4/3] border border-parch bg-warm overflow-hidden rounded-sm cursor-crosshair group select-none">
                    <img
                        id="zoom-image"
                        src="{{ $product->image_url ?: '/images/products/baki-kuningan.svg' }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-cover object-center transition-transform duration-150 ease-out origin-center pointer-events-none"
                    >
                    {{-- Hint overlay --}}
                    <div id="zoom-hint" class="absolute bottom-3 right-3 bg-ink/70 text-cream px-2.5 py-1 text-[10px] font-mono uppercase tracking-wider rounded-full pointer-events-none transition-opacity duration-300 group-hover:opacity-0 flex items-center gap-1.5 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                        Arahkan kursor untuk zoom
                    </div>
                </div>

                @if($product->video_url)
                    <div class="mt-4 border border-parch bg-ink overflow-hidden rounded-sm">
                        <div class="px-4 py-2 border-b border-cream/10 flex items-center justify-between">
                            <span class="font-mono text-[10px] uppercase tracking-widest text-gold">Video Pratinjau Produk</span>
                        </div>
                        <video src="{{ $product->video_url }}" controls loop playsinline class="w-full max-h-72 object-cover"></video>
                    </div>
                @endif
            </div>

            <!-- Product Spec & Order -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-wider text-muted mb-2">
                        <span>{{ $product->sku }}</span>
                        @if($product->is_preorder)
                            <span class="bg-gold text-ink px-2 py-0.5 font-semibold">Pre-Order</span>
                        @elseif($product->badge)
                            <span class="bg-ink text-cream px-2 py-0.5">{{ $product->badge }}</span>
                        @endif
                    </div>
                    <h1 class="font-display italic text-4xl sm:text-5xl leading-tight text-ink">
                        {{ $product->name }}
                    </h1>
                    @if($product->tagline)
                        <p class="text-base text-muted mt-2">{{ $product->tagline }}</p>
                    @endif
                </div>

                <div class="py-4 border-y border-parch flex items-baseline justify-between">
                    <div class="flex items-baseline gap-3">
                        <span class="font-mono text-2xl font-medium tabular-nums">{{ $product->formattedPrice() }}</span>
                        @if($product->compare_at_price)
                            <span class="font-mono text-sm text-muted line-through tabular-nums">{{ $product->formattedCompareAtPrice() }}</span>
                        @endif
                    </div>
                    @if($product->is_preorder)
                        <span class="font-mono text-xs uppercase tracking-wider text-olive">Sistem Pre-Order</span>
                    @else
                        <span class="font-mono text-xs uppercase tracking-wider {{ $product->stock > 0 ? 'text-olive' : 'text-terracotta' }}">
                            {{ $product->stock > 0 ? "Stok: {$product->stock} unit" : 'Stok Habis' }}
                        </span>
                    @endif
                </div>

                @if($product->is_preorder)
                    <div class="border border-gold/40 bg-warm p-4 space-y-1.5 text-xs font-mono">
                        <p class="uppercase tracking-wider text-ink font-semibold">Informasi Pre-Order (PO)</p>
                        @if($product->preorder_deadline)
                            <p class="text-muted">Batas tutup PO: <span class="text-ink">{{ $product->preorder_deadline->format('d M Y') }}</span></p>
                        @endif
                        @if($product->estimated_delivery)
                            <p class="text-muted">Estimasi pengiriman: <span class="text-ink">{{ $product->estimated_delivery }}</span></p>
                        @endif
                        @if($product->preorder_note)
                            <p class="text-muted">{{ $product->preorder_note }}</p>
                        @endif
                    </div>
                @endif

                <p class="text-sm sm:text-base text-ink/90 leading-relaxed">
                    {{ $product->description }}
                </p>

                @if($product->is_preorder || $product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex items-stretch gap-3 pt-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="{{ $product->is_preorder ? 99 : $product->stock }}"
                            class="w-20 border border-parch bg-warm px-3 py-3 text-center font-mono text-sm focus:outline-none focus:border-terracotta tabular-nums"
                        >
                        <button
                            type="submit"
                            class="flex-1 {{ $product->is_preorder ? 'bg-olive' : 'bg-terracotta' }} text-cream py-3 px-6 text-xs font-mono uppercase tracking-wider hover:bg-ink transition-colors cursor-pointer"
                        >
                            {{ $product->is_preorder ? 'Ikut Pre-Order' : 'Tambah ke Keranjang' }}
                        </button>
                    </form>
                @else
                    <div class="border border-parch bg-warm p-4 text-sm text-muted font-mono">
                        Batch saat ini habis terjual. Hubungi bengkel melalui WhatsApp untuk jadwal produksi berikutnya.
                    </div>
                @endif

                @if(!empty($product->specs))
                    <div class="pt-6">
                        <h2 class="font-mono text-xs uppercase tracking-widest text-muted mb-3">Spesifikasi Teknis</h2>
                        <dl class="border-t border-line divide-y divide-line text-sm">
                            @foreach($product->specs as $label => $value)
                                <div class="py-2.5 grid grid-cols-3 gap-4">
                                    <dt class="text-muted font-mono text-xs">{{ $label }}</dt>
                                    <dd class="col-span-2 text-ink">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <section class="mt-20 pt-12 border-t border-line">
                <h2 class="font-serif text-3xl mb-6">Produk Terkait</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedProducts as $item)
                        <a href="{{ route('storefront.show', $item->slug) }}" class="group border border-line bg-surface block">
                            <div class="aspect-[4/3] border-b border-line bg-paper overflow-hidden">
                                <img src="{{ $item->image_url ?: '/images/products/baki-kuningan.svg' }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform">
                            </div>
                            <div class="p-4 flex items-center justify-between gap-2">
                                <span class="font-serif text-xl group-hover:text-accent transition-colors">{{ $item->name }}</span>
                                <span class="font-mono text-xs tabular-nums">{{ $item->formattedPrice() }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Interactive Cursor Zoom Script --}}
    <script>
        (function () {
            const container = document.getElementById('image-zoom-container');
            const img = document.getElementById('zoom-image');
            if (!container || !img) return;

            const ZOOM_LEVEL = 2.2; // Pembesaran 2.2x saat kursor diarahkan

            container.addEventListener('mousemove', function (e) {
                const rect = container.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;

                img.style.transformOrigin = `${x}% ${y}%`;
                img.style.transform = `scale(${ZOOM_LEVEL})`;
            });

            container.addEventListener('mouseleave', function () {
                img.style.transformOrigin = 'center center';
                img.style.transform = 'scale(1)';
            });

            // Touch support: ketuk dan seret di mobile untuk memeriksa detail
            container.addEventListener('touchmove', function (e) {
                if (e.touches.length > 0) {
                    const touch = e.touches[0];
                    const rect = container.getBoundingClientRect();
                    const x = Math.max(0, Math.min(100, ((touch.clientX - rect.left) / rect.width) * 100));
                    const y = Math.max(0, Math.min(100, ((touch.clientY - rect.top) / rect.height) * 100));

                    img.style.transformOrigin = `${x}% ${y}%`;
                    img.style.transform = `scale(${ZOOM_LEVEL})`;
                }
            }, { passive: true });

            container.addEventListener('touchend', function () {
                img.style.transformOrigin = 'center center';
                img.style.transform = 'scale(1)';
            });
        })();
    </script>
@endsection
