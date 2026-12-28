<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('public.berita-index', [
            'news' => News::published()->paginate(6),
        ]);
    }

    public function show(News $news): View
    {
        abort_unless($news->is_published, 404);

        return view('public.berita-show', [
            'news' => $news,
            'others' => News::published()->whereKeyNot($news->id)->take(3)->get(),
        ]);
    }
}
