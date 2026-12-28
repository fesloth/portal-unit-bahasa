<?php

namespace App\Http\Controllers;

use App\Models\VisionMission;
use Illuminate\View\View;

class VisiMisiController extends Controller
{
    public function index(): View
    {
        return view('public.visi-misi', [
            'visionMission' => VisionMission::current(),
        ]);
    }
}
