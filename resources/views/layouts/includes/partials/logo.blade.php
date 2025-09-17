<a href="{{ route('home') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
    @if (true)
        <!-- Logo aniversário -->
        <img src="{{ asset('images/logos/ceamazon_15_anos_1.png') }}" class="h-11 xsm:h-16 lg:h-20 block !m-0"
            alt="Ceamazon Logo 15 anos">
    @else
        <!-- Logo escura (usada por padrão) -->
        <img src="{{ asset('images/logos/ceamazon-dark.webp') }}" class="h-11 xsm:h-16 lg:h-20 block dark:hidden !m-0"
            alt="Ceamazon Logo">

        <!-- Logo clara (usada no tema escuro) -->
        <img src="{{ asset('images/logos/ceamazon-light.webp') }}" class="h-11 xsm:h-16 lg:h-20  hidden dark:block !m-0"
            style="margin: 0 !important;" alt="Ceamazon Logo">
    @endif
</a>
