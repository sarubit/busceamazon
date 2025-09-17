@extends('layouts.app')
@section('description',
    'Conheça os softwares do Ceamazon, com detalhes sobre recursos, benefícios e soluções para
    otimizar seu negócio.')
@section('title', 'Softwares')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Softwares</h2>

        <div class="grid w-full md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($softwares as $software)
                <div
                    class="w-full justify-self-center bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 flex flex-col">
                    <div class="rounded-t-lg w-full h-16 bg-ceama-green-light dark:bg-ceama-green-dark flex items-center justify-center">
                        <h5 class="text-2xl font-bold tracking-tight text-white text-center">
                            {{ $software->name }}
                        </h5>
                    </div>
                    <div class="bg-gray-100">
                        <img class="h-44 w-full justify-self-center"
                            src="{{ isset($software->image_path) ? asset('storage/' . $software->image_path) : asset('images/no-image.webp') }}"
                            alt="Imagem do projeto: {{ $software->name }}" loading="lazy">
                    </div>
                    <div class="p-5 flex flex-col flex-grow">

                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400 text-justify">
                            {{ $software->description }} </p>
                        <div class="mt-auto flex justify-center">
                            <a href="{{ route('software.show', $software->slug) }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Ver mais

                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


    </section>
@endsection
