<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teachly</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col items-center justify-center">

        {{-- Logo --}}
        <div class="mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="Teachly Logo" class="w-40 h-auto">
        </div>

        {{-- Título --}}
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Bienvenido a Teachly</h1>
        <p class="text-gray-600 text-lg mb-6 text-center max-w-md">
            Teachly te ayuda a gestionar usuarios y cursos de manera fácil y rápida.
        </p>

        {{-- Botones --}}
        <div class="flex gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" 
                       class="px-6 py-3 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                        Ir al Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="px-6 py-3 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                        Iniciar Sesión
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" 
                           class="px-6 py-3 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                            Registrarse
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        {{-- Footer opcional --}}
        <p class="text-gray-500 mt-8 text-sm">
            &copy; {{ date('Y') }} Teachly. Todos los derechos reservados.
        </p>
    </div>
</body>
</html>