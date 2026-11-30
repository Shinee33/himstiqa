@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
    <div class="mb-6 border-b border-line pb-4">
        <p class="font-mono text-xs uppercase tracking-widest text-muted">Transaksi</p>
        <h1 class="font-serif text-4xl">Daftar Pesanan</h1>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 text-xs font-mono uppercase border {{ $activeStatus === '' ? 'border-ink bg-ink text-paper' : 'border-line bg-white text-muted' }}">Semua</a>
        @foreach(\App\Models\Order::STATUSES as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="px-3 py-1.5 text-xs font-mono uppercase border {{ $activeStatus === $key ? 'border-ink bg-ink text-paper' : 'border-line bg-white text-muted' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="border border-line bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Kode Pesanan</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Pembayaran</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($orders as $order)
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="px-5 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium">{{ $order->customer_name }}</p>
                            <p class="font-mono text-xs text-muted">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="px-5 py-3 text-xs">{{ $order->paymentMethodLabel() }}</td>
                        <td class="px-5 py-3 font-mono text-xs tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="font-mono text-[11px] uppercase px-2 py-0.5 border border-line">{{ $order->statusLabel() }}</span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs underline hover:text-accent">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-muted">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
