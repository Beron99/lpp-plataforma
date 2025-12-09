<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('public.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        // Preparar credenciais para o Auth (que espera 'password')
        $authCredentials = [
            'email' => $credentials['email'],
            'password' => $credentials['senha']
        ];

        // Log para debug
        Log::info('Tentativa de login', ['email' => $credentials['email']]);

        if (Auth::guard('membro')->attempt($authCredentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            Log::info('Login bem-sucedido', ['email' => $credentials['email']]);
            return redirect()->intended(route('member.home'));
        }

        Log::warning('Login falhou', ['email' => $credentials['email']]);

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não conferem com nossos registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('membro')->check()) {
            Auth::guard('membro')->logout();
        } elseif (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
