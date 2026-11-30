<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — HIMSTIQA</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4F3EF] text-[#1A1714] flex flex-col lg:flex-row">
    <aside class="w-full lg:w-64 bg-[#181614] text-[#F4F3EF] shrink-0 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/10">
        <div>
            <div class="px-6 py-5 border-b border-white/10 flex items-center gap-3">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo HIMSTIQA" class="h-8 w-auto object-contain bg-white/10 p-1 rounded-sm">
                <div>
                    <p class="font-display italic text-2xl tracking-tight text-white">HIMSTIQA</p>
                    <p class="font-mono text-[10px] uppercase tracking-widest text-white/55">Superadmin Panel</p>
                </div>
            </div>

            <nav class="p-3 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Ringkasan
                </a>
                <a href="{{ route('admin.products.index') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Produk & Stok
                </a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Jenis Baju
                </a>
                <a href="{{ route('admin.preorder.index') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.preorder.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Pre-Order (PO)
                </a>
                <a href="{{ route('admin.hero-slides.index') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.hero-slides.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Slide Promosi Hero
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Pesanan
                </a>
                <a href="{{ route('admin.profit.index') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.profit.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Kalkulator Harga
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="block px-3.5 py-2.5 font-mono text-xs uppercase tracking-wider rounded-sm transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#C4522A] text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                    Pengaturan Toko
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/10 space-y-3">
            <a href="{{ route('storefront.index') }}" target="_blank" class="block text-center border border-white/25 px-3 py-2 font-mono text-xs uppercase tracking-wider text-white/85 hover:bg-white hover:text-[#181614] transition-colors">
                Buka Etalase &nearr;
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 font-mono text-xs uppercase tracking-wider text-white/60 hover:text-[#F6B8A3] cursor-pointer">
                    Keluar ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0 p-6 lg:p-10">
        @if(session('success'))
            <div class="mb-6 border-l-2 border-[#1C5D3B] bg-[#1C5D3B]/10 text-[#1C5D3B] px-4 py-3 text-sm flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-mono text-xs underline cursor-pointer">Tutup</button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 border-l-2 border-[#C4522A] bg-[#C4522A]/10 text-[#C4522A] px-4 py-3 text-sm flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-mono text-xs underline cursor-pointer">Tutup</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 border-l-2 border-[#C4522A] bg-[#C4522A]/10 text-[#C4522A] px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Custom Delete Confirmation Modal --}}
    <div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div id="confirm-backdrop" class="absolute inset-0 bg-[#181614]/70 backdrop-blur-[2px]"></div>
        <div class="relative w-full max-w-md bg-white border border-[#D6CCBA] shadow-2xl p-6 space-y-5">
            <div class="space-y-1.5">
                <p class="font-mono text-[10px] uppercase tracking-widest text-[#C4522A]">Konfirmasi Hapus</p>
                <h3 id="confirm-message" class="font-serif text-2xl text-[#1A1714] leading-snug">Apakah Anda yakin ingin menghapus item ini?</h3>
                <p class="text-xs text-[#7A7066]">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#D6CCBA]">
                <button
                    type="button"
                    id="confirm-cancel"
                    class="border border-[#D6CCBA] px-4 py-2 font-mono text-xs uppercase tracking-wider text-[#7A7066] hover:border-[#1A1714] hover:text-[#1A1714] transition-colors cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="button"
                    id="confirm-submit"
                    class="inline-flex items-center gap-2 bg-[#C4522A] text-white px-5 py-2 font-mono text-xs uppercase tracking-wider hover:bg-[#1A1714] transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <svg id="confirm-spinner" class="hidden animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span id="confirm-submit-text">Ya, Hapus</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('confirm-modal');
            const backdrop = document.getElementById('confirm-backdrop');
            const msgEl = document.getElementById('confirm-message');
            const cancelBtn = document.getElementById('confirm-cancel');
            const submitBtn = document.getElementById('confirm-submit');
            const submitText = document.getElementById('confirm-submit-text');
            const spinner = document.getElementById('confirm-spinner');
            let pendingForm = null;
            let isSubmitting = false;

            function openConfirm(form, message) {
                pendingForm = form;
                isSubmitting = false;
                msgEl.textContent = message || 'Apakah Anda yakin ingin menghapus item ini?';
                submitBtn.disabled = false;
                cancelBtn.disabled = false;
                spinner.classList.add('hidden');
                submitText.textContent = 'Ya, Hapus';
                modal.classList.remove('hidden');
            }

            function closeConfirm() {
                if (isSubmitting) return;
                modal.classList.add('hidden');
                pendingForm = null;
            }

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (form && form.dataset && form.dataset.confirm) {
                    e.preventDefault();
                    openConfirm(form, form.dataset.confirm);
                }
            });

            submitBtn.addEventListener('click', function () {
                if (!pendingForm || isSubmitting) return;
                isSubmitting = true;
                submitBtn.disabled = true;
                cancelBtn.disabled = true;
                spinner.classList.remove('hidden');
                submitText.textContent = 'Menghapus...';
                pendingForm.submit();
            });

            cancelBtn.addEventListener('click', closeConfirm);
            backdrop.addEventListener('click', closeConfirm);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeConfirm();
                }
            });
        })();
    </script>
</body>
</html>
