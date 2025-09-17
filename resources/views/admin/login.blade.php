@extends('admin.layouts.app')
@section('title', 'Login')

@section('content')

    <section class="container mx-auto mt-20 px-4 lg:px-20">
        <form class="max-w-md mx-auto bg-ceama-green-dark p-10 rounded-md" action="{{ route('login.login') }}" method="POST">
            @csrf
            <div class="relative z-0 w-full mb-5 group">
                <input type="email" name="email" id="email"
                    class="block py-2.5 px-0 w-full text-md text-gray-300 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-white peer"
                    placeholder=" " value="{{ old('email') }}" required />
                <label for="email"
                    class="peer-focus:font-medium absolute text-md text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Email</label>
            </div>
            <div class="relative z-0 w-full mb-5 group">
                <input type="password" name="password" id="password"
                    class="block py-2.5 px-0 w-full text-md text-gray-300 bg-transparent border-0 border-b-2 border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-white peer"
                    placeholder=" " required />
                <label for="password"
                    class="peer-focus:font-medium absolute text-md text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-white peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Senha</label>
            </div>

            <div class="flex justify-center mt-10">
                <button type="submit"
                    class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-xl text-md px-16 py-2.5 text-center">
                    Login
                </button>
            </div>
        </form>
    </section>

    @push('scripts')
        <x-alert />
    @endpush
@endsection
