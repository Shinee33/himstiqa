@extends('layouts.admin')

@section('title', 'Kalkulator Harga')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Strategi Harga</p>
            <h1 class="font-serif text-4xl">Kalkulator Keuntungan</h1>
        </div>
        <a href="{{ route('admin.profit.create') }}" class="bg-ink text-paper px-4 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors">
            + Kalkulasi Baru
        </a>
    </div>

    <!-- Summary cards -->
    @if($records->total() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="border border-line bg-white p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-muted mb-1">Total Kalkulasi</p>
                <p class="font-mono text-2xl font-medium">{{ $records->total() }} item</p>
            </div>
            <div class="border border-line bg-white p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-muted mb-1">Rata-rata Margin</p>
                <p class="font-mono text-2xl font-medium">{{ round($records->avg('margin_percent'), 1) }}%</p>
            </div>
            <div class="border border-line bg-white p-5">
                <p class="font-mono text-xs uppercase tracking-wider text-muted mb-1">Total Modal (halaman ini)</p>
                <p class="font-mono text-2xl font-medium tabular-nums">Rp {{ number_format($records->sum('base_cost'), 0, ',', '.') }}</p>
            </div>
        </div>
    @endif

    <div class="border border-line bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Label Kalkulasi</th>
                    <th class="px-5 py-3">Modal Total</th>
                    <th class="px-5 py-3">Margin %</th>
                    <th class="px-5 py-3">Harga Jual Disarankan</th>
                    <th class="px-5 py-3">Keuntungan Bersih</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($records as $r)
                    @php
                        $profit = $r->suggested_price - $r->base_cost;
                        $pct    = $r->base_cost > 0 ? round($profit / $r->suggested_price * 100, 1) : 0;
                    @endphp
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="px-5 py-3 font-medium">
                            {{ $r->label }}
                            @if($r->product)
                                <span class="ml-1 text-xs text-muted">({{ $r->product->sku }})</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-mono text-xs tabular-nums">Rp {{ number_format($r->base_cost, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 font-mono text-xs">{{ $r->margin_percent }}%</td>
                        <td class="px-5 py-3 font-mono text-xs tabular-nums font-semibold">Rp {{ number_format($r->suggested_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="font-mono text-xs tabular-nums text-forest">+Rp {{ number_format($profit, 0, ',', '.') }}</span>
                            <span class="ml-1 font-mono text-[10px] text-muted">({{ $pct }}%)</span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.profit.edit', $r) }}" class="font-mono text-xs underline hover:text-accent">Edit</a>
                            <form action="{{ route('admin.profit.destroy', $r) }}" method="POST" class="inline" data-confirm="Hapus kalkulasi ini?">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-mono text-xs text-muted hover:text-accent underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-muted">Belum ada kalkulasi. Buat yang pertama!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $records->links() }}</div>
@endsection
