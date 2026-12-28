<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LanguageTest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LanguageTestController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $tests = LanguageTest::query()
            ->search($q ?: null)
            ->orderBy('test_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('admin.language-tests.index', compact('tests', 'q'));
    }

    public function create(): View
    {
        return view('admin.language-tests.form', [
            'test' => new LanguageTest,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        LanguageTest::create($data);

        return redirect()->route('admin.language-tests.index')
            ->with('success', 'Jadwal tes bahasa berhasil ditambahkan.');
    }

    public function show(LanguageTest $languageTest): RedirectResponse
    {
        return redirect()->route('admin.language-tests.edit', $languageTest);
    }

    public function edit(LanguageTest $languageTest): View
    {
        return view('admin.language-tests.form', [
            'test' => $languageTest,
        ]);
    }

    public function update(Request $request, LanguageTest $languageTest): RedirectResponse
    {
        $languageTest->update($this->validated($request));

        return redirect()->route('admin.language-tests.index')
            ->with('success', 'Jadwal tes bahasa berhasil diperbarui.');
    }

    public function destroy(LanguageTest $languageTest): RedirectResponse
    {
        $languageTest->delete();

        return redirect()->route('admin.language-tests.index')
            ->with('success', 'Jadwal tes bahasa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'language' => ['required', 'string', 'max:50'],
            'test_type' => ['required', 'string', Rule::in(LanguageTest::TYPES)],
            'description' => ['nullable', 'string'],
            'test_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:150'],
            'fee' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'quota' => ['required', 'integer', 'min:0', 'max:10000'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:test_date'],
            'status' => ['required', 'string', Rule::in(LanguageTest::STATUSES)],
        ], [
            'name.required' => 'Nama tes wajib diisi.',
            'test_type.in' => 'Jenis tes tidak valid.',
            'test_date.required' => 'Tanggal tes wajib diisi.',
            'start_time.date_format' => 'Jam mulai harus berformat HH:MM.',
            'location.required' => 'Lokasi wajib diisi.',
            'fee.required' => 'Tarif wajib diisi.',
            'fee.numeric' => 'Tarif harus berupa angka.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa bilangan bulat.',
            'registration_deadline.before_or_equal' => 'Batas pendaftaran tidak boleh melebihi tanggal tes.',
            'status.in' => 'Status tidak valid.',
        ]);
    }
}
