<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('public.pengumuman-index', [
            'announcements' => Announcement::published()->paginate(8),
        ]);
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->is_published, 404);

        return view('public.pengumuman-show', [
            'announcement' => $announcement,
        ]);
    }
}
