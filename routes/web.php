<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\GoogleSignupController;
use App\Http\Controllers\MemberController;
use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\Location;
use App\Models\MembershipTier;
use App\Models\MenuItem;
use App\Models\OperatingHour;
use App\Models\Promotion;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $promotions = Promotion::where('active', true)
        ->orderBy('display_order', 'asc')
        ->orderBy('created_at', 'desc')
        ->get();

    // Weekly events that haven't ended plus one-off events from today on, soonest first.
    $events = Event::where('active', true)
        ->where('status', 'published')
        ->upcoming()
        ->get()
        ->sortBy(fn ($event) => $event->nextDate()?->timestamp ?? PHP_INT_MAX)
        ->values();

    $galleryItems = GalleryItem::orderBy('display_order', 'asc')
        ->orderBy('created_at', 'desc')
        ->get();

    $courtFacility = Facility::where('type', 'courts')->first();
    $cafeFacility = Facility::where('type', 'cafe')->first();

    $courtHours = OperatingHour::when($courtFacility, fn ($q) => $q->where('facility_id', $courtFacility->id))
        ->orderBy('id', 'asc')
        ->get();

    $cafeHours = OperatingHour::when($cafeFacility, fn ($q) => $q->where('facility_id', $cafeFacility->id))
        ->orderBy('id', 'asc')
        ->get();

    $operatingHours = $courtHours;

    $membershipTiers = MembershipTier::where('is_active', true)
        ->orderBy('display_order', 'asc')
        ->get();

    $location = Location::with('facilities')
        ->where('is_primary', true)
        ->first();

    $socialLinks = SocialLink::where('is_visible', true)
        ->orderBy('display_order', 'asc')
        ->get();

    $menuItems = MenuItem::where('is_available', true)
        ->orderBy('display_order', 'asc')
        ->get()
        ->groupBy('category');

    return view('main', compact(
        'promotions',
        'events',
        'galleryItems',
        'operatingHours',
        'courtHours',
        'cafeHours',
        'membershipTiers',
        'location',
        'socialLinks',
        'menuItems'
    ));
});

// The public pages, for search engines.
Route::get('/sitemap.xml', function () {
    $urls = implode('', array_map(
        fn ($path) => '<url><loc>'.e(url($path)).'</loc></url>',
        ['/', '/join', '/contact'],
    ));

    return response('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls.'</urlset>')
        ->header('Content-Type', 'application/xml');
});

Route::get('/contact', [EnquiryController::class, 'show'])->name('contact');
Route::post('/contact', [EnquiryController::class, 'store'])->middleware('throttle:4,1')->name('contact.store');

Route::get('/join', [MemberController::class, 'show'])->name('join');
Route::post('/join', [MemberController::class, 'store'])->middleware('throttle:6,1')->name('members.store');
Route::get('/auth/google/redirect', [GoogleSignupController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleSignupController::class, 'callback'])->name('google.callback');

Route::get('/admin', fn () => redirect()->route('admin.dashboard'));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Members & VIP
    Route::get('/members', [AdminController::class, 'members'])->name('members');
    Route::post('/members', [AdminController::class, 'storeMember'])->name('members.store');
    Route::patch('/members/{id}/status', [AdminController::class, 'updateMemberStatus'])->name('members.status');

    Route::get('/members/export', [AdminController::class, 'exportMembers'])->name('members.export');

    // Events
    Route::get('/events', [AdminController::class, 'events'])->name('events');
    Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
    Route::put('/events/{id}', [AdminController::class, 'updateEvent'])->name('events.update');
    Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])->name('events.destroy');
    Route::patch('/events/{id}/toggle', [AdminController::class, 'toggleEvent'])->name('events.toggle');

    // Promotions
    Route::get('/promotions', [AdminController::class, 'promotions'])->name('promotions');
    Route::post('/promotions', [AdminController::class, 'storePromotion'])->name('promotions.store');
    Route::put('/promotions/{id}', [AdminController::class, 'updatePromotion'])->name('promotions.update');
    Route::delete('/promotions/{id}', [AdminController::class, 'destroyPromotion'])->name('promotions.destroy');

    // Court rates
    Route::get('/rates', [AdminController::class, 'rates'])->name('rates');
    Route::put('/rates', [AdminController::class, 'updateRates'])->name('rates.update');
    Route::post('/special-rates', [AdminController::class, 'storeSpecialRate'])->name('special-rates.store');
    Route::put('/special-rates/{id}', [AdminController::class, 'updateSpecialRate'])->name('special-rates.update');
    Route::delete('/special-rates/{id}', [AdminController::class, 'destroySpecialRate'])->name('special-rates.destroy');

    // Gallery
    Route::get('/gallery', [AdminController::class, 'gallery'])->name('gallery');
    Route::post('/gallery', [AdminController::class, 'storeGalleryItem'])->name('gallery.store');
    Route::put('/gallery/{id}', [AdminController::class, 'updateGalleryItem'])->name('gallery.update');
    Route::delete('/gallery/{id}', [AdminController::class, 'destroyGalleryItem'])->name('gallery.destroy');

    // Hours & Schedule
    Route::get('/hours', [AdminController::class, 'hours'])->name('hours');
    Route::put('/hours', [AdminController::class, 'updateOperatingHours'])->name('hours.update');
    Route::put('/announcement', [AdminController::class, 'updateAnnouncement'])->name('announcement.update');
});
