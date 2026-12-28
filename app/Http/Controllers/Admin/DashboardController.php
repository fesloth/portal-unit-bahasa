<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'testCount' => LanguageTest::count(),
            'upcomingTests' => LanguageTest::upcoming()->take(6)->get(),
            'newsCount' => News::count(),
            'announcementCount' => Announcement::count(),
            'programCount' => StudyProgram::count(),
            'facilityCount' => Facility::count(),
            'openTestCount' => LanguageTest::where('status', 'Tersedia')->count(),
            'recentNews' => News::orderByDesc('created_at')->take(4)->get(),
        ]);
    }
}
