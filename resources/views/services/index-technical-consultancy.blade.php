@extends('layouts.app')
@section('description',
    'Soluções especializadas em inovação, tecnologia e sustentabilidade na Amazônia. Conheça nossos
    serviços personalizados para o seu negócio.')
@section('title', 'Consultorias Técnicas')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Consultorias Técnicas</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($technicalConsultancies as $consultancie)
                <div
                    class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-gray-800 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col">
                    <div class="rounded-t-lg w-full h-16 bg-ceama-green-light dark:bg-ceama-green-dark flex items-center justify-center">
                        <h3 class="text-2xl font-semibold text-white text-center">{{ $consultancie->name }}</h3>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <p class="text-gray-600 dark:text-gray-100 text-justify">{{ $consultancie->description }}</p>
                        <div class="mt-5">
                            <ul class="list-disc list-inside text-gray-600 dark:text-gray-100">
                                @foreach (explode("\n", $consultancie->benefits) as $line)
                                    <li>{{ trim($line) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach

    </section>
@endsection
