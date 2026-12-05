@extends('admin.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Pengaturan Data Diri</h1>
        <p class="mt-1 text-sm text-neutral-400">Informasi ini ditampilkan pada Sidebar, Home, dan halaman About Me.</p>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
          class="space-y-6 rounded-2xl border-2 border-neutral-700 bg-neutral-900/30 p-6 md:p-8">
        @csrf
        @method('PUT')

        <!-- Foto Profil & File CV -->
        <div class="grid grid-cols-1 gap-6 border-b border-neutral-700 pb-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Foto Profil (Maks 5MB)</label>
                <input type="file" name="avatar" accept="image/*"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">
                @if(!empty($profile->avatar))
                    <div class="mt-3 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $profile->avatar) }}" alt="Avatar"
                             class="h-14 w-14 rounded-xl border-2 border-neutral-700 object-cover">
                        <span class="text-xs text-neutral-400">Foto profil aktif</span>
                    </div>
                @endif
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">File CV (Format PDF, Maks 5MB)</label>
                <input type="file" name="cv_file" accept=".pdf"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-3 py-2 text-sm text-neutral-400 file:mr-4 file:rounded-md file:border-0 file:bg-neutral-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-neutral-700">
                @if(!empty($profile->cv_file))
                    <div class="mt-3">
                        <a href="{{ asset('storage/' . $profile->cv_file) }}" target="_blank"
                           class="text-xs text-emerald-400 hover:underline">
                            Lihat CV tersimpan (PDF) ↗
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Nama Lengkap *</label>
                <input type="text" name="full_name"
                       value="{{ old('full_name', $profile->full_name ?? 'Gilman Dawil Aqli') }}" required
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Email Kontak *</label>
                <input type="email" name="email"
                       value="{{ old('email', $profile->email) }}" required
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Lokasi (Based In)</label>
                <input type="text" name="location"
                       value="{{ old('location', $profile->location ?? 'Bandung, Indonesia') }}"
                       placeholder="Contoh: Bandung, Indonesia"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">Lama Pengalaman (Years of Experience)</label>
                <input type="text" name="years_experience"
                       value="{{ old('years_experience', $profile->years_experience ?? '01') }}"
                       placeholder="Contoh: 01"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Headline Utama (Hero Title) *</label>
            <input type="text" name="headline"
                   value="{{ old('headline', $profile->headline) }}" required
                   class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-neutral-300">Bio / Tentang Saya *</label>
            <textarea name="bio" rows="5" required
                      class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">URL GitHub (Opsional)</label>
                <input type="url" name="github_url"
                       value="{{ old('github_url', $profile->github_url) }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-neutral-300">URL LinkedIn (Opsional)</label>
                <input type="url" name="linkedin_url"
                       value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                       class="w-full rounded-lg border-2 border-neutral-700 bg-neutral-950 px-4 py-2.5 text-sm text-white focus:border-neutral-600 focus:outline-none">
            </div>
        </div>

        <div class="border-t-2 border-neutral-700 pt-6">
            <button type="submit"
                    class="rounded-lg bg-white px-6 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
                Simpan Data Diri
            </button>
        </div>
    </form>
@endsection