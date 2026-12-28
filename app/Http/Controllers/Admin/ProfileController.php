<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstitutionProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.form', [
            'profile' => InstitutionProfile::current() ?? new InstitutionProfile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'operating_hours' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama institusi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        InstitutionProfile::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil institusi berhasil diperbarui.');
    }
}
