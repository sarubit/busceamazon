<!-- Menu Desktop -->
<div class="hidden lg:flex justify-start bg-ceama-green-light dark:bg-ceama-green-dark p-4">
    <div class="max-w-screen-xl mx-auto w-full">
        <ul class="flex space-x-4 font-normal text-md text-white items-center select-none">
            <x-header.navbar-link href="{{ route('home') }}">Início</x-header.navbar-link>

            {{-- Dropdown "Ceamazon" --}}
            <x-header.navbar-dropdown id="dropdownCeamazon" title="Ceamazon">
                <x-header.navbar-dropdown-item href="{{ route('about') }}">Sobre</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item href="{{ route('history') }}">Nossa
                    História</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item
                    href="{{ route('organogram') }}">Organograma</x-header.navbar-dropdown-item>

                {{-- Sub-dropdown para "Equipe" --}}
                <x-header.navbar-dropdown id="dropdownTeam" title="Equipe" :isSubmenu="true" width="w-72">
                    @foreach ($teamTypes as $type)
                        <x-header.navbar-dropdown-item
                            href="{{ route('team.index', $type->slug) }}">{{ $type->name }}</x-header.navbar-dropdown-item>
                    @endforeach
                </x-header.navbar-dropdown>

                <x-header.navbar-dropdown-item href="{{ route('award.honor') }}">Prêmios e
                    Honrarias</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item href="{{ route('visual.identity') }}">Identidade
                    Visual</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item href="{{ route('calendar') }}">Agenda de
                    Eventos</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item href="{{ route('reserve.space') }}">Reservar
                    Espaço</x-header.navbar-dropdown-item>
            </x-header.navbar-dropdown>

            {{-- Dropdown "Laboratórios" --}}
            <x-header.navbar-dropdown id="dropdownLaboratories" title="Laboratórios" width="w-70">
                @foreach ($laboratories as $laboratory)
                    <x-header.navbar-dropdown-item
                        href="{{ route('laboratory.show', $laboratory->slug) }}">{{ $laboratory->name }}</x-header.navbar-dropdown-item>
                @endforeach
            </x-header.navbar-dropdown>

            {{-- Dropdown "Serviços" --}}
            <x-header.navbar-dropdown id="dropdownServices" title="Serviços" width="w-45">
                <x-header.navbar-dropdown-item href="{{ route('research.project.index') }}">Projetos de
                    Pesquisa</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item href="{{ route('technical-consultancy.index') }}">Consultorias
                    Técnicas</x-header.navbar-dropdown-item>
                <x-header.navbar-dropdown-item href="{{ route('training.course.index') }}">Treinamentos e
                    Cursos</x-header.navbar-dropdown-item>

                <x-header.navbar-dropdown-item href="{{ route('bus.index') }}">Cadê o ônibus?</x-header.navbar-dropdown-item>

                {{-- Sub-dropdown de "Produtos" --}}
                <x-header.navbar-dropdown id="dropdownProducts" title="Produtos" :isSubmenu="true">
                    <x-header.navbar-dropdown-item
                        href="{{ route('software.index') }}">Softwares</x-header.navbar-dropdown-item>
                </x-header.navbar-dropdown>
            </x-header.navbar-dropdown>

            <x-header.navbar-link href="{{ route('postgraduate') }}">Pós-graduação</x-header.navbar-link>

            {{-- Dropdown "Produções" --}}
            <x-header.navbar-dropdown id="dropdownProductions" title="Produções" width="w-45">
                @foreach ($productionTypes as $type)
                    <x-header.navbar-dropdown-item
                        href="{{ route('productions.index', $type->slug) }}">{{ $type->name }}</x-header.navbar-dropdown-item>
                @endforeach
            </x-header.navbar-dropdown>

            <x-header.navbar-link href="{{ route('news.index') }}">Notícias</x-header.navbar-link>

            <x-header.navbar-link href="{{ route('contact') }}">Contatos</x-header.navbar-link>

            <x-header.navbar-link
                class="bg-yellow-400 text-white font-bold px-3 py-1 rounded-lg shadow-lg flex items-center gap-2 transition transform hover:scale-105 hover:bg-yellow-500 hover:text-white"
                href="{{ route('event.index') }}">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 448 512" fill="currentColor">
                    <path
                        d="M86.4 5.5L61.8 47.6C58 54.1 56 61.6 56 69.2L56 72c0 22.1 17.9 40 40 40s40-17.9 40-40l0-2.8c0-7.6-2-15-5.8-21.6L105.6 5.5C103.6 2.1 100 0 96 0s-7.6 2.1-9.6 5.5zm128 0L189.8 47.6c-3.8 6.5-5.8 14-5.8 21.6l0 2.8c0 22.1 17.9 40 40 40s40-17.9 40-40l0-2.8c0-7.6-2-15-5.8-21.6L233.6 5.5C231.6 2.1 228 0 224 0s-7.6 2.1-9.6 5.5zM317.8 47.6c-3.8 6.5-5.8 14-5.8 21.6l0 2.8c0 22.1 17.9 40 40 40s40-17.9 40-40l0-2.8c0-7.6-2-15-5.8-21.6L361.6 5.5C359.6 2.1 356 0 352 0s-7.6 2.1-9.6 5.5L317.8 47.6zM128 176c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 48c-35.3 0-64 28.7-64 64l0 71c8.3 5.2 18.1 9 28.8 9c13.5 0 27.2-6.1 38.4-13.4c5.4-3.5 9.9-7.1 13-9.7c1.5-1.3 2.7-2.4 3.5-3.1c.4-.4 .7-.6 .8-.8l.1-.1s0 0 0 0s0 0 0 0s0 0 0 0s0 0 0 0c3.1-3.2 7.4-4.9 11.9-4.8s8.6 2.1 11.6 5.4c0 0 0 0 0 0s0 0 0 0l.1 .1c.1 .1 .4 .4 .7 .7c.7 .7 1.7 1.7 3.1 3c2.8 2.6 6.8 6.1 11.8 9.5c10.2 7.1 23 13.1 36.3 13.1s26.1-6 36.3-13.1c5-3.5 9-6.9 11.8-9.5c1.4-1.3 2.4-2.3 3.1-3c.3-.3 .6-.6 .7-.7l.1-.1c3-3.5 7.4-5.4 12-5.4s9 2 12 5.4l.1 .1c.1 .1 .4 .4 .7 .7c.7 .7 1.7 1.7 3.1 3c2.8 2.6 6.8 6.1 11.8 9.5c10.2 7.1 23 13.1 36.3 13.1s26.1-6 36.3-13.1c5-3.5 9-6.9 11.8-9.5c1.4-1.3 2.4-2.3 3.1-3c.3-.3 .6-.6 .7-.7l.1-.1c2.9-3.4 7.1-5.3 11.6-5.4s8.7 1.6 11.9 4.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0l.1 .1c.2 .2 .4 .4 .8 .8c.8 .7 1.9 1.8 3.5 3.1c3.1 2.6 7.5 6.2 13 9.7c11.2 7.3 24.9 13.4 38.4 13.4c10.7 0 20.5-3.9 28.8-9l0-71c0-35.3-28.7-64-64-64l0-48c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 48-64 0 0-48c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 48-64 0 0-48zM448 394.6c-8.5 3.3-18.2 5.4-28.8 5.4c-22.5 0-42.4-9.9-55.8-18.6c-4.1-2.7-7.8-5.4-10.9-7.8c-2.8 2.4-6.1 5-9.8 7.5C329.8 390 310.6 400 288 400s-41.8-10-54.6-18.9c-3.5-2.4-6.7-4.9-9.4-7.2c-2.7 2.3-5.9 4.7-9.4 7.2C201.8 390 182.6 400 160 400s-41.8-10-54.6-18.9c-3.7-2.6-7-5.2-9.8-7.5c-3.1 2.4-6.8 5.1-10.9 7.8C71.2 390.1 51.3 400 28.8 400c-10.6 0-20.3-2.2-28.8-5.4L0 480c0 17.7 14.3 32 32 32l384 0c17.7 0 32-14.3 32-32l0-85.4z" />
                </svg>
                15 Anos
            </x-header.navbar-link>

        </ul>
    </div>
</div>
