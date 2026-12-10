<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Flyer;
use App\Models\Gallery;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $posts = Post::query()
            ->published()
            ->with(['postCategory', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $documents = Document::query()
            ->published()
            ->with(['documentCategory', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        // Tiga album terbit terbaru; tiap album tampil sebagai satu kartu dengan foto berganti.
        $galleries = Gallery::query()
            ->published()
            ->with('media')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        // Flyer beranda (tabel `flyers`); sementara berisi data dummy dari FlyerSeeder sampai admin menginputnya.
        $setting = app(\App\Settings\GeneralSetting::class);

        $flyers = collect($setting->flayer ?? [])
            ->filter()
            ->values();

        return view('pages.home', [
            'posts' => $posts,
            'documents' => $documents,
            'galleries' => $galleries,
            'flyers' => $flyers,
        ]);
    }
}
