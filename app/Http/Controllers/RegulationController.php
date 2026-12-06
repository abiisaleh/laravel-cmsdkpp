<?php

namespace App\Http\Controllers;

use App\Models\Regulation;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegulationController extends Controller
{
    public function __invoke(Request $request, string $category): View
    {
        $input = fn (string $key): string => is_string($value = $request->query($key)) ? trim($value) : '';

        $filters = [
            'q' => Str::limit($input('q'), 100, ''),
            'tahun' => preg_match('/^\d{4}$/', $input('tahun')) ? $input('tahun') : '',
        ];

        $regulations = Regulation::query()
            ->published()
            ->where('category', $category)
            ->with('media')
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';

                $query->where(function (Builder $query) use ($keyword): void {
                    $query->whereRaw('LOWER(title) LIKE ?', [$keyword])
                        ->orWhereRaw("LOWER(COALESCE(number, '')) LIKE ?", [$keyword])
                        ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$keyword]);
                });
            })
            ->when($filters['tahun'] !== '', fn (Builder $query) => $query->where('year', (int) $filters['tahun']))
            ->orderByDesc('year')
            ->orderByDesc('published_at')
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $years = Regulation::query()
            ->published()
            ->where('category', $category)
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn (int $year) => (string) $year);

        return view('pages.regulasi.index', [
            'category' => $category,
            'categoryLabel' => Regulation::CATEGORIES[$category],
            'categories' => Regulation::CATEGORIES,
            'regulations' => $regulations,
            'filters' => $filters,
            'hasFilters' => collect($filters)->contains(fn (string $value) => $value !== ''),
            'years' => $years,
        ]);
    }
}
