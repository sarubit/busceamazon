@props([
    'id' => null,
    'title' => 'Collapsible',
    'isSubmenu' => false,
])

<li>
    <button type="button"
        class="flex items-center justify-between w-full {{ $isSubmenu ? 'p-2 dark:text-gray-400' : 'py-2 px-3 rounded-lg dark:text-white' }} hover:bg-ceama-green-light dark:hover:bg-gray-700"
        data-collapse-target="{{ $id }}">
        <span>{{ $title }}</span>
        <svg class="w-4 h-4 transition-transform" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <ul id="{{ $id }}" class="hidden space-y-2 pl-6 transition-all duration-300 ease-in-out overflow-hidden max-h-0 opacity-0">
        {{ $slot }}
    </ul>
</li>
