<?php

namespace App\Support;

use App\Models\DocumentCategory;
use App\Models\Page;
use App\Models\PostCategory;
use App\Settings\GeneralSetting;

class PortalSharedData
{
    public function make(): array
    {
        $navbar = [
            'Berita' => PostCategory::query()
                ->get(['name', 'slug'])
                ->map(fn ($category) => [
                    'name' => $category->name,
                    'link' => '/posts/category/' . $category->slug,
                ])
                ->all(),
        ];

        $pages = Page::query()
            ->select(['id', 'page_category_id', 'title', 'slug'])
            ->with('pageCategory:id,name')
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', today())
            ->orderBy('created_at')
            ->get();

        foreach ($pages as $page) {
            $item = [
                'title' => $page->title,
                'link' => '/page/' . $page->slug,
            ];

            if ($page->pageCategory !== null) {
                $navbar[$page->pageCategory->name][] = $item;
            } else {
                $navbar[] = $item;
            }
        }

        // Submenu Dokumen: jenis tingkat atas, urut sesuai urutan dibuat. Jenis yang punya anak
        // (mis. Perencanaan) tampil sebagai grup dropdown berisi `children`.
        $documentCategories = DocumentCategory::query()
            ->topLevel()
            ->with('children:id,parent_id,name,slug')
            ->orderBy('id')
            ->get(['id', 'name', 'slug'])
            ->map(fn (DocumentCategory $category) => [
                'name' => $category->name,
                'slug' => $category->slug,
                'children' => $category->children
                    ->map(fn (DocumentCategory $child) => ['name' => $child->name, 'slug' => $child->slug])
                    ->all(),
            ])
            ->all();

        return [
            'navbar' => $navbar,
            'documentCategories' => $documentCategories,
            'footer' => app(GeneralSetting::class)->toArray(),
        ];
    }
}