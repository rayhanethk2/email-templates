<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');

    Route::get('/services', 'servicesIndex')->name('services.index');
    Route::get('/services/{slug}', 'service')->name('services.show');

    Route::get('/zones-d-intervention', 'zones')->name('zones.index');
    Route::get('/zones-d-intervention/{slug}', 'zone')->name('zones.show');

    Route::get('/a-propos', 'about')->name('about');

    Route::get('/faq', 'faq')->name('faq');

    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'sendContact')->middleware('throttle:6,1')->name('contact.send');

    Route::get('/mentions-legales', 'legal')->name('legal');

    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/robots.txt', 'robots')->name('robots');
});
