<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil mahasiswa.
     */
    public function __invoke(Request $request)
    {
        $pageTitle = 'Profil Mahasiswa';

        $profile = $request->user()->studentProfile;

        return view('pages.profile', [
            'pageTitle' => $pageTitle,
            'profile' => $profile,
        ]);
    }

    /**
     * Memproses upload foto profil mahasiswa.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $profile = $request->user()->studentProfile;

        if (!$profile) {
            return back()->with('error', 'Profil mahasiswa tidak ditemukan.');
        }

        if ($request->hasFile('photo')) {
            if ($profile->photo) {
                Storage::disk('public')->delete($profile->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('profile-photos', 'public');

            $profile->photo = $validated['photo'];
            $profile->save();
        }

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
