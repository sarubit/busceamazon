<nav class="border-gray-200 bg-ceama-green-dark">
    <div class="max-w-screen-xl flex flex-wrap items-center mx-auto p-4">

        @if (auth()->check())
            <button type="button" data-drawer-target="drawer-navigation" data-drawer-show="drawer-navigation"
                class="inline-flex items-center justify-center p-2 w-10 h-10 text-sm text-gray-200 rounded-lg hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                aria-controls="drawer-navigation" aria-expanded="false">
                <span class="sr-only">Abrir menu lateral</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        @endif

        <a href="{{ route('dashboard') }}" class="flex items-center ml-2">
            <img src="{{ asset('images/logos/ceamazon-light.webp') }}" class="h-11 md:h-14" alt="Logo Ceamazon" />
        </a>
    </div>

    @if (auth()->check())
        <div id="drawer-navigation"
            class="fixed top-0 select-none left-0 z-40 w-72 h-screen p-4 overflow-y-auto transition-transform -translate-x-full text-white bg-teal-950"
            tabindex="-1" aria-labelledby="drawer-navigation-label">
            <h5 id="drawer-navigation-label" class="text-base font-semibold text-white">Menu
            </h5>
            <button type="button" data-drawer-hide="drawer-navigation" aria-controls="drawer-navigation"
                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 end-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="sr-only">Close menu</span>
            </button>
            <div class="py-4 overflow-y-auto">
                <ul class="space-y-2 font-medium mt-2">
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.news') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Notícias</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.laboratories') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Laboratórios</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.awards') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Prêmios</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.honors') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Honrarias</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.teams') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Equipe</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.productions') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Produções</span>
                        </a>
                    </li>

                    <li>
                        <button type="button"
                            class="flex items-center w-full p-2 text-base transition duration-75 rounded-lg group hover:bg-ceama-green-hover-dark dark:text-white dark:hover:bg-gray-700"
                            aria-controls="services-dropdown" data-collapse-toggle="services-dropdown">

                            <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Serviços</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 4 4 4-4" />
                            </svg>
                        </button>
                        <ul id="services-dropdown" class="hidden py-2 space-y-2 pl-6">

                            <li>
                                <a href="{{ route('admin.research.projects') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg group hover:bg-ceama-green-hover-dark dark:text-white dark:hover:bg-gray-700">Projetos
                                    de Pesquisa</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.technical.consultancy') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg group hover:bg-ceama-green-hover-dark dark:text-white dark:hover:bg-gray-700">Consultorias
                                    Técnicas</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.training.course') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg group hover:bg-ceama-green-hover-dark dark:text-white dark:hover:bg-gray-700">Treinamentos
                                    e Cursos</a>
                            </li>
                            <li>
                                <button type="button"
                                    class="flex items-center w-full p-2 text-base transition duration-75 rounded-lg group hover:bg-ceama-green-hover-dark dark:text-white dark:hover:bg-gray-700"
                                    aria-controls="products-dropdown" data-collapse-toggle="products-dropdown">

                                    <span class="flex-1 text-left rtl:text-right whitespace-nowrap">Produtos</span>
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 10 6">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 4 4 4-4" />
                                    </svg>
                                </button>
                                <ul id="products-dropdown" class="hidden py-2 space-y-2 pl-6">

                                    <li>
                                        <a href="{{ route('admin.software') }}"
                                            class="flex items-center w-full p-2 transition duration-75 rounded-lg group hover:bg-ceama-green-hover-dark dark:text-white dark:hover:bg-gray-700">Softwares</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="{{ route('admin.event') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Eventos de Aniversário</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('login.logout') }}"
                            class="flex items-center p-2 rounded-lg dark:text-white hover:bg-ceama-green-hover-dark dark:hover:bg-gray-700 group">
                            <span class="ms-2">Logout</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    @endif
</nav>
