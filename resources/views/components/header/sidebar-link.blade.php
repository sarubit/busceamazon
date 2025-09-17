@props([
    'href' => '#',
])
<li>
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'block py-2 px-3 rounded hover:bg-ceama-green-light dark:text-white dark:hover:bg-gray-700']) }}>
        {{ $slot }}
    </a>
</li>
