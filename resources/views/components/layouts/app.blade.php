<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        {{-- @vite('resources/css/app.css') --}}
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="flex flex-col h-screen">
        @session('ok')
            <div class="bg-green-400 py-2 text-white text-center">
                {{ session('ok') }}
            </div>
        @endsession
        @session('error')
            <div class="bg-red-400 py-2 text-white text-center">
                {{ session('error') }}
            </div>
        @endsession
        <header class="text-gray-600 body-font border-b border-b-gray-200">
            <div class="container mx-auto flex flex-wrap p-5 flex-col md:flex-row items-center">
                <a href="" wire:navigate class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
        
                <span class="ml-3 text-xl">Product</span>
                </a>
                <nav class="md:ml-auto md:mr-auto flex flex-wrap items-center text-base justify-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="mr-5 hover:text-gray-900">Dashboard</a>

                </nav>
                <div>
                    {{-- <a href="{{ route('register') }}" wire:navigate class="inline-flex items-center bg-gray-100 border-0 py-1 px-3 focus:outline-none hover:bg-gray-200 rounded text-base mt-4 md:mt-0">Register</a> --}}
                    <a class="inline-flex items-center bg-gray-100 border-0 py-1 px-3 focus:outline-none hover:bg-gray-200 rounded text-base mt-4 md:mt-0">Login</a>
                    <a class="inline-flex items-center bg-gray-100 border-0 py-1 px-3 focus:outline-none hover:bg-gray-200 rounded text-base mt-4 md:mt-0">Exit</a>
                </div>

            </div>
        </header>
        <main class="flex-grow">
            {{ $slot }}
        </main>
        
    </body>
</html>