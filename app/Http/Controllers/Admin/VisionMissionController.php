<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function edit(): View
    {
        $visionMission = VisionMission::current() ?? new VisionMission(['missions' => []]);

        return view('admin.vision-mission.form', [
            'visionMission' => $visionMission,
            'missions' => $visionMission->missions ?? [],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vision' => ['required', 'string'],
            'missions' => ['required', 'array', 'min:1'],
            'missions.*' => ['required', 'string', 'max:500'],
        ], [
            'vision.required' => 'Visi wajib diisi.',
            'missions.required' => 'Minimal satu butir misi wajib diisi.',
            'missions.*.required' => 'Butir misi tidak boleh kosong.',
        ]);

        VisionMission::updateOrCreate(['id' => 1], [
            'vision' => $data['vision'],
            'missions' => array_values(array_filter(array_map('trim', $data['missions']), fn ($m) => $m !== '')),
        ]);

        return redirect()->route('admin.vision-mission.edit')->with('success', 'Visi dan misi berhasil diperbarui.');
    }
}
