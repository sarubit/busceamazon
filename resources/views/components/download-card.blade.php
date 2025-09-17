<div class="bg-emerald-700 rounded-lg shadow-md p-4 flex flex-col items-center">
    <img src="{{ $image }}" alt="{{ $alt }}" class="w-44 h-44 object-contain mb-3">
    <h3 class="text-lg font-semibold">{{ $title }}</h3>
    <a href="{{ $image }}" download
        class="mt-5 inline-flex items-center px-4 py-2 bg-teal-500 text-white text-sm font-medium rounded-lg shadow-md hover:bg-teal-400 transition">
        Baixar
    </a>
</div>
