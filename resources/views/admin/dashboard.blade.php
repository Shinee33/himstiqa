@extends('layouts.admin')

@section('title', 'Ringkasan')

@section('content')
    <div class="mb-8 flex flex-wrap items-baseline justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Operasional Toko</p>
            <h1 class="font-serif text-4xl">Ringkasan Hari Ini</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-ink text-paper px-4 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors">
            + Tambah Produk
        </a>
    </div>

    <!-- KPI Strip -->
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-10">
        <div class="border border-line bg-white p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-muted mb-2">Total Omzet (Non-Batal)</p>
            <p class="font-mono text-2xl font-medium tabular-nums">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="border border-line bg-white p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-muted mb-2">Menunggu Konfirmasi</p>
            <p class="font-mono text-2xl font-medium tabular-nums {{ $pendingOrdersCount > 0 ? 'text-accent' : '' }}">{{ $pendingOrdersCount }} pesanan</p>
        </div>
        <div class="border border-line bg-white p-5 relative overflow-hidden">
            <p class="font-mono text-xs uppercase tracking-wider text-muted mb-2">PO Menunggu Produksi</p>
            <p class="font-mono text-2xl font-medium tabular-nums {{ $poOrdersCount > 0 ? 'text-[#B08D2A]' : '' }}">{{ $poOrdersCount }} pesanan</p>
            @if($poOrdersCount > 0)
                <span class="absolute top-3 right-3 w-2 h-2 rounded-full bg-[#B08D2A] animate-pulse"></span>
            @endif
            <a href="{{ route('admin.preorder.index') }}" class="font-mono text-[10px] text-muted hover:text-accent underline mt-1 inline-block">Kelola PO →</a>
        </div>
        <div class="border border-line bg-white p-5">
            <p class="font-mono text-xs uppercase tracking-wider text-muted mb-2">Produk Aktif / PO</p>
            <p class="font-mono text-2xl font-medium tabular-nums">{{ $activeProductsCount }} <span class="text-base font-normal text-muted">/ {{ $poProductsCount }} PO</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
        <!-- Recent Orders -->
        <div class="xl:col-span-8 border border-line bg-white">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="font-mono text-xs underline hover:text-accent">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-[#FAF9F6]">
                                <td class="px-5 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                                <td class="px-5 py-3">
                                    <p class="font-medium">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-muted">{{ $order->items_count }} item</p>
                                </td>
                                <td class="px-5 py-3 font-mono text-xs tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-block px-2 py-0.5 font-mono text-[11px] uppercase border border-line">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs underline hover:text-accent">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-muted">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock -->
        <div class="xl:col-span-4 border border-line bg-white">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                <h2 class="font-mono text-xs uppercase tracking-widest text-muted">Stok Perlu Diisi (&le;10)</h2>
                <a href="{{ route('admin.products.index') }}" class="font-mono text-xs underline hover:text-accent">Kelola</a>
            </div>
            <div class="divide-y divide-line">
                @forelse($lowStockProducts as $prod)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.products.edit', $prod) }}" class="text-sm font-medium hover:text-accent truncate block">{{ $prod->name }}</a>
                            <p class="font-mono text-[11px] text-muted">{{ $prod->sku }}</p>
                        </div>
                        <span class="font-mono text-xs px-2 py-0.5 border {{ $prod->stock < 5 ? 'border-accent text-accent bg-accent/5' : 'border-line text-muted' }}">
                            {{ $prod->stock }} unit
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-sm text-muted text-center">Semua stok aman.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
