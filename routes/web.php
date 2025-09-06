<?php

use App\Models\Song;
use App\Models\IncomingMail;
use App\Models\FinancialReport;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SongsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\SongCommentController;
use App\Http\Controllers\CategorySongController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ArticleCommentController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\IncomingMailReportController;
use App\Http\Controllers\OutcomingMailReportController;
use App\Http\Controllers\FinancialReportPrintController;

// home
Route::get('/', [HomeController::class, 'index'])->name('home');

// user dashboard
Route::middleware(['auth'])->group(function () {
    // Dashboard user
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Edit & update profile
    Route::get('/profile/edit', [UserDashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
});
// artikel route start
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
// Change this route
Route::get('/authors/{username}/posts', function($username) {
    return view('articles.posts', ['authorUsername' => $username]);
})->name('authors.posts');

Route::get('/category/{slug}', function($slug){
    return view('articles.posts', ['categorySlug' => $slug]);
})->name('categories.show');
// Daftar artikel route end

// route komentar artikel start
Route::post('/articles/{article:slug}/comments', [ArticleCommentController::class, 'store'])->name('articles.comments.store');
Route::post('/articles/{article:slug}/comments/{comment}/reply', [ArticleCommentController::class, 'reply'])->name('articles.comments.reply');

// lyrics route start
Route::get('/lyrics', [SongsController::class, 'index'])->name('songs.index');
Route::get('/lyrics/{slug}', [SongsController::class, 'show'])->name('songs.show');
Route::get('/artist/{artistSlug}', [SongsController::class, 'postsByArtist'])->name('songs.byArtist');
Route::get('categories-songs/{slug}', [SongsController::class, 'postsByCategory'])->name('categories-songs.show');
// lyrics route end

// route komentar lirik lagu start
Route::post('/songs/{song:slug}/comments', [SongCommentController::class, 'store'])->name('songs.comments.store');
Route::post('/songs/{song:slug}/comments/{comment}/reply', [SongCommentController::class, 'reply'])->name('songs.comments.reply');

// schedule route start
Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/schedules/{type}/{id}', [ScheduleController::class, 'show'])->name('schedules.show');
// schedule route end

// Gallery route start
Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galleries/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');
// Gallery route start

// about
Route::get('/konaba-ami', function () {
    return view('about');
});


// auth route start
// Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
// auth route end

// laporan keuangan
Route::get('/relatoriu/oferta/{report}/pdf', [FinancialReportController::class, 'pdf'])->name('report.financial.pdf');

// mail reports
Route::get('/relatoriu/karta-tama/pdf', [IncomingMailReportController::class, 'pdf'])->name('reports.incoming-mails.pdf');

// karta sai
Route::get('/relatoriu/karta-sai/pdf', [OutcomingMailReportController::class, 'pdf'])->name('reports.outcoming-mails.pdf');
Route::get('/relatoriu/karta-sai/{id}/print', [OutcomingMailReportController::class, 'printSingle'])->name('print.outcoming-mail.single');




