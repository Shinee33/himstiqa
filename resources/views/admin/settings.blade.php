@extends('layouts.admin')

@section('title', 'Pengaturan Toko')

@section('content')
    <div class="mb-6 border-b border-line pb-4">
        <p class="font-mono text-xs uppercase tracking-widest text-muted">Konfigurasi Etalase</p>
        <h1 class="font-serif text-4xl">Pengaturan Toko</h1>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-3xl border border-line bg-white p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Nama Toko *</label>
                <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? '') }}" required class="w-full border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Tagline</label>
                <input type="text" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline'] ?? '') }}" class="w-full border border-line px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Pita Pengumuman Atas</label>
            <input type="text" name="announcement_text" value="{{ old('announcement_text', $settings['announcement_text'] ?? '') }}" class="w-full border border-line px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Judul Hero Halaman Depan *</label>
            <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required class="w-full border border-line px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Subjudul Hero</label>
            <textarea name="hero_subtitle" rows="3" class="w-full border border-line px-3 py-2 text-sm">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Teks Tombol Hero *</label>
                <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $settings['hero_cta_text'] ?? 'Lihat Katalog') }}" required class="w-full border border-line px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Ongkir Flat (Rp) *</label>
                <input type="number" name="shipping_flat_rate" value="{{ old('shipping_flat_rate', $settings['shipping_flat_rate'] ?? 25000) }}" min="0" required class="w-full border border-line px-3 py-2 text-sm font-mono">
            </div>
        </div>

        {{-- Kontak yang Bisa Dihubungi --}}
        <div class="border border-line bg-white p-5 space-y-4">
            <h3 class="font-mono text-xs uppercase tracking-wider text-ink font-semibold">Kontak & Layanan Bantuan (Help)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">Nomor WhatsApp (628...)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" placeholder="6281234567890" class="w-full border border-line px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">Email Layanan</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" placeholder="care@himstiqa.com" class="w-full border border-line px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">No. Telepon / CS</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" placeholder="(022) 1234567 atau 0812..." class="w-full border border-line px-3 py-2 text-xs font-mono">
                </div>
            </div>
            <div>
                <label class="block font-mono text-[10px] uppercase text-muted mb-1">Lokasi Toko / Alamat Singkat</label>
                <input type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}" placeholder="Bandung, Jawa Barat, Indonesia" class="w-full border border-line px-3 py-2 text-xs">
            </div>
        </div>

        {{-- Media Sosial --}}
        <div class="border border-line bg-white p-5 space-y-4">
            <h3 class="font-mono text-xs uppercase tracking-wider text-ink font-semibold">Media Sosial Toko (Social)</h3>
            <p class="text-xs text-muted">Isi username atau link sosial media resmi brand Anda (tampil di footer seperti gaya 3Second).</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">Instagram</label>
                    <div class="flex items-center border border-line">
                        <span class="bg-paper px-2.5 py-2 text-xs text-muted border-r border-line font-mono">@</span>
                        <input type="text" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}" placeholder="himstiqa" class="w-full px-3 py-2 text-xs focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">TikTok</label>
                    <div class="flex items-center border border-line">
                        <span class="bg-paper px-2.5 py-2 text-xs text-muted border-r border-line font-mono">@</span>
                        <input type="text" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}" placeholder="himstiqa" class="w-full px-3 py-2 text-xs focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">YouTube</label>
                    <div class="flex items-center border border-line">
                        <span class="bg-paper px-2.5 py-2 text-xs text-muted border-r border-line font-mono">@</span>
                        <input type="text" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}" placeholder="HimstiqaOfficial" class="w-full px-3 py-2 text-xs focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-muted mb-1">Facebook</label>
                    <input type="text" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}" placeholder="himstiqa.id" class="w-full border border-line px-3 py-2 text-xs">
                </div>
            </div>
        </div>

        {{-- Daftar Rekening Bank Dinamis --}}
        @php
            $rawJson = $settings['bank_accounts_json'] ?? null;
            $bankAccounts = [];
            if ($rawJson) {
                $bankAccounts = json_decode($rawJson, true) ?: [];
            }
            if (empty($bankAccounts) && !empty($settings['bank_account_info'])) {
                // Parsing format lama: "BCA 0123-456-789 a.n. Studio Karsa Nusantara"
                $lines = explode("\n", trim($settings['bank_account_info']));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!$line) continue;
                    $holder = '';
                    if (str_contains($line, 'a.n.')) {
                        $parts = explode('a.n.', $line, 2);
                        $line = trim($parts[0]);
                        $holder = trim($parts[1]);
                    }
                    $tokens = preg_split('/\s+/', $line, 2);
                    $bankAccounts[] = [
                        'bank_name' => $tokens[0] ?? 'Bank',
                        'account_number' => $tokens[1] ?? $line,
                        'account_holder' => $holder,
                    ];
                }
            }
        @endphp

        <div class="border border-line bg-paper p-5 sm:p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
                <div>
                    <h3 class="font-mono text-xs uppercase tracking-wider text-ink font-semibold">Rekening Bank & Pembayaran Transfer</h3>
                    <p class="text-xs text-muted mt-0.5">Tambah rekening bank atau e-wallet tujuan transfer pembeli.</p>
                </div>
                <button type="button" id="add-bank-btn" class="bg-ink text-paper px-3.5 py-2 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer inline-flex items-center gap-1.5 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Rekening
                </button>
            </div>

            <div id="bank-accounts-container" class="space-y-4">
                @forelse($bankAccounts as $index => $acc)
                    <div class="bank-row bg-white border border-line p-4 shadow-sm relative group">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-line/60">
                            <span class="font-mono text-[11px] uppercase tracking-wider text-muted font-medium bank-row-badge">
                                Rekening #{{ $loop->iteration }}
                            </span>
                            <button type="button" onclick="this.closest('.bank-row').remove()" class="text-xs font-mono text-accent hover:underline cursor-pointer inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                Hapus
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Nama Bank / E-Wallet</label>
                                <input type="text" name="bank_accounts[{{ $index }}][bank_name]" value="{{ $acc['bank_name'] ?? '' }}" placeholder="Mis. BCA, Mandiri, BRI, Dana" class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink font-medium">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Nomor Rekening</label>
                                <input type="text" name="bank_accounts[{{ $index }}][account_number]" value="{{ $acc['account_number'] ?? '' }}" placeholder="Mis. 0123-456-789" class="w-full border border-line bg-paper px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Atas Nama (a.n.)</label>
                                <input type="text" name="bank_accounts[{{ $index }}][account_holder]" value="{{ $acc['account_holder'] ?? '' }}" placeholder="Mis. Studio Himstiqa" class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bank-row bg-white border border-line p-4 shadow-sm relative group">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-line/60">
                            <span class="font-mono text-[11px] uppercase tracking-wider text-muted font-medium bank-row-badge">
                                Rekening #1
                            </span>
                            <button type="button" onclick="this.closest('.bank-row').remove()" class="text-xs font-mono text-accent hover:underline cursor-pointer inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                Hapus
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Nama Bank / E-Wallet</label>
                                <input type="text" name="bank_accounts[0][bank_name]" value="BCA" placeholder="Mis. BCA, Mandiri, BRI, Dana" class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink font-medium">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Nomor Rekening</label>
                                <input type="text" name="bank_accounts[0][account_number]" value="" placeholder="Mis. 0123-456-789" class="w-full border border-line bg-paper px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Atas Nama (a.n.)</label>
                                <input type="text" name="bank_accounts[0][account_holder]" value="" placeholder="Mis. Studio Himstiqa" class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink">
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <script>
            document.getElementById('add-bank-btn').addEventListener('click', function () {
                const container = document.getElementById('bank-accounts-container');
                const rows = container.querySelectorAll('.bank-row');
                const num = rows.length + 1;
                const idx = Date.now();
                const div = document.createElement('div');
                div.className = 'bank-row bg-white border border-line p-4 shadow-sm relative group';
                div.innerHTML = `
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-line/60">
                        <span class="font-mono text-[11px] uppercase tracking-wider text-muted font-medium bank-row-badge">
                            Rekening #${num}
                        </span>
                        <button type="button" onclick="this.closest('.bank-row').remove()" class="text-xs font-mono text-accent hover:underline cursor-pointer inline-flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            Hapus
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                            <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Nama Bank / E-Wallet</label>
                            <input type="text" name="bank_accounts[${idx}][bank_name]" placeholder="Mis. BCA, Mandiri, BRI, Dana" class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink font-medium">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Nomor Rekening</label>
                            <input type="text" name="bank_accounts[${idx}][account_number]" placeholder="Nomor rekening" class="w-full border border-line bg-paper px-3 py-2 text-sm font-mono focus:outline-none focus:border-ink">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase tracking-wider text-muted mb-1.5">Atas Nama (a.n.)</label>
                            <input type="text" name="bank_accounts[${idx}][account_holder]" placeholder="Nama pemilik" class="w-full border border-line bg-paper px-3 py-2 text-sm focus:outline-none focus:border-ink">
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        </script>

        <div>
            <label class="block font-mono text-xs uppercase tracking-wider text-muted mb-1.5">Catatan Footer / Alamat Bengkel</label>
            <input type="text" name="footer_note" value="{{ old('footer_note', $settings['footer_note'] ?? '') }}" class="w-full border border-line px-3 py-2 text-sm">
        </div>

        <div class="pt-4 border-t border-line flex justify-end">
            <button type="submit" class="bg-ink text-paper px-6 py-2.5 text-xs font-mono uppercase tracking-wider hover:bg-accent transition-colors cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>
@endsection
