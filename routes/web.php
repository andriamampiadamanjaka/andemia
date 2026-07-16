<?php

use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LuxuryJourneyPackController;
use App\Http\Controllers\Admin\LuxuryJourneySectionController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\PartnerLogoController;
use App\Http\Controllers\Admin\ProspectionController;
use App\Http\Controllers\Admin\TravelShowcasePackController;
use App\Http\Controllers\Admin\TravelShowcaseSectionController;
use App\Http\Controllers\Admin\UserProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\LuxuryJourneyController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

// Public pages
Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/destination', [PageController::class, 'destination'])->name('destination');

Route::get('/luxury-journeys', LuxuryJourneyController::class)->name('luxury-journeys');

Route::get('/classic-madagascar', [PageController::class, 'classicMadagascar'])->name('classic-madagascar');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');
Route::post('/api/contact', [ContactMessageController::class, 'store'])->name('contact.store');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

// Admin area
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/blog', [BlogPostController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [BlogPostController::class, 'create'])->name('blog.create');
    Route::post('/blog', [BlogPostController::class, 'store'])->name('blog.store');
    Route::get('/blog/{post}/edit', [BlogPostController::class, 'edit'])->name('blog.edit');
    Route::patch('/blog/{post}', [BlogPostController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{post}', [BlogPostController::class, 'destroy'])->name('blog.destroy');

    Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{message}/read', [AdminContactMessageController::class, 'markAsRead'])->name('messages.read');
    Route::post('/messages/{message}/prospection', [ProspectionController::class, 'storeFromMessage'])->name('messages.prospection');
    Route::delete('/messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/prospections', [ProspectionController::class, 'index'])->name('prospections.index');
    Route::patch('/prospections/{prospection}/contacted', [ProspectionController::class, 'toggleContacted'])->name('prospections.contacted');
    Route::delete('/prospections/{prospection}', [ProspectionController::class, 'destroy'])->name('prospections.destroy');

    Route::get('/pages', [PageContentController::class, 'index'])->name('pages.index');
    Route::get('/pages/{page}/edit', [PageContentController::class, 'edit'])->name('pages.edit');
    Route::patch('/pages/{page}', [PageContentController::class, 'update'])->name('pages.update');

    Route::get('/partners', [PartnerLogoController::class, 'index'])->name('partners.index');
    Route::get('/partners/create', [PartnerLogoController::class, 'create'])->name('partners.create');
    Route::post('/partners', [PartnerLogoController::class, 'store'])->name('partners.store');
    Route::get('/partners/{partner}/edit', [PartnerLogoController::class, 'edit'])->name('partners.edit');
    Route::patch('/partners/{partner}', [PartnerLogoController::class, 'update'])->name('partners.update');
    Route::delete('/partners/{partner}', [PartnerLogoController::class, 'destroy'])->name('partners.destroy');

    Route::get('/photos', function () {
        return Inertia::render('Admin/Photos/Index');
    })->name('photos.index');

    Route::middleware('admin')->group(function () {
        Route::get('/profiles', [UserProfileController::class, 'index'])->name('profiles.index');
        Route::get('/profiles/create', [UserProfileController::class, 'create'])->name('profiles.create');
        Route::post('/profiles', [UserProfileController::class, 'store'])->name('profiles.store');
        Route::get('/profiles/{user}/edit', [UserProfileController::class, 'edit'])->name('profiles.edit');
        Route::patch('/profiles/{user}', [UserProfileController::class, 'update'])->name('profiles.update');
        Route::delete('/profiles/{user}', [UserProfileController::class, 'destroy'])->name('profiles.destroy');
    });

    Route::get('/luxury-journeys', [LuxuryJourneySectionController::class, 'index'])->name('luxury-journeys.index');
    Route::get('/luxury-journeys/sections/create', [LuxuryJourneySectionController::class, 'create'])->name('luxury-journeys.sections.create');
    Route::post('/luxury-journeys/sections', [LuxuryJourneySectionController::class, 'store'])->name('luxury-journeys.sections.store');
    Route::get('/luxury-journeys/sections/{section}/edit', [LuxuryJourneySectionController::class, 'edit'])->name('luxury-journeys.sections.edit');
    Route::patch('/luxury-journeys/sections/{section}', [LuxuryJourneySectionController::class, 'update'])->name('luxury-journeys.sections.update');
    Route::delete('/luxury-journeys/sections/{section}', [LuxuryJourneySectionController::class, 'destroy'])->name('luxury-journeys.sections.destroy');
    Route::get('/luxury-journeys/packs/create', [LuxuryJourneyPackController::class, 'create'])->name('luxury-journeys.packs.create');
    Route::post('/luxury-journeys/packs', [LuxuryJourneyPackController::class, 'store'])->name('luxury-journeys.packs.store');
    Route::get('/luxury-journeys/packs/{pack}/edit', [LuxuryJourneyPackController::class, 'edit'])->name('luxury-journeys.packs.edit');
    Route::patch('/luxury-journeys/packs/{pack}', [LuxuryJourneyPackController::class, 'update'])->name('luxury-journeys.packs.update');
    Route::delete('/luxury-journeys/packs/{pack}', [LuxuryJourneyPackController::class, 'destroy'])->name('luxury-journeys.packs.destroy');

    Route::get('/{page}/showcase', [TravelShowcaseSectionController::class, 'index'])->name('travel-showcase.index');
    Route::get('/{page}/showcase/sections/create', [TravelShowcaseSectionController::class, 'create'])->name('travel-showcase.sections.create');
    Route::post('/{page}/showcase/sections', [TravelShowcaseSectionController::class, 'store'])->name('travel-showcase.sections.store');
    Route::get('/{page}/showcase/sections/{section}/edit', [TravelShowcaseSectionController::class, 'edit'])->name('travel-showcase.sections.edit');
    Route::patch('/{page}/showcase/sections/{section}', [TravelShowcaseSectionController::class, 'update'])->name('travel-showcase.sections.update');
    Route::delete('/{page}/showcase/sections/{section}', [TravelShowcaseSectionController::class, 'destroy'])->name('travel-showcase.sections.destroy');
    Route::get('/{page}/showcase/packs/create', [TravelShowcasePackController::class, 'create'])->name('travel-showcase.packs.create');
    Route::post('/{page}/showcase/packs', [TravelShowcasePackController::class, 'store'])->name('travel-showcase.packs.store');
    Route::get('/{page}/showcase/packs/{pack}/edit', [TravelShowcasePackController::class, 'edit'])->name('travel-showcase.packs.edit');
    Route::patch('/{page}/showcase/packs/{pack}', [TravelShowcasePackController::class, 'update'])->name('travel-showcase.packs.update');
    Route::delete('/{page}/showcase/packs/{pack}', [TravelShowcasePackController::class, 'destroy'])->name('travel-showcase.packs.destroy');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
