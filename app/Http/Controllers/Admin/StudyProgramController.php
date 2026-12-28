<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::orderBy('name')->paginate(10);

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new StudyProgram]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program bahasa berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.programs.form', ['program' => $studyProgram]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $studyProgram->slug;
        $data['is_active'] = $request->boolean('is_active');

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program bahasa berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program bahasa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'level' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama program wajib diisi.',
        ]);
    }

    private function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'program';
        $slug = $base;
        $i = 1;

        while (StudyProgram::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
