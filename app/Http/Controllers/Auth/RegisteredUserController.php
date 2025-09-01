<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'confirmed', 'min:5'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'profile_url'   => ['nullable', 'url', 'max:255'],
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Guardar foto en storage/app/public/profiles
        $path = $request->file('profile_photo')->store('profiles', 'public');

        // Crear el usuario
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'phone'         => $request->phone ?? null,
            'profile_url'   => $request->profile_url ?? null,
            'profile_photo' => $path,
            'is_admin'      => false,
        ]);

        // Disparar evento de registro
        event(new Registered($user));

        // Loguear automáticamente
        Auth::login($user);

        // Redirigir al dashboard directamente
        return redirect('/dashboard')->with('success', 'Registro exitoso.');
    }
}