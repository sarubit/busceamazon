@extends('layouts.app')
@section('description',
    'Confira as produções do Ceamazon: artigos, trabalhos de conclusão, dissertações, teses, registros de softwares e
    patentes. Explore nosso acervo de conhecimento e inovação.')
@section('title', $productionType->name)

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-12/12 sm:w-2/3 xl:w-3/4 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            {{ $productionType->name }}</h2>

        @livewire('production-filter', compact('productionType'))
    </section>
@endsection
