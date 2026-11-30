<?php

use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
], function () {
    Route::get('/', [LandingPageController::class, 'index'])->name('home');

    Route::get('/billing/{billing}', [LandingPageController::class, 'switchBilling'])
        ->where('billing', 'monthly|annual')
        ->name('billing.switch');
});