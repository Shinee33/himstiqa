<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($settings['store_name'] ?? 'HIMSTIQA') . ' — ' . ($settings['store_tagline'] ?? 'Pakaian & Kaos Nyaman'))</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-cream text-ink selection:bg-terracotta selection:text-cream">
    @php
        $cart = [];
        $cartCount = 0;
        $cartSubtotal = 0;
        if (auth()->check()) {
            $dbItems = \App\Models\CartItem::query()
                ->with('product')
                ->where('user_id', auth()->id())
                ->get();
            foreach ($dbItems as $ci) {
                if ($ci->product && $ci->product->is_active) {
                    $cart[$ci->product_id] = [
                        'product_id' => $ci->product_id,
                        'name'       => $ci->product->name,
                        'slug'       => $ci->product->slug,
                        'sku'        => $ci->product->sku,
                        'price'      => $ci->product->price,
                        'image_url'  => $ci->product->image_url,
                        'quantity'   => $ci->quantity,
                        'is_preorder'=> $ci->product->is_preorder,
                    ];
                }
            }
        } else {
            $cart = session('cart', []);
        }
        $cartCount    = collect($cart)->sum('quantity');
        $cartSubtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
    @endphp

    @if(!empty($settings['announcement_text']))
        <div class="bg-olive text-cream/90 text-[11px] font-mono uppercase tracking-widest py-2 px-4 text-center">
            {{ $settings['announcement_text'] }}
        </div>
    @endif

    <!-- Header -->
    <header class="sticky top-0 z-30 bg-cream/95 backdrop-blur-sm border-b border-parch">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-[68px] flex items-center justify-between gap-6">
            <a href="{{ route('storefront.index') }}" class="group flex items-center gap-3 leading-none">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo HIMSTIQA" class="h-9 w-auto object-contain">
                <div class="flex flex-col">
                    <span class="font-display text-2xl tracking-tight italic text-ink group-hover:text-terracotta transition-colors">
                        {{ $settings['store_name'] ?? 'Himstiqa' }}
                    </span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.2em] text-muted mt-0.5">
                        {{ $settings['store_tagline'] ?? 'Pakaian & Kaos Nyaman' }}
                    </span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 font-sans text-sm text-muted">
                <a href="{{ route('storefront.index') }}#katalog" class="hover:text-ink transition-colors">Katalog</a>
                <a href="{{ route('storefront.index') }}#tentang" class="hover:text-ink transition-colors">Tentang</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if(!auth()->user()->is_admin)
                        <div class="relative group">
                            <button class="font-mono text-[10px] sm:text-xs uppercase tracking-wider text-muted hover:text-ink cursor-pointer flex items-center gap-1 border border-parch sm:border-transparent px-2.5 py-1 sm:px-0 sm:py-0 rounded-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                <span class="max-w-[70px] sm:max-w-none truncate">{{ Str::limit(auth()->user()->name, 10) }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div class="absolute right-0 top-full mt-1 w-44 bg-cream border border-parch shadow-sm opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto transition-opacity z-50 divide-y divide-parch">
                                <a href="{{ route('orders.my') }}" class="flex items-center gap-2 px-4 py-2.5 font-mono text-[10px] uppercase tracking-wider text-muted hover:text-ink hover:bg-warm transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 12 2 2 4-4"/></svg>
                                    Pesanan Saya
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2.5 font-mono text-[10px] uppercase tracking-wider text-muted hover:text-terracotta hover:bg-warm transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="font-mono text-[10px] uppercase tracking-widest text-muted hover:text-ink transition-colors px-1 sm:px-0">Masuk</a>
                    <a href="{{ route('register') }}" class="font-mono text-[10px] uppercase tracking-widest border border-parch px-2.5 py-1 sm:px-3 sm:py-1.5 text-muted hover:border-ink hover:text-ink transition-colors">Daftar</a>
                @endauth

                <button
                    type="button"
                    onclick="document.getElementById('cart-drawer').classList.remove('hidden')"
                    class="relative flex items-center gap-2 font-mono text-[10px] uppercase tracking-widest text-muted hover:text-ink transition-colors cursor-pointer"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 w-4 h-4 flex items-center justify-center rounded-full bg-terracotta text-cream text-[9px] font-bold">{{ $cartCount }}</span>
                    @endif
                </button>
            </div>
        </div>
    </header>

    {{-- Toast notifications (fixed, top-right, auto-dismiss) --}}
    @if(session('success') || session('error'))
    <div id="toast-container" class="fixed top-[76px] right-4 z-[60] flex flex-col gap-2 w-full max-w-sm pointer-events-none">
        @if(session('success'))
            <div class="toast-item pointer-events-auto flex items-start gap-3 bg-cream border border-olive/50 shadow-lg px-4 py-3.5 translate-x-0 opacity-100 transition-all duration-300">
                <span class="w-1.5 h-1.5 rounded-full bg-olive mt-1.5 shrink-0"></span>
                <span class="flex-1 font-sans text-sm text-ink leading-snug">{{ session('success') }}</span>
                <button type="button" onclick="dismissToast(this.closest('.toast-item'))" class="font-mono text-[10px] text-muted hover:text-ink cursor-pointer shrink-0 mt-0.5">✕</button>
            </div>
        @endif
        @if(session('error'))
            <div class="toast-item pointer-events-auto flex items-start gap-3 bg-cream border border-terracotta/50 shadow-lg px-4 py-3.5 translate-x-0 opacity-100 transition-all duration-300">
                <span class="w-1.5 h-1.5 rounded-full bg-terracotta mt-1.5 shrink-0"></span>
                <span class="flex-1 font-sans text-sm text-ink leading-snug">{{ session('error') }}</span>
                <button type="button" onclick="dismissToast(this.closest('.toast-item'))" class="font-mono text-[10px] text-muted hover:text-ink cursor-pointer shrink-0 mt-0.5">✕</button>
            </div>
        @endif
    </div>
    <script>
        function dismissToast(el) {
            if (!el) return;
            el.style.opacity = '0';
            el.style.transform = 'translateX(16px)';
            setTimeout(() => el.remove(), 300);
        }
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toast-item').forEach(function (el) {
                setTimeout(() => dismissToast(el), 4000);
            });
        });
    </script>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer (Modern Clean Fashion Store Style) -->
    <footer id="tentang" class="bg-[#11100E] text-cream/70 mt-24 border-t border-cream/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12 pb-14 border-b border-cream/10">
                {{-- Col 1: Brand Info --}}
                <div class="md:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/Logo.png') }}" alt="Logo HIMSTIQA" class="h-9 w-auto object-contain">
                        <span class="font-display italic text-2xl text-cream tracking-tight">{{ $settings['store_name'] ?? 'Himstiqa' }}</span>
                    </div>
                    <p class="text-xs text-cream/60 leading-relaxed max-w-sm">
                        {{ $settings['store_tagline'] ?? 'Pakaian & Kaos Nyaman' }}. Produksi batch kecil dengan kain katun pilihan, jahitan presisi, dan potongan harian yang nyaman dipakai.
                    </p>
                    @if(!empty($settings['contact_address']))
                        <p class="text-[11px] font-mono text-cream/45 pt-1">
                            📍 {{ $settings['contact_address'] }}
                        </p>
                    @endif
                </div>

                {{-- Col 2: HELP / Layanan Pelanggan --}}
                <div class="md:col-span-3 space-y-3">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-cream font-semibold">Help & Contact</p>
                    <ul class="space-y-2.5 text-xs text-cream/60">
                        @if(!empty($settings['whatsapp_number']))
                            <li>
                                <a href="https://wa.me/{{ $settings['whatsapp_number'] }}" target="_blank" rel="noopener" class="hover:text-cream transition-colors flex items-center gap-1.5">
                                    <span>WhatsApp CS:</span>
                                    <span class="font-mono text-cream/90 underline">+{{ $settings['whatsapp_number'] }}</span>
                                </a>
                            </li>
                        @endif
                        @if(!empty($settings['contact_email']))
                            <li>
                                <a href="mailto:{{ $settings['contact_email'] }}" class="hover:text-cream transition-colors">
                                    Email: <span class="text-cream/90 underline">{{ $settings['contact_email'] }}</span>
                                </a>
                            </li>
                        @endif
                        @if(!empty($settings['contact_phone']))
                            <li class="font-mono text-[11px]">
                                Telp: {{ $settings['contact_phone'] }}
                            </li>
                        @endif
                        <li class="pt-1 text-[11px] text-cream/40">
                            Layanan bantuan aktif setiap hari kerja (09.00 - 18.00 WIB)
                        </li>
                    </ul>
                </div>

                {{-- Col 3: SOCIAL / Media Sosial --}}
                <div class="md:col-span-3 space-y-3">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-cream font-semibold">Social</p>
                    <ul class="space-y-2.5 text-xs text-cream/60">
                        @if(!empty($settings['social_instagram']))
                            <li>
                                <a href="https://instagram.com/{{ ltrim($settings['social_instagram'], '@') }}" target="_blank" rel="noopener" class="hover:text-cream transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 text-cream/80" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    <span>Instagram: <strong class="text-cream font-normal">&#64;{{ ltrim($settings['social_instagram'], '@') }}</strong></span>
                                </a>
                            </li>
                        @endif
                        @if(!empty($settings['social_tiktok']))
                            <li>
                                <a href="https://tiktok.com/@ltrim($settings['social_tiktok'], '@')" target="_blank" rel="noopener" class="hover:text-cream transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 text-cream/80" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                                    <span>TikTok: <strong class="text-cream font-normal">&#64;{{ ltrim($settings['social_tiktok'], '@') }}</strong></span>
                                </a>
                            </li>
                        @endif
                        @if(!empty($settings['social_youtube']))
                            <li>
                                <a href="https://youtube.com/{{ str_starts_with($settings['social_youtube'], 'http') ? '' : '@' }}{{ ltrim($settings['social_youtube'], '@') }}" target="_blank" rel="noopener" class="hover:text-cream transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 text-cream/80" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                    <span>YouTube: <strong class="text-cream font-normal">{{ $settings['social_youtube'] }}</strong></span>
                                </a>
                            </li>
                        @endif
                        @if(!empty($settings['social_facebook']))
                            <li>
                                <a href="https://facebook.com/{{ $settings['social_facebook'] }}" target="_blank" rel="noopener" class="hover:text-cream transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 text-cream/80" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    <span>Facebook: <strong class="text-cream font-normal">{{ $settings['social_facebook'] }}</strong></span>
                                </a>
                            </li>
                        @endif
                        @if(empty($settings['social_instagram']) && empty($settings['social_tiktok']) && empty($settings['social_youtube']))
                            <li class="text-[11px] text-cream/40 italic">
                                Akun sosial media dapat dikonfigurasi melalui Superadmin.
                            </li>
                        @endif
                    </ul>
                </div>

                {{-- Col 4: ABOUT / Toko --}}
                <div class="md:col-span-2 space-y-3">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-cream font-semibold">About</p>
                    <ul class="space-y-2 text-xs text-cream/60">
                        <li><a href="{{ route('storefront.index') }}#katalog" class="hover:text-cream transition-colors">Katalog Pakaian</a></li>
                        <li><a href="{{ route('storefront.index', ['tipe' => 'po']) }}#katalog" class="hover:text-cream transition-colors">Batch Pre-Order</a></li>
                        <li><a href="{{ route('storefront.index') }}#hero-slider" class="hover:text-cream transition-colors">Tentang Brand</a></li>
                        @auth
                            <li><a href="{{ route('orders.my') }}" class="hover:text-cream transition-colors">Pesanan Saya</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            {{-- Bottom row: Copyright & Links --}}
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-[11px] text-cream/45">
                <p>&copy; {{ date('Y') }} {{ $settings['store_name'] ?? 'HIMSTIQA' }}. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('storefront.index') }}#katalog" class="hover:text-cream transition-colors">Belanja</a>
                    <a href="{{ route('storefront.index') }}#tentang" class="hover:text-cream transition-colors">Kebijakan Pengiriman</a>
                    <span>Indonesia</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Drawer -->
    <div id="cart-drawer" class="hidden fixed inset-0 z-50">
        <div class="absolute inset-0 bg-ink/60 backdrop-blur-sm" onclick="document.getElementById('cart-drawer').classList.add('hidden')"></div>
        <aside class="absolute right-0 top-0 bottom-0 w-full max-w-sm bg-cream flex flex-col shadow-2xl">
            <div class="px-6 py-5 border-b border-parch flex items-center justify-between">
                <div>
                    <h2 class="font-display italic text-xl text-ink">Keranjang Belanja</h2>
                    <p class="font-mono text-[10px] uppercase tracking-wider text-muted mt-0.5">{{ $cartCount }} barang</p>
                </div>
                <button onclick="document.getElementById('cart-drawer').classList.add('hidden')"
                        class="font-mono text-[10px] uppercase tracking-wider text-muted hover:text-ink cursor-pointer">Tutup ✕</button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4">
                @forelse($cart as $item)
                    <div class="flex gap-4">
                        <img src="{{ $item['image_url'] ?: '/images/products/baki-kuningan.svg' }}"
                             alt="{{ $item['name'] }}"
                             class="w-16 h-16 object-cover border border-parch bg-warm shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-1.5">
                                <p class="font-mono text-[10px] text-muted">{{ $item['sku'] }}</p>
                                @if(!empty($item['is_preorder']))
                                    <span class="font-mono text-[9px] uppercase bg-gold/20 text-gold px-1.5 py-0.5">PO</span>
                                @endif
                            </div>
                            <a href="{{ route('storefront.show', $item['slug']) }}" class="text-sm font-medium hover:text-terracotta block truncate">{{ $item['name'] }}</a>
                            <p class="font-mono text-xs mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-parch">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                    <button type="submit" name="quantity" value="{{ max(0, $item['quantity'] - 1) }}" class="px-2 py-0.5 font-mono text-xs hover:bg-warm cursor-pointer">−</button>
                                    <span class="px-2.5 py-0.5 font-mono text-xs border-x border-parch">{{ $item['quantity'] }}</span>
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-2 py-0.5 font-mono text-xs hover:bg-warm cursor-pointer">+</button>
                                </form>
                                <form action="{{ route('cart.remove', $item['product_id']) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-mono text-[10px] text-muted hover:text-terracotta cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-14 text-center">
                        <p class="font-display italic text-xl text-muted mb-1">Masih kosong</p>
                        <p class="font-mono text-[10px] text-muted">Pilih produk dari katalog.</p>
                    </div>
                @endforelse
            </div>

            @if(!empty($cart))
                <div class="p-6 border-t border-parch space-y-4">
                    <div class="flex justify-between items-baseline">
                        <span class="font-mono text-[10px] uppercase tracking-wider text-muted">Subtotal</span>
                        <span class="font-mono text-sm font-medium">Rp {{ number_format($cartSubtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($cartSubtotal < 750000)
                        <p class="text-[10px] font-mono text-muted">
                            Tambah Rp {{ number_format(750000 - $cartSubtotal, 0, ',', '.') }} lagi untuk gratis ongkir.
                        </p>
                    @else
                        <p class="text-[10px] font-mono text-olive">✓ Gratis ongkir berlaku untuk pesanan ini.</p>
                    @endif

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn-primary block text-center">Lanjut Checkout →</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary block text-center">Masuk untuk Checkout →</a>
                        <p class="text-center font-mono text-[10px] text-muted">
                            Belum punya akun? <a href="{{ route('register') }}" class="underline hover:text-terracotta">Daftar</a>
                        </p>
                    @endauth
                </div>
            @endif
        </aside>
    </div>

    <script>
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.getElementById('cart-drawer')?.classList.add('hidden');
        });
    </script>
</body>
</html>
