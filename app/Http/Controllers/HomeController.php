<?php

namespace App\Http\Controllers;

use App\Data\SanctuaryCatalog;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'heroSlides' => SanctuaryCatalog::heroSlides(),
            'services' => SanctuaryCatalog::services(),
            'offerings' => SanctuaryCatalog::offerings(),
            'storeProducts' => SanctuaryCatalog::storeProducts(),
            'sanctuaryData' => SanctuaryCatalog::frontendPayload(),
        ]);
    }
}
