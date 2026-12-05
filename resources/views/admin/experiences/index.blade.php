@extends('admin.layout')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Kelola Work Experience</h1>
            <p class="mt-1 text-sm text-neutral-400">Riwayat pengalaman kerja, magang, atau organisasi yang tampil di halaman About Me.</p>
        </div>
        <a href="{{ route('admin.experiences.create') }}"
           class="rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-neutral-950 transition hover:bg-neutral-200">
            + Tambah Experience
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border-2 border-neutral-700 bg-neutral-900/30">
        <table class="w-full text-left text-sm">
            <thead class="border-b-2 border-neutral-700 bg-neutral-900/70 text-xs uppercase text-neutral-400">
                <tr>
                    <th class="px-5 py-3.5">Perusahaan & Periode</th>
                    <th class="px-5 py-3.5">Jabatan (Role)</th>
                    <th class="px-5 py-3.5">Deskripsi</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-neutral-700">
                @forelse($experiences as $exp)
                    <tr class="hover:bg-neutral-900/40">
                        <td class="px-5 py-4 align-top">
                            <div class="font-medium text-white">{{ $exp->company }}</div>
                            <div class="text-xs text-neutral-400">{{ $exp->period }}</div>
                        </td>
                        <td class="px-5 py-4 align-top font-semibold text-emerald-400">
                            {{ $exp->role }}
                        </td>
                        <td class="px-5 py-4 align-top text-neutral-300 max-w-md">
                            <p class="line-clamp-2 text-xs leading-relaxed">{{ $exp->description }}</p>
                        </td>
                        <td class="px-5 py-4 align-top text-right">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.experiences.edit', $exp) }}"
                                   class="text-xs font-medium text-neutral-300 transition hover:text-white">
                                    Edit
                                </a>
                                <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pengalaman ini?');">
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
                        <td colspan="4" class="px-5 py-10 text-center text-neutral-500">
                            Belum ada data pengalaman kerja. Klik tombol <strong>+ Tambah Experience</strong> untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection