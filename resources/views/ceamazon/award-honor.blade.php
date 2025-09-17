@extends('layouts.app')
@section('description',
    'Conheça os prêmios e honrarias que destacam a excelência do Ceamazon em pesquisa e inovação na
    região amazônica.')
@section('title', 'Prêmios e Honrarias')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Prêmios</h2>

        <div class="space-y-3">
            @foreach ($awards as $award)
                <x-award-card :award="$award" />
            @endforeach
        </div>
    </section>

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Honrarias</h2>

            <div class="space-y-3">
                @foreach ($honors as $honor)
                    <x-honor-card :honor="$honor" />
                @endforeach
            </div>
    </section>

@endsection
