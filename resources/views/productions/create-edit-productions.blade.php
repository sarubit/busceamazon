@extends('admin.layouts.app')
@section('title', isset($production) ? 'Editar Produção' : 'Cadastrar Produção')

@section('content')
    @livewire('production-form', ['productionId' => $production->id ?? null])

    @push('scripts')
        <x-alert />
    @endpush
@endsection
