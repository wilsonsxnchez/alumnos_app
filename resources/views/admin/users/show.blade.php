@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Detalle de Usuario</h1>

    <div class="flex flex-col items-center gap-4 bg-white p-6 rounded-lg shadow">
        {{-- Foto de perfil --}}
        @if($user->profile_photo)
            <img src="{{ asset('storage/' . $user->profile_photo) }}" 
                 class="w-32 h-32 rounded-full border-2 border-gray-300">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=128" 
                 class="w-32 h-32 rounded-full border-2 border-gray-300">
        @endif

        {{-- Datos --}}
        <div class="text-gray-700 space-y-2 mt-4 w-full">
            <p><strong>Nombre:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Teléfono:</strong> 
                @if($user->phone)
                    <a href="https://wa.me/{{ env('WHATSAPP_PREFIX','54') }}{{ preg_replace('/\D/','',$user->phone) }}" 
                       target="_blank" class="text-blue-600 hover:underline">{{ $user->phone }}</a>
                @else
                    No registrado
                @endif
            </p>
            <p><strong>Perfil profesional:</strong> 
                @if($user->profile_url)
                    <a href="{{ $user->profile_url }}" target="_blank" class="text-blue-600 hover:underline">Abrir</a>
                @else
                    No registrado
                @endif
            </p>
            <p><strong>Rol:</strong> {{ $user->is_admin ? 'Administrador' : 'Alumno' }}</p>
        </div>

        {{-- Botón para volver al listado --}}
        <div class="mt-4 w-full">
            <a href="{{ route('admin.users.index') }}" 
               class="block text-center px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
               Volver al listado
            </a>
        </div>
    </div>
</div>
@endsection