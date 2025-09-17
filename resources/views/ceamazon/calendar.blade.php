@extends('layouts.app')
@section('description',
    'Veja a programação completa de eventos, palestras e encontros especiais. Atualizações em tempo
    real e detalhes de cada evento.')
@section('title', 'Agenda de Eventos')

@section('content')

    <div class="container mx-auto mt-8 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Agenda de Eventos</h2>

        <div class="flex justify-center p-4">
            <iframe src="https://calendar.google.com/calendar/embed?src=ceamazon%40ufpa.br&ctz=America%2FBelem"
                style="border-width:0" width="100%" height="600" frameborder="0" scrolling="no"></iframe>
        </div>
    </div>

@endsection
