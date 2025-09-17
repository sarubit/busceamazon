@extends('layouts.app')
@section('description', 'Descubra o organograma do Ceamazon e como nossa estrutura organizacional impulsiona a eficiência energética na região amazônica.')
@section('title', 'Organograma')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Organograma</h2>

        <div>
            <img src="{{ asset('images/organograma.webp') }}" class="mx-auto" alt="Organograma do Ceamazon">
        </div>
    </section>

@endsection
