@extends('admin.layout')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Kelola Proyek</h1>
            <p class="mt-1 text-sm text-neutral-400">Tambah, ubah, atau hapus daftar proyek portofolio.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}"
           class="rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
            + Tambah Proyek
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900/30">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-neutral-700 bg-neutral-900/70 text-xs uppercase text-neutral-400">
                <tr>
                    <th class="px-5 py-3.5">Thumbnail</th>
                    <th class="px-5 py-3.5">Judul & Kategori</th>
                    <th class="px-5 py-3.5">Tech Stack</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-800/70">
                @forelse($projects as $project)
                    <tr class="hover:bg-neutral-900/40">
                        <td class="px-5 py-4">
                            @if($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                                     class="h-12 w-20 rounded-lg border-2 border-neutral-700 object-cover">
                            @else
                                <div class="flex h-12 w-20 items-center justify-center rounded-lg border-2 border-neutral-700 bg-neutral-900 text-[10px] text-neutral-500">
                                    No Image
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-white">{{ $project->title }}</div>
                            <div class="text-xs text-neutral-400">{{ $project->category }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($project->tech_stack ?? [] as $tech)
                                    <span class="rounded border-2 border-neutral-700 bg-neutral-950 px-2 py-0.5 text-xs text-neutral-300">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            @if($project->is_featured)
                                <span class="rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400">
                                    Tampil
                                </span>
                            @else
                                <span class="rounded-full bg-neutral-800 px-2.5 py-1 text-xs text-neutral-400">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.projects.edit', $project) }}"
                                   class="text-xs font-medium text-neutral-300 transition hover:text-white">
                                    Edit
                                </a>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus proyek ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-400 transition hover:text-rose-300">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-neutral-500">
                            Belum ada data proyek. Klik tombol <strong>+ Tambah Proyek</strong> di atas untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection