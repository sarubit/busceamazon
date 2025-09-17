@extends('layouts.app')
@section('description',
    'Confira a programação completa dos eventos comemorativos dos 15 anos do Ceamazon! Participe das
    celebrações especiais e não perca nenhuma atividade deste marco importante na história do Ceamazon.')
@section('title', 'Eventos de Aniversário')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Ceamazon 15 anos</h2>


        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>

        <div class="max-w-md mx-auto">
            {{ $events->links() }}
        </div>
    </section>
@endsection
