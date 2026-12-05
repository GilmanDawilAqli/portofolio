<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($profile->full_name ?? 'Gilman Dawil Aqli') . ' — Portofolio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-neutral-200 antialiased selection:bg-emerald-400 selection:text-neutral-950">

    <!-- Navbar Mobile (Hanya muncul di layar kecil < lg) -->
    <header class="sticky top-0 z-50 flex items-center justify-between border-b border-neutral-700/80 bg-[#0a0a0a]/90 px-6 py-4 backdrop-blur-md lg:hidden">
        <a href="{{ route('portfolio.index') }}" class="font-mono text-sm font-semibold text-white">
            {{ $profile->full_name ?? 'Gilman Dawil Aqli' }}
        </a>
        <nav class="flex items-center gap-4 font-mono text-xs">
            <a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.index') ? 'text-emerald-400 font-semibold' : 'text-neutral-400' }}">Home</a>
            <a href="{{ route('portfolio.about') }}" class="{{ request()->routeIs('portfolio.about') ? 'text-emerald-400 font-semibold' : 'text-neutral-400' }}">About</a>
            <a href="{{ route('portfolio.projects') }}" class="{{ request()->routeIs('portfolio.projects', 'portfolio.show') ? 'text-emerald-400 font-semibold' : 'text-neutral-400' }}">Projects</a>
        </nav>
    </header>

    <div class="flex min-h-screen">

        <!-- Sidebar Khusus Desktop -->
        <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col lg:justify-between lg:border-r lg:border-neutral-700/80 lg:bg-[#0d0d0d] lg:p-6">
            <div>
                <!-- Identitas Profil -->
                <a href="{{ route('portfolio.index') }}" class="flex items-center gap-3.5 border-b border-dashed border-neutral-700 pb-6">
                    @if(!empty($profile?->avatar))
                        <img src="{{ asset('storage/' . $profile->avatar) }}" alt="{{ $profile->full_name }}"
                            class="h-11 w-11 shrink-0 rounded-xl border-2 border-neutral-700 object-cover">
                    @else
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border-2 border-neutral-700 bg-neutral-900 font-mono text-sm font-bold text-emerald-400">
                            {{ strtoupper(substr($profile->full_name ?? 'GD', 0, 2)) }}
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <div class="truncate font-mono text-sm font-semibold text-white">
                            {{ $profile->full_name ?? 'Gilman Dawil Aqli' }}
                        </div>
                        <div class="truncate text-xs text-neutral-400">
                            Web Developer
                        </div>
                    </div>
                </a>
                <!-- Menu Navigasi (Home, About, Projects) -->
                <nav class="mt-6 space-y-1.5 font-mono text-sm">
                    <a href="{{ route('portfolio.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('portfolio.index') ? 'border-2 border-neutral-700 bg-neutral-900/90 text-white' : 'text-neutral-400 hover:bg-neutral-900/40 hover:text-white' }}">
                        <span class="text-neutral-400">⌂</span>
                        <span>Home</span>
                    </a>

                    <a href="{{ route('portfolio.about') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('portfolio.about') ? 'border-2 border-neutral-700 bg-neutral-900/90 text-white' : 'text-neutral-400 hover:bg-neutral-900/40 hover:text-white' }}">
                        <span class="text-neutral-400">👤</span>
                        <span>About</span>
                    </a>

                    <a href="{{ route('portfolio.projects') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('portfolio.projects', 'portfolio.show') ? 'border-2 border-neutral-700 bg-neutral-900/90 text-white' : 'text-neutral-400 hover:bg-neutral-900/40 hover:text-white' }}">
                        <span class="text-neutral-400">▣</span>
                        <span>Projects</span>
                    </a>
                </nav>
            </div>

            <!-- Tautan Sosial di Bagian Bawah Sidebar -->
            <div class="border-t-2 border-neutral-700/80 pt-4 font-mono text-xs text-neutral-500">
                <div class="flex flex-wrap items-center gap-4">
                    @if(!empty($profile?->github_url))
                        <a href="{{ $profile->github_url }}" target="_blank" class="transition hover:text-white">GitHub ↗</a>
                    @endif
                    @if(!empty($profile?->linkedin_url))
                        <a href="{{ $profile->linkedin_url }}" target="_blank" class="transition hover:text-white">LinkedIn ↗</a>
                    @endif
                </div>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="w-full lg:pl-64">
            <div class="mx-auto max-w-5xl px-6 py-12 md:px-12 md:py-16">
                @yield('content')

                <footer class="mt-20 border-t-2 border-dashed border-neutral-700 pt-8 font-mono text-xs text-neutral-500">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <p>© {{ date('Y') }} {{ $profile->full_name ?? 'Gilman Dawil Aqli' }}.</p>
                        @if(!empty($profile?->email))
                            <a href="mailto:{{ $profile->email }}" class="text-neutral-300 transition hover:text-emerald-400">
                                {{ $profile->email }}
                            </a>
                        @endif
                    </div>
                </footer>
            </div>
        </main>

    </div>

</body>
</html>