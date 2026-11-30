@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Jenis Baju' : 'Tambah Jenis Baju')

@section('content')
    <div class="mb-6 flex flex-wrap items-baseline justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Klasifikasi Katalog</p>
            <h1 class="font-serif text-4xl">{{ $category->exists ? 'Edit Jenis Baju' : 'Tambah Jenis Baju' }}</h1>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">&larr; Kembali</a>
    </div>

    <form
        action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
        method="POST"
        class="max-w-xl border border-line bg-white p-6 space-y-5"
    >
        @csrf
        @if($category->exists)
            @method('PUT')
        @endif

        <div>
            <label for="name" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Nama Jenis Baju *</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category->name) }}"
                required
                placeholder="Mis. Kaos, Kemeja, Jaket, Hoodie, Polo"
                class="w-full border border-line bg-paper px-3 py-2.5 text-sm focus:outline-none focus:border-ink"
            >
            @error('name') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Deskripsi Singkat</label>
            <input
                type="text"
                id="description"
                name="description"
                value="{{ old('description', $category->description) }}"
                placeholder="Opsional, mis. Koleksi kaos katun combed harian"
                class="w-full border border-line bg-paper px-3 py-2.5 text-sm focus:outline-none focus:border-ink"
            >
            @error('description') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sort_order" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Urutan Tampil</label>
            <input
                type="number"
                id="sort_order"
                name="sort_order"
                min="0"
                max="999"
                value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                class="w-32 border border-line bg-paper px-3 py-2.5 text-sm font-mono focus:outline-none focus:border-ink"
            >
            <p class="text-xs text-muted mt-1">Angka lebih kecil tampil lebih awal di filter pelanggan.</p>
        </div>

        <div class="pt-3 border-t border-line flex items-center gap-3">
            <button type="submit" class="bg-ink text-paper px-6 py-2.5 font-mono text-xs uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer">
                {{ $category->exists ? 'Simpan Perubahan' : 'Simpan Jenis Baju' }}
            </button>
            <a href="{{ route('admin.categories.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">Batal</a>
        </div>
    </form>
@endsection
