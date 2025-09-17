@extends('layouts.app')
@section('description',
    'Entre em contato com o Ceamazon! Tire suas dúvidas, solicite informações ou agende uma visita.
    Estamos prontos para ajudar')
@section('title', 'Contatos')

@section('content')

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Formulário de Contato</h2>

        <div
            class="w-full max-w-2xl mx-auto p-3 bg-emerald-800 border border-gray-200 rounded-lg shadow sm:p-6 md:p-10 dark:bg-emerald-950 dark:border-gray-700">
            <form class="space-y-3 md:space-y-6 p-4" action="{{ route('contact.send.mail') }}" method="POST">
                @csrf
                <h3 class="text-2xl sm:text-3xl w-full text-center font-medium text-white dark:text-white">Fale conosco</h3>
                <div class="relative z-0 w-full mb-5 group">
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="name" />
                    <label for="name"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nome</label>
                    @error('name')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>
                <div class="relative z-0 w-full mb-5 group">
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="email" />
                    <label for="email"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
                    @error('email')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" data-phone-format
                        class="block py-2.5 px-0 w-full text-lg text-white bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " required autocomplete="tel" />
                    <label for="phone"
                        class="peer-focus:font-medium absolute text-lg text-gray-300 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Telefone</label>
                    @error('phone')
                        <div class="text-red-600" data-error-message>{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <textarea name="message" id="message"
                        class="block py-2.5 px-0 w-full text-lg text-white bg-inherit border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-teal-500 focus:outline-none focus:ring-0 focus:border-teal-600 peer"
                        placeholder=" " rows="4" required>{{ old('message') }}</textarea>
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
                        class="w-3/5 text-white bg-teal-500 hover:bg-teal-600 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-lg px-5 py-2.5 text-center dark:bg-teal-800 dark:hover:bg-teal-700 dark:focus:ring-teal-800">Enviar</button>
                </div>
            </form>
        </div>
    </section>

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Contatos</h2>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 lg:p-10 text-emerald-800 dark:text-gray-200">
            <div class='flex-col justify-items-center'>
                <svg class="w-16 h-16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                    <path
                        d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z" />
                </svg>
                <a href="tel:9132018911" class="hover:text-teal-500 dark:hover:text-ceama-green-hover-dark">
                    <span class="sr-only">Telefone</span>
                    (91) 3201-8911
                </a>
            </div>
            <div class='flex-col justify-items-center'>
                <svg class="w-16 h-16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                    <path
                        d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z" />
                </svg>
                <a href="mailto:ceamazon@ufpa.br" class="hover:text-teal-500 dark:hover:text-ceama-green-hover-dark">
                    <span class="sr-only">Email</span>
                    ceamazon@ufpa.br
                </a>
            </div>
            <div class='flex-col justify-items-center'>
                <svg class="w-16 h-16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor">
                    <path
                        d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                </svg>
                <a href="https://www.instagram.com/ceamazon.ufpa/"
                    class="hover:text-teal-500 dark:hover:text-ceama-green-hover-dark">
                    <span class="sr-only">Instagram</span>
                    @ceamazon.ufpa
                </a>
            </div>
            <div class='flex-col justify-items-center'>
                <svg class="w-16 h-16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor">
                    <path
                        d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z" />
                </svg>
                <a href="https://www.linkedin.com/company/ceamazon-ufpa/"
                    class="hover:text-teal-500 dark:hover:text-ceama-green-hover-dark">

                    <span class="sr-only">LinkedIn</span>
                    CEAMAZON - UFPA
                </a>
            </div>
        </div>
    </section>

    <section class="container mx-auto my-10 px-4 lg:px-20">
        <h2
            class="w-3/4 lg:w-2/3 xl:w-2/4 2xl:w-2/5 text-2xl sm:text-3xl md:text-[32px] font-medium mb-6 text-ceama-green-light dark:text-white border-b-2 border-ceama-green-light dark:border-ceama-green-dark">
            Nossa Localização</h2>

        <div class="w-full">
            <iframe class="w-full h-96 lg:h-[500px]"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3853.483186357449!2d-48.44954452519608!3d-1.4668330985193674!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x92a48da571eb8b21%3A0x8b5cee518c19bc62!2sCEAMAZON!5e1!3m2!1spt-BR!2sbr!4v1737395673016!5m2!1spt-BR!2sbr"
                style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <div class="bg-ceama-green-light dark:bg-ceama-green-dark text-white p-5 text-center font-semibold">
                Endereço: Parque de Ciência e Tecnologia do Guamá - Av. Perimetral, 2651 - Guamá, Belém - PA, 66077-830
            </div>
        </div>
    </section>

    @push('scripts')
        <x-alert />
        @vite(['resources/js/app.js', 'resources/js/phoneFormatter.js'])
    @endpush
@endsection
