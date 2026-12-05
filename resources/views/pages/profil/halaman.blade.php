@extends('layouts.app')

@section('title', ($page->seo_title ?: $page->title) . ' | DKPP Kota Jayapura')
@section('meta_description', $page->seo_description ?: \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($page->content))), 155))

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Profil Dinas', 'href' => route('profil.index')],
        ['label' => $page->title],
    ]" />

    <article class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <h1 data-animate="word-reveal" class="text-3xl font-bold leading-tight text-charcoal sm:text-4xl">{{ $page->title }}</h1>

        <div class="post-content mt-8 text-base text-charcoal">
            {!! str($page->content)->sanitizeHtml() !!}
        </div>
    </article>
@endsection
