<div>
    <div class="relative max-w-screen-xl mx-auto flex justify-center">
        <div
            class="flex flex-col sm:flex-row py-4 px-5 sm:flex-wrap space-y-4 sm:space-y-0 items-center justify-between text-center sm:space-x-4">

            <label for="table-search" class="sr-only">Buscar</label>
            <div class="relative w-full sm:w-auto">
                <div
                    class="absolute inset-y-0 left-0 rtl:inset-r-0 rtl:right-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input wire:model.live="search" type="search" id="table-search"
                    class="block p-2 ps-10 text-sm text-gray-900 border dark:placeholder-gray-300 border-gray-300 rounded-lg w-full sm:w-80 bg-white focus:ring-blue-500 focus:border-blue-500 dark:bg-emerald-950 dark:border-emerald-900 dark:text-white"
                    placeholder="Buscar por Títulos, Resumos, Autores">
            </div>

            <div class="flex-1 flex justify-center min-w-[120px]">
                <div>
                    <label for="year_select" class="sr-only">Selecione o Ano</label>
                    <select wire:model="selectedYear" wire:change="filterProductions" id="year_select"
                        class="block w-[120px] py-2.5 px-4 text-xs text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300 ease-in-out hover:border-blue-300 dark:bg-emerald-950 dark:border-emerald-900 dark:text-gray-300 dark:focus:ring-blue-500 dark:hover:border-blue-400">
                        <option value="*">Todos</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @foreach ($productions as $production)
        @if (in_array($production->production_type_id, [1, 2]))
            <div
                class="mt-4 p-4 bg-white dark:bg-ceama-green-dark shadow-md rounded-lg border border-gray-200 dark:border-gray-600">
                <a href="{{ $production->link }}"
                    class="text-lg dark:text-gray-300 font-semibold hover:text-blue-600 hover:underline">
                    {{ $production->title }}
                </a>

                <p class="mt-2 text-gray-700 dark:text-gray-400 text-sm">
                    {{ $production->abstract }}
                </p>

                <p class="mt-2 text-gray-500 dark:text-gray-400 text-sm italic">
                    {{ $production->authors->pluck('name')->implode(', ') }}
                </p>

                @if ($production->production_type_id == 1)
                    <span class="text-gray-600 dark:text-gray-400 text-xs block mt-1">
                        <strong>Periódico:</strong> {{ $production->journalArticle->journal }}.
                        <strong>ISSN:</strong>
                        {{ $production->journalArticle->issn }}.
                    </span>
                @endif

                @if ($production->production_type_id == 2)
                    <span class="text-gray-600 dark:text-gray-400 text-xs block mt-1">
                        <strong>Conferencia:</strong> {{ $production->conferenceArticle->conference }}.
                    </span>
                @endif
            </div>
        @endif

        @if (in_array($production->production_type_id, [3, 4, 5]))
            <div
                class="mt-3 p-3 bg-white dark:bg-ceama-green-dark dark:text-gray-400 rounded-lg shadow-md border border-gray-200 dark:border-gray-600">
                <div class="mb-2">
                    <a href="{{ $production->authors()->first()->lattes }}"
                        class="text-md font-semibold uppercase hover:text-blue-600 hover:underline">
                        {{ $production->authors()->first()->name }}
                    </a>
                </div>

                <a href="{{ $production->link }}"
                    class="block text-md font-semibold uppercase text-gray-900 dark:text-gray-300 hover:text-blue-700 hover:underline transition">
                    {{ $production->title }}
                </a>

                <p class="mt-2 text-sm text-gray-700 dark:text-gray-400 text-justify">
                    {{ $production->abstract }}
                </p>

                <div class="mt-3 text-sm">
                    <span class="font-semibold text-gray-800 dark:text-gray-400">Orientador(a): </span>
                    <a href="{{ $production->academicDocument->supervisor_lattes }}"
                        class="hover:text-blue-600 hover:underline">
                        {{ $production->academicDocument->supervisor }}
                    </a>
                </div>

                @if (!empty($production->academicDocument->co_supervisor_lattes))
                    <div class="text-sm">
                        <span class="font-semibold text-gray-800 dark:text-gray-400">Coorientador(a): </span>
                        <a href="{{ $production->academicDocument->co_supervisor_lattes }}"
                            class="hover:text-blue-600 hover:underline">
                            {{ $production->academicDocument->co_supervisor }}
                        </a>
                    </div>
                @endif

                <div class="mt-2 text-sm text-gray-600 dark:text-gray-500 uppercase">
                    <span class="">Data da defesa:</span>
                    {{ Carbon\Carbon::create($production->date)->format('d/m/Y') }}
                </div>
            </div>
        @endif

        @if (in_array($production->production_type_id, [6, 7]))
            <div
                class="mt-4 p-4 bg-white dark:bg-ceama-green-dark dark:text-gray-400 shadow-md rounded-lg border border-gray-200 dark:border-gray-600">
                <a href="{{ $production->link }}"
                    class="text-lg dark:text-gray-300 font-semibold hover:text-blue-600 hover:underline">
                    {{ $production->title }}
                </a>

                <p class="mt-2 text-gray-700 dark:text-gray-400 text-sm">
                    {{ $production->abstract }}
                </p>

                <p class="mt-2 text-gray-500 dark:text-gray-400 text-sm italic">
                    {{ $production->authors->pluck('name')->implode(', ') }}
                </p>

                <span class="text-gray-600 dark:text-gray-400 text-xs block mt-1">
                    <strong>Número de Registro:</strong>
                    {{ $production->softwarePatentRegistration->registration_number }}.
                </span>

            </div>
        @endif
    @endforeach

    <div class="max-w-screen-xl mx-auto mt-5">
        {{ $productions->links() }}
    </div>

</div>
