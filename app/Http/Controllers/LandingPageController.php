<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function index(): View
    {
        $locale = session('locale', 'en');
        $billing = session('billing', 'monthly');

        App::setLocale($locale);

        $plans = Plan::orderBy('id')->get();

        return view('welcome', compact('plans', 'locale', 'billing'));
    }

    public function switchLanguage(string $locale): RedirectResponse
    {
        session(['locale' => $locale]);

        return redirect()->route('home');
    }

    public function switchBilling(string $billing): RedirectResponse
    {
        session(['billing' => $billing]);

return redirect()->route('home');    }
}