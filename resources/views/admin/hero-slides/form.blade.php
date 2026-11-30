@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit Slide Promosi Hero' : 'Tambah Slide Promosi Hero')

@section('content')
    <div class="mb-6 flex flex-wrap items-baseline justify-between gap-4 border-b border-line pb-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-widest text-muted">Tampilan Halaman Utama</p>
            <h1 class="font-serif text-4xl">{{ $slide->exists ? 'Edit Slide Promosi' : 'Tambah Slide Promosi' }}</h1>
        </div>
        <a href="{{ route('admin.hero-slides.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">&larr; Kembali</a>
    </div>

    <form
        action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="max-w-2xl border border-line bg-white p-6 space-y-6"
    >
        @csrf
        @if($slide->exists)
            @method('PUT')
        @endif

        {{-- Mode Teks --}}
        <div class="border border-line bg-[#FAF9F6] p-4 space-y-3">
            <label class="flex items-start gap-2.5 cursor-pointer">
                <input
                    type="checkbox"
                    name="show_text"
                    value="1"
                    {{ old('show_text', $slide->show_text) ? 'checked' : '' }}
                    class="accent-[#C4522A] mt-0.5"
                    id="toggle-show-text"
                >
                <div>
                    <span class="font-medium text-sm text-ink">Tampilkan Teks Judul & Tombol di Atas Media</span>
                    <p class="text-xs text-muted">
                        Bila tidak dicentang, teks dan tombol akan disembunyikan (cocok jika gambar/poster banner sudah memiliki tulisan promosi sendiri).
                    </p>
                </div>
            </label>
        </div>

        <div id="text-fields" class="space-y-4">
            <div>
                <label for="title" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Judul Promosi</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $slide->title) }}"
                    placeholder="Mis. Greatness Is Never Out of Reach atau Promo Spesial Kaos"
                    class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink"
                >
                @error('title') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="subtitle" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Sub-judul / Keterangan Singkat</label>
                <textarea
                    id="subtitle"
                    name="subtitle"
                    rows="2"
                    placeholder="Keterangan singkat promo atau koleksi pakaian..."
                    class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink"
                >{{ old('subtitle', $slide->subtitle) }}</textarea>
                @error('subtitle') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="cta_text" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Teks Tombol CTA</label>
                    <input
                        type="text"
                        id="cta_text"
                        name="cta_text"
                        value="{{ old('cta_text', $slide->cta_text) }}"
                        placeholder="Mis. Belanja Sekarang / Lihat Promo"
                        class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink"
                    >
                </div>
                <div>
                    <label for="cta_url" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Tautan Tombol (URL / Anchor)</label>
                    <input
                        type="text"
                        id="cta_url"
                        name="cta_url"
                        value="{{ old('cta_url', $slide->cta_url) }}"
                        placeholder="Mis. #katalog atau /produk/slug-baju"
                        class="w-full border border-line bg-paper px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink"
                    >
                </div>
            </div>
        </div>

        {{-- Upload Foto --}}
        <div class="border-t border-line pt-5 space-y-4">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h3 class="font-mono text-xs uppercase tracking-widest text-[#C4522A]">Media Foto Banner</h3>
                <span class="font-mono text-[11px] bg-ink/5 border border-line px-2 py-0.5 text-muted">
                    Rasio Ideal: <strong>16:9</strong> (1920 &times; 1080 px) atau <strong>21:9</strong> (2560 &times; 1080 px)
                </span>
            </div>
            <p class="text-xs text-muted leading-relaxed">
                Ukuran paling pas dan tajam adalah <strong>1920 &times; 1080 px</strong> (Full HD). Gambar akan disesuaikan otomatis secara proporsional (object-cover) sehingga tidak melar ataupun gepeng, dan otomatis dikonversi ke WebP.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Upload Foto Banner</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full border border-line px-3 py-2 text-xs font-mono">
                    @error('image_file') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Atau URL / Path Foto</label>
                    <input
                        type="text"
                        name="image_url"
                        value="{{ old('image_url', $slide->image_url) }}"
                        placeholder="/storage/hero/... atau https://..."
                        class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink"
                    >
                </div>
            </div>

            @if($slide->image_url)
                <div class="mt-2">
                    <p class="font-mono text-[10px] text-muted mb-1">Foto Saat Ini:</p>
                    <img src="{{ $slide->image_url }}" alt="" class="h-24 w-auto object-cover border border-line">
                </div>
            @endif
        </div>

        {{-- Upload Video --}}
        <div class="border-t border-line pt-5 space-y-4">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <h3 class="font-mono text-xs uppercase tracking-widest text-[#C4522A]">Media Video Iklan Pendek (Opsional)</h3>
                <span class="font-mono text-[11px] bg-ink/5 border border-line px-2 py-0.5 text-muted">
                    Rasio Ideal: <strong>16:9</strong> (1920 &times; 1080 px) &bull; Format MP4 / WebM
                </span>
            </div>
            <p class="text-xs text-muted leading-relaxed">
                Ukuran video rekomendasi: <strong>1920 &times; 1080 px</strong> (Landscape 16:9) atau minimal <strong>1280 &times; 720 px</strong>. Durasi ideal 5–15 detik, maks 40MB. Video akan diputar otomatis tanpa suara secara berulang (loop) di latar belakang hero.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Upload File Video (Maks 40MB)</label>
                    <input type="file" name="video_file" accept="video/mp4,video/webm,video/quicktime,video/*" class="w-full border border-line px-3 py-2 text-xs font-mono">
                    @error('video_file') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Atau URL Video</label>
                    <input
                        type="text"
                        name="video_url"
                        value="{{ old('video_url', $slide->video_url) }}"
                        placeholder="/storage/videos/... atau https://..."
                        class="w-full border border-line px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink"
                    >
                </div>
            </div>

            @if($slide->video_url)
                <div class="mt-2">
                    <p class="font-mono text-[10px] text-muted mb-1">Video Saat Ini:</p>
                    <video src="{{ $slide->video_url }}" class="h-24 w-auto object-cover border border-line" controls muted></video>
                </div>
            @endif
        </div>

        {{-- Pengaturan Urutan & Status --}}
        <div class="border-t border-line pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
            <div>
                <label for="sort_order" class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Urutan Tampil</label>
                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    min="0"
                    max="999"
                    value="{{ old('sort_order', $slide->sort_order ?? 0) }}"
                    class="w-32 border border-line bg-paper px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink"
                >
            </div>
            <div class="pt-4">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $slide->is_active) ? 'checked' : '' }}
                        class="accent-[#C4522A]"
                    >
                    <span class="text-sm font-medium text-ink">Slide Aktif di Halaman Depan</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-line flex items-center gap-3">
            <button type="submit" class="bg-ink text-paper px-6 py-2.5 font-mono text-xs uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer">
                {{ $slide->exists ? 'Simpan Perubahan' : 'Simpan Slide Promosi' }}
            </button>
            <a href="{{ route('admin.hero-slides.index') }}" class="font-mono text-xs uppercase tracking-wider text-muted hover:text-ink">Batal</a>
        </div>
    </form>
@endsection
