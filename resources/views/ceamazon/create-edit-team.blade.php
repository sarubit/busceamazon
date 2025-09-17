@extends('admin.layouts.app')

@section('title', isset($team) ? 'Editar Membro' : 'Cadastrar Novo Membro')

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">

        <div class="mb-8">
            <a href="{{ route('admin.teams') }}"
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
                action="{{ isset($team) ? route('teams.update', $team->id) : route('teams.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @if (isset($team))
                    @method('PUT')
                @endif
                <h3 class="text-2xl sm:text-3xl w-full text-center font-medium text-white dark:text-white">
                    {{ isset($team) ? 'Atualizar' : 'Cadastrar' }} membro
                </h3>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="name" id="name"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="name"
                        value="{{ isset($team) ? $team->name : old('name') }}" />
                    <label for="name"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nome*</label>
                    @error('name')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <select name="team_type" id="team_type"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-emerald-800 dark:bg-emerald-950 border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required>
                        <option selected disabled>Selecione o tipo</option>
                        @foreach ($teamTypes as $teamType)
                            <option @if (old('team_type', $team->team_type_id ?? '') == $teamType->id) selected @endif value="{{ $teamType->id }}">
                                {{ $teamType->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="team_type"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Tipo
                        de Membro*</label>
                    @error('team_type')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="email" name="email" id="email"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="email"
                        value="{{ isset($team) ? $team->email : old('email') }}" />
                    <label for="email"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
                    @error('email')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="lattes" id="lattes"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="false" value="{{ isset($team) ? $team->lattes : old('lattes') }}" />
                    <label for="lattes"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Lattes</label>
                    @error('lattes')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="researchgate" id="researchgate"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="false"
                        value="{{ isset($team) ? $team->researchgate : old('researchgate') }}" />
                    <label for="researchgate"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Researchgate</label>
                    @error('researchgate')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="linkedin" id="linkedin"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " autocomplete="false"
                        value="{{ isset($team) ? $team->linkedin : old('linkedin') }}" />
                    <label for="linkedin"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Linkedin</label>
                    @error('linkedin')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <textarea name="description" id="description"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-inherit border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " rows="3" required>{{ isset($team) ? $team->description : old('description') }}</textarea>
                    <label for="description"
                        class="absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 left-0 origin-[0] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 peer-focus:text-white">
                        Descrição*
                    </label>
                    @error('description')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex flex-col items-center justify-center w-full">
                    <label for="dropzone-photo" class="text-lg font-semibold text-white dark:text-gray-300 mb-2">
                        Selecione uma foto para o perfil
                    </label>

                    <label for="dropzone-photo" tabindex="0"
                        class="flex flex-col items-center justify-center w-full py-14 px-2 h-24 lg:h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-emerald-800 dark:bg-emerald-950 hover:bg-emerald-700 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-emerald-900 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600"
                        onkeydown="handleKeydown(event)">
                        <div class="flex flex-col items-center justify-center text-gray-300 dark:text-gray-400">
                            <svg class="w-8 h-8 mb-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 20 16">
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
                        class="{{ isset($team->photo_path) ? 'block' : 'hidden' }} mt-4 w-3/5 h-auto bg-slate-100">
                        <img id="preview-img" class="w-full h-full object-contain rounded-md"
                            src="{{ isset($team) && $team->photo_path ? asset('storage/' . $team->photo_path) : '' }}" />
                    </div>
                </div>

                <div class="relative w-full flex justify-center">
                    <button type="submit"
                        class="w-3/5 text-white bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-teal-800 dark:hover:bg-teal-700 dark:focus:ring-teal-800">{{ isset($team) ? 'Atualizar' : 'Salvar' }}</button>
                </div>
            </form>
        </div>
    </section>

@endsection

@push('scripts')
    <x-alert />
    <script>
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
