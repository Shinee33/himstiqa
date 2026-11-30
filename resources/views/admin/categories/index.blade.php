@extends('layouts.admin')

@section('title', 'Jenis Baju')

@section('content')
    <div class="mb-6 flex flex-wrap items-baseline justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Klasifikasi Katalog</p>
            <h1 class="font-serif text-4xl">Jenis Baju</h1>
        </div>
        <a href="{{ route('admin.categories.create') }}"
            class="bg-ink text-paper px-4 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors">
            + Tambah Jenis Baju
        </a>
    </div>

    <div class="border border-line bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Urutan</th>
                    <th class="px-5 py-3">Nama Jenis Baju</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Deskripsi</th>
                    <th class="px-5 py-3">Jumlah Produk</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($categories as $category)
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="px-5 py-3.5 font-mono text-xs text-muted">{{ $category->sort_order }}</td>
                        <td class="px-5 py-3.5 font-medium">{{ $category->name }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs text-muted">{{ $category->slug }}</td>
                        <td class="px-5 py-3.5 text-xs text-muted max-w-xs truncate">{{ $category->description ?: '—' }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs">{{ $category->products_count }} produk</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="font-mono text-xs underline hover:text-accent">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                data-confirm="Hapus jenis baju {{ $category->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="font-mono text-xs text-muted hover:text-accent cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-muted">Belum ada jenis baju. Tambahkan jenis baju
                            pertama Anda (mis. Kaos, Kemeja, Jaket, Hoodie).</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection