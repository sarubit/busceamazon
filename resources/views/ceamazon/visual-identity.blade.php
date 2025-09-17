@extends('layouts.app')
@section('description',
    'Conheça a identidade visual do Ceamazon: cores, logos e diretrizes que representam nossa missão
    em eficiência energética e inovação na Amazônia.')
@section('title', 'Identidade Visual do Ceamazon')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Identidade Visual</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 text-white">
            <x-download-card title="Logo Ceamazon - Preta"
                image="{{ asset('images/logos/download/logo-ceamazon-preta.png') }}" alt="Logo Ceamazon Preta" />
            <x-download-card title="Logo Ceamazon - Branca"
                image="{{ asset('images/logos/download/logo-ceamazon-branca.png') }}" alt="Logo Ceamazon Branca" />
            <x-download-card title="Logo UFPA" image="{{ asset('images/logos/download/logo-ufpa.png') }}"
                alt="Logo UFPA" />
            <x-download-card title="Brasão UFPA - Colorido"
                image="{{ asset('images/logos/download/brasao-ufpa-colorido.png') }}" alt="Logo Brasão UFPA colorido" />
            <x-download-card title="Brasão UFPA - Branco"
                image="{{ asset('images/logos/download/brasao-ufpa-branco.png') }}" alt="Logo Brasão UFPA Branco" />
            <x-download-card title="Logo PPGEE" image="{{ asset('images/logos/download/logo-ppgee.png') }}"
                alt="Logo PPGEE" />
            <x-download-card title="Logo Ceamazon 15 Anos"
                image="{{ asset('images/logos/download/ceamazon_15_anos_1.png') }}" alt="Logo Ceamazon 15 Anos" />
            <x-download-card title="Logo Ceamazon 15 Anos"
                image="{{ asset('images/logos/download/ceamazon_15_anos_2.png') }}" alt="Logo Ceamazon 15 Anos" />
        </div>
    </section>

@endsection
