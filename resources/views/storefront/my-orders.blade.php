@extends('layouts.storefront')

@section('title', 'Pesanan Saya — ' . ($settings['store_name'] ?? 'HIMSTIQA'))

@section('content')
<div class="max-w-4xl mx-auto px-5 sm:px-8 py-14">

    {{-- Header --}}
    <div class="mb-10 border-b border-parch pb-6">
        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-terracotta">Akun Pelanggan</span>
        <h1 class="font-display italic text-4xl sm:text-5xl mt-1 text-ink">Pesanan Saya</h1>
        <p class="font-mono text-xs text-muted mt-2">
            Halo, <strong class="text-ink">{{ auth()->user()->name }}</strong> —
            {{ $orders->total() }} pesanan tercatat.
        </p>
    </div>

    @if($orders->isEmpty())
        {{-- Empty state --}}
        <div class="border border-parch bg-warm py-20 text-center rounded-sm">
            <p class="font-display italic text-3xl text-muted mb-2">Belum ada pesanan</p>
            <p class="font-mono text-xs text-muted mb-6">Jelajahi katalog dan lakukan pesanan pertama Anda.</p>
            <a href="{{ route('storefront.index') }}#katalog" class="btn-primary inline-block">Lihat Katalog →</a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($orders as $order)
                <article class="border border-parch bg-cream hover:border-terracotta transition-colors">
                    {{-- Order header --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 border-b border-parch">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-mono text-xs font-semibold text-ink">{{ $order->order_number }}</span>
                            @if($order->is_preorder)
                                <span class="inline-flex items-center gap-1 bg-gold/20 text-gold border border-gold/40 px-2 py-0.5 font-mono text-[9px] uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gold animate-pulse"></span>
                                    Pre-Order
                                </span>
                            @endif
                            {{-- Status badge --}}
                            @php
                                $statusColors = [
                                    'preorder'  => 'bg-gold/10 text-gold border-gold/40',
                                    'pending'   => 'bg-parch text-muted border-parch',
                                    'confirmed' => 'bg-olive/10 text-olive border-olive/40',
                                    'shipped'   => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'completed' => 'bg-green-50 text-green-700 border-green-200',
                                    'cancelled' => 'bg-terracotta/10 text-terracotta border-terracotta/30',
                                ];
                                $sc = $statusColors[$order->status] ?? 'bg-parch text-muted border-parch';
                            @endphp
                            <span class="inline-block px-2.5 py-0.5 font-mono text-[9px] uppercase tracking-widest border {{ $sc }}">
                                {{ $order->statusLabel() }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 text-right">
                            <span class="font-mono text-[10px] text-muted">{{ $order->created_at->translatedFormat('d M Y') }}</span>
                            <a href="{{ route('order.success', $order->order_number) }}"
                               class="font-mono text-[10px] uppercase tracking-widest text-terracotta hover:underline">
                                Detail →
                            </a>
                        </div>
                    </div>

                    {{-- Order body --}}
                    <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="font-mono text-[10px] text-muted uppercase tracking-wider">
                                {{ $order->items_count }} produk · {{ $order->paymentMethodLabel() }}
                            </p>
                            <p class="text-xs text-muted truncate max-w-xs">
                                Kirim ke: {{ Str::limit($order->shipping_address, 60) }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-mono text-[10px] text-muted mb-0.5">Total</p>
                            <p class="font-mono text-lg font-semibold text-ink tabular-nums">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="mt-8 flex items-center justify-center gap-2 font-mono text-xs">
                @if($orders->onFirstPage())
                    <span class="px-3 py-1.5 border border-parch text-muted">← Prev</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}" class="px-3 py-1.5 border border-parch text-muted hover:border-ink hover:text-ink transition-colors">← Prev</a>
                @endif

                <span class="px-3 py-1.5 font-mono text-[10px] text-muted uppercase tracking-wider">
                    Hal {{ $orders->currentPage() }} / {{ $orders->lastPage() }}
                </span>

                @if($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}" class="px-3 py-1.5 border border-parch text-muted hover:border-ink hover:text-ink transition-colors">Next →</a>
                @else
                    <span class="px-3 py-1.5 border border-parch text-muted">Next →</span>
                @endif
            </div>
        @endif
    @endif

</div>
@endsection
