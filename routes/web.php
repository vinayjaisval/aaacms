<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\OurservicesController;
use App\Http\Controllers\InvestorsController;

use Symfony\Component\HttpFoundation\Request;

Route::get('/', function () {
    return view('admin.login');
});

Route::get('dashboard', function () {
    return view('admin.index');
});



Route::get('/about-us/add', function () {
    return view('admin.pages.about_us.add');
});

Route::get('/about-us/edit', function () {
    return view('admin.pages.about_us.edit');
});
Route::get('/about-us', [PageController::class, 'about_us'])->name('about-us');

Route::post('/about-us/store', [PageController::class, 'store'])->name('about-us.store');
Route::get('/about-us/edit/{id}', [PageController::class, 'edit'])->name('about-us.edit');




//Our Services

Route::get('/our-services', function () {
    return view('admin.pages.our-services.index');
});


Route::get('/our-services', [OurservicesController::class, 'our_services'])->name('our-services');

Route::get('/our-services/add', function () {
    return view('admin.pages.our-services.add');
});

Route::get('/our-services/edit', function () {
    return view('admin.pages.our-services.edit');
});

Route::get('/our-services/{id}/edit', [OurservicesController::class, 'edit'])
     ->name('our-services.edit');

Route::put('/our-services/{id}/update', [OurservicesController::class, 'update'])
    ->name('our-services.update');


Route::post('/our-services/store', [OurservicesController::class, 'store'])->name('our-services.store');



// INVESTORS

Route::get('/investors', [InvestorsController::class, 'investors'])
    ->name('investors');

Route::post('/investors/store', [InvestorsController::class, 'store'])->name('investors.store');


Route::get('/investors/add', function () {
    return view('admin.pages.investors.add');
});

Route::get('/investors/edit', function () {
    return view('admin.pages.investors.edit');
});

Route::get('/investors/{id}/edit', [InvestorsController::class, 'edit'])
    ->name('investors.edit');

Route::put('/investors/{id}', [InvestorsController::class, 'update'])
    ->name('investors.update');




Route::get('/careers', function () {
    return view('admin.pages.careers.index');
});

Route::get('/careers/add', function () {
    return view('admin.pages.careers.add');
});

Route::get('/careers/edit', function () {
    return view('admin.pages.careers.edit');
});


Route::get('/contact-us', function () {
    return view('admin.pages.contact-us.index');
});

Route::get('/contact-us/add', function () {
    return view('admin.pages.contact-us.add');
});

Route::get('/contact-us/edit', function () {
    return view('admin.pages.contact-us.edit');
});
