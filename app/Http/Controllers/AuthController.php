<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AuthController extends Controller
{
    //
    public function login(Request $request): RedirectResponse
    {
        $perfil = $request->role;
        $user = User::where('role', $perfil)->first();
        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        return redirect()->route('home');
    }

    public function onlyAdmins()
    {
        // if(Auth::user()->role !== 'admin') {
        //     echo 'user nao es admin';
        // } else {
        //     echo 'Bem vindo ';
        // }

        // if (Gate::allows('user_is_admin')) {
        //     echo 'Bem vindo ';
        // } else {
        //     echo 'user nao es admin';
        // }

        if (Auth::user()->can('user_is_admin')) {
            echo 'Bem vindo, Administrador';
        } else {
            echo 'Acesso nao autorizado';
        }



    }

    public function onlyUsers()
    {
        // if (Auth::user()->can('user_is_user')) {
        //     echo 'Usuario normal logado';
        // } else {
        //     echo 'Usuario é um admninistrador';
        // }

        // outra forma
        // if (Gate::denies('user_is_admin')) {
        //     echo 'Usuario normal logado';
        // } else {
        //     echo 'Usuario Administrador logado';
        // }

        // if (Auth::user()->can('user_is_user')) {
        //     // ... Permitido para usuarios
        // }

        // if (Auth::user()->cannot('user_is_admin')) {
        //     // ... Negado para administradores
        // }

        if (Gate::allows('user_is_user')) {
            echo 'Usuario normal logado';
        } else {
            echo 'Acesso nao autorizado';
        }

    }
}
