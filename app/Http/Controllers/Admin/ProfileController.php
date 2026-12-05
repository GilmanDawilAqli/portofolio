<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = Profile::first() ?? new Profile();
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name'        => 'required|string|max:100',
            'headline'         => 'required|string|max:200',
            'bio'              => 'required|string',
            'email'            => 'required|email|max:100',
            'location'         => 'nullable|string|max:100',
            'years_experience' => 'nullable|string|max:10',
            'github_url'       => 'nullable|url|max:255',
            'linkedin_url'     => 'nullable|url|max:255',
            'avatar'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'cv_file'          => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $profile = Profile::firstOrNew([]);

        if ($request->hasFile('avatar')) {
            if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                Storage::disk('public')->delete($profile->avatar);
            }
            $profile->avatar = $request->file('avatar')->store('profile', 'public');
        }

        if ($request->hasFile('cv_file')) {
            if ($profile->cv_file && Storage::disk('public')->exists($profile->cv_file)) {
                Storage::disk('public')->delete($profile->cv_file);
            }
            $profile->cv_file = $request->file('cv_file')->store('profile/cv', 'public');
        }

        $profile->full_name        = $validated['full_name'];
        $profile->headline         = $validated['headline'];
        $profile->bio              = $validated['bio'];
        $profile->email            = $validated['email'];
        $profile->location         = $validated['location'] ?? 'Bandung, Indonesia';
        $profile->years_experience = $validated['years_experience'] ?? '01';
        $profile->github_url       = $validated['github_url'] ?? null;
        $profile->linkedin_url     = $validated['linkedin_url'] ?? null;
        $profile->save();

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Data diri, foto profil, dan CV berhasil diperbarui.');
    }
}