<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DirectorMessage;
use App\Models\Facility;
use App\Models\InstitutionProfile;
use App\Models\LanguageTest;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\VisionMission;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'profile' => InstitutionProfile::current(),
            'director' => DirectorMessage::current(),
            'visionMission' => VisionMission::current(),
            'programs' => StudyProgram::where('is_active', true)->orderBy('name')->take(4)->get(),
            'facilities' => Facility::where('is_active', true)->orderBy('name')->take(6)->get(),
            'upcomingTests' => LanguageTest::upcoming()->take(3)->get(),
            'news' => News::published()->take(3)->get(),
            'announcements' => Announcement::published()->take(4)->get(),
        ]);
    }
}
