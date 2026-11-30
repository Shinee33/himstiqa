@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="mb-6 flex items-baseline justify-between border-b border-line pb-4">
        <h1 class="font-serif text-4xl">{{ $product->exists ? 'Edit: ' . $product->name : 'Tambah Produk Baru' }}</h1>
        <a href="{{ route('admin.products.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">&larr; Kembali</a>
    </div>

    <form
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="max-w-4xl border border-line bg-white p-6 sm:p-8 space-y-6"
    >
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">SKU *</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
            </div>
            <div class="sm:col-span-2">
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Kategori</label>
                <select name="category_id" class="w-full border border-line px-3 py-2 text-sm bg-white focus:outline-none focus:border-ink">
                    <option value="">— Tanpa Kategori —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Badge (Opsional)</label>
                <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="Misal: Terlaris, Batch Kecil" class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
            </div>
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Tagline Singkat</label>
            <input type="text" name="tagline" value="{{ old('tagline', $product->tagline) }}" class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Deskripsi Lengkap *</label>
            <textarea name="description" rows="4" required class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Harga Jual (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Harga Coret (Opsional)</label>
                <input type="number" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" min="0" class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Upload Foto Produk (Otomatis WebP)</label>
                <input type="file" name="image_file" accept="image/*" class="w-full border border-line px-3 py-2 text-xs font-mono">
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Atau Path / URL Gambar</label>
                <input type="text" name="image_url" value="{{ old('image_url', $product->image_url) }}" placeholder="/images/products/..." class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Upload Video Pendek Iklan (MP4 / WebM / MOV, maks 40MB)</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime,video/*" class="w-full border border-line px-3 py-2 text-xs font-mono">
                @error('video_file') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Atau URL Video Iklan</label>
                <input type="text" name="video_url" value="{{ old('video_url', $product->video_url) }}" placeholder="/storage/videos/..." class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
            </div>
        </div>

        <!-- Technical Specs -->
        <div class="border-t border-line pt-5">
            <div class="flex items-center justify-between mb-3">
                <label class="font-mono text-xs uppercase tracking-wider text-muted">Spesifikasi Teknis</label>
                <button type="button" onclick="addSpecRow()" class="font-mono text-xs border border-line px-2.5 py-1 hover:border-ink cursor-pointer">+ Baris</button>
            </div>
            <div id="specs-container" class="space-y-2">
                @php
                    $specs = old('spec_keys')
                        ? collect(old('spec_keys'))->mapWithKeys(fn ($k, $i) => [$k => old('spec_values')[$i] ?? ''])->toArray()
                        : ($product->specs ?? ['Material' => '', 'Dimensi' => '']);
                @endphp
                @foreach($specs as $k => $v)
                    <div class="grid grid-cols-5 gap-2">
                        <input type="text" name="spec_keys[]" value="{{ $k }}" placeholder="Label (mis: Material)" class="col-span-2 border border-line px-3 py-2 text-xs font-mono">
                        <input type="text" name="spec_values[]" value="{{ $v }}" placeholder="Nilai (mis: Kuningan)" class="col-span-3 border border-line px-3 py-2 text-xs">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 pt-2">
            <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="accent-ink">
                <span>Tampilkan di etalase</span>
            </label>
            <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="accent-ink">
                <span>Tandai sebagai unggulan</span>
            </label>
            <label class="flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="is_preorder" value="1" @checked(old('is_preorder', $product->is_preorder ?? false)) class="accent-ink" id="po-toggle" onchange="document.getElementById('po-fields').classList.toggle('hidden', !this.checked)">
                <span>Produk Pre-Order (PO)</span>
            </label>
        </div>

        <!-- PO Fields -->
        <div id="po-fields" class="{{ old('is_preorder', $product->is_preorder ?? false) ? '' : 'hidden' }} border border-line bg-[#FAF9F6] p-5 space-y-4">
            <p class="font-mono text-xs uppercase tracking-wider text-muted">Pengaturan Pre-Order</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-mono text-xs text-muted mb-1.5">Batas Waktu PO</label>
                    <input type="date" name="preorder_deadline" value="{{ old('preorder_deadline', $product->preorder_deadline) }}" class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
                </div>
                <div>
                    <label class="block font-mono text-xs text-muted mb-1.5">Estimasi Pengiriman</label>
                    <input type="text" name="estimated_delivery" value="{{ old('estimated_delivery', $product->estimated_delivery) }}" placeholder="mis. 14-21 hari kerja" class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
                </div>
                <div>
                    <label class="block font-mono text-xs text-muted mb-1.5">Catatan PO</label>
                    <input type="text" name="preorder_note" value="{{ old('preorder_note', $product->preorder_note) }}" placeholder="Info tambahan untuk pembeli" class="w-full border border-line px-3 py-2 text-sm focus:outline-none focus:border-ink">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-line flex justify-end gap-3">
            <a href="{{ route('admin.products.index') }}" class="border border-line px-5 py-2.5 text-xs font-mono uppercase tracking-wider hover:border-ink">Batal</a>
            <button type="submit" class="bg-ink text-paper px-6 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer">
                Simpan Produk
            </button>
        </div>
    </form>

    <script>
        function addSpecRow() {
            const container = document.getElementById('specs-container');
            const row = document.createElement('div');
            row.className = 'grid grid-cols-5 gap-2';
            row.innerHTML = '<input type="text" name="spec_keys[]" placeholder="Label" class="col-span-2 border border-line px-3 py-2 text-xs font-mono"><input type="text" name="spec_values[]" placeholder="Nilai" class="col-span-3 border border-line px-3 py-2 text-xs">';
            container.appendChild(row);
        }
    </script>
@endsection
