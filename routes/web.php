<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LatestNewsController;
use App\Http\Controllers\MagKanoonController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\NewsEntryController;
use App\Http\Controllers\PdfActivityController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LanguageController;
use App\Models\LatestNews;
use App\Models\NewsEntry;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/





Route::get('/custom-404', function () {
    return view('errors.custom-404');
})->name('mag-kanoon.index');


Route::get('/storage-link', function () {
    $targetFolder = storage_path('app/public');
    $linkFolder =$_SERVER['DOCUMENT_ROOT'] . '/storage';
    symlink($targetFolder, $linkFolder);
});



Route::get('/', [MagKanoonController::class, 'index'])->name('mag-kanoon.index');

Route::get('/mag-kanoon/index', [MagKanoonController::class, 'index'])->name('mag-kanoon.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('pdf-activities', PdfActivityController::class);

Route::get('/pdf-activities/{pdfActivity}/download', [PdfActivityController::class, 'download'])
    ->name('pdf-activities.download');
// Or a similar route that you have defined

//Route::get('/mag-kanoon/issue', [PostController ::class, 'issue'])->name('mag-kanoon.issue');


Route::get('/mag-kanoon/about', [MagKanoonController::class, 'about'])->name('mag-kanoon.about');

Route::get('/mag-kanoon/activity', [MagKanoonController::class, 'activity'])->name('mag-kanoon.activity');

//Route::get('/mag-kanoon/issue', [MagKanoonController::class, 'issue'])->name('mag-kanoon.issue');

Route::get('/mag-kanoon/management', [MagKanoonController::class, 'management'])->name('mag-kanoon.management');

Route::get('/mag-kanoon/contact', [MagKanoonController::class, 'contact'])->name('mag-kanoon.contact');
Route::get('/mag-kanoon/questions', [MagKanoonController::class, 'questions'])->name('mag-kanoon.questions');
Route::get('/mag-kanoon/aboutus', [MagKanoonController::class, 'aboutus'])->name('mag-kanoon.aboutus');


Route::get('/mag-kanoon/FeaturedContent', [MagKanoonController::class, 'FeaturedContent'])->name('mag-kanoon.FeaturedContent');




Route::get('/mag-kanoon/activity', [PdfController::class, 'activity'])->name('mag-kanoon.activity');


Route::get('/mag-kanoon', [PdfController::class, 'index'])->name('pdfs.index');
//Route::get('/mag-kanoon/issue', [PdfController::class, 'issue'])->name('mag-kanoon.issue');
//Route::get('/mag-kanoon/activity', [PdfController::class, 'activity'])->name('mag-kanoon.activity');

//
//
//Route::post('/mag-kanoon', [PdfController::class, 'store'])->name('pdfs.store');
//Route::get('/mag-kanoon/{pdf}', [PdfController::class, 'show'])->name('pdfs.show');
//Route::delete('/mag-kanoon/{pdf}', [PdfController::class, 'destroy'])->name('pdfs.destroy');
//
//Route::get('pdfs/{file}/download', [PdfController::class, 'download'])->name('pdfs.download');
//
//
//Route::get('/mag-kanoon/{pdf}/download', [PdfController::class, 'download'])->name('mag-kanoon.download');
//

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


Route::get('/mag-kanoon/home', [PostController::class, 'showHome'])->name('mag-kanoon.home');

Route::get('/mag-kanoon/home', [PdfController::class, 'showPdf'])->name('mag-kanoon.home');


Route::get ('/storage-link', function () {
    $targetFolder = storage_path('app/public');
    $linkFolder =$_SERVER['DOCUMENT_ROOT'] . '/storage';
    symlink($targetFolder, $linkFolder);
});

// في ملف routes/web.php
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');


Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);



Route::get('/language/{lang}', [LanguageController::class, 'switchLang'])->name('language.switch');



Route::resource('activities', ActivityController::class);
Route::get('activities/{pdf}/download', [ActivityController::class, 'download'])->name('activities.download');

Route::get('/', [MagKanoonController::class, 'index'])->name('mag-kanoon.index');

Route::get('/', [MagKanoonController::class, 'index'])->name('mag-kanoon.index');


Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
Route::get('/activities/{activity}/download', 'ActivityController@download')->name('activities.download');





//
//
//// PDF routes
//Route::get('/pdfs', [PdfController::class, 'index'])->name('pdfs.index');
//Route::get('/pdfs/create', [PdfController::class, 'create'])->name('pdfs.create');
//Route::get('/pdfs/{pdf}/edit', [PdfController::class, 'edit'])->name('pdfs.edit');
//Route::get('/pdfs/{pdf}/download', [PdfController::class, 'download'])->name('pdfs.download');



Route::get('/pdfs', [PdfController::class, 'index'])->name('pdfs.index');
Route::get('/pdfs/create', [PdfController::class, 'create'])->name('pdfs.create');
Route::post('/pdfs', [PdfController::class, 'store'])->name('pdfs.store');
Route::get('/pdfs/{pdf}', [PdfController::class, 'show'])->name('pdfs.show');
Route::get('/pdfs/{pdf}/edit', [PdfController::class, 'edit'])->name('pdfs.edit');
Route::put('/pdfs/{pdf}', [PdfController::class, 'update'])->name('pdfs.update');
Route::delete('/pdfs/{pdf}', [PdfController::class, 'destroy'])->name('pdfs.destroy');
Route::get('/pdfs/{pdf}/download', [PdfController::class, 'download'])->name('pdfs.download');



// Frontend routes
Route::get('/news', function () {
    $newsEntries = NewsEntry::latest()->paginate(10);
    $latestNews = LatestNews::first();
    return view('news.index', compact('newsEntries', 'latestNews'));
})->name('news.index');

Route::get('/news/{newsEntry}', function (NewsEntry $newsEntry) {
    $latestNews = LatestNews::first();
    return view('news.show', compact('newsEntry', 'latestNews'));
})->name('news.show');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // News entries management
    Route::resource('news', NewsEntryController::class);

    // Settings
    Route::get('settings/latest-news', [LatestNewsController::class, 'index'])->name('settings.latest-news');
    Route::put('settings/latest-news', [LatestNewsController::class, 'update'])->name('settings.latest-news.update');
});





Route::get('/pdf', [PdfController::class, 'showPdf'])->name('pdf.show');





require __DIR__.'/auth.php';
