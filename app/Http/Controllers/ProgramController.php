<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('public.program', [
            'programs' => StudyProgram::where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
