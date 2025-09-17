@props([
    'id' => null,
    'title' => 'Dropdown',
    'isSubmenu' => false,
    'width' => 'w-44',
])

<li>
    <button id="{{ $id }}Button" data-dropdown-toggle="{{ $id }}"
        data-dropdown-placement="{{ $isSubmenu ? 'right-start' : 'bottom-start' }}"
        {{ $attributes->merge(['class' => 'flex items-center justify-between w-full ' . ($isSubmenu ? 'px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white' : 'hover:text-ceama-green-hover dark:hover:text-ceama-green-hover-dark')]) }}>
        {{ $title }}
        <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 10 6">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 4 4 4-4" />
        </svg>
    </button>

    <!-- Dropdown menu -->
    <div id="{{ $id }}"
        class="z-10 hidden absolute {{ $isSubmenu ? 'left-full top-0 ml-1' : 'left-0 mt-2' }} font-normal bg-white divide-y divide-gray-100 rounded-lg shadow {{ $width }} dark:bg-gray-700 dark:divide-gray-600">
        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200">
            {{ $slot }}
        </ul>
    </div>
</li>
