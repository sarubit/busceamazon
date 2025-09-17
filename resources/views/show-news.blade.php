@extends('layouts.app')

@php
    $description = Str::limit(
        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($news->content)))),
        155,
    );
    $previousButton = url()->previous() !== url()->current() ? url()->previous() : route('news.index');
    $firstImagePath = optional($news->images()->first())->path;
    $imageUrl = $firstImagePath ? asset('storage/' . $firstImagePath) : asset('images/no-image.webp');
    $socialImageUrl = $firstImagePath ? asset('storage/' . $firstImagePath) : asset('images/social-media/ceamazon.jpg');
@endphp

@section('description', !empty($description) ? $description : $news->title)
@section('social-image', $socialImageUrl)
@section('title', $news->title)

@section('content')
    @push('head')
        <script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "NewsArticle",
            "headline": "{{ $news->title }}",
            "datePublished": "{{ $news->created_at->toIso8601String() }}",
            "dateModified": "{{ $news->updated_at->toIso8601String() }}",
            "publisher": {
                "@type": "Organization",
                "name": "Ceamazon",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('images/social-media/logo-ceamazon-preta.png') }}"
                }
            },
            "description": "{{ !empty(trim($description)) ? $description : $news->title }}"
            "image": {
                "@type": "ImageObject",
                "url": "{{ $imageUrl }}"
            }
        }
        </script>
    @endpush

    <section class="container mx-auto p-2 lg:p-10 mt-6 mb-10 break-words">
        <div class="mb-10">
            <a href="{{ $previousButton }}"
                class="text-white uppercase bg-ceama-green-light hover:bg-ceama-green-light/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                </svg>
            </a>
        </div>

        <div class="text-xs text-gray-500 dark:text-gray-300">
            <span>Postado em {{ $news->created_at->translatedFormat('d \d\e F \d\e Y à\s H:i') }} -
                Atualizado {{ $news->updated_at->diffForHumans() }}</span>
        </div>

        <h1 class="text-2xl md:text-4xl xl:text-5xl font-semibold text-gray-800 dark:text-gray-300 my-6">
            {{ $news->title }}</h1>
        <article class="text-sm md:text-lg dark:text-gray-300 prose p-2 max-w-none">
            {!! str_replace('src="storage', 'src="' . asset('storage'), $news->content) !!}
        </article>
    </section>
@endsection
