@extends('layouts.admin')

@section('title', 'Slide Promosi Hero')

@section('content')
    <div class="mb-6 flex flex-wrap items-baseline justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Tampilan Halaman Utama</p>
            <h1 class="font-serif text-4xl">Slide Promosi Hero</h1>
        </div>
        <a href="{{ route('admin.hero-slides.create') }}" class="bg-ink text-paper px-4 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors">
            + Tambah Slide Promosi
        </a>
    </div>

    <div class="border border-line bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-[#FAF9F6] font-mono text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3">Urutan</th>
                    <th class="px-5 py-3">Media</th>
                    <th class="px-5 py-3">Judul / Teks</th>
                    <th class="px-5 py-3">Tampilkan Teks</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($slides as $slide)
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="px-5 py-3.5 font-mono text-xs text-muted">{{ $slide->sort_order }}</td>
                        <td class="px-5 py-3.5">
                            <div class="w-20 h-12 bg-[#181614] border border-line overflow-hidden flex items-center justify-center relative">
                                @if($slide->video_url)
                                    <video src="{{ $slide->video_url }}" class="w-full h-full object-cover" muted></video>
                                    <span class="absolute bottom-0.5 right-0.5 bg-black/70 text-white font-mono text-[9px] px-1 uppercase">Video</span>
                                @elseif($slide->image_url)
                                    <img src="{{ $slide->image_url }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <span class="text-white/40 font-mono text-[10px]">Polos</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-ink">{{ $slide->title ?: '— (Tanpa Judul)' }}</p>
                            @if($slide->subtitle)
                                <p class="text-xs text-muted truncate max-w-xs">{{ $slide->subtitle }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs">
                            @if($slide->show_text)
                                <span class="text-[#1C5D3B]">Ya (Teks Aktif)</span>
                            @else
                                <span class="text-muted">Tidak (Gambar Saja)</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-mono text-[11px] uppercase px-2 py-0.5 border {{ $slide->is_active ? 'border-[#1C5D3B]/40 text-[#1C5D3B]' : 'border-line text-muted' }}">
                                {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="font-mono text-xs underline hover:text-accent">Edit</a>
                            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="inline" data-confirm="Hapus slide promosi ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs text-muted hover:text-accent cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-muted">
                            Belum ada slide promosi kustom. Halaman depan saat ini menampilkan produk unggulan otomatis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
