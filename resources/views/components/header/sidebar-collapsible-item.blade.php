@props([
    'href' => '#',
])

<li>
    <a href="{{ $href }}"
        class="block p-2 dark:text-gray-400 hover:bg-ceama-green-light dark:hover:bg-gray-700">
        {{ $slot }}
    </a>
</li>
