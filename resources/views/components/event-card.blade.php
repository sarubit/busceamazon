@props([
    'class' => '',
    'event',
])
@php
    $firstImagePath = optional($event->images()->first())->path;
    $imageUrl = $firstImagePath ? asset('storage/' . $firstImagePath) : asset('images/no-image.webp');
@endphp

<a href="{{ route('event.show', [$event->id, $event->slug]) }}"
    class="block rounded overflow-hidden shadow-sm text-cyan-950 dark:text-white hover:text-sky-700 dark:hover:text-teal-900 border border-gray-100 dark:border-gray-700 relative {{ $class }} transform transition-transform duration-300 hover:scale-105">
    <div class="w-full overflow-hidden">
        <img class="w-full h-[200px] object-cover" src="{{ $imageUrl }}" alt="Imagem do evento: {{ $event->title }}"
            loading="lazy">
    </div>

    <div class="p-4">
        <h3 class="text-md font-semibold mb-4">
            {{ $event->title }}
        </h3>
    </div>

    <div class="absolute bottom-2 right-2 text-xs text-gray-500">
        <span>{{ $event->created_at->translatedFormat('d \d\e F \d\e Y - H:i') }}</span>
    </div>
</a>
