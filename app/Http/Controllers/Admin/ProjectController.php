<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'category'    => 'required|string|max:50',
            'year'        => 'nullable|string|max:10',
            'description' => 'required|string',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery'     => 'nullable|array',
            'gallery.*'   => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'tech_stack'  => 'nullable|string',
            'demo_url'    => 'nullable|url|max:255',
            'repo_url'    => 'nullable|url|max:255',
        ]);

        // 1. Generate slug unik
        $slug = Str::slug($validated['title']);
        if (Project::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        // 2. Upload thumbnail utama jika ada
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // 3. Upload foto galeri tambahan (bisa lebih dari 1)
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('projects/gallery', 'public');
            }
        }

        // 4. Simpan ke database
        Project::create([
            'title'       => $validated['title'],
            'slug'        => $slug,
            'category'    => $validated['category'],
            'year'        => $validated['year'] ?? date('Y'),
            'description' => $validated['description'],
            'thumbnail'   => $thumbnailPath,
            'gallery'     => $galleryPaths,
            'tech_stack'  => $this->parseTechStack($request->input('tech_stack')),
            'demo_url'    => $validated['demo_url'] ?? null,
            'repo_url'    => $validated['repo_url'] ?? null,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek baru beserta galeri foto berhasil ditambahkan.');
    }
    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:150',
            'category'       => 'required|string|max:50',
            'description'    => 'required|string',
            'thumbnail'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery'        => 'nullable|array',
            'gallery.*'      => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'remove_gallery' => 'nullable|array',
            'tech_stack'     => 'nullable|string',
            'demo_url'       => 'nullable|url|max:255',
            'repo_url'       => 'nullable|url|max:255',
            'year' => 'nullable|string|max:10',
        ]);

        // 1. Update Slug jika judul berubah
        $slug = $project->slug;
        if ($project->title !== $validated['title']) {
            $slug = Str::slug($validated['title']);
            if (Project::where('slug', $slug)->where('id', '!=', $project->id)->exists()) {
                $slug .= '-' . Str::random(4);
            }
        }

        // 2. Update Thumbnail Utama
        $thumbnailPath = $project->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // 3. Kelola Galeri Foto Tambahan
        $galleryPaths = is_array($project->gallery) ? $project->gallery : [];

        // Hapus foto lama yang dicentang
        if ($request->filled('remove_gallery')) {
            foreach ($request->input('remove_gallery') as $pathToRemove) {
                if (Storage::disk('public')->exists($pathToRemove)) {
                    Storage::disk('public')->delete($pathToRemove);
                }
                $galleryPaths = array_values(array_diff($galleryPaths, [$pathToRemove]));
            }
        }

        // Simpan foto tambahan baru
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('projects/gallery', 'public');
            }
        }

        // 4. Simpan Semua Perubahan ke Database
        $project->update([
            'title'       => $validated['title'],
            'slug'        => $slug,
            'category'    => $validated['category'],
            'description' => $validated['description'],
            'thumbnail'   => $thumbnailPath,
            'gallery'     => $galleryPaths,
            'tech_stack'  => $this->parseTechStack($request->input('tech_stack')),
            'demo_url'    => $validated['demo_url'] ?? null,
            'repo_url'    => $validated['repo_url'] ?? null,
            'is_featured' => $request->has('is_featured'),
            'year'        => $validated['year'] ?? $project->year ?? date('Y'),
        ]);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Perubahan dan galeri foto berhasil disimpan.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        // if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
        //     Storage::disk('public')->delete($project->thumbnail);
        // }
        
        if (is_array($project->gallery)) {
            foreach ($project->gallery as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }
        
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    private function parseTechStack(?string $input): array
    {
        if (empty($input)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $input))));
    }
}