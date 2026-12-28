<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DirectorMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DirectorMessageController extends Controller
{
    public function edit(): View
    {
        return view('admin.director-message.form', [
            'director' => DirectorMessage::current() ?? new DirectorMessage,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama kepala unit wajib diisi.',
            'message.required' => 'Isi sambutan wajib diisi.',
        ]);

        DirectorMessage::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.director-message.edit')->with('success', 'Sambutan kepala unit berhasil diperbarui.');
    }
}
