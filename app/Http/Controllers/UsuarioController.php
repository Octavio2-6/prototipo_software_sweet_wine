<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {

        $usuarios = User::all();

        return view('usuarios.form', compact('usuarios'));

    }

    public function autenticarUsuario(Request $request, User $usuarios)
    {

        $dadoDeAutenticacao = $request->validate([

            'emailDoUsuario' => ['required', 'email'],
            'senhaDoUsuario' => ['required', 'password'],

        ]);

        $tentativaDoUsuario = Auth::attempt([

            'email' => $dadoDeAutenticacao['emailDoUsuario'],
            'password' => $dadoDeAutenticacao['senhaDoUsuario'],

        ]);

        if ($tentativaDoUsuario) {

            $request->session()->regenerate();

            return redirect()->intented('categorias');

        } else {

            return back()->withErrors([

                'emailDoUsuario' => 'O email ou a senha estão incorretos, tente novamente',

            ]);

        }

    }
}
