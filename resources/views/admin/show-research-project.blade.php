@extends('admin.layouts.app')

@section('title', $researchProject->name)

@section('content')
    <section class="container mx-auto p-2 lg:p-10 mt-6 mb-10 break-words">
        <div class="mb-10 flex justify-between">
            <a href="{{ route('admin.research.projects') }}"
                class="text-white uppercase bg-ceama-green-light hover:bg-ceama-green-light/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                </svg>
            </a>
            <a href="{{ route('research.projects.edit', $researchProject->slug) }}"
                class="text-white uppercase bg-amber-400 hover:bg-yellow-400/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1 0 32c0 8.8 7.2 16 16 16l32 0zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z" />
                </svg>
            </a>
        </div>

        <div id="step-1" class="container mx-auto my-10 px-4 lg:px-20">
            <div class="max-w-sm mx-auto">
                <div
                    class="w-full justify-self-center bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 flex flex-col">
                    <div class="bg-gray-100 rounded-t-lg">
                        @if ($researchProject->image_path)
                            <img class="rounded-t-lg h-44 w-full justify-self-center"
                                src="{{ asset('storage/' . $researchProject->image_path) }}"
                                alt="Logo {{ $researchProject->name }}" />
                        @else
                            <div class="rounded-t-lg h-44 w-full flex justify-center items-center">
                                <svg class="w-20 h-20 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 640 512" fill="currentColor">
                                    <path
                                        d="M384 96l0 224L64 320 64 96l320 0zM64 32C28.7 32 0 60.7 0 96L0 320c0 35.3 28.7 64 64 64l117.3 0-10.7 32L96 416c-17.7 0-32 14.3-32 32s14.3 32 32 32l256 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-74.7 0-10.7-32L384 384c35.3 0 64-28.7 64-64l0-224c0-35.3-28.7-64-64-64L64 32zm464 0c-26.5 0-48 21.5-48 48l0 352c0 26.5 21.5 48 48 48l64 0c26.5 0 48-21.5 48-48l0-352c0-26.5-21.5-48-48-48l-64 0zm16 64l32 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zm-16 80c0-8.8 7.2-16 16-16l32 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16zm32 160a32 32 0 1 1 0 64 32 32 0 1 1 0-64z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-5 flex flex-col flex-grow">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ $researchProject->name }}
                        </h5>
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400"> {{ $researchProject->description }}
                        </p>
                        <div class="mt-auto flex justify-center">
                            <a href="{{ route('admin.show.research.projects', $researchProject->slug) }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Ver mais
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex w-full justify-end">
                <button type="button" onclick="nextStep(2)"
                    class="mt-10 text-white bg-teal-500 hover:bg-teal-600 font-medium rounded-lg text-lg px-5 py-2.5 text-center">
                    Próximo
                </button>
            </div>
        </div>

        <div id="step-2" class="container mx-auto my-8 px-4 hidden">
            <h3 class="text-2xl sm:text-3xl w-full text-center font-medium mb-4 dark:text-white">
                Contéudo da Página do Projeto
            </h3>
            <hr class="h-px my-8 bg-gray-200 border-0 dark:bg-gray-700">

            <section class="container mx-auto mt-10 px-4 lg:px-20">
                <article class="text-sm md:text-lg dark:text-gray-300 prose p-2 max-w-none">
                    {!! str_replace('src="storage', 'src="' . asset('storage'), $researchProject->content) !!}
                </article>
            </section>

            <div class="flex w-full justify-start">
                <button type="button" onclick="prevStep(1)"
                    class="mt-10 text-white bg-gray-500 hover:bg-gray-600 font-medium rounded-lg text-lg px-5 py-2.5 text-center">
                    Anterior
                </button>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            function nextStep(step) {
                document.getElementById('step-1').classList.add('hidden');
                document.getElementById('step-2').classList.remove('hidden');
            }

            function prevStep(step) {
                document.getElementById('step-2').classList.add('hidden');
                document.getElementById('step-1').classList.remove('hidden');
            }
        </script>
    @endpush
@endsection
