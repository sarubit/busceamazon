<div x-data="{
    isModalOpen: false,
    init() {
        this.$watch('isModalOpen', (value) => {
            if (value) {
                document.body.classList.add('overflow-hidden');
                this.$nextTick(() => {
                    this.$refs.searchInput.focus();
                });
            } else {
                document.body.classList.remove('overflow-hidden');
            }
        });
    },
    openModal() {
        this.isModalOpen = true;
    },
    handleKeydown(event) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            this.openModal();
        }
    }
}" x-on:keydown.escape="isModalOpen = false">

    <div class="w-full flex justify-center">
        <div class="relative w-full lg:w-3/5 xl:w-2/4">
            <input type="search" name="search" x-on:click="openModal()" x-on:keydown="handleKeydown($event)"
                placeholder="Buscar" readonly role="button" aria-haspopup="dialog" aria-expanded="isModalOpen"
                class="block w-full p-2.5 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
        </div>
    </div>

    <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 z-50" style="display: none;" role="dialog"
        aria-modal="true" aria-labelledby="modal-title">

        <div class="fixed inset-0 bg-black bg-opacity-50" x-on:click="isModalOpen = false" x-show="isModalOpen"
            x-transition.opacity tabindex="-1"></div>

        <div class="flex items-start justify-center min-h-screen pt-20 px-4 pb-4">
            <div class="relative w-full max-w-xl bg-white rounded-lg shadow dark:bg-gray-700" x-on:click.stop>
                <div class="p-4">
                    <input type="search" wire:model.live="search" placeholder="Buscar" x-ref="searchInput"
                        id="modal-title"
                        class="block w-full p-4 mb-4 text-sm text-gray-900 border-none rounded-t-lg bg-gray-100 focus:outline-none focus:ring-0 focus:border-transparent focus-visible:outline-none dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">

                    <div class="max-h-[60vh] overflow-y-auto overscroll-contain">
                        @if ($results->isEmpty())
                            <p class="text-sm p-4 text-gray-500 dark:text-gray-400">
                                Nenhum resultado para a busca.
                            </p>
                        @else
                            <ul class="space-y-2">
                                @foreach ($results as $result)
                                    <li wire:key="{{ $result['type'] }}-{{ $result['id'] }}">
                                        <a href="{{ $result['route'] }}"
                                            class="group flex flex-col p-3 text-sm font-normal text-gray-800 rounded-lg bg-gray-100 hover:bg-emerald-600 hover:text-white dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white transition-colors duration-200">
                                            <span x-data="{
                                                truncateText() {
                                                        const text = '{{ $result['title'] }}';
                                                        const limit = window.innerWidth >= 1280 ? 65 :
                                                            window.innerWidth >= 640 ? 65 : 30;
                                                        return text.length > limit ? text.substring(0, limit) + '...' : text;
                                                    },
                                                    checkScreen() {}
                                            }" x-init="() => {
                                                window.addEventListener('resize', () => {
                                                    this.checkScreen();
                                                });
                                            }"
                                                x-text="truncateText()"
                                                class="font-medium group-hover:text-white"></span>

                                            <span class="flex justify-between items-center mt-1">
                                                <span
                                                    class="text-xs text-gray-500 group-hover:text-white dark:text-gray-300">
                                                    {{ $result['abstract'] }}
                                                </span>
                                                <span
                                                    class="text-xs px-2 py-1 rounded bg-gray-300 text-gray-700 dark:text-white group-hover:bg-white group-hover:text-emerald-600 group-hover:dark:text-gray-700 dark:bg-gray-500 dark:group-hover:bg-gray-300">
                                                    {{ $result['category'] }}
                                                </span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
