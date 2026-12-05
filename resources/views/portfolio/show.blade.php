@extends('layouts.app')

@section('title', $project->title . ' — ' . ($profile->full_name ?? 'Portofolio'))

@section('content')
    <article>
        <!-- Tombol Kembali -->
        <div>
            <a href="{{ route('portfolio.projects') }}"
               class="inline-flex items-center gap-2 rounded-lg border-2 border-neutral-700 bg-neutral-900/80 px-3.5 py-1.5 font-mono text-xs text-neutral-300 transition hover:border-neutral-700 hover:text-white">
                <span>←</span>
                <span>All projects</span>
            </a>
        </div>

        <!-- Judul Proyek & Tombol Live Preview -->
        <div class="mt-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h1 class="font-mono text-3xl font-bold tracking-tight text-white sm:text-5xl">
                {{ $project->title }}
            </h1>

            <div class="flex shrink-0 items-center gap-3 font-mono text-xs">
                @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer"
                       class="rounded-lg border-2 border-emerald-500/50 bg-emerald-500/10 px-4 py-2 font-medium text-emerald-400 transition hover:border-emerald-400 hover:bg-emerald-500/20">
                        Live Preview
                    </a>
                @endif
                @if($project->repo_url)
                    <a href="{{ $project->repo_url }}" target="_blank" rel="noopener noreferrer"
                       class="rounded-lg border-2 border-neutral-700 bg-neutral-900 px-4 py-2 text-neutral-300 transition hover:border-neutral-600 hover:text-white">
                        Source Code ↗
                    </a>
                @endif
            </div>
        </div>

        <!-- Deskripsi Proyek -->
        <div class="mt-5 max-w-3xl font-mono text-xs leading-relaxed text-neutral-400 sm:text-sm whitespace-pre-line">
            {{ $project->description }}
        </div>

        <!-- Kotak Metadata (Year | Service | Tool) -->
        <div class="mt-8 inline-grid grid-cols-1 divide-y divide-dashed divide-neutral-800 rounded-2xl border-2 border-neutral-700/80 bg-[#121212] font-mono sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-4">
                <div class="text-xs text-neutral-500">Year</div>
                <div class="mt-1 text-sm font-semibold text-white">{{ $project->year ?? $project->created_at?->format('Y') ?? '2026' }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-xs text-neutral-500">Service</div>
                <div class="mt-1 text-sm font-semibold text-white">{{ $project->category }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-xs text-neutral-500">Tool</div>
                <div class="mt-1 text-sm font-semibold text-white">
                    {{ is_array($project->tech_stack) && count($project->tech_stack) > 0 ? implode(' & ', $project->tech_stack) : '-' }}
                </div>
            </div>
        </div>

        <div class="my-10 border-t-2 border-dashed border-neutral-700"></div>

        <!-- Tumpukan Gambar Penuh Tanpa Terpotong (Thumbnail + Galeri Tambahan) -->
        <div class="space-y-8">
            @if($project->thumbnail)
                <div class="overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900/40 p-2 sm:p-4">
                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                         alt="{{ $project->title }}"
                         class="mx-auto h-auto w-full rounded-xl object-contain">
                </div>
            @endif

            @if(is_array($project->gallery) && count($project->gallery) > 0)
                @foreach($project->gallery as $photo)
                    <div class="overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900/40 p-2 sm:p-4">
                        <img src="{{ asset('storage/' . $photo) }}"
                             alt="Screenshot {{ $project->title }}"
                             class="mx-auto h-auto w-full rounded-xl object-contain">
                    </div>
                @endforeach
            @endif
        </div>
    </article>

    <!-- View More Projects (3 Kartu Sejajar) -->
    @if($otherProjects->isNotEmpty())
        <section class="mt-16 border-t-2 border-dashed border-neutral-700 pt-12">
            <div class="mb-6 flex items-center justify-between font-mono">
                <h2 class="text-xl font-bold text-white">View More Projects</h2>
                <a href="{{ route('portfolio.projects') }}"
                   class="rounded-lg border-2 border-emerald-500/40 bg-emerald-500/5 px-3.5 py-1.5 text-xs text-emerald-400 transition hover:border-emerald-400">
                    All Projects
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                @foreach($otherProjects as $other)
                    <a href="{{ route('portfolio.show', $other->slug) }}"
                       class="group relative block overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900 transition hover:border-neutral-600">
                        <div class="flex aspect-[16/10] w-full items-center justify-center bg-neutral-950 p-2 pb-12">
                            @if($other->thumbnail)
                                <img src="{{ asset('storage/' . $other->thumbnail) }}" alt="{{ $other->title }}"
                                     class="max-h-full max-w-full rounded object-contain transition duration-300 group-hover:scale-[1.03]">
                            @endif
                        </div>

                        <div class="absolute inset-x-2 bottom-2 flex items-center justify-between rounded-lg border-2 border-neutral-700/90 bg-[#111111]/95 px-3 py-2 font-mono text-xs">
                            <span class="truncate font-semibold text-white group-hover:text-emerald-400">{{ $other->title }}</span>
                            <span class="shrink-0 text-[11px] text-neutral-400">{{ $other->category }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection