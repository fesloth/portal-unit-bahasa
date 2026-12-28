<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LanguageTestController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\VisiMisiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (tanpa login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/visi-misi', [VisiMisiController::class, 'index'])->name('visi-misi');
Route::get('/program', [ProgramController::class, 'index'])->name('program');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/tes-bahasa', [LanguageTestController::class, 'index'])->name('tes.index');
Route::get('/tes-bahasa/{languageTest}', [LanguageTestController::class, 'show'])->name('tes.show');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Admin (wajib login + is_admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('language-tests', Admin\LanguageTestController::class)
        ->parameters(['language-tests' => 'languageTest']);

    Route::resource('news', Admin\NewsController::class)->except(['show']);
    Route::resource('announcements', Admin\AnnouncementController::class)->except(['show']);
    Route::resource('study-programs', Admin\StudyProgramController::class)
        ->parameters(['study-programs' => 'studyProgram'])->except(['show']);
    Route::resource('facilities', Admin\FacilityController::class)->except(['show']);

    Route::get('/profil', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/sambutan', [Admin\DirectorMessageController::class, 'edit'])->name('director-message.edit');
    Route::put('/sambutan', [Admin\DirectorMessageController::class, 'update'])->name('director-message.update');

    Route::get('/visi-misi', [Admin\VisionMissionController::class, 'edit'])->name('vision-mission.edit');
    Route::put('/visi-misi', [Admin\VisionMissionController::class, 'update'])->name('vision-mission.update');
});
