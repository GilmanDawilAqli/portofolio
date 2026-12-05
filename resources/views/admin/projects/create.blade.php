@extends('admin.layout')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="text-sm text-neutral-400 hover:text-white">
            ← Kembali ke Daftar
        </a>
        <h1 class="mt-2 text-2xl font-bold text-white">Tambah Proyek Baru</h1>
    </div>

    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 p-6 md:p-8">
        @csrf

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Judul Proyek *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Contoh: Katalog Kantin Kampus"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Kategori *</label>
                <input type="text" name="category" value="{{ old('category') }}" required
                       placeholder="Contoh: Website / Web App / UI Design"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Tahun</label>
                <input type="text" name="year" value="{{ old('year', date('Y')) }}"
                       placeholder="2026"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Deskripsi Lengkap *</label>
            <textarea name="description" rows="5" required
                      placeholder="Jelaskan latar belakang, fitur utama, dan peran Anda dalam proyek ini..."
                      class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Thumbnail Utama (Maks 5MB)</label>
                <input type="file" name="thumbnail" accept="image/*"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Foto Galeri Tambahan (Bisa pilih > 1)</label>
                <input type="file" name="gallery[]" multiple accept="image/*"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Tech Stack (Pisahkan dengan koma)</label>
            <input type="text" name="tech_stack" value="{{ old('tech_stack') }}"
                   placeholder="Laravel, Tailwind CSS, MySQL"
                   class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">URL Live Demo (Opsional)</label>
                <input type="url" name="demo_url" value="{{ old('demo_url') }}"
                       placeholder="https://contoh-demo.vercel.app"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">URL Repository GitHub (Opsional)</label>
                <input type="url" name="repo_url" value="{{ old('repo_url') }}"
                       placeholder="https://github.com/username/repo"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <input type="checkbox" id="is_featured" name="is_featured" value="1" checked
                   class="h-4 w-4 rounded border-neutral-700 bg-neutral-950 text-emerald-500">
            <label for="is_featured" class="text-sm text-neutral-300">Tampilkan langsung di halaman utama portofolio</label>
        </div>

        <div class="border-t-2 border-neutral-700 pt-6">
            <button type="submit"
                    class="rounded-lg bg-white px-6 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
                Simpan Proyek
            </button>
        </div>
    </form>
@endsection