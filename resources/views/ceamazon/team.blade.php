@extends('layouts.app')
@section('description',
    "Conheça a equipe de $teamType->name do Ceamazon: profissionais dedicados que impulsionam a eficiência energética e
    a inovação na Amazônia.")
@section('title', $teamType->name)

@section('content')
    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            {{ $teamType->name }}</h2>


        <div class="space-y-3">
            @foreach ($teamMembers as $member)
                <x-team-member-card :member="$member" />
            @endforeach
        </div>
    </section>

@endsection
