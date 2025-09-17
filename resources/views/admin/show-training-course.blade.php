@extends('admin.layouts.app')

@section('title', $trainingCourse->name)

@section('content')
    <section class="container mx-auto p-2 lg:p-10 mt-6 mb-10 break-words">
        <div class="mb-10 flex justify-between">
            <a href="{{ route('admin.training.course') }}"
                class="text-white uppercase bg-ceama-green-light hover:bg-ceama-green-light/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                </svg>
            </a>
            <a href="{{ route('training.course.edit', $trainingCourse->slug) }}"
                class="text-white uppercase bg-amber-400 hover:bg-yellow-400/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1 0 32c0 8.8 7.2 16 16 16l32 0zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z" />
                </svg>
            </a>
        </div>
        <div class="max-w-xl mx-auto">
            <div
                class="bg-white dark:bg-teal-950 rounded-2xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700 flex flex-col h-full">
                <div class="bg-green-600 text-white text-center py-4 text-lg font-semibold">
                    {{ $trainingCourse->name }}
                </div>

                <div class="p-6 flex-grow">
                    <ul class="list-disc pl-5 space-y-2 text-gray-700 dark:text-gray-300">
                        @foreach (explode("\n", $trainingCourse->description) as $line)
                            <li>{{ trim($line) }}</li>
                        @endforeach
                    </ul>
                </div>

                <div
                    class="bg-gray-100 dark:bg-emerald-800 p-4 flex justify-between items-center text-gray-800 dark:text-gray-200 text-sm mt-auto">
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 512 512">
                            <path
                                d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z" />
                        </svg>
                        <span><strong>Carga Horária:</strong>
                            {{ $trainingCourse->workload == floor($trainingCourse->workload) ? (int) $trainingCourse->workload : str_replace('.', ',', $trainingCourse->workload) }}
                            horas</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 512 512">
                            <path
                                d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z" />
                        </svg>
                        <span><strong>Oferta:</strong> {{ $trainingCourse->estimated_offer }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
