<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Solo administradores pueden entrar
        $this->middleware(function ($request, $next) {
            if (!Auth::user() || !Auth::user()->is_admin) {
                abort(403, 'Acceso denegado');
            }
            return $next($request);
        });
    }

    /**
     * Mostrar listado de todos los usuarios.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Mostrar detalle de un usuario.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }
}