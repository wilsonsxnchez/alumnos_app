@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-lg">
    <h1 class="text-xl font-bold mb-4">Mi Perfil</h1>

    {{-- Mensajes flash --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-start gap-6">
        {{-- Foto de perfil --}}
        <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=128' }}" 
             class="w-32 h-32 rounded-full" alt="Foto de perfil">

        <div>
            <p><strong>Nombre:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Teléfono:</strong> 
                @if($user->phone)
                    <a href="https://wa.me/{{ env('WHATSAPP_PREFIX','54') }}{{ preg_replace('/\D/','',$user->phone) }}" target="_blank">{{ $user->phone }}</a>
                @else
                    No registrado
                @endif
            </p>
            <p><strong>Perfil profesional:</strong> 
                @if($user->profile_url)
                    <a href="{{ $user->profile_url }}" target="_blank">Abrir</a>
                @else
                    No registrado
                @endif
            </p>
        </div>
    </div>

    <div class="mt-4 flex gap-2">
        {{-- Botón para editar perfil --}}
        <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Editar perfil
        </a>

        {{-- Botón para ver listado de usuarios (solo admins) --}}
        @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Ver listado de usuarios
            </a>
        @endif
    </div>
</div>
@endsection