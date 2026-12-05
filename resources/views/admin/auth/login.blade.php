<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-neutral-950 px-6 text-neutral-200 antialiased">

    <div class="w-full max-w-sm">
        <div class="mb-8 text-center">
            <a href="{{ route('portfolio.index') }}" class="text-sm font-medium text-neutral-500 transition hover:text-neutral-300">
                ← Kembali ke Portofolio
            </a>
            <h1 class="mt-4 text-2xl font-bold tracking-tight text-white">Akses Admin</h1>
            <p class="mt-1.5 text-sm text-neutral-400">Masukkan kata sandi untuk mengelola konten.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-xl border-2 border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-xl border-2 border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-400">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST"
              class="space-y-5 rounded-2xl border-2 border-neutral-800 bg-neutral-900/40 p-6">
            @csrf

            <div>
                <label for="password" class="mb-2 block text-xs font-medium uppercase tracking-wider text-neutral-400">
                    Kata Sandi Admin
                </label>
                <input type="password" id="password" name="password" required autofocus
                       placeholder="••••••••••••"
                       class="w-full rounded-lg border-2 border-neutral-800 bg-neutral-950 px-4 py-2.5 text-sm text-white placeholder-neutral-600 focus:border-neutral-600 focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
                Masuk Dashboard
            </button>
        </form>
    </div>

</body>
</html>