<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectRequestController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// SEO
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions');
Route::get('/work', [PageController::class, 'work'])->name('work');
Route::get('/work/{slug}', [PageController::class, 'caseStudy'])->name('case-study');
Route::get('/insights/{slug}', [PageController::class, 'insight'])->name('insight');
Route::get('/start-project', [PageController::class, 'startProject'])->name('start-project');
Route::post('/start-project', [ProjectRequestController::class, 'store'])->middleware('throttle:10,1')->name('start-project.store');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Friendly 404 (runs through the web middleware so locale/session work)
Route::fallback([PageController::class, 'notFound']);

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/password', [AuthController::class, 'showPassword'])->name('password');
        Route::post('/password', [AuthController::class, 'updatePassword'])->name('password.update');

        Route::get('/requests', [SubmissionController::class, 'requests'])->name('requests');
        Route::get('/requests/{id}', [SubmissionController::class, 'showRequest'])->whereNumber('id')->name('requests.show');
        Route::get('/requests/{id}/attachments/{index}', [SubmissionController::class, 'downloadAttachment'])->whereNumber('id')->whereNumber('index')->name('requests.attachment');
        Route::post('/requests/{id}/status', [SubmissionController::class, 'updateRequestStatus'])->whereNumber('id')->name('requests.status');
        Route::delete('/requests/{id}', [SubmissionController::class, 'destroyRequest'])->whereNumber('id')->name('requests.destroy');

        Route::get('/messages', [SubmissionController::class, 'messages'])->name('messages');
        Route::get('/messages/{id}', [SubmissionController::class, 'showMessage'])->whereNumber('id')->name('messages.show');
        Route::delete('/messages/{id}', [SubmissionController::class, 'destroyMessage'])->whereNumber('id')->name('messages.destroy');

        Route::get('/{resource}', [ResourceController::class, 'index'])->name('resource.index');
        Route::get('/{resource}/create', [ResourceController::class, 'create'])->name('resource.create');
        Route::post('/{resource}', [ResourceController::class, 'store'])->name('resource.store');
        Route::get('/{resource}/{id}/edit', [ResourceController::class, 'edit'])->whereNumber('id')->name('resource.edit');
        Route::put('/{resource}/{id}', [ResourceController::class, 'update'])->whereNumber('id')->name('resource.update');
        Route::delete('/{resource}/{id}', [ResourceController::class, 'destroy'])->whereNumber('id')->name('resource.destroy');
    });
});
