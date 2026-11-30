@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->order_number)

@section('content')
    <div class="mb-6 flex items-baseline justify-between border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Detail Pesanan</p>
            <h1 class="font-serif text-4xl">{{ $order->order_number }}</h1>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">&larr; Kembali</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 border border-line bg-white p-6 space-y-6">
            <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Daftar Barang</h2>
            <div class="divide-y divide-line text-sm">
                @foreach($order->items as $item)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $item->product_name }}</p>
                            <p class="font-mono text-xs text-muted">{{ $item->product_sku }} &middot; {{ $item->quantity }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <span class="font-mono tabular-nums">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-line pt-4 space-y-1.5 text-sm">
                <div class="flex justify-between text-muted">
                    <span>Subtotal</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-muted">
                    <span>Ongkos Kirim</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-medium text-base pt-2 border-t border-line">
                    <span>Total</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="border border-line bg-white p-6 space-y-3 text-sm">
                <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Data Penerima</h2>
                <p class="font-medium">{{ $order->customer_name }}</p>
                <p class="font-mono text-xs">{{ $order->customer_phone }}</p>
                @if($order->customer_email)
                    <p class="text-xs text-muted">{{ $order->customer_email }}</p>
                @endif
                <p class="text-muted pt-2 border-t border-line">{{ $order->shipping_address }}</p>
                @if($order->notes)
                    <p class="text-xs bg-[#FAF9F6] border border-line p-3 mt-2">Catatan: {{ $order->notes }}</p>
                @endif
            </div>

            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="border border-line bg-white p-6 space-y-4">
                @csrf
                @method('PATCH')
                <label class="block font-mono text-xs uppercase tracking-widest text-muted">Ubah Status Pesanan</label>
                <select name="status" class="w-full border border-line px-3 py-2 text-sm bg-white focus:outline-none focus:border-ink">
                    @foreach(\App\Models\Order::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full bg-ink text-paper py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer">
                    Perbarui Status
                </button>
            </form>
        </div>
    </div>
@endsection
