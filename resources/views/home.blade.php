@extends('layouts.app')
@section('description',
    'Promovendo eficiência energética e sustentabilidade na Amazônia: pesquisa, inovação e soluções
    para os desafios únicos da região.')
@section('title', 'Ceamazon')

@section('content')

    <x-home.carousel class="max-w-screen-2xl mx-auto" :items="[
        ['src' => asset('images/slides/ceamazon.webp'), 'alt' => 'Imagem do prédio do Ceamazon'],
        ['src' => asset('images/slides/equipe.webp'), 'alt' => 'Equipe dos ônibus do projeto SIMA'],
    ]" interval="7000" />


    <div class="container mx-auto mt-8 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Notícias</h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($newsList as $news)
                <x-news-card :news="$news" />
            @endforeach
        </div>
    </div>

    <div class="container mx-auto mt-8 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Parceiros</h2>

        <div class="grid grid-cols-2 xsm:grid-cols-3 sm:grid-cols-4 lg:grid-cols-5 gap-5 justify-items-center">
            <x-home.logo-partners href="https://www.gov.br/aneel/pt-br" alt='Logo Aneel'
                src="{{ asset('images/logos/parceiros/logo-aneel.webp') }}" />
            <x-home.logo-partners href="https://www.byd.com.br" alt='Logo BYD'
                src="{{ asset('images/logos/parceiros/logo-byd.webp') }}" />
            <x-home.logo-partners href="https://www.cpqd.com.br" alt='Logo CPQD'
                src="{{ asset('images/logos/parceiros/logo-cpqd.webp') }}" />
            <x-home.logo-partners href="https://eletrobras.com/pt/Paginas/Home.aspx" alt='Logo Eletrobras'
                src="{{ asset('images/logos/parceiros/logo-eletrobras.webp') }}" />
            <x-home.logo-partners href="https://www.equatorialenergia.com.br" alt='Logo Equatorial Energia'
                src="{{ asset('images/logos/parceiros/logo-equatorial-energia.webp') }}" />
            <x-home.logo-partners href="https://www.fapespa.pa.gov.br" alt='Logo Fapespa'
                src="{{ asset('images/logos/parceiros/logo-fapespa.webp') }}" />
            <x-home.logo-partners href="https://www.norteenergiasa.com.br/pt-br" alt='Logo Norte Energia'
                src="{{ asset('images/logos/parceiros/logo-norte-energia.webp') }}" />
            <x-home.logo-partners href="https://www.pctguama.org.br" alt='Logo PCT Guamá'
                src="{{ asset('images/logos/parceiros/logo-pct-guama.webp') }}" />
            <x-home.logo-partners href="https://ppgee.propesp.ufpa.br/index.php/br" alt='Logo PPGEE'
                src="{{ asset('images/logos/parceiros/logo-ppgee.webp') }}" />
            <x-home.logo-partners href="https://www.sma-brasil.com/" alt='Logo SMA'
                src="{{ asset('images/logos/parceiros/logo-sma.webp') }}" />
            <x-home.logo-partners href="https://portalwegnorte.com.br/" alt='Logo Solar'
                src="{{ asset('images/logos/parceiros/logo-solar.webp') }}" />
            <x-home.logo-partners href="https://ufpa.br" alt='Logo UFPA'
                src="{{ asset('images/logos/parceiros/logo-ufpa.webp') }}" />
            <x-home.logo-partners href="https://vale.com" alt='Logo Vale'
                src="{{ asset('images/logos/parceiros/logo-vale.webp') }}" />
            <x-home.logo-partners href="https://www.weg.net/institutional/BR/pt/" alt='Logo WEG'
                src="{{ asset('images/logos/parceiros/logo-weg.webp') }}" />
        </div>
    </div>

    <div class="container mx-auto my-8 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Cooperações Internacionais</h2>

        <div class="grid grid-cols-2 xsm:grid-cols-3 sm:grid-cols-4 lg:grid-cols-5 gap-5 justify-items-center">
            <x-home.logo-partners href="https://www.giz.de/en/html/index.html" alt='Logo Giz'
                src="{{ asset('images/logos/parceiros/logo-giz.webp') }}" />

            <x-home.logo-partners href="https://www.hochschule-stralsund.de/" alt='Logo Host'
                src="{{ asset('images/logos/parceiros/logo-host.webp') }}" />
        </div>
    </div>

    <div id="15YearsModal" class="hidden">
        <div class="fixed inset-0 z-50 bg-black bg-opacity-60 flex items-center justify-center select-none">
            <div class="relative p-4">
                <button id="closeButton" class="absolute top-4 right-4 p-5 text-white text-3xl font-bold">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor">
                        <path
                            d="M376.6 84.5c11.3-13.6 9.5-33.8-4.1-45.1s-33.8-9.5-45.1 4.1L192 206 56.6 43.5C45.3 29.9 25.1 28.1 11.5 39.4S-3.9 70.9 7.4 84.5L150.3 256 7.4 427.5c-11.3 13.6-9.5 33.8 4.1 45.1s33.8 9.5 45.1-4.1L192 306 327.4 468.5c11.3 13.6 31.5 15.4 45.1 4.1s15.4-31.5 4.1-45.1L233.7 256 376.6 84.5z" />
                    </svg>
                </button>
                <img src="{{ asset('images/logos/ceamazon _15_anos_2.png') }}"
                    class="w-full max-w-6xl max-h-[80vh] h-auto rounded-lg" alt="Full Image">
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script type="module">
        document.addEventListener('DOMContentLoaded', () => {
            const targetEl = document.getElementById('15YearsModal');
            const closeButton = document.getElementById('closeButton');
            const body = document.body;

            if (sessionStorage.getItem('15YearsModalClosed') === 'true') {
                targetEl.classList.add('hidden');
            } else {
                targetEl.classList.remove('hidden');
                body.classList.add('overflow-hidden');
            }

            closeButton.addEventListener('click', () => {
                targetEl.classList.add('hidden');
                body.classList.remove('overflow-hidden');
                sessionStorage.setItem('15YearsModalClosed', 'true');
            });

            targetEl.querySelector('.bg-black').addEventListener('click', () => {
                targetEl.classList.add('hidden');
                body.classList.remove('overflow-hidden');
                sessionStorage.setItem('15YearsModalClosed', 'true');
            });
        });
    </script>
@endpush
