<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name', 'HIMSTIQA') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-warm flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('storefront.index') }}" class="inline-flex items-center gap-2.5 font-display italic text-3xl text-ink hover:text-terracotta transition-colors">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo HIMSTIQA" class="h-8 w-auto object-contain">
                <span>{{ config('app.name', 'Himstiqa') }}</span>
            </a>
            <p class="font-mono text-[10px] uppercase tracking-widest text-muted mt-1">Masuk ke akun Anda</p>
        </div>

        @if(session('error'))
            <div class="border-l-2 border-terracotta bg-terracotta/5 text-terracotta px-4 py-3 text-sm mb-5">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-cream border border-parch p-8 space-y-5">
            @if($errors->any())
                <div class="border-l-2 border-terracotta bg-terracotta/5 text-terracotta px-4 py-3 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-widest text-muted mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full border border-parch bg-warm px-3.5 py-2.5 text-sm focus:outline-none focus:border-terracotta transition-colors">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-widest text-muted mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required
                           class="w-full border border-parch bg-warm px-3.5 py-2.5 text-sm focus:outline-none focus:border-terracotta transition-colors">
                </div>
                <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="accent-terracotta">
                    <span>Ingat saya</span>
                </label>
                <button type="submit" class="w-full btn-primary text-center py-3.5 cursor-pointer">
                    Masuk →
                </button>
            </form>

            <div class="border-t border-parch pt-4 text-center">
                <p class="text-xs text-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-terracotta hover:underline font-medium">Daftar di sini</a>
                </p>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('storefront.index') }}" class="font-mono text-[10px] uppercase tracking-wider text-muted hover:text-ink">← Kembali ke Katalog</a>
        </div>
    </div>
</body>
</html>
