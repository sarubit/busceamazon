@props([
    'href' => '#',
])
<li>
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'hover:text-ceama-green-hover dark:hover:text-ceama-green-hover-dark']) }}>
        {{ $slot }}
    </a>
</li>
