<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Superadmin — HIMSTIQA</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#141311] text-[#F4F3EF] flex items-center justify-center p-5">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center flex flex-col items-center">
            <img src="{{ asset('images/Logo.png') }}" alt="Logo HIMSTIQA" class="h-14 w-auto object-contain mb-3">
            <p class="font-mono text-[11px] uppercase tracking-[0.25em] text-[#B8993A] mb-2">Akses Terpisah</p>
            <h1 class="font-display italic text-4xl text-white">HIMSTIQA Superadmin</h1>
            <p class="text-xs text-[#A39E93] mt-1.5">Masuk untuk mengelola produk, Pre-Order, pesanan, dan kalkulasi harga.</p>
        </div>

        <div class="border border-white/15 bg-[#1E1C19] p-7 sm:p-8 space-y-5 shadow-2xl">
            @if($errors->any())
                <div class="border-l-2 border-[#C4522A] bg-[#C4522A]/15 text-[#F6B8A3] px-4 py-3 text-xs font-mono">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-[#C7C2B8] mb-1.5">Email Admin</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@himstiqa.local"
                        class="w-full border border-white/20 bg-[#141311] px-3.5 py-2.5 text-sm text-white placeholder:text-white/30 focus:outline-none focus:border-[#C4522A]"
                    >
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase tracking-wider text-[#C7C2B8] mb-1.5">Kata Sandi</label>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full border border-white/20 bg-[#141311] px-3.5 py-2.5 text-sm text-white placeholder:text-white/30 focus:outline-none focus:border-[#C4522A]"
                    >
                </div>
                <label class="flex items-center gap-2 text-xs text-[#A39E93] cursor-pointer">
                    <input type="checkbox" name="remember" class="accent-[#C4522A]">
                    <span>Ingat sesi ini</span>
                </label>

                <button type="submit" class="w-full bg-[#C4522A] text-white py-3 text-xs font-mono uppercase tracking-widest hover:bg-white hover:text-[#141311] transition-colors cursor-pointer">
                    Masuk ke Panel &rarr;
                </button>
            </form>
        </div>
    </div>
</body>
</html>
