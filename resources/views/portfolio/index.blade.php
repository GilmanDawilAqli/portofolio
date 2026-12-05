@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="pb-14">
        <div class="mb-6 inline-flex items-center gap-2 rounded-lg border-2 border-neutral-700 bg-neutral-900/80 px-3 py-1.5 font-mono text-xs text-neutral-300">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            Available to work
        </div>

        <h1 class="font-mono text-3xl font-bold tracking-tight sm:text-5xl leading-[1.2]">
            <span class="block text-emerald-400">Hey, I'm {{ explode(' ', $profile->full_name ?? 'Gilman')[0] }}.</span>
            <span class="mt-2 block text-white">{{ $profile->headline ?? 'A Full-Stack Web Developer.' }}</span>
        </h1>

        <p class="mt-6 max-w-2xl font-mono text-sm leading-relaxed text-neutral-400 sm:text-base">
            {{ $profile->bio ?? 'Mahasiswa Ilmu Komputer yang berfokus pada pengembangan aplikasi web berbasis Laravel, Tailwind CSS, dan arsitektur basis data.' }}
        </p>

        <div class="mt-8 flex flex-wrap items-center gap-3 font-mono text-xs sm:text-sm">
            <a href="{{ route('portfolio.projects') }}"
               class="rounded-lg bg-emerald-400 px-5 py-2.5 font-semibold text-neutral-950 transition hover:bg-emerald-300">
                Explore Projects
            </a>
            <a href="{{ route('portfolio.about') }}"
               class="rounded-lg border-2 border-emerald-500/40 bg-emerald-500/5 px-5 py-2.5 text-emerald-400 transition hover:border-emerald-400 hover:bg-emerald-500/10">
                About Me
            </a>
        </div>
    </section>

    <!-- Main Programming Skill -->
    <section class="border-t-2 border-dashed border-neutral-700 py-12">
        <h2 class="font-mono text-xl font-semibold text-white">Main Programming Skill</h2>
        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-4">
            @foreach($mainSkills as $skill)
                <div class="group flex cursor-default items-center gap-3.5">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border-2 border-dashed border-neutral-700 bg-neutral-900/90 p-2.5 transition duration-200 group-hover:border-emerald-400 group-hover:bg-emerald-500/10">
                        <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}"
                            class="h-full w-full object-contain transition duration-200 group-hover:scale-105">
                    </div>
                    <div>
                        <div class="font-mono text-sm font-semibold text-white transition duration-200 group-hover:text-emerald-400">
                            {{ $skill->name }}
                        </div>
                        <div class="font-mono text-xs text-neutral-400">
                            {{ $skill->subtitle }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Additional Skill -->
    <section class="border-t-2 border-dashed border-neutral-700 py-12">
        <h2 class="font-mono text-xl font-semibold text-white">Additional Skill</h2>
        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-4">
            @foreach($additionalSkills as $skill)
                <div class="group flex cursor-default items-center gap-3.5">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border-2 border-dashed border-neutral-700 bg-neutral-900/90 p-2.5 transition duration-200 group-hover:border-emerald-400 group-hover:bg-emerald-500/10">
                        <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}"
                            class="h-full w-full object-contain transition duration-200 group-hover:scale-105">
                    </div>
                    <div>
                        <div class="font-mono text-sm font-semibold text-white transition duration-200 group-hover:text-emerald-400">
                            {{ $skill->name }}
                        </div>
                        <div class="font-mono text-xs text-neutral-400">
                            {{ $skill->subtitle }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Preview 3 Proyek Pilihan -->
    <section class="border-t-2 border-dashed border-neutral-700 pt-12">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="font-mono text-xl font-semibold text-white">Selected Projects</h2>
                <p class="mt-1 text-xs text-neutral-400">Preview project</p>
            </div>
            <a href="{{ route('portfolio.projects') }}" class="font-mono text-xs text-emerald-400 hover:underline">
                View All Projects →
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach($projects as $project)
                <a href="{{ route('portfolio.show', $project->slug) }}"
                   class="group flex flex-col justify-between overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 transition hover:border-neutral-700">
                    <div class="flex aspect-video w-full items-center justify-center bg-neutral-950 p-3">
                        @if($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                                 class="max-h-full max-w-full rounded object-contain transition duration-300 group-hover:scale-[1.03]">
                        @endif
                    </div>
                    <div class="border-t-2 border-neutral-700/80 bg-neutral-950/90 px-4 py-3 flex items-center justify-between gap-2">
                        <span class="truncate font-mono text-xs font-semibold text-white group-hover:text-emerald-400">{{ $project->title }}</span>
                        <span class="shrink-0 font-mono text-[11px] text-neutral-400">{{ $project->category }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection