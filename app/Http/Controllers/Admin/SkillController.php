<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $skills = Skill::orderBy('group')->orderBy('sort_order')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'subtitle'   => 'required|string|max:100',
            'group'      => 'required|in:main,additional',
            'icon'       => 'required|file|mimes:svg,png,jpg,jpeg,webp|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $iconPath = $request->file('icon')->store('skills', 'public');

        Skill::create([
            'name'       => $validated['name'],
            'subtitle'   => $validated['subtitle'],
            'group'      => $validated['group'],
            'icon'       => $iconPath,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }
    
    public function edit(Skill $skill): View
    {
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'subtitle'   => 'required|string|max:100',
            'group'      => 'required|in:main,additional',
            'icon'       => 'nullable|file|mimes:svg,png,jpg,jpeg,webp|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $iconPath = $skill->icon;
        if ($request->hasFile('icon')) {
            if ($iconPath && Storage::disk('public')->exists($iconPath)) {
                Storage::disk('public')->delete($iconPath);
            }
            $iconPath = $request->file('icon')->store('skills', 'public');
        }

        $skill->update([
            'name'       => $validated['name'],
            'subtitle'   => $validated['subtitle'],
            'group'      => $validated['group'],
            'icon'       => $iconPath,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.skills.index')
            ->with('success', 'Data skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        if ($skill->icon && Storage::disk('public')->exists($skill->icon)) {
            Storage::disk('public')->delete($skill->icon);
        }
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil dihapus.');
    }
}