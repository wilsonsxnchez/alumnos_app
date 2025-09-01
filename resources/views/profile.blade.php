<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Perfil de Usuario') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <!-- Foto de perfil -->
                <div class="flex justify-center mb-6">
                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/photos/' . Auth::user()->profile_photo) }}" 
                             alt="Foto de perfil" 
                             class="w-32 h-32 rounded-full object-cover border-2 border-gray-300">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&size=128" 
                             alt="Foto por defecto" 
                             class="w-32 h-32 rounded-full object-cover border-2 border-gray-300">
                    @endif
                </div>

                <!-- Datos del usuario -->
                <div class="space-y-4">
                    <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Teléfono:</strong> {{ Auth::user()->phone ?? 'No registrado' }}</p>

                    <p>
                        <strong>Enlace profesional:</strong>
                        @if(Auth::user()->profile_url)
                            <a href="{{ Auth::user()->profile_url }}" target="_blank" 
                               class="text-indigo-600 hover:underline">
                                {{ Auth::user()->profile_url }}
                            </a>
                        @else
                            No registrado
                        @endif
                    </p>
                </div>

                <!-- Botón editar (si querés permitir edición más adelante) -->
                <div class="mt-6">
                    <a href="{{ route('profile.edit') }}" 
                       class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                        Editar perfil
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>