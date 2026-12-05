@extends('admin.layout')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.skills.index') }}" class="text-sm text-neutral-400 hover:text-white">
            ← Kembali ke Daftar Skills
        </a>
        <h1 class="mt-2 text-2xl font-bold text-white">Edit Skill: {{ $skill->name }}</h1>
    </div>

    <form action="{{ route('admin.skills.update', $skill) }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 p-6 md:p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Nama Skill *</label>
                <input type="text" name="name" value="{{ old('name', $skill->name) }}" required
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Sub-label *</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $skill->subtitle) }}" required
                       placeholder="Contoh: Backend Framework / Vector Design"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Kategori Skill *</label>
                <select name="group"
                        class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
                    <option value="main" {{ old('group', $skill->group) === 'main' ? 'selected' : '' }}>
                        Main Programming Skill
                    </option>
                    <option value="additional" {{ old('group', $skill->group) === 'additional' ? 'selected' : '' }}>
                        Additional Skill
                    </option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Urutan Tampil (Angka kecil tampil lebih dulu)</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Ganti Ikon SVG/PNG (Biarkan kosong jika tidak diubah)</label>
            <input type="file" name="icon" accept=".svg,image/*"
                   class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">

            @if($skill->icon)
                <div class="mt-3 flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border-2 border-neutral-700 bg-neutral-950 p-2">
                        <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->name }}" class="h-full w-full object-contain">
                    </div>
                    <span class="text-xs text-neutral-400">Ikon saat ini</span>
                </div>
            @endif
        </div>

        <div class="border-t-2 border-neutral-700 pt-6">
            <button type="submit"
                    class="rounded-lg bg-white px-6 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
                Simpan Perubahan Skill
            </button>
        </div>
    </form>
@endsection