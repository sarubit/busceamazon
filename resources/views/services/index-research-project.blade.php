@extends('layouts.app')
@section('description',
    'Descubra os projetos de pesquisa do Ceamazon, focados em tecnologia, sustentabilidade e
    inovação para o desenvolvimento regional e acadêmico.')
@section('title', 'Projetos de Pesquisa')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Projetos de Pesquisa</h2>

        <div class="grid w-full md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($researchProjects as $project)
                <div
                    class="w-full justify-self-center bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 flex flex-col">
                    <div class="rounded-t-lg py-10 w-full h-16 bg-ceama-green-light dark:bg-ceama-green-dark flex items-center justify-center">
                        <h5 class="text-2xl font-bold tracking-tight text-white text-center">
                            {{ $project->name }}
                        </h5>
                    </div>
                    <div class="bg-gray-100">
                        <img class="h-44 w-full justify-self-center"
                            src="{{ isset($project->image_path) ? asset('storage/' . $project->image_path) : asset('images/no-image.webp') }}"
                            alt="Imagem do projeto: {{ $project->name }}" loading="lazy">
                    </div>
                    <div class="p-5 flex flex-col flex-grow">

                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400 text-justify">
                            {{ $project->description }} </p>
                        <div class="mt-auto flex justify-center">
                            <a href="{{ route('research.project.show', $project->slug) }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-emerald-700 rounded-lg hover:bg-emerald-800 focus:ring-4 focus:outline-none focus:ring-emerald-300 dark:bg-emerald-600 dark:hover:bg-emerald-700 dark:focus:ring-emerald-800">
                                Ver mais

                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


    </section>
@endsection
