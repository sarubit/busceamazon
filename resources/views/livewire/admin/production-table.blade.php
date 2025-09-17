@section('title', 'Produções')

<div>
    <div class="relative max-w-screen-xl mx-auto">
        <div
            class="flex flex-col sm:flex-row py-4 px-5 sm:flex-wrap space-y-4 sm:space-y-0 items-center justify-between text-center sm:space-x-4">

            <label for="table-search" class="sr-only">Buscar</label>
            <div class="relative w-full sm:w-auto">
                <div
                    class="absolute inset-y-0 left-0 rtl:inset-r-0 rtl:right-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <input wire:model.live="search" type="search" id="table-search"
                    class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-full sm:w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Buscar">
            </div>

            <div class="flex-1 flex min-w-[200px] space-x-2">
                <div>
                    <label for="production_select" class="sr-only">Selecione o Tipo</label>
                    <select wire:model="selectedType" wire:change="filterProductions" id="production_select"
                        class="block w-auto py-2.5 px-4 text-xs text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300 ease-in-out hover:border-blue-300 dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:focus:ring-blue-500 dark:hover:border-blue-400">
                        <option value="*">Todos</option>
                        @foreach ($productionTypes as $type)
                            <option value="{{ $type->id }}" {{ $selectedType == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="year_select" class="sr-only">Selecione o Ano</label>
                    <select wire:model="selectedYear" wire:change="filterProductions" id="year_select"
                        class="block w-auto py-2.5 px-4 text-xs text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300 ease-in-out hover:border-blue-300 dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:focus:ring-blue-500 dark:hover:border-blue-400">
                        <option value="*">Todos</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="w-full sm:w-auto">
                <a href="{{ route('productions.create') }}"
                    class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-full text-sm px-5 py-2.5 text-center inline-flex items-center sm:ml-2">
                    <svg class="w-3.5 h-3.5 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="currentColor" viewBox="0 0 448 512">
                        <path
                            d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z" />
                    </svg>
                    Adicionar
                </a>
            </div>
        </div>
    </div>


    <div class="relative max-w-screen-xl mx-auto overflow-x-auto border shadow sm:rounded-lg select-none">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-md text-white uppercase bg-teal-800">
                <tr>
                    <th scope="col" class="px-6 py-6 w-auto max-w-full break-words">Título</th>
                    @switch($selectedType)
                        @case(1)
                            <th scope="col" class="px-6 py-6 text-center">Periódico</th>
                            <th scope="col" class="px-6 py-6 text-center">ISSN</th>
                        @break

                        @case(2)
                            <th scope="col" class="px-6 py-6 text-center">Conferência</th>
                        @break

                        @case(3)
                        @case(4)

                        @case(5)
                            <th scope="col" class="px-6 py-6 text-center">Autor</th>
                        @break

                        @case(6)
                        @case(7)
                            <th scope="col" class="px-6 py-6 text-center">Numero de Registro</th>
                        @break

                        @default
                    @endswitch
                    <th scope="col" class="px-6 py-6 text-center">Data</th>
                    <th scope="col" class="px-6 py-6 w-12 text-center">Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productions as $production)
                    <tr class="bg-white border-b border-gray-100 hover:bg-emerald-600 hover:text-white group">
                        <th scope="row" class="px-6 py-4 font-medium break-words">{{ $production->title }}</th>
                        @switch($selectedType)
                            @case(1)
                                <td scope="col" class="px-6 py-4 text-center">{{ $production->journalArticle->journal }}</td>
                                <td scope="col" class="px-6 py-4 text-center">{{ $production->journalArticle->issn }}</td>
                            @break

                            @case(2)
                                <td scope="col" class="px-6 py-4 text-center">
                                    {{ $production->conferenceArticle->conference }}</td>
                            @break

                            @case(3)
                            @case(4)

                            @case(5)
                                <td scope="col" class="px-6 py-4 text-center">{{ $production->authors->first()->name }}
                                </td>
                            @break

                            @case(6)
                            @case(7)
                                <td scope="col" class="px-6 py-4 text-center">
                                    {{ $production->softwarePatentRegistration->registration_number }}</td>
                            @break

                            @default
                        @endswitch
                        <td class="px-6 py-4 text-center">
                            {{ Carbon\Carbon::create($production->date)->format('d/m/Y') }}</td>
                        <td
                            class="px-6 py-4 flex justify-between opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity">
                            <a href="{{ route('admin.show.productions', $production->id) }}"
                                class="font-medium text-blue-800 p-1.5 rounded-md hover:bg-blue-800 hover:text-white">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 576 512">
                                    <path
                                        d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                                </svg>
                            </a>
                            <a href="{{ route('productions.edit', $production->id) }}"
                                class="font-medium text-yellow-300 p-1.5 rounded-md hover:bg-yellow-300 hover:text-white">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 512 512">
                                    <path
                                        d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1 0 32c0 8.8 7.2 16 16 16l32 0zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z" />
                                </svg>
                            </a>
                            <button onclick="confirmDelete({{ $production->id }})"
                                class="font-medium text-red-600 p-1.5 rounded-md hover:bg-red-600 hover:text-white">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 448 512">
                                    <path
                                        d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                </svg>
                                <form id="delete-form-{{ $production->id }}"
                                    action="{{ route('productions.destroy', $production->id) }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="max-w-screen-xl mx-auto mt-5">
        {{ $productions->links() }}
    </div>

</div>
