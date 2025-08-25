<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;

class UserDashboardController extends Controller
{
    /**
     * Halaman dashboard.
     * Jika user belum punya profile, redirect ke halaman edit profile.
     */
    public function index()
    {
        $user = Auth::user();

        // Cek apakah user punya profile
        if (!$user->profile) {
            return redirect()->route('profile.edit')
                ->with('warning', 'Silakan lengkapi profil Anda terlebih dahulu.');
        }

        // Jika ada profile, tampilkan dashboard (view home)
        return view('home', compact('user'));
    }

    /**
     * Halaman edit profile.
     */
    public function editProfile()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('user.edit-profile', compact('profile'));
    }

    /**
     * Update profile user.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $data = $request->validate([
            'full_name'  => 'required|string|max:50',
            'phone'      => 'nullable|string|max:15',
            'address'    => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
            // Jika di DB kamu pakai 'M' dan 'F', validasi gender pakai ini:
            'gender'     => 'required|in:M,F',
            'photo'      => 'nullable|image|max:1024',
        ]);

        // Upload foto jika ada
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profile-photos', 'public');
            $data['photo'] = $path;
        }

        // Update atau buat profile baru
        if ($user->profile) {
            $user->profile->update($data);
        } else {
            $data['author_id'] = $user->id;
            Profile::create($data);
        }

        return redirect()->route('home')->with('success', 'Profil berhasil diperbarui!');
    }
}
