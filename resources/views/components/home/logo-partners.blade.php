@props([
    'href' => '#',
    'src' => '#',
    'alt' => 'Logo Parceiro',
])

<a href="{{ $href }}" target="_blank"
    class="overflow-hidden rounded-2xl transform transition-transform duration-300 hover:scale-110 dark:bg-zinc-100 flex items-center justify-center">
    <div class="rounded-2xl">
        <img class="w-48" alt="{{ $alt }}" src="{{ $src }}">
    </div>
</a>
