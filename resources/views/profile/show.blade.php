@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Mi Perfil</h2>

    <div class="bg-white shadow rounded-lg p-6">
        {{-- Foto de perfil --}}
        @if(Auth::user()->profile_photo)
            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                 alt="Foto de perfil" class="w-32 h-32 rounded-full mb-4">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&size=128" 
                 class="w-32 h-32 rounded-full mb-4">
        @endif

        {{-- Datos del usuario --}}
        <div class="space-y-2 text-gray-700">
            <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Teléfono:</strong> 
                @if(Auth::user()->phone)
                    <a href="https://wa.me/{{ env('WHATSAPP_PREFIX','54') }}{{ preg_replace('/\D/','', Auth::user()->phone) }}" 
                       target="_blank" class="text-blue-600 hover:underline">{{ Auth::user()->phone }}</a>
                @else
                    No registrado
                @endif
            </p>
            <p><strong>Perfil profesional:</strong>
                @if(Auth::user()->profile_url)
                    <a href="{{ Auth::user()->profile_url }}" target="_blank" class="text-blue-600 hover:underline">Abrir</a>
                @else
                    No registrado
                @endif
            </p>
            <p><strong>Rol:</strong> {{ Auth::user()->is_admin ? 'Administrador' : 'Alumno' }}</p>
        </div>

        {{-- Botón para editar --}}
        <div class="mt-4">
            <a href="{{ route('profile.edit') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Editar perfil
            </a>
        </div>
    </div>
</div>
@endsection