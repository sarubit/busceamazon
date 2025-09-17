@extends('layouts.app')
@section('description',
    'Conheça os cursos do Ceamazon e amplie seus conhecimentos em diversas áreas. Qualificação
    profissional com conteúdo de qualidade e aprendizado acessível.')
@section('title', 'Treinamentos e Cursos')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Treinamentos e Cursos</h2>


        <div class="grid md:grid-cols-2 gap-6 p-6">

            @foreach ($courses as $course)
                <div
                    class="bg-white dark:bg-teal-950 rounded-2xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700 flex flex-col h-full">
                    <div class="bg-green-600 text-white text-center py-4 text-lg font-semibold">
                        {{ $course->name }}
                    </div>

                    <div class="p-6 flex-grow">
                        <ul class="list-disc pl-5 space-y-2 text-gray-700 dark:text-gray-300">
                            @foreach (explode("\n", $course->description) as $line)
                                <li>{{ trim($line) }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div
                        class="bg-gray-100 dark:bg-emerald-800 p-4 flex justify-between items-center text-gray-800 dark:text-gray-200 text-sm mt-auto">
                        <div class="flex items-center space-x-2">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor"
                                viewBox="0 0 512 512">
                                <path
                                    d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z" />
                            </svg>
                            <span><strong>Carga Horária:</strong>
                                {{ $course->workload == floor($course->workload) ? (int) $course->workload : str_replace('.', ',', $course->workload) }}
                                horas</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor"
                                viewBox="0 0 512 512">
                                <path
                                    d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z" />
                            </svg>
                            <span><strong>Oferta:</strong> {{ $course->estimated_offer }}</span>
                        </div>
                    </div>
                </div>
            @endforeach

    </section>
@endsection
