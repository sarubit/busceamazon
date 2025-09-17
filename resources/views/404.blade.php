@extends('layouts.app')
@section('title', 'Página não encontrada')

@section('content')
    <section class="flex flex-col items-center justify-center text-center space-y-6 py-12 px-4">
        <h1 class="text-5xl font-semibold text-gray-800">404</h1>
        <div class="max-w-lg space-y-4">
            <h3 class="text-2xl font-medium text-gray-700">A página solicitada não foi encontrada.</h3>
            <p class="text-lg text-gray-600">A URL pode estar incorreta ou a página que você está procurando não está mais
                disponível.</p>
        </div>
        <a href="{{ route('home') }}"
            class="inline-block mt-6 text-sm font-medium px-6 py-3 rounded-lg bg-green-700 text-white hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 transition duration-200 ease-in-out dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
            Voltar para o início
        </a>
    </section>
@endsection
