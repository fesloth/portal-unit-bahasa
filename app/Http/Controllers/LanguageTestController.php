<?php

namespace App\Http\Controllers;

use App\Models\LanguageTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LanguageTestController extends Controller
{
    /**
     * Daftar jadwal tes bahasa + pencarian + filter jenis tes & status.
     * Dapat diakses tanpa login.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $testType = (string) $request->query('test_type', '');
        $status = (string) $request->query('status', '');

        $tests = LanguageTest::query()
            ->search($q ?: null)
            ->ofType($testType ?: null)
            ->ofStatus($status ?: null)
            ->orderBy('test_date')
            ->orderBy('start_time')
            ->paginate(8)
            ->withQueryString();

        return view('public.tes-index', [
            'tests' => $tests,
            'q' => $q,
            'testType' => in_array($testType, LanguageTest::TYPES, true) ? $testType : '',
            'status' => in_array($status, LanguageTest::STATUSES, true) ? $status : '',
            'types' => LanguageTest::TYPES,
            'statuses' => LanguageTest::STATUSES,
            'feeMap' => LanguageTest::query()
                ->select('test_type', DB::raw('MIN(fee) as min_fee'))
                ->groupBy('test_type')
                ->pluck('min_fee', 'test_type')
                ->all(),
        ]);
    }

    public function show(LanguageTest $languageTest): View
    {
        return view('public.tes-show', [
            'test' => $languageTest,
            'related' => LanguageTest::query()
                ->where('id', '!=', $languageTest->id)
                ->where('test_type', $languageTest->test_type)
                ->upcoming()
                ->take(3)
                ->get(),
        ]);
    }
}
