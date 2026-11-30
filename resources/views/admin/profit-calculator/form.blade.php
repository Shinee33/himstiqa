@extends('layouts.admin')

@section('title', $record->exists ? 'Edit Kalkulasi' : 'Kalkulasi Baru')

@section('content')
    <div class="mb-6 flex items-baseline justify-between border-b border-line pb-4">
        <h1 class="font-serif text-4xl">{{ $record->exists ? 'Edit Kalkulasi' : 'Kalkulasi Harga Baru' }}</h1>
        <a href="{{ route('admin.profit.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">← Kembali</a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start max-w-5xl">

        <!-- Form -->
        <form
            action="{{ $record->exists ? route('admin.profit.update', $record) : route('admin.profit.store') }}"
            method="POST"
            id="calc-form"
            class="xl:col-span-8 border border-line bg-white p-6 sm:p-8 space-y-6"
        >
            @csrf
            @if($record->exists) @method('PUT') @endif

            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Label Kalkulasi *</label>
                <input type="text" name="label" value="{{ old('label', $record->label) }}"
                       required placeholder="mis. Kaos Polos Bordir Logo Kecil"
                       class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
            </div>

            <!-- Cost items -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="font-mono text-xs uppercase tracking-wider text-muted">Komponen Biaya Modal *</label>
                    <button type="button" onclick="addCostRow()" class="font-mono text-xs border border-line px-2.5 py-1 hover:border-ink cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="cost-rows" class="space-y-2">
                    @php
                        $items = old('cost_item_names')
                            ? collect(old('cost_item_names'))->map(fn($n, $i) => ['name' => $n, 'amount' => old('cost_item_amounts')[$i] ?? 0])->toArray()
                            : ($record->cost_items ?? [['name' => 'Harga Supplier', 'amount' => 0]]);
                    @endphp
                    @foreach($items as $ci)
                        <div class="cost-row grid grid-cols-12 gap-2 items-center">
                            <input type="text" name="cost_item_names[]" value="{{ $ci['name'] }}"
                                   placeholder="Nama biaya (mis. Bahan baku)"
                                   class="col-span-7 border border-line px-3 py-2 text-xs focus:outline-none focus:border-ink"
                                   oninput="liveCompute()">
                            <div class="col-span-4 relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 font-mono text-xs text-muted">Rp</span>
                                <input type="number" name="cost_item_amounts[]" value="{{ $ci['amount'] }}"
                                       min="0" placeholder="0"
                                       class="w-full border border-line pl-8 pr-3 py-2 text-xs font-mono text-right focus:outline-none focus:border-ink"
                                       oninput="liveCompute()">
                            </div>
                            <button type="button" onclick="removeCostRow(this)" class="col-span-1 text-muted hover:text-accent font-mono text-sm text-center cursor-pointer">×</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Margin -->
            <div class="border-t border-line pt-5">
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">
                    Target Keuntungan (Margin dari Harga Jual) *
                </label>
                <div class="flex items-center gap-3">
                    <input type="range" name="margin_percent" id="margin-range"
                           min="1" max="90" step="0.5"
                           value="{{ old('margin_percent', $record->margin_percent ?? 30) }}"
                           oninput="document.getElementById('margin-display').value = this.value; liveCompute()"
                           class="flex-1 accent-terracotta cursor-pointer h-2">
                    <div class="relative">
                        <input type="number" id="margin-display"
                               value="{{ old('margin_percent', $record->margin_percent ?? 30) }}"
                               min="1" max="90" step="0.5"
                               oninput="document.getElementById('margin-range').value = this.value; liveCompute()"
                               class="w-20 border border-line px-3 py-2 text-sm font-mono text-right focus:outline-none focus:border-ink">
                        <input type="hidden" name="margin_percent" id="margin-hidden" value="{{ old('margin_percent', $record->margin_percent ?? 30) }}">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 font-mono text-xs text-muted">%</span>
                    </div>
                </div>
                <p class="font-mono text-[10px] text-muted mt-1.5">
                    Formula: Harga Jual = Modal ÷ (1 − margin%)
                </p>
            </div>

            <div class="pt-4 border-t border-line flex justify-end gap-3">
                <a href="{{ route('admin.profit.index') }}" class="border border-line px-5 py-2.5 text-xs font-mono uppercase tracking-wider hover:border-ink">Batal</a>
                <button type="submit" class="bg-ink text-paper px-6 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer">
                    Simpan Kalkulasi
                </button>
            </div>
        </form>

        <!-- Live Result Panel -->
        <div class="xl:col-span-4 border border-line bg-[#FAF9F6] p-6 space-y-5 sticky top-20">
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Hasil Kalkulasi</p>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-line pb-3">
                    <span class="text-muted">Total Modal</span>
                    <span id="res-base" class="font-mono font-medium tabular-nums">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted">Margin Target</span>
                    <span id="res-margin" class="font-mono tabular-nums">30%</span>
                </div>
                <div class="flex justify-between border-t border-line pt-3">
                    <span class="font-semibold">Harga Jual Disarankan</span>
                    <span id="res-price" class="font-mono font-bold text-base tabular-nums text-ink">Rp 0</span>
                </div>
                <div class="flex justify-between border-t border-line pt-3">
                    <span class="text-muted">Keuntungan Bersih</span>
                    <span id="res-profit" class="font-mono tabular-nums text-forest">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted">% Keuntungan Aktual</span>
                    <span id="res-pct" class="font-mono tabular-nums text-forest">0%</span>
                </div>
            </div>

            <!-- Rounding helper -->
            <div class="border-t border-line pt-4">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted mb-2">Pembulatan Harga Jual</p>
                <div id="roundings" class="space-y-1 text-xs font-mono text-muted"></div>
            </div>
        </div>
    </div>

<script>
function fmt(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function roundOptions(price) {
    const r = document.getElementById('roundings');
    r.innerHTML = '';
    [100, 500, 1000, 5000, 10000].forEach(step => {
        const rounded = Math.ceil(price / step) * step;
        const diff = rounded - price;
        const item = document.createElement('div');
        item.className = 'flex justify-between';
        item.innerHTML = `<span>Bulat ke ${step.toLocaleString('id-ID')}</span><span class="text-ink">${fmt(rounded)} <span class="text-muted">(+${fmt(diff)})</span></span>`;
        r.appendChild(item);
    });
}

function liveCompute() {
    // sync hidden margin
    const rangeVal = document.getElementById('margin-range').value;
    document.getElementById('margin-hidden').value = rangeVal;
    document.getElementById('margin-display').value = rangeVal;

    const names   = [...document.querySelectorAll('[name="cost_item_names[]"]')].map(e => e.value);
    const amounts = [...document.querySelectorAll('[name="cost_item_amounts[]"]')].map(e => parseInt(e.value) || 0);
    const margin  = parseFloat(rangeVal) || 0;

    let base = amounts.reduce((s, a) => s + a, 0);
    let price = margin >= 100 ? base * 10 : Math.ceil(base / (1 - margin / 100));
    let profit = price - base;
    let pct = price > 0 ? (profit / price * 100).toFixed(1) : 0;

    document.getElementById('res-base').textContent   = fmt(base);
    document.getElementById('res-margin').textContent = margin + '%';
    document.getElementById('res-price').textContent  = fmt(price);
    document.getElementById('res-profit').textContent = fmt(profit);
    document.getElementById('res-pct').textContent    = pct + '%';
    roundOptions(price);
}

function addCostRow() {
    const tmpl = `<div class="cost-row grid grid-cols-12 gap-2 items-center">
        <input type="text" name="cost_item_names[]" placeholder="Nama biaya" oninput="liveCompute()"
               class="col-span-7 border border-line px-3 py-2 text-xs focus:outline-none focus:border-ink">
        <div class="col-span-4 relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 font-mono text-xs text-muted">Rp</span>
            <input type="number" name="cost_item_amounts[]" value="0" min="0" oninput="liveCompute()"
                   class="w-full border border-line pl-8 pr-3 py-2 text-xs font-mono text-right focus:outline-none focus:border-ink">
        </div>
        <button type="button" onclick="removeCostRow(this)" class="col-span-1 text-muted hover:text-accent font-mono text-sm text-center cursor-pointer">×</button>
    </div>`;
    document.getElementById('cost-rows').insertAdjacentHTML('beforeend', tmpl);
}

function removeCostRow(btn) {
    btn.closest('.cost-row').remove();
    liveCompute();
}

document.addEventListener('DOMContentLoaded', liveCompute);
</script>
@endsection
