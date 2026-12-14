<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        //dd($request->input('username'), $request->input('password'));
        // Validar datos

        $credenciales = [
            'email' => $request->username,
            //'email' => $request->signin->email,
            'password' => $request->password
        ];

        if (Auth::attempt($credenciales, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('index'));
        } else {
            return redirect(route('inicio'))->withInput($request->only('username'))->withErrors(['error' => 'Email o contraseña incorrectos. Por favor intenta de nuevo.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('inicio'));
    }
}
