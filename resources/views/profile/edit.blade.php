@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded-lg shadow">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">Editar Perfil</h2>

        @if(session('success'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('name')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('email')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contraseña -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Contraseña (dejar vacío si no se cambia)</label>
                <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('password')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar contraseña -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Teléfono -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('phone')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Enlace profesional -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Enlace profesional</label>
                <input type="url" name="profile_url" value="{{ old('profile_url', $user->profile_url) }}"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('profile_url')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto de perfil -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Foto de perfil</label>
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto de perfil" class="w-20 h-20 rounded-full mb-2">
                @endif
                <input type="file" name="profile_photo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @error('profile_photo')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Actualizar Perfil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection