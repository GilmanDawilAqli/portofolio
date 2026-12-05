@extends('admin.layout')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.experiences.index') }}" class="text-sm text-neutral-400 hover:text-white">
            ← Kembali ke Daftar Experience
        </a>
        <h1 class="mt-2 text-2xl font-bold text-white">Tambah Work Experience</h1>
    </div>

    <form action="{{ route('admin.experiences.store') }}" method="POST"
          class="space-y-6 rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 p-6 md:p-8">
        @csrf

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Nama Perusahaan / Instansi *</label>
                <input type="text" name="company" value="{{ old('company') }}" required
                       placeholder="Contoh: PT. Minilemon Nusantara"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Periode Waktu *</label>
                <input type="text" name="period" value="{{ old('period') }}" required
                       placeholder="Contoh: Oct 2024 - Jan 2025"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-neutral-300">Posisi / Role *</label>
                <input type="text" name="role" value="{{ old('role') }}" required
                       placeholder="Contoh: Full-Stack Web Developer Intern"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Deskripsi Pekerjaan & Kontribusi *</label>
            <textarea name="description" rows="4" required
                      placeholder="Jelaskan tanggung jawab, proyek yang dikerjakan, dan teknologi yang digunakan..."
                      class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-emerald-400 focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div class="border-t-2 border-neutral-700 pt-6">
            <button type="submit"
                    class="rounded-lg bg-white px-6 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
                Simpan Experience
            </button>
        </div>
    </form>
@endsection