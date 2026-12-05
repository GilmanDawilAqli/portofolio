@extends('layouts.app')

@section('title', 'About Me — ' . ($profile->full_name ?? 'Portofolio'))

@section('content')
    <section>
        <!-- Header About Me -->
        <h1 class="font-mono text-3xl font-bold tracking-tight text-white sm:text-5xl">About Me</h1>

        <div class="mt-6">
            @if(!empty($profile?->cv_file))
                <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank"
                   class="inline-block rounded-lg bg-emerald-400 px-5 py-2.5 font-mono text-xs font-semibold text-neutral-950 transition hover:bg-emerald-300">
                    Preview CV
                </a>
            @elseif(!empty($profile?->email))
                <a href="mailto:{{ $profile->email }}"
                   class="inline-block rounded-lg bg-emerald-400 px-5 py-2.5 font-mono text-xs font-semibold text-neutral-950 transition hover:bg-emerald-300">
                    Contact Me
                </a>
            @endif
        </div>

        <div class="my-8 border-t-2 border-dashed border-neutral-700"></div>

        <!-- Based In | Years of Experience | Projects Completed -->
        <div class="grid grid-cols-1 divide-y-2 divide-dashed divide-neutral-700 rounded-2xl border-2 border-dashed border-neutral-700/80 bg-[#121212] font-mono sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-5 text-center">
                <div class="text-sm font-bold text-white">{{ $profile->location ?? 'Bandung, Indonesia' }}</div>
                <div class="mt-1 text-xs text-neutral-400">Based In</div>
            </div>
            <div class="px-6 py-5 text-center">
                <div class="text-sm font-bold text-white">{{ $profile->years_experience ?? '01' }}</div>
                <div class="mt-1 text-xs text-neutral-400">Years of Experience</div>
            </div>
            <div class="px-6 py-5 text-center">
                <div class="text-sm font-bold text-white">{{ $projectsCount }}</div>
                <div class="mt-1 text-xs text-neutral-400">Projects Completed</div>
            </div>
        </div>

        <!-- Bio & Foto Profil (2 Kolom) -->
        <div class="mt-12 grid grid-cols-1 items-start gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="font-mono text-xl font-bold text-white sm:text-2xl">
                    Hello! I'm {{ explode(' ', $profile->full_name ?? 'Gilman')[0] }},
                </h2>
                <div class="mt-4 space-y-4 font-mono text-xs leading-relaxed text-neutral-400 sm:text-sm whitespace-pre-line">
                    {{ $profile->bio ?? 'Mahasiswa Ilmu Komputer yang berfokus pada pengembangan aplikasi web berbasis PHP, Laravel, Tailwind CSS, serta arsitektur basis data.' }}
                </div>

                <!-- Tautan Kontak & Sosial -->
                <div class="mt-6 flex flex-wrap items-center gap-3 font-mono text-xs">
                    @if(!empty($profile?->email))
                        <a href="mailto:{{ $profile->email }}"
                           class="rounded-lg border-2 border-neutral-700 bg-neutral-900 px-4 py-2 text-neutral-200 transition hover:border-emerald-400 hover:text-emerald-400">
                            {{ $profile->email }}
                        </a>
                    @endif
                    @if(!empty($profile?->github_url))
                        <a href="{{ $profile->github_url }}" target="_blank"
                           class="rounded-lg border-2 border-dashed border-neutral-700 bg-neutral-900/50 px-4 py-2 text-neutral-400 transition hover:text-white">
                            GitHub ↗
                        </a>
                    @endif
                    @if(!empty($profile?->linkedin_url))
                        <a href="{{ $profile->linkedin_url }}" target="_blank"
                           class="rounded-lg border-2 border-dashed border-neutral-700 bg-neutral-900/50 px-4 py-2 text-neutral-400 transition hover:text-white">
                            LinkedIn ↗
                        </a>
                    @endif
                </div>
            </div>

            <!-- Bingkai Foto Profil Kanan -->
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900">
                    @if(!empty($profile?->avatar))
                        <img src="{{ asset('storage/' . $profile->avatar) }}" alt="{{ $profile->full_name }}"
                             class="aspect-[4/3] w-full object-cover">
                    @else
                        <div class="flex aspect-[4/3] w-full items-center justify-center bg-neutral-900 font-mono text-xs text-neutral-500">
                            Upload foto profil di Admin → Data Diri
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Work Experience (Persis Referensi) -->
        @if($experiences->isNotEmpty())
            <div class="mt-16 border-t-2 border-dashed border-neutral-700 pt-12">
                <h2 class="font-mono text-2xl font-bold text-white">Work Experience</h2>

                <div class="mt-6 divide-y-2 divide-dashed divide-neutral-700">
                    @foreach($experiences as $exp)
                        <div class="grid grid-cols-1 gap-4 py-7 md:grid-cols-12 md:gap-8">
                            <!-- Kolom Kiri: Nama Perusahaan | Periode & Role -->
                            <div class="md:col-span-5 font-mono">
                                <div class="text-xs text-neutral-400">
                                    <span>{{ $exp->company }}</span>
                                    <span class="mx-2 text-neutral-600">|</span>
                                    <span>{{ $exp->period }}</span>
                                </div>
                                <h3 class="mt-2 text-sm font-bold text-white sm:text-base">
                                    {{ $exp->role }}
                                </h3>
                            </div>

                            <!-- Kolom Kanan: Deskripsi Kontribusi -->
                            <div class="md:col-span-7 font-mono text-xs leading-relaxed text-neutral-400 sm:text-sm whitespace-pre-line">
                                {{ $exp->description }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Main Programming Skill -->
        <section class="border-t-2 border-dashed border-neutral-700 py-12">
            <h2 class="font-mono text-xl font-semibold text-white">Main Programming Skill</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-4">
                @foreach($mainSkills as $skill)
                    <div class="group flex cursor-default items-center gap-3.5">
                        <div class="flex h-13 w-13 shrink-0 items-center justify-center rounded-xl border-2 border-dashed border-neutral-700 bg-neutral-900/90 p-2.5 transition duration-200 group-hover:border-emerald-400 group-hover:bg-emerald-500/10">
                            <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}"
                                class="h-9 w-9 object-contain transition duration-200 group-hover:scale-105">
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
                        <div class="flex h-13 w-13 shrink-0 items-center justify-center rounded-xl border-2 border-dashed border-neutral-700 bg-neutral-900/90 p-2.5 transition duration-200 group-hover:border-emerald-400 group-hover:bg-emerald-500/10">
                            <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}"
                                class="h-9 w-9 object-contain transition duration-200 group-hover:scale-105">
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
    </section>
@endsection