@extends('admin.layouts.app')
@section('title', isset($award) ? 'Editar Prêmio' : 'Cadastrar Novo Prêmio')

@section('content')

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <div class="mb-8">
            <a href="{{ route('admin.awards') }}"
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
            <form class="space-y-3 md:space-y-6 p-4"
                action="{{ isset($award) ? route('awards.update', $award->id) : route('awards.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @if (isset($award))
                    @method('PUT')
                @endif

                <h3 class="text-2xl sm:text-3xl w-full text-center font-medium text-white dark:text-white">
                    {{ isset($award) ? 'Atualizar' : 'Cadastrar' }} prêmio
                </h3>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="award_name" id="award_name"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required value="{{ isset($award) ? $award->award_name : old('award_name') }}" />
                    <label for="award_name"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nome
                        do Prêmio*</label>
                    @error('award_name')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="category" id="category"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="category"
                        value="{{ isset($award) ? $award->category : old('category') }}" />
                    <label for="category"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Categoria
                        do Prêmio*</label>
                    @error('category')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="number" name="position" id="position" data-input-counter data-input-counter-min="1"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="false"
                        value="{{ isset($award) ? $award->position : old('position') }}" />
                    <label for="position"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Colocação</label>
                    @error('position')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="date" name="award_date" id="award_date"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="false"
                        value="{{ isset($award) ? $award->award_date : old('award_date') }}" />
                    <label for="award_date"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Data
                        da Premiação</label>
                    @error('award_date')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="project_name" id="project_name"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="false"
                        value="{{ isset($award) ? $award->project_name : old('project_name') }}" />
                    <label for="project_name"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Título
                        do Projeto</label>
                    @error('project_name')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="organization_name" id="organization_name"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="false"
                        value="{{ isset($award) ? $award->organization_name : old('organization_name') }}" />
                    <label for="organization_name"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Organização
                        Premiadora*</label>
                    @error('organization_name')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <textarea name="description" id="description"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-inherit border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " rows="3">{{ isset($award) ? $award->description : old('description') }}</textarea>
                    <label for="description"
                        class="absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 left-0 origin-[0] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 peer-focus:text-white">
                        Descrição
                    </label>
                    @error('description')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex justify-between">
                    <span class="text-xl font-semibold text-white">Autores</span>
                    <button type="button" onclick="addAuthor()"
                        class="text-white dark:text-gray-300 bg-emerald-700 hover:bg-emerald-900 rounded-full text-sm px-5 py-2.5 dark:bg-emerald-800 dark:hover:bg-emerald-900">Adicionar</button>
                </div>

                <div id="authors-container">
                    @if (isset($award) && $award->authors)
                        @foreach ($award->authors as $author)
                            <x-input-author :name="$author" />
                        @endforeach
                    @else
                        <div class="relative z-0 w-full mb-5 group">
                            <input type="text" name="authors[]" id="authors"
                                class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                                placeholder=" " required autocomplete="false" value="{{ old('authors[]') }}" />
                            <label for="authors"
                                class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Autor*</label>
                            @error('authors')
                                <div class="text-red-600" data-error-message>{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>

                <div class="flex flex-col items-center justify-center w-full">
                    <label for="dropzone-photo" class="text-lg font-semibold text-white dark:text-gray-300 mb-2">
                        Imagem da Premiação
                    </label>

                    <label for="dropzone-photo" tabindex="0"
                        class="flex flex-col items-center justify-center w-full py-14 px-2 h-24 lg:h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-emerald-800 dark:bg-emerald-950 hover:bg-emerald-700 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-emerald-900 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600"
                        onkeydown="handleKeydown(event)">
                        <div class="flex flex-col items-center justify-center text-gray-300 dark:text-gray-400">
                            <svg class="w-8 h-8 mb-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="mb-2 text-sm"><span class="font-semibold">Clique para
                                    enviar</span> ou arraste e solte</p>
                            <p class="text-xs">PNG, JPG, JPEG (MAX. 640x640px)</p>
                        </div>

                        <input name="dropzone-photo" id="dropzone-photo" type="file" class="hidden"
                            accept="image/png, image/jpeg image/jpg" onchange="previewImage(event)" />
                        @error('dropzone-photo')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </label>

                    <div id="image-preview"
                        class="{{ isset($award->image_path) ? 'block' : 'hidden' }} mt-4 w-3/5 h-auto bg-slate-100">
                        <img id="preview-img" class="w-full h-full object-contain rounded-md"
                            src="{{ isset($award) && $award->image_path ? asset('storage/' . $award->image_path) : '' }}" />
                    </div>
                </div>

                <div class="relative w-full flex justify-center">
                    <button type="submit"
                        class="w-3/5 text-white bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-teal-800 dark:hover:bg-teal-700 dark:focus:ring-teal-800">{{ isset($award) ? 'Atualizar' : 'Salvar' }}</button>
                </div>
            </form>
        </div>
    </section>

@endsection

@push('scripts')
    <x-alert />
    <script>
        function addAuthor() {
            const container = document.getElementById('authors-container');

            const newAuthor = `
                @php
                    echo view('components.input-author')->render();
                @endphp
            `;

            container.insertAdjacentHTML('beforeend', newAuthor);
        }

        function removeAuthor(button) {
            button.parentElement.remove();
        }

        function previewImage(event) {
            const file = event.target.files[0];
            if (file?.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = ({
                    target
                }) => {
                    document.getElementById('preview-img').src = target.result;
                    document.getElementById('image-preview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function handleKeydown(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                document.getElementById('dropzone-photo').click();
            }
        }

        const dropzoneLabel = document.getElementById('dropzone-photo').parentElement;

        dropzoneLabel.addEventListener('dragover', e => {
            e.preventDefault();
            dropzoneLabel.classList.add('bg-green-700', 'dark:bg-green-800');
        });

        dropzoneLabel.addEventListener('dragleave', () => {
            dropzoneLabel.classList.remove('bg-green-700', 'dark:bg-green-800');
        });

        dropzoneLabel.addEventListener('drop', e => {
            e.preventDefault();
            dropzoneLabel.classList.remove('bg-green-700', 'dark:bg-green-800');

            const file = e.dataTransfer.files[0];
            if (file?.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = ({
                    target
                }) => {
                    document.getElementById('preview-img').src = target.result;
                    document.getElementById('image-preview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
                document.getElementById('dropzone-photo').files = e.dataTransfer.files;
            }
        });
    </script>
@endpush
