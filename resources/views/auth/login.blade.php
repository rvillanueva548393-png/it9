<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-t">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }} - Login</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900">
        <div class="flex h-screen bg-gray-100">

            <div class="hidden w-1/2 bg-center bg-cover lg:flex" style="background-image: url('{{ asset('images/background.jpg') }}')">
                </div>

            <div class="flex items-center justify-center w-full p-6 lg:w-1/2">
                <div class="w-full max-w-md">
                    <div class="p-8 bg-white rounded-lg shadow-lg">

                        <div class="mb-8 text-center">
                            <h2 class="text-2xl font-bold text-gray-800">ADMIN LOGIN</h2>
                            <p class="mt-2 text-gray-500">Login with your <span class="font-semibold text-yellow-500">admin</span> credential.</p>
                        </div>

                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-4">
                                <label for="email" class="sr-only">Email</label>
                                <x-text-input id="email" class="block w-full mt-1" type="email" name="email" :value="old('email')" required autofocus placeholder="Enter username..." />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <label for="password" class="sr-only">Password</label>
                                <x-text-input id="password" class="block w-full mt-1" type="password" name="password" required autocomplete="current-password" placeholder="Enter password..." />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="mt-8">
                                <x-primary-button class="justify-center w-full py-3 text-lg text-center bg-yellow-500 hover:bg-yellow-600 focus:bg-yellow-700 active:bg-yellow-800">
                                    {{ __('LOGIN') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </body>
</html>