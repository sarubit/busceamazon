<nav class="fixed top-0 left-0 right-0 z-50 bg-white dark:bg-ceama-dark">
    <div
        class="max-w-screen-xl flex flex-wrap sm:gap-10 items-center justify-between mx-auto px-4 pt-4 pb-1 border-b md:border-none dark:border-gray-800">

        {{-- Logo e botão hamburger --}}
        <div class="flex items-center space-x-4 w-full sm:w-auto justify-center">
            {{-- Botão abrir sidebar mobile --}}
            <div class="lg:hidden absolute sm:relative left-2 sm:left-0">
                @include('layouts.includes.partials.mobile-button')
            </div>

            {{-- Logo --}}
            @include('layouts.includes.partials.logo')
        </div>

        {{-- Barra de busca e botão de tema (desktop) --}}
        <div class="flex items-center w-full sm:flex-1 sm:justify-between sm:space-x-4 mt-3 sm:mt-0">
            {{-- Barra de busca --}}
            <div class="flex-1">
                @livewire('search-bar')
            </div>

            {{-- Botão de troca de tema (desktop) --}}
            <div class="hidden lg:block">
                <x-header.toggle-theme></x-header.toggle-theme>
            </div>
        </div>
    </div>

    {{-- Menu desktop --}}
    @include('layouts.includes.partials.navbar')

    {{-- Menu mobile --}}
    @include('layouts.includes.partials.sidebar')
</nav>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggles = document.querySelectorAll('.theme-toggle');
            const htmlElement = document.documentElement;

            // Função para alternar o tema
            function toggleTheme() {
                const isDark = htmlElement.classList.toggle('dark'); // Adiciona ou remove a classe 'dark'
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                updateIcons(isDark);
            }

            // Atualiza os ícones com base no tema
            function updateIcons(isDark) {
                document.querySelectorAll('.theme-icon-dark').forEach(icon => {
                    icon.classList.toggle('hidden', isDark);
                });
                document.querySelectorAll('.theme-icon-light').forEach(icon => {
                    icon.classList.toggle('hidden', !isDark);
                });
            }

            // Detecta e aplica o tema inicial
            const savedTheme = localStorage.getItem('theme') === 'dark';
            htmlElement.classList.toggle('dark', savedTheme);
            updateIcons(savedTheme);

            // Adiciona o evento de clique a cada botão
            themeToggles.forEach(button => {
                button.addEventListener('click', toggleTheme);
            });
        });
    </script>
@endpush
