@extends('layouts.app')

@php
    $image = $post->getFirstMediaUrl('post-images');
    $date = $post->published_at?->locale('id');
@endphp

@section('title', ($post->seo_title ?: $post->title) . ' | DKPP Kota Jayapura')
@section('meta_description', $post->seo_description ?: \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($post->content))), 155))

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        ['label' => 'Berita'],
    ]" />

    <article class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
            @if ($post->postCategory)
                <span class="rounded-md bg-leaf/10 px-2 py-0.5 font-semibold text-leaf">{{ $post->postCategory->name }}</span>
            @endif
            @if ($date)
                <time datetime="{{ $date->toDateString() }}" class="text-muted">{{ $date->translatedFormat('l, j F Y') }}</time>
            @endif
        </div>

        <h1 data-animate="word-reveal" class="mt-3 text-3xl font-bold leading-tight text-charcoal sm:text-4xl">{{ $post->title }}</h1>

        @if (filled($image))
            <figure class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
                <img src="{{ $image }}" alt="" fetchpriority="high" decoding="async" class="mx-auto block h-auto max-h-[80vh] w-auto max-w-full object-contain">
            </figure>
        @endif

        <div class="post-content mt-8 text-base text-charcoal">
            {!! str($post->content)->sanitizeHtml() !!}
        </div>

        <div class="mt-10 border-t border-slate-200 pt-6">
            <x-button :href="route('home')" variant="outline">Kembali ke beranda</x-button>
        </div>
    </article>
@endsection
