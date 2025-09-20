<?php

use App\Http\Controllers\ClassifiedAdController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\ContestEntryController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LinkGroupController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\IsAdmin;
use App\Models\ClubExecutive;
use App\Settings\ConstitutionSetting;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', WelcomeController::class)->name('home');

Route::get('/constitution', function (ConstitutionSetting $setting) {
    return Inertia::render('Constitution', [
        'constitution' => str($setting->text)->sanitizeHtml(),
    ]);
})->name('constitution');
Route::get('/who-we-are', function () {
    $club_executives = ClubExecutive::with('user')->get();

    return Inertia::render('WhoWeAre', [
        'club_executives' => $club_executives,
    ]);
})->name('who-we-are');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/downloads/{download:slug}', [DownloadController::class, 'show'])->name('downloads.show');

Route::get('/classified-ads', [ClassifiedAdController::class, 'index'])->name('classified-ads.index');
Route::get('/classified-ads/{classified_ad:slug}', [ClassifiedAdController::class, 'show'])->name('classified-ads.show');

Route::get('/contests/emptyValourConForm', [ContestEntryController::class, 'emptyValourConForm'])
    ->name('entries.emptyValourConForm');

Route::get('/contests/emptyContestForm/{contestType}', [ContestEntryController::class, 'emptyContestForm'])
    ->name('entries.emptyContestForm');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(IsAdmin::class)->group(function () {
        Route::resource('events', EventController::class)->except(['index', 'show']);
        Route::post('/events/{event:slug}/restore', [EventController::class, 'restore'])->name('events.restore');

        Route::resource('contests', ContestController::class)->except(['index', 'show']);
        Route::post('/contests/{contest:slug}/restore', [ContestController::class, 'restore'])->name('contests.restore');

        Route::post('/contests/{contest:slug}/entry/{entry}/restore', [ContestEntryController::class, 'restore'])->name('entries.restore');
        Route::post('/contests/{contest:slug}/entry/{entry}/rank', [ContestEntryController::class, 'rank'])->name('entries.rank');

        Route::get('/newsletters/create', [NewsletterController::class, 'create'])->name('newsletters.create');
        Route::post('/newsletters/store', [NewsletterController::class, 'store'])->name('newsletters.store');
        Route::delete('/newsletters/{newsletter:slug}/destroy', [NewsletterController::class, 'destroy'])->name('newsletters.destroy');

        Route::resource('/link-group', LinkGroupController::class)->except(['index', 'show']);
        Route::post('/link-group/{link_group:slug}/restore', [LinkGroupController::class, 'restore'])->name('link-group.restore');
        Route::put('/links/reorder', [LinkGroupController::class, 'reorder'])->name('links.reorder');
    });

    Route::resource('/contests/{contest:slug}/entries', ContestEntryController::class)->except(['index', 'show']);
    Route::get('/contests/{contest:slug}/entry/{entry}/pdfForm', [ContestEntryController::class, 'form'])->name('entries.form');
});

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/contests', [ContestController::class, 'index'])->name('contests.index');
Route::get('/contests/{contest:slug}', [ContestController::class, 'show'])->name('contests.show');
Route::get('/contests/{contest:slug}/entry/{entry}', [ContestEntryController::class, 'show'])->name('entries.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.index');

Route::get('/links', [LinkGroupController::class, 'index'])->name('links.index');

require __DIR__.'/auth.php';
