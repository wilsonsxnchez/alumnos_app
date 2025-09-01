@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    @if(Auth::user()->is_admin)
        {{-- Vista del ADMIN --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Panel de Administración</h2>

        <div class="bg-white shadow rounded-lg p-6">
            <p class="mb-4">Bienvenido <strong>{{ Auth::user()->name }}</strong>, tienes acceso al panel de administración.</p>
            <a href="{{ route('admin.users.index') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
               📋 Ver listado de usuarios
            </a>
        </div>
    @else
        {{-- Vista del ALUMNO --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Mi Perfil</h2>

        <div class="bg-white shadow rounded-lg p-6">
            <p class="mb-4">Bienvenido <strong>{{ Auth::user()->name }}</strong>, aquí puedes gestionar tu perfil.</p>
            <a href="{{ route('profile.show') }}" 
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
               👤 Ver mi perfil
            </a>
            <a href="{{ route('profile.edit') }}" 
               class="ml-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
               ✏️ Editar mi perfil
            </a>
        </div>
    @endif
</div>
@endsection
