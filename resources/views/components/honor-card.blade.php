<div
    class="flex flex-col md:flex-row items-start bg-white dark:bg-emerald-950 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden mb-4">
    <div class="w-full md:w-1/3 h-64 bg-gray-100 dark:bg-gray-500 overflow-hidden">
        @if ($honor->image_path)
            <img src="{{ asset('storage/' . $honor->image_path) }}" alt="{{ $honor->name }}"
                class="object-cover w-full h-full">
        @endif
    </div>

    <div class="px-6 py-2 md:w-2/3 space-y-1">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-white">{{ $honor->name }}</h3>

        @if ($honor->organization_name)
            <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-bold">Organização:</span>
                {{ $honor->organization_name }}
            </p>
        @endif

        @if ($honor->date)
            <p class="text-sm text-gray-600 dark:text-gray-600"><span class="font-bold">Data:</span>
                {{ Carbon\Carbon::create($honor->date)->format('d/m/Y') }}</p>
        @endif

        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-justify">
            {{ $honor->description }}
        </p>

    </div>
</div>
