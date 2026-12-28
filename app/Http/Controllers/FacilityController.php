<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.fasilitas', [
            'facilities' => Facility::where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
