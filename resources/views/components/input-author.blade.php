<div class="relative z-0 w-full mb-5 group">
    <input type="text" name="authors[]"
        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
        placeholder=" " autocomplete="false" value="{{ $name ?? old('authors[]') }}" />
    <button type="button" onclick="removeAuthor(this)"
        class="absolute top-1/2 -translate-y-1/2 right-2 text-red-600 hover:text-white hover:bg-red-600 font-medium rounded-full text-sm p-2.5">
        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
            fill="currentColor">
            <path
                d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
        </svg>
        <span class="sr-only">Adicionar autor</span>
    </button>
    <label for="authors"
        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Autor*</label>
    @error('authors')
        <div class="text-red-600" data-error-message>{{ $message }}</div>
    @enderror
</div>
