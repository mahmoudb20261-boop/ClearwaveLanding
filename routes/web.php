<?php

use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('home');

Route::get('/language/{locale}', [LandingPageController::class, 'switchLanguage'])
    ->where('locale', 'en|ar')
    ->name('language.switch');

Route::get('/billing/{billing}', [LandingPageController::class, 'switchBilling'])
    ->where('billing', 'monthly|annual')
    ->name('billing.switch');