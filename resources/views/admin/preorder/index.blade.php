@extends('layouts.admin')

@section('title', 'Manajemen Pre-Order (PO)')

@section('content')
    <div class="mb-8 flex flex-wrap items-baseline justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Sistem Pre-Order</p>
            <h1 class="font-serif text-4xl">Manajemen Pre-Order (PO)</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-ink text-paper px-4 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors">
            + Buat Produk PO
        </a>
    </div>

    <!-- Active PO Products -->
    <div class="mb-10 border border-line bg-white">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Produk Dalam Mode Pre-Order ({{ $poProducts->count() }})</h2>
            <a href="{{ route('admin.products.index') }}" class="font-mono text-xs underline hover:text-accent">Semua Produk</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Batas PO</th>
                        <th class="px-5 py-3">Estimasi Kirim</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($poProducts as $product)
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="px-5 py-3 font-mono text-xs">{{ $product->sku }}</td>
                            <td class="px-5 py-3">
                                <p class="font-medium">{{ $product->name }}</p>
                                @if($product->preorder_note)
                                    <p class="text-xs text-muted">{{ $product->preorder_note }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3 font-mono text-xs tabular-nums">{{ $product->formattedPrice() }}</td>
                            <td class="px-5 py-3 font-mono text-xs">{{ $product->preorder_deadline?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-5 py-3 text-xs">{{ $product->estimated_delivery ?? '—' }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.products.edit', $product) }}" class="font-mono text-xs underline hover:text-accent">Atur PO</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-muted">Belum ada produk PO aktif. Edit produk atau tambah produk baru lalu centang "Produk Pre-Order (PO)".</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Incoming PO Orders -->
    <div class="border border-line bg-white">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Pesanan Pre-Order Masuk</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($poOrders as $order)
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="px-5 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3">
                                <p class="font-medium">{{ $order->customer_name }}</p>
                                <p class="text-xs text-muted">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="px-5 py-3 font-mono text-xs tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <span class="font-mono text-[11px] uppercase px-2 py-0.5 border border-[#B8993A] bg-[#B8993A]/15 text-ink">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs underline hover:text-accent">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-muted">Belum ada pesanan Pre-Order masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $poOrders->links() }}
    </div>
@endsection
