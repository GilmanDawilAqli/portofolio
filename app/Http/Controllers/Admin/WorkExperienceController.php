<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkExperience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkExperienceController extends Controller
{
    public function index(): View
    {
        $experiences = WorkExperience::orderBy('sort_order')->latest()->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create(): View
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company'     => 'required|string|max:150',
            'role'        => 'required|string|max:150',
            'period'      => 'required|string|max:100',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);

        WorkExperience::create([
            'company'     => $validated['company'],
            'role'        => $validated['role'],
            'period'      => $validated['period'],
            'description' => $validated['description'],
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman kerja berhasil ditambahkan.');
    }

    public function edit(WorkExperience $experience): View
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, WorkExperience $experience): RedirectResponse
    {
        $validated = $request->validate([
            'company'     => 'required|string|max:150',
            'role'        => 'required|string|max:150',
            'period'      => 'required|string|max:100',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $experience->update([
            'company'     => $validated['company'],
            'role'        => $validated['role'],
            'period'      => $validated['period'],
            'description' => $validated['description'],
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman kerja berhasil diperbarui.');
    }

    public function destroy(WorkExperience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()->route('admin.experiences.index')
            ->with('success', 'Pengalaman kerja berhasil dihapus.');
    }
}