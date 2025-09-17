@extends('layouts.app')
@section('description',
    'Conheça os laboratórios do Ceamazon, onde pesquisa e inovação geram soluções tecnológicas para
    diversos desafios científicos e industriais.')
@section('title', $laboratory->name)

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-12/12 sm:w-2/3 xl:w-3/4 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            {{ $laboratory->name }}</h2>

        <article class="text-sm md:text-lg dark:text-gray-300 prose p-2 max-w-none">
            {!! str_replace('src="storage', 'src="' . asset('storage'), $laboratory->content) !!}
        </article>
    </section>
@endsection
