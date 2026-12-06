<?php

namespace App\Http\Middleware;

use App\Support\PortalSharedData;
use App\Support\SiteSettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Membagikan data bersama portal (menu CMS dan pengaturan footer) ke semua view Blade
 * sebelum response dibuat. Data diambil satu kali per request.
 */
class AppendPortalSharedData
{
    public function __construct(private PortalSharedData $sharedData) {}

    public function handle(Request $request, Closure $next): Response
    {
        try {
            $shared = $this->sharedData->make();
        } catch (Throwable $exception) {
            // Halaman tetap tampil dengan menu dan footer bawaan bila data CMS gagal dibaca.
            report($exception);
            $shared = ['navbar' => [], 'documentCategories' => [], 'footer' => []];
        }

        View::share([
            'navbar' => $shared['navbar'],
            'documentCategories' => $shared['documentCategories'] ?? [],
            'footer' => $shared['footer'],
            'site' => SiteSettings::fromArray($shared['footer']),
        ]);

        return $next($request);
    }
}
