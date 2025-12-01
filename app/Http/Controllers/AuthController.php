<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login'); // crie a view resources/views/auth/login.blade.php
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['email' => 'Credenciais inválidas'])->withInput();
        }

        // armazenar dados mínimos na sessão
        session()->put('user_id', $user->id);
        session()->put('user_name', $user->name);

        return redirect()->intended(route('produtos.index'))->with('success', 'Login efetuado.');
    }

    public function logout()
    {
        session()->forget(['user_id','user_name']);
        session()->flush();
        return redirect()->route('login')->with('success', 'Logout efetuado.');
    }
}
