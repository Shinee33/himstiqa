@extends('layouts.admin')

@section('title', 'Produk & Stok')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Inventaris</p>
            <h1 class="font-serif text-4xl">Daftar Produk</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-ink text-paper px-4 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors">
            + Tambah Produk
        </a>
    </div>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-2 max-w-md flex-1">
            <input type="search" name="cari" value="{{ $search }}" placeholder="Cari nama atau SKU..." class="flex-1 border border-line bg-white px-3.5 py-2 text-sm focus:outline-none focus:border-ink">
            <button type="submit" class="border border-ink px-4 py-2 text-xs font-mono uppercase tracking-wider hover:bg-ink hover:text-paper cursor-pointer">Cari</button>
        </form>

        <form id="bulk-delete-form" action="{{ route('admin.products.bulk-destroy') }}" method="POST" class="hidden" data-confirm="Hapus produk yang dipilih?">
            @csrf
            @method('DELETE')
            <div id="bulk-delete-inputs"></div>
            <button type="submit" class="bg-[#C4522A] text-white px-4 py-2 text-xs font-mono uppercase tracking-wider hover:bg-ink transition-colors cursor-pointer">
                Hapus Terpilih (<span id="bulk-count">0</span>)
            </button>
        </form>
    </div>

    <div class="border border-line bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3 w-10 text-center align-middle">
                        <input type="checkbox" id="select-all" class="w-4 h-4 accent-[#C4522A] cursor-pointer align-middle" title="Pilih Semua">
                    </th>
                    <th class="px-5 py-3">SKU</th>
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Stok</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($products as $product)
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="px-4 py-3 w-10 text-center align-middle">
                            <input type="checkbox" value="{{ $product->id }}" class="row-checkbox w-4 h-4 accent-[#C4522A] cursor-pointer align-middle">
                        </td>
                        <td class="px-5 py-3 font-mono text-xs">{{ $product->sku }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url ?: '/images/products/baki-kuningan.svg' }}" alt="" class="w-10 h-10 object-cover border border-line bg-paper shrink-0">
                                <div>
                                    <p class="font-medium">{{ $product->name }}</p>
                                    <div class="flex items-center gap-2">
                                        @if($product->is_featured)
                                            <span class="font-mono text-[10px] uppercase tracking-wider text-accent">Unggulan</span>
                                        @endif
                                        @if($product->is_preorder)
                                            <span class="font-mono text-[10px] uppercase tracking-wider px-1.5 py-0.5 bg-[#B8993A]/20 text-ink">PO</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-muted">{{ $product->category?->name ?? '—' }}</td>
                        <td class="px-5 py-3 font-mono text-xs tabular-nums">{{ $product->formattedPrice() }}</td>
                        <td class="px-5 py-3 font-mono text-xs tabular-nums">{{ $product->stock }}</td>
                        <td class="px-5 py-3">
                            <span class="font-mono text-[11px] uppercase px-2 py-0.5 border {{ $product->is_active ? 'border-forest/40 text-forest' : 'border-line text-muted' }}">
                                {{ $product->is_active ? 'Aktif' : 'Arsip' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-mono text-xs underline hover:text-accent">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" data-confirm="Hapus produk {{ $product->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs text-muted hover:text-accent underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-muted">Tidak ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>

    <script>
        (function () {
            const selectAll = document.getElementById('select-all');
            const checkboxes = Array.from(document.querySelectorAll('.row-checkbox'));
            const bulkForm = document.getElementById('bulk-delete-form');
            const bulkInputs = document.getElementById('bulk-delete-inputs');
            const bulkCount = document.getElementById('bulk-count');

            function syncBulk() {
                const selected = checkboxes.filter(cb => cb.checked);
                bulkCount.textContent = selected.length;
                bulkInputs.innerHTML = '';
                selected.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    bulkInputs.appendChild(input);
                });
                if (selected.length > 0) {
                    bulkForm.classList.remove('hidden');
                    bulkForm.dataset.confirm = `Hapus ${selected.length} produk yang dipilih?`;
                } else {
                    bulkForm.classList.add('hidden');
                }
                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && selected.length === checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(cb => cb.checked = selectAll.checked);
                    syncBulk();
                });
            }

            checkboxes.forEach(cb => cb.addEventListener('change', syncBulk));
        })();
    </script>
@endsection
