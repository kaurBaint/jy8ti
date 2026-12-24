<?php

namespace App\Http\Controllers;

use App\Data\SanctuaryCatalog;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function show(string $slug): View
    {
        $service = SanctuaryCatalog::findServiceBySlug($slug);

        abort_if(! $service, 404);

        return view('pages.service-detail', [
            'service' => $service,
            'otherServices' => array_values(array_filter(
                SanctuaryCatalog::services(),
                fn (array $item) => $item['slug'] !== $slug
            )),
            'sanctuaryData' => SanctuaryCatalog::frontendPayload(),
        ]);
    }
}
