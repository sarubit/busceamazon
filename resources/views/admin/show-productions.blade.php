@extends('admin.layouts.app')

@section('title', $production->title)

@section('content')
    <section class="container mx-auto p-2 lg:p-10 mt-6 mb-10 break-words">
        <div class="mb-10 flex justify-between">
            <a href="{{ route('admin.productions') }}"
                class="text-white uppercase bg-ceama-green-light hover:bg-ceama-green-light/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                </svg>
            </a>
            <a href="{{ route('productions.edit', $production->id) }}"
                class="text-white uppercase bg-amber-400 hover:bg-yellow-400/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1 0 32c0 8.8 7.2 16 16 16l32 0zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z" />
                </svg>
            </a>
        </div>
        <div>
            @if (in_array($production->production_type_id, [1, 2]))
                <div class="mt-4 p-4 bg-white shadow-md rounded-lg border border-gray-200">
                    <a href="{{ $production->link }}" class="text-lg font-semibold hover:text-blue-600 hover:underline">
                        {{ $production->title }}
                    </a>

                    <p class="mt-2 text-gray-700 text-sm">
                        {{ $production->abstract }}
                    </p>

                    <p class="mt-2 text-gray-500 text-sm italic">
                        {{ $production->authors->pluck('name')->implode(', ') }}
                    </p>

                    @if ($production->production_type_id == 1)
                        <span class="text-gray-600 text-xs block mt-1">
                            <strong>Periódico:</strong> {{ $production->journalArticle->journal }}.
                            <strong>ISSN:</strong>
                            {{ $production->journalArticle->issn }}.
                        </span>
                    @endif

                    @if ($production->production_type_id == 2)
                        <span class="text-gray-600 text-xs block mt-1">
                            <strong>Conferencia:</strong> {{ $production->conferenceArticle->conference }}.
                        </span>
                    @endif
                </div>
            @endif

            @if (in_array($production->production_type_id, [3, 4, 5]))
                <div class="mt-3 p-3 bg-white rounded-lg shadow-md border border-gray-200">
                    <div class="mb-2">
                        <a href="{{ $production->authors()->first()->lattes }}"
                            class="text-md font-semibold uppercase hover:text-blue-600 hover:underline">
                            {{ $production->authors()->first()->name }}
                        </a>
                    </div>

                    <a href="{{ $production->link }}"
                        class="block text-md font-semibold uppercase text-gray-900 hover:text-blue-700 hover:underline transition">
                        {{ $production->title }}
                    </a>

                    <p class="mt-2 text-sm text-gray-700 text-justify">
                        {{ $production->abstract }}
                    </p>

                    <div class="mt-3 text-sm">
                        <span class="font-semibold text-gray-800">Orientador(a): </span>
                        <a href="{{ $production->academicDocument->supervisor_lattes }}"
                            class="hover:text-blue-600 hover:underline">
                            {{ $production->academicDocument->supervisor }}
                        </a>
                    </div>

                    <div class="text-sm">
                        <span class="font-semibold text-gray-800">Coorientador(a): </span>
                        <a href="{{ $production->academicDocument->co_supervisor_lattes }}"
                            class="hover:text-blue-600 hover:underline">
                            {{ $production->academicDocument->co_supervisor }}
                        </a>
                    </div>

                    <div class="mt-2 text-sm text-gray-600 uppercase">
                        <span class="">Data da defesa:</span>
                        {{ Carbon\Carbon::create($production->date)->format('d/m/Y') }}
                    </div>
                </div>
            @endif

            @if (in_array($production->production_type_id, [6, 7]))
                <div class="mt-4 p-4 bg-white shadow-md rounded-lg border border-gray-200">
                    <a href="{{ $production->link }}" class="text-lg font-semibold hover:text-blue-600 hover:underline">
                        {{ $production->title }}
                    </a>

                    <p class="mt-2 text-gray-700 text-sm">
                        {{ $production->abstract }}
                    </p>

                    <p class="mt-2 text-gray-500 text-sm italic">
                        {{ $production->authors->pluck('name')->implode(', ') }}
                    </p>

                    <span class="text-gray-600 text-xs block mt-1">
                        <strong>Número de Registro:</strong>
                        {{ $production->softwarePatentRegistration->registration_number }}.
                    </span>
                </div>
            @endif
        </div>
    </section>
@endsection
