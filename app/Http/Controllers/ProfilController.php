<?php

namespace App\Http\Controllers;

use App\Models\DirectorMessage;
use App\Models\InstitutionProfile;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        return view('public.profil', [
            'profile' => InstitutionProfile::current(),
            'director' => DirectorMessage::current(),
        ]);
    }
}
