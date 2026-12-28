<?php

namespace App\Http\Controllers;

use App\Models\InstitutionProfile;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function index(): View
    {
        return view('public.kontak', [
            'profile' => InstitutionProfile::current(),
        ]);
    }
}
