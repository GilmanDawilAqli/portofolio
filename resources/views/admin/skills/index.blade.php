@extends('admin.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Kelola Tech Stack & Skills</h1>
        <p class="mt-1 text-sm text-neutral-400">Unggah ikon SVG atau PNG transparan untuk Main Programming Skill & Additional Skill.</p>
    </div>

    <!-- Form Tambah Skill -->
    <form action="{{ route('admin.skills.store') }}" method="POST" enctype="multipart/form-data"
          class="mb-8 grid grid-cols-1 gap-4 rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 p-6 md:grid-cols-5">
        @csrf
        <div>
            <label class="mb-1.5 block text-xs text-neutral-400">Nama Skill *</label>
            <input type="text" name="name" required placeholder="Laravel / Illustrator"
                   class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-white">
        </div>
        <div>
            <label class="mb-1.5 block text-xs text-neutral-400">Sub-label *</label>
            <input type="text" name="subtitle" required placeholder="Backend Framework"
                   class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-white">
        </div>
        <div>
            <label class="mb-1.5 block text-xs text-neutral-400">Kategori *</label>
            <select name="group" class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-white">
                <option value="main">Main Programming Skill</option>
                <option value="additional">Additional Skill</option>
            </select>
        </div>
        <div>
            <label class="mb-1.5 block text-xs text-neutral-400">Ikon (SVG/PNG) *</label>
            <input type="file" name="icon" required accept=".svg,image/*"
                   class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-2 py-1.5 text-xs text-neutral-400">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full rounded-lg bg-white px-4 py-2 text-sm font-medium text-neutral-950 hover:bg-neutral-200">
                + Tambah
            </button>
        </div>
    </form>

    <!-- Daftar Skill -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
        @foreach($skills as $skill)
            <div class="flex items-center justify-between rounded-xl border-2 border-neutral-700 bg-neutral-900/40 p-4">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg border-2 border-neutral-700 bg-neutral-950 p-2">
                        <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}" class="h-full w-full object-contain">
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-white">{{ $skill->name }}</div>
                        <div class="text-xs text-neutral-400">{{ $skill->subtitle }}</div>
                        <span class="mt-1 inline-block rounded bg-neutral-800 px-1.5 py-0.5 text-[10px] text-neutral-300">
                            {{ $skill->group === 'main' ? 'Main Programming' : 'Additional' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.skills.edit', $skill) }}"
                    class="text-xs text-neutral-300 transition hover:text-white">
                        Edit
                    </a>
                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Hapus skill ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection