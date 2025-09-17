@extends('layouts.app')
@php
    $description = Str::limit(
        trim(preg_replace('/[\x{00A0}\s]+/u', ' ', strip_tags(html_entity_decode($software->content)))),
        155,
    );
    $previousButton = url()->previous() !== url()->current() ? url()->previous() : route('software.index');
@endphp

@section('description', $description)
@section('social-image', isset($software->image_path) ? asset('storage/' . $software->image_path) :
    asset('images/social-media/ceamazon.jpg'))
@section('title', $software->name)

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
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
        <article class="text-sm md:text-lg dark:text-gray-300 prose p-2 max-w-none">
            {!! str_replace('src="storage', 'src="' . asset('storage'), $software->content) !!}
        </article>

    </section>
@endsection
