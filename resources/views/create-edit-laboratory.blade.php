@extends('admin.layouts.app')

@section('title', isset($laboratory) ? 'Editar Laboratório' : 'Cadastrar Laboratório')
<x-editor-tinymce editorId="textarea#content" />

@section('content')
    <section class="container mx-auto my-8 px-4">
        <form action="{{ isset($laboratory) ? route('laboratory.update', $laboratory->slug) : route('laboratory.store') }}"
            method="POST">
            @csrf
            @if (isset($laboratory))
                @method('PUT')
            @endif

            <div class="mb-8">
                <a href="{{ route('admin.laboratories') }}"
                    class="text-white uppercase bg-ceama-green-light hover:bg-ceama-green-light/85 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-ceama-green-dark dark:hover:bg-ceama-green-dark/80">
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                        fill="currentColor">
                        <path
                            d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                    </svg>
                </a>
            </div>

            <div class="w-full md:flex md:gap-4 mb-3">
                <div class="relative mb-1 w-full md:w-8/12">
                    <input type="text" name="name" id="name"
                        class="block px-2.5 pb-2.5 pt-4 w-full text-xl text-gray-900 bg-transparent rounded-md border-1 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-zinc-500 focus:outline-none focus:ring-0 focus:border-zinc-600 peer"
                        placeholder=" " required value="{{ isset($laboratory) ? $laboratory->name : old('name') }}"
                        autocomplete="false" />
                    <label for="name"
                        class="absolute text-md text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white dark:bg-gray-900 px-2 peer-focus:px-2 peer-focus:text-zinc-600 peer-focus:dark:text-zinc-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">Nome
                        do Laboratório</label>
                    @error('name')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative mb-1 w-full md:w-4/12">
                    <input type="text" name="acronym" id="acronym"
                        class="block px-2.5 pb-2.5 pt-4 w-full text-xl text-gray-900 bg-transparent rounded-md border-1 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-zinc-500 focus:outline-none focus:ring-0 focus:border-zinc-600 peer"
                        placeholder=" " required value="{{ isset($laboratory) ? $laboratory->acronym : old('acronym') }}" />
                    <label for="acronym"
                        class="absolute text-md text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white dark:bg-gray-900 px-2 peer-focus:px-2 peer-focus:text-zinc-600 peer-focus:dark:text-zinc-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">Sigla
                        do Laboratório</label>
                    @error('acronym')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <textarea name="content" id="content">
                    {!! isset($laboratory)
                        ? str_replace('src="storage', 'src="' . asset('storage'), $laboratory->content)
                        : old('content') !!}
                </textarea>
                @error('content')
                    <div class="text-red-600" data-error-message>{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-center mt-4">
                <button type="submit"
                    class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-xl text-md px-16 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                    {{ isset($laboratory) ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </section>
@endsection
