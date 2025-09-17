<div
    class="flex flex-col md:flex-row items-start bg-white dark:bg-emerald-950 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden mb-4">
    <div class="w-full md:w-1/3 h-64 bg-gray-100 dark:bg-gray-500 overflow-hidden">
        @if ($award->image_path)
            <img src="{{ asset('storage/' . $award->image_path) }}" alt="{{ $award->award_name }}"
                class="object-cover w-full h-full">
        @endif
    </div>

    <div class="px-6 py-2 md:w-2/3 space-y-1">
        <h3 class="text-xl font-semibold text-gray-800 dark:text-white">{{ $award->award_name }}</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-bold">Categoria:</span>
            {{ $award->category }}</p>

        @if ($award->position)
            <p class="text-sm text-yellow-700 dark:text-yellow-400"><span class="font-bold">Colocação:</span>
                {{ $award->position }}°</p>
        @endif

        @if ($award->project_name)
            <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-bold">Projeto:</span>
                {{ $award->project_name }}</p>
        @endif

        @if ($award->organization_name)
            <p class="text-sm text-gray-600 dark:text-gray-400"><span class="font-bold">Organização:</span> {{ $award->organization_name }}
            </p>
        @endif

        @if ($award->award_date)
            <p class="text-sm text-gray-600 dark:text-gray-600"><span class="font-bold">Data:</span>
                {{ Carbon\Carbon::create($award->award_date)->format('d/m/Y') }}</p>
        @endif

        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-justify">
            {{ $award->description }}
        </p>

        <ul class="mt-2 list-disc xl:flex-col xl:columns-2 pl-4 text-gray-600 dark:text-gray-400">
            @foreach ($award->authors as $author)
                <li>{{ $author }}</li>
            @endforeach
        </ul>


    </div>
</div>
