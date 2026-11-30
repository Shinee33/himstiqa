@extends('layouts.storefront')

@section('title', 'Pesanan ' . $order->order_number . ' — ' . ($settings['store_name'] ?? 'HIMSTIQA'))

@section('content')
<div class="max-w-3xl mx-auto px-5 sm:px-8 py-14">

    {{-- Success header --}}
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full border-2 border-olive mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-olive"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <span class="font-mono text-[10px] uppercase tracking-[0.25em] text-olive block mb-2">Pesanan Tercatat</span>
        <h1 class="font-display italic text-4xl sm:text-5xl text-ink">Terima kasih, {{ $order->customer_name }}.</h1>
        <p class="font-mono text-xs text-muted mt-3">
            Nomor pesanan: <span class="text-ink font-semibold">{{ $order->order_number }}</span>
        </p>
    </div>

    <div class="border border-parch bg-cream p-6 sm:p-8 space-y-7">

        {{-- PO notice --}}
        @if($order->is_preorder)
        <div class="bg-gold/10 border border-gold/40 px-4 py-3 flex items-start gap-3">
            <span class="w-2 h-2 rounded-full bg-gold animate-pulse mt-1 shrink-0"></span>
            <div>
                <p class="font-mono text-xs font-semibold text-gold uppercase tracking-widest mb-0.5">Pesanan Pre-Order</p>
                <p class="font-sans text-xs text-muted">Pesanan ini mengandung item Pre-Order. Kami akan menghubungi Anda untuk konfirmasi jadwal produksi dan estimasi pengiriman.</p>
            </div>
        </div>
        @endif

        {{-- Delivery & payment info --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm pb-6 border-b border-parch">
            <div>
                <p class="font-mono text-[9px] uppercase tracking-widest text-muted mb-2">Pengiriman ke</p>
                <p class="font-semibold text-ink">{{ $order->customer_name }}</p>
                <p class="text-muted text-xs">{{ $order->customer_phone }}</p>
                <p class="text-muted text-xs mt-1 leading-relaxed">{{ $order->shipping_address }}</p>
            </div>
            <div>
                <p class="font-mono text-[9px] uppercase tracking-widest text-muted mb-2">Pembayaran</p>
                <p class="font-semibold text-ink">{{ $order->paymentMethodLabel() }}</p>
                @if($order->payment_method === 'transfer')
                    @php
                        $rawJson = $settings['bank_accounts_json'] ?? null;
                        $accounts = $rawJson ? json_decode($rawJson, true) : [];
                    @endphp
                    @if(!empty($accounts))
                        <div class="mt-2.5 space-y-2">
                            <p class="text-xs text-muted">Silakan transfer ke salah satu rekening berikut:</p>
                            @foreach($accounts as $acc)
                                <div class="bg-warm border border-parch px-3 py-2 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-ink">{{ $acc['bank_name'] }}</span>
                                        <span class="font-mono text-ink font-bold tracking-wide select-all">{{ $acc['account_number'] }}</span>
                                    </div>
                                    @if(!empty($acc['account_holder']))
                                        <p class="text-[11px] text-muted mt-0.5">a.n. {{ $acc['account_holder'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @elseif(!empty($settings['bank_account_info']))
                        <div class="font-mono text-[10px] bg-warm border border-parch px-3 py-2 mt-2 leading-relaxed whitespace-pre-line">
                            {{ $settings['bank_account_info'] }}
                        </div>
                    @endif
                @elseif($order->payment_method === 'qris')
                    <p class="text-muted text-xs mt-1">Kode QRIS dikirim via WhatsApp setelah pesanan dikonfirmasi.</p>
                @else
                    <p class="text-muted text-xs mt-1">Siapkan pembayaran tunai saat kurir tiba.</p>
                @endif
            </div>
        </div>

        {{-- Item list --}}
        <div>
            <p class="font-mono text-[9px] uppercase tracking-widest text-muted mb-3">Rincian Item</p>
            <div class="divide-y divide-parch text-sm">
                @foreach($order->items as $item)
                    <div class="py-3 flex justify-between gap-4">
                        <span class="text-ink leading-snug">
                            {{ $item->product_name }}
                            <span class="font-mono text-[10px] text-muted ml-1">× {{ $item->quantity }}</span>
                        </span>
                        <span class="font-mono text-xs tabular-nums shrink-0">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            @if($order->shipping_cost > 0)
            <div class="pt-3 border-t border-parch flex justify-between text-xs text-muted">
                <span>Ongkos Kirim</span>
                <span class="font-mono tabular-nums">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            @else
            <div class="pt-3 border-t border-parch flex justify-between text-xs text-olive">
                <span>Ongkos Kirim</span>
                <span class="font-mono">Gratis</span>
            </div>
            @endif

            <div class="pt-3 border-t border-parch flex justify-between font-semibold">
                <span class="text-sm">Total Pembayaran</span>
                <span class="font-mono text-xl tabular-nums text-ink">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-parch">
            @if(!empty($settings['whatsapp_number']))
                @php
                    $waText = urlencode("Halo {$settings['store_name']}, saya ingin konfirmasi pesanan {$order->order_number} a.n. {$order->customer_name} total Rp " . number_format($order->total, 0, ',', '.'));
                @endphp
                <a href="https://wa.me/{{ $settings['whatsapp_number'] }}?text={{ $waText }}"
                   target="_blank" rel="noopener"
                   class="btn-primary flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    Konfirmasi via WhatsApp →
                </a>
            @endif
            @auth
                <a href="{{ route('orders.my') }}" class="btn-ghost flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 12 2 2 4-4"/></svg>
                    Lihat Semua Pesanan
                </a>
            @endauth
            <a href="{{ route('storefront.index') }}" class="btn-ghost">Kembali ke Katalog</a>
        </div>
    </div>

</div>
@endsection
