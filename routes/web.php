<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\VolunteerController as AdminVolunteerController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/schedule', [HomeController::class, 'schedule'])->name('schedule');
Route::get('/players', [HomeController::class, 'players'])->name('players');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::post('/gallery/upload', [HomeController::class, 'galleryUpload'])->name('gallery.upload');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactStore'])->name('contact.store');

// Volunteer routes
Route::get('/schedule/{schedule}/volunteer', [VolunteerController::class, 'show'])->name('volunteer.show');
Route::post('/schedule/{schedule}/volunteer', [VolunteerController::class, 'store'])->name('volunteer.store');

// Admin auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin protected routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::resource('players', PlayerController::class)->except(['show']);

    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    Route::get('/volunteers', [AdminVolunteerController::class, 'index'])->name('volunteers.index');
    Route::delete('/volunteers/{volunteer}', [AdminVolunteerController::class, 'destroy'])->name('volunteers.destroy');
});
