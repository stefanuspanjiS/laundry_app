<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view('pelanggan.profile.index');
    }

    public function edit()
    {
        $user = auth()->user();

        return view('pelanggan.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        // Hanya memperbarui data profil.
        // Role tidak ikut diperbarui.
        $user->update($validated);

        return redirect()
            ->route('pelanggan.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
