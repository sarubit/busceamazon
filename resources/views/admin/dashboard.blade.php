@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <x-admin.dashboard-card :route="route('admin.news')" name="Notícias" />
            <x-admin.dashboard-card :route="route('admin.laboratories')" name="Laboratórios" />
            <x-admin.dashboard-card :route="route('admin.awards')" name="Prêmios" />
            <x-admin.dashboard-card :route="route('admin.honors')" name="Honrarias" />
            <x-admin.dashboard-card :route="route('admin.teams')" name="Equipe" />
            <x-admin.dashboard-card :route="route('admin.productions')" name="Produções" />
            <x-admin.dashboard-card :route="route('admin.research.projects')" name="Projetos de Pesquisa" />
            <x-admin.dashboard-card :route="route('admin.technical.consultancy')" name="Consultorias Técnicas" />
            <x-admin.dashboard-card :route="route('admin.training.course')" name="Treinamentos e Cursos" />
            <x-admin.dashboard-card :route="route('admin.software')" name="Softwares" />
            <x-admin.dashboard-card :route="route('admin.event')" name="Eventos de Aniversário" />
        </div>
    </section>
@endsection
