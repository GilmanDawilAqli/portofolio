<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-950 text-neutral-200 antialiased">

    <header class="border-b-2 border-neutral-700 bg-neutral-900/60 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-4">
            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('admin.projects.index') }}" class="font-semibold text-white">
                    Admin Dashboard
                </a>
                <nav class="flex flex-wrap items-center gap-2 text-sm">
                    <a href="{{ route('admin.projects.index') }}"
                       class="rounded-lg px-3 py-1.5 transition {{ request()->routeIs('admin.projects.*') ? 'border-2 border-neutral-700 bg-neutral-800 text-white font-medium' : 'text-neutral-400 hover:text-white' }}">
                        Proyek
                    </a>
                    <a href="{{ route('admin.experiences.index') }}"
                       class="rounded-lg px-3 py-1.5 transition {{ request()->routeIs('admin.experiences.*') ? 'border-2 border-neutral-700 bg-neutral-800 text-white font-medium' : 'text-neutral-400 hover:text-white' }}">
                        Experience
                    </a>
                    <a href="{{ route('admin.skills.index') }}"
                       class="rounded-lg px-3 py-1.5 transition {{ request()->routeIs('admin.skills.*') ? 'border-2 border-neutral-700 bg-neutral-800 text-white font-medium' : 'text-neutral-400 hover:text-white' }}">
                        Skills
                    </a>
                    <a href="{{ route('admin.profile.edit') }}"
                       class="rounded-lg px-3 py-1.5 transition {{ request()->routeIs('admin.profile.*') ? 'border-2 border-neutral-700 bg-neutral-800 text-white font-medium' : 'text-neutral-400 hover:text-white' }}">
                        Data Diri
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('portfolio.index') }}" target="_blank"
                   class="text-sm text-neutral-400 transition hover:text-white">
                    Lihat Web Publik ↗
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border-2 border-neutral-700 bg-neutral-900 px-3 py-1.5 text-xs font-medium text-rose-400 transition hover:border-rose-500/50 hover:bg-rose-500/10">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-5xl px-6 py-10">
        @if(session('success'))
            <div class="mb-6 rounded-xl border-2 border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border-2 border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-400">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>