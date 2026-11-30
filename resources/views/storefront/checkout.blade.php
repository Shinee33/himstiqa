@extends('layouts.storefront')

@section('title', 'Checkout — ' . ($settings['store_name'] ?? 'HIMSTIQA'))

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 border-b border-line pb-4 flex items-baseline justify-between">
            <h1 class="font-serif text-4xl">Checkout Pesanan</h1>
            <a href="{{ route('storefront.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">&larr; Kembali ke Katalog</a>
        </div>

        @if($errors->any())
            <div class="mb-6 border border-accent/40 bg-accent/10 p-4 text-sm text-accent">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <form action="{{ route('checkout.store') }}" method="POST" class="lg:col-span-7 space-y-5 border border-parch bg-cream p-6 sm:p-8">
                @csrf
                <div class="flex items-center justify-between">
                    <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Data Penerima</h2>
                    @if($hasPreorder ?? false)
                        <span class="bg-gold text-ink px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-wider font-semibold">Mengandung Item Pre-Order</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required class="w-full border border-parch bg-warm px-3.5 py-2.5 text-sm focus:outline-none focus:border-terracotta">
                    </div>
                    <div>
                        <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">No. WhatsApp / HP *</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required placeholder="0812..." class="w-full border border-parch bg-warm px-3.5 py-2.5 text-sm focus:outline-none focus:border-terracotta">
                    </div>
                </div>

                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Email (Opsional)</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" class="w-full border border-parch bg-warm px-3.5 py-2.5 text-sm focus:outline-none focus:border-terracotta">
                </div>

                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Alamat Lengkap Pengiriman *</label>
                    <textarea name="shipping_address" rows="3" required placeholder="Jalan, nomor rumah, kecamatan, kota, kode pos" class="w-full border border-line bg-paper px-3.5 py-2.5 text-sm focus:outline-none focus:border-ink">{{ old('shipping_address') }}</textarea>
                </div>

                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-2">Metode Pembayaran *</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach(\App\Models\Order::PAYMENT_METHODS as $key => $label)
                            <label class="border border-line bg-paper p-3 text-sm flex items-center gap-2 cursor-pointer has-[:checked]:border-ink has-[:checked]:bg-ink/5">
                                <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', 'transfer') === $key) class="accent-ink">
                                <span class="text-xs font-mono">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Catatan Pesanan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Misal: kirim sore hari atau bungkus kado" class="w-full border border-line bg-paper px-3.5 py-2.5 text-sm focus:outline-none focus:border-ink">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full btn-primary text-center py-3.5 cursor-pointer">
                    {{ ($hasPreorder ?? false) ? 'Kirim Pesanan Pre-Order' : 'Buat Pesanan Sekarang' }}
                </button>
            </form>

            <aside class="lg:col-span-5 border border-line bg-surface p-6 space-y-4">
                <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Ringkasan Barang</h2>
                <div class="divide-y divide-line">
                    @foreach($cart as $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-medium">{{ $item['name'] }}</p>
                                <p class="font-mono text-xs text-muted">{{ $item['quantity'] }} &times; Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <span class="font-mono tabular-nums">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-line pt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-muted">Subtotal</span>
                        <span class="font-mono tabular-nums">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="font-mono tabular-nums">
                            {{ $shippingCost === 0 ? 'GRATIS' : 'Rp ' . number_format($shippingCost, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-line font-medium text-base">
                        <span>Total Tagihan</span>
                        <span class="font-mono tabular-nums">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
