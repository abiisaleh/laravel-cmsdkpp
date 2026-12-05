<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Gallery;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /** Indikator produksi yang diringkas di beranda; urutan mengikuti daftar ini. */
    private const PRODUCTION_INDICATORS = [
        'Produksi padi',
        'Produksi tanaman hortikultura',
        'Produksi tanaman jagung',
        'Produksi daging',
        'Populasi ternak',
    ];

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

        $performance = collect(config('portal.lppd_2025.performance', []))->keyBy('indicator');

        return view('pages.home', [
            'posts' => $posts,
            'documents' => $documents,
            'galleries' => $galleries,
            'productionIndicators' => collect(self::PRODUCTION_INDICATORS)
                ->map(fn (string $indicator) => $performance->get($indicator))
                ->filter()
                ->values(),
            'budget' => config('portal.lppd_2025.budget'),
            'source' => config('portal.lppd_2025.source'),
            'programs' => config('portal.lppd_2025.programs'),
        ]);
    }
}
