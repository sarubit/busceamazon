@extends('layouts.app')
@section('description',
    'Agende o auditório da instituição para palestras, seminários e eventos acadêmicos. Espaço amplo
    e ideal para suas necessidades, com reserva rápida e fácil.')
@section('title', 'Reservar Espaço')

@section('content')

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Fotos do Auditório</h2>

        <x-reserve-space.galery id="galery" :imageUrls="[asset('images/auditorio.webp')]" />

    </section>

    <section class="container mx-auto my-10 px-4 lg:px-20">

        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Formulário de Solicitação</h2>

        <div
            class="w-full max-w-6xl mx-auto p-3 bg-emerald-800 border border-gray-200 rounded-lg shadow sm:p-6 md:p-10 dark:bg-emerald-950 dark:border-gray-700">
            <form class="grid gap-5 p-4" action="{{ route('reserve.space.send.mail') }}" method="POST">
                @csrf
                <h3 class="lg:mb-4 text-2xl sm:text-3xl w-full text-center font-medium text-white dark:text-white">Solicitar
                    Auditório</h3>

                <div class="grid md:grid-cols-2 gap-5 md:gap-6">
                    <div class="relative z-0 w-full group">
                        <input type="text" name="name" value="{{ old('name') }}" id="name"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="name" />
                        <label for="name"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nome
                            Completo</label>
                        @error('name')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="relative z-0 w-full group">
                        <input type="text" name="institution" value="{{ old('institution') }}" id="institution"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="false" />
                        <label for="institution"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Organização
                            Solicitante</label>
                        @error('institution')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5 md:gap-6">
                    <div class="relative z-0 w-full group">
                        <input type="email" name="email" value="{{ old('email') }}" id="email"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="email" />
                        <label for="email"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
                        @error('email')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="relative z-0 w-full group">
                        <input type="tel" name="phone" value="{{ old('phone') }}" id="phone" data-phone-format
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="tel" />
                        <label for="phone"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Telefone</label>
                        @error('phone')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5 md:gap-6">
                    <div class="relative z-0 w-full group">
                        <input name="startDate" value="{{ old('startDate') }}" id="startDate" type="datetime-local"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="off" />
                        <label for="startDate"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                            Data e Hora de Início
                        </label>
                        @error('startDate')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="relative z-0 w-full group">
                        <input name="endDate" value="{{ old('endDate') }}" id="endDate" type="datetime-local"
                            class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                            placeholder=" " required autocomplete="off" />
                        <label for="endDate"
                            class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
                            Data e Hora de Término
                        </label>
                        @error('endDate')
                            <div class="text-red-600" data-error-message>{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="relative z-0 w-full group">
                    <textarea name="message" id="message"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-inherit border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " rows="4" required maxlength="1000">{{ old('message') }}</textarea>
                    <label for="message"
                        class="absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 left-0 origin-[0] peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 peer-focus:text-white">
                        Mensagem
                    </label>
                    @error('message')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative w-full flex justify-center">
                    <button type="submit"
                        class="w-2/5 text-white bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-teal-800 dark:hover:bg-teal-700 dark:focus:ring-teal-800">Enviar</button>
                </div>
            </form>
        </div>

    </section>

    <div id="default-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-4xl max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <div
                    class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Aviso Importante
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="default-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Fechar modal</span>
                    </button>
                </div>
                <div class="p-4 md:p-5 space-y-4">
                    <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
                        O auditório está passando por manutenção e, por esse motivo, não está disponível no momento.
                        Agradecemos pela compreensão e estamos trabalhando para retomar o funcionamento o mais breve
                        possível.
                    </p>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <x-alert />
        @vite(['resources/js/app.js', 'resources/js/phoneFormatter.js'])

        <script type="module">
            document.addEventListener('DOMContentLoaded', () => {
                const targetEl = document.getElementById('default-modal');

                if (sessionStorage.getItem('modalClosed') === 'true') {
                    targetEl.classList.add('hidden');
                } else {
                    const modal = new Modal(targetEl);
                    modal.show();
                }

                const closeButton = document.querySelector('[data-modal-hide="default-modal"]');
                closeButton.addEventListener('click', () => {
                    targetEl.classList.add('hidden');
                    sessionStorage.setItem('modalClosed', 'true');
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {

                // Scroll para o primeiro erro, se existir
                const firstError = document.querySelector('[data-error-message]');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                // Ajuste de datas
                const nowISO = (() => {
                    const now = new Date();
                    now.setHours(now.getHours() - 3);
                    return now.toISOString().slice(0, 16);
                })();

                const startDateInput = document.getElementById('startDate');
                const endDateInput = document.getElementById('endDate');

                if (startDateInput && endDateInput) {
                    startDateInput.min = nowISO;
                    endDateInput.min = nowISO;

                    startDateInput.addEventListener('change', () => {
                        endDateInput.min = startDateInput.value;
                        if (endDateInput.value < startDateInput.value) {
                            endDateInput.value = startDateInput.value;
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
