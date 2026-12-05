@extends('layouts.app')

@section('title', 'My Project — ' . ($profile->full_name ?? 'Portofolio'))

@section('content')
    <section>
        <h1 class="font-mono text-3xl font-bold tracking-tight text-white sm:text-5xl">My Project</h1>
        <p class="mt-3 font-mono text-xs text-neutral-400 sm:text-sm">
            Here are some of the projects I've built and contributed to.
        </p>

        <!-- Search Projects -->
        <form action="{{ route('portfolio.projects') }}" method="GET" class="mt-6 max-w-sm">
            <div class="relative">
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Search Projects..."
                       class="w-full rounded-xl border-2 border-neutral-700 bg-[#141414] py-2.5 pl-4 pr-10 font-mono text-xs text-white placeholder-neutral-500 focus:border-neutral-600 focus:outline-none">
                <button type="submit" class="absolute inset-y-0 right-3.5 flex items-center text-neutral-500 transition hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                </button>
            </div>
        </form>

        <div class="my-8 border-t-2 border-dashed border-neutral-700"></div>

        @if($projects->isEmpty())
            <p class="font-mono text-sm text-neutral-500">Tidak ada proyek yang ditemukan.</p>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach($projects as $project)
                    <a href="{{ route('portfolio.show', $project->slug) }}"
                       class="group relative block overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900 transition hover:border-neutral-600">
                        <!-- Gambar Proyek Tanpa Terpotong -->
                        <div class="flex aspect-[16/10] w-full items-center justify-center bg-neutral-950 p-3 pb-14">
                            @if($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                                     class="max-h-full max-w-full rounded-lg object-contain transition duration-300 group-hover:scale-[1.02]">
                            @else
                                <span class="font-mono text-xs text-neutral-600">{{ $project->title }}</span>
                            @endif
                        </div>

                        <!-- Floating Bottom Label Bar (Persis Referensi) -->
                        <div class="absolute inset-x-2.5 bottom-2.5 flex items-center justify-between rounded-xl border-2 border-neutral-700/90 bg-[#111111]/95 px-4 py-2.5 font-mono backdrop-blur-sm">
                            <span class="truncate text-xs font-semibold text-white group-hover:text-emerald-400 transition sm:text-sm">
                                {{ $project->title }}
                            </span>
                            <span class="shrink-0 text-xs text-neutral-400">
                                {{ $project->category }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection