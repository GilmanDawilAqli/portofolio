@extends('admin.layout')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-sm text-neutral-400 hover:text-white">
            ← Kembali ke Daftar
        </a>
        <h1 class="mt-2 text-2xl font-bold text-white">Edit Proyek: {{ $project->title }}</h1>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 p-6 md:p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Judul Proyek *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                    class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $project->category) }}" required
                    class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Tahun</label>
                <input type="text" name="year" value="{{ old('year', $project->year ?? date('Y')) }}"
                    placeholder="2026"
                    class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Deskripsi Lengkap *</label>
            <textarea name="description" rows="5" required
                      class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Ganti Thumbnail (Biarkan kosong jika tidak diubah)</label>
                <input type="file" name="thumbnail" accept="image/*"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">
                @if($project->thumbnail)
                    <div class="mt-3 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Current thumbnail"
                             class="h-14 w-24 rounded-lg border-2 border-neutral-700 object-cover">
                        <span class="text-xs text-neutral-500">Gambar saat ini</span>
                    </div>
                @endif
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">
                    Tambah Foto Galeri Baru (Bisa pilih lebih dari 1)
                </label>
                <input type="file" name="gallery[]" multiple accept="image/*"
                    class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">
            </div>

            @if(is_array($project->gallery) && count($project->gallery) > 0)
                <div>
                    <p class="mb-2 text-xs text-neutral-400">Foto Galeri Tersimpan ({{ count($project->gallery) }} foto):</p>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        @foreach($project->gallery as $img)
                            <div class="rounded-lg border-2 border-neutral-700 bg-neutral-950 p-2">
                                <img src="{{ asset('storage/' . $img) }}" class="h-24 w-full rounded bg-neutral-900 object-contain">
                                <label class="mt-2 flex items-center gap-2 text-xs text-rose-400 cursor-pointer">
                                    <input type="checkbox" name="remove_gallery[]" value="{{ $img }}">
                                    Hapus foto
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Tech Stack (Pisahkan dengan koma)</label>
                <input type="text" name="tech_stack"
                       value="{{ old('tech_stack', is_array($project->tech_stack) ? implode(', ', $project->tech_stack) : '') }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">URL Live Demo</label>
                <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">URL Repository GitHub</label>
                <input type="url" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <input type="checkbox" id="is_featured" name="is_featured" value="1"
                   {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-neutral-700 bg-neutral-950 text-emerald-500">
            <label for="is_featured" class="text-sm text-neutral-300">Tampilkan di halaman utama portofolio</label>
        </div>

        <div class="border-t-2 border-neutral-700 pt-6">
            <button type="submit"
                    class="rounded-lg bg-white px-6 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection