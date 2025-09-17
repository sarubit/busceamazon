<li>
    @if ($href)
        <a href="{{ $href }}"
            {{ $attributes->merge(['class' => 'block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white']) }}>
            {{ $slot }}
        </a>
    @else
        <button
            {{ $attributes->merge(['class' => 'block w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white']) }}>
            {{ $slot }}
        </button>
    @endif
</li>
