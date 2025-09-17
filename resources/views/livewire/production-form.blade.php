<div>
    <section class="container mx-auto my-10 px-4 lg:px-20">

        <div class="mb-8">
            <a href="{{ route('admin.productions') }}"
                class="text-white uppercase bg-ceama-green-light hover:bg-ceama-green-light/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                    fill="currentColor">
                    <path
                        d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                </svg>
            </a>
        </div>

        <div
            class="w-full max-w-2xl mx-auto p-3 bg-emerald-800 border border-gray-200 rounded-lg shadow sm:p-6 md:p-10 dark:bg-emerald-950 dark:border-gray-700">
            <form class="space-y-3 md:space-y-6 p-4" wire:submit.prevent="save" method="POST">
                @csrf
                <h3 class="text-2xl sm:text-3xl w-full text-center font-medium text-white dark:text-white">
                    {{ $productionId ? 'Atualizar' : 'Cadastrar' }}
                    Produção
                </h3>

                <div class="relative z-0 w-full mb-5 group">
                    <select wire:model.live="production_type" id="production_type"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-emerald-800 dark:bg-emerald-950 border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required>
                        <option selected>Selecione o tipo</option>
                        @foreach ($productionTypes as $type)
                            <option value="{{ $type->id }}" @selected($production_type == $type->id)>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="production_type"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Tipo
                        de Produção*</label>
                    @error('production_type')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" wire:model.live="title" id="title"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required />
                    <label for="title"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                        @switch($production_type)
                            @case(1)
                            @case(2)
                                Título Artigo*
                            @break

                            @case(6)
                                Nome do Software*
                            @break

                            @case(7)
                                Nome da Patente*
                            @break

                            @default
                                Título*
                        @endswitch

                    </label>
                    @error('title')
                        <div class="text-red-500" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" wire:model.live="link" id="link"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="link" />
                    <label for="link"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Link
                        de acesso</label>
                    @error('link')
                        <div class="text-red-500" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <textarea wire:model.live="abstract" id="abstract"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-inherit border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " rows="3"></textarea>
                    <label for="abstract"
                        class="absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 left-0 origin-[0] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 peer-focus:text-white">
                        {{ in_array($production_type, [6, 7]) ? 'Descrição' : 'Resumo' }}*
                    </label>
                    @error('abstract')
                        <div class="text-red-500" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="date" wire:model.live="date" id="date"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="false" />
                    <label for="date"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                        @switch($production_type)
                            @case(3)
                            @case(4)

                            @case(5)
                                Data da Defesa*
                            @break

                            @case(6)
                            @case(7)
                                Data de Registro*
                            @break

                            @default
                                Data*
                        @endswitch
                        @error('date')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                </div>

                {{-- Artigos em Revista --}}
                @if ($production_type == 1)
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="journal" id="journal"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="journal"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Revista*</label>
                        @error('journal')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="issn" id="issn"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="issn"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">ISSN*</label>
                        @error('issn')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- Artigos em Conferência --}}
                @if ($production_type == 2)
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="conference" id="conference"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="false" />
                        <label for="conference"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Conferência*</label>
                        @error('conference')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- Teses, Dissertações e Trabalhos de Conclusão --}}
                @if (in_array($production_type, [3, 4, 5]))
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="author" id="author"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="false" />
                        <label for="author"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Autor*</label>
                        @error('author')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="author_lattes" id="author_lattes"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="author_lattes"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Lattes
                            Autor</label>
                        @error('author_lattes')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="supervisor" id="supervisor"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="false" />
                        <label for="supervisor"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Orientador*</label>
                        @error('supervisor')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="supervisor_lattes" id="supervisor_lattes"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="supervisor_lattes"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Lattes
                            Orientador</label>
                        @error('supervisor_lattes')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="co_supervisor" id="co_supervisor"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="co_supervisor"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Coorientador</label>
                        @error('co_supervisor')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="co_supervisor_lattes" id="co_supervisor_lattes"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="co_supervisor_lattes"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Lattes
                            Coorientador</label>
                        @error('co_supervisor_lattes')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- Registros de Software, Patentes --}}
                @if (in_array($production_type, [6, 7]))
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="text" wire:model.live="registration_number" id="registration_number"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " autocomplete="false" />
                        <label for="registration_number"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Número
                            de Registro*</label>
                        @error('registration_number')
                            <div class="text-red-500" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- Autores --}}
                @if (in_array($production_type, [1, 2, 6, 7]))
                    <div class="flex justify-between">
                        <span class="text-xl font-semibold text-white">Autores</span>
                        <button type="button" wire:click="addAuthor"
                            class="text-white dark:text-gray-300 bg-emerald-700 hover:bg-emerald-900 rounded-full text-sm px-5 py-2.5 dark:bg-emerald-800 dark:hover:bg-emerald-900">Adicionar</button>
                    </div>

                    @foreach ($authors as $index => $author)
                        <div class="relative z-0 w-full mb-5 group" wire:key="author-{{ $index }}">
                            <input type="text" wire:model.live="authors.{{ $index }}"
                                id="authors.{{ $index }}"
                                class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                                placeholder=" " autocomplete="false" />

                            <button type="button" wire:click="removeAuthor({{ $index }})"
                                class="absolute top-1/2 -translate-y-1/2 right-2 text-red-500 hover:text-white hover:bg-red-600 font-medium rounded-full text-sm p-2.5">
                                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 448 512" fill="currentColor">
                                    <path
                                        d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                </svg>
                                <span class="sr-only">Remover autor</span>
                            </button>

                            <label for="authors.{{ $index }}"
                                class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nome
                                Completo*</label>

                            @error("authors.{$index}")
                                <div class="text-red-500">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                @endif

                <div class="relative w-full flex justify-center">
                    <button type="submit"
                        class="w-3/5 text-white bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-teal-800 dark:hover:bg-teal-700 dark:focus:ring-teal-800">{{ $productionId ? 'Atualizar' : 'Salvar' }}</button>
                </div>
            </form>
        </div>
    </section>

</div>
