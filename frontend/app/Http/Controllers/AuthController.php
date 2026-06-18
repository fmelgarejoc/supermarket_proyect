<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $response = $this->api->login($request->email, $request->password);

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Credenciales incorrectas');
        }

        return redirect('/dashboard')->with('success', 'Bienvenido ' . session('user')['name']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,cajero,supervisor,gerente'
        ]);

        $response = $this->api->register($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al registrar');
        }

        return redirect('/login')->with('success', 'Registro exitoso. Inicia sesión.');
    }

    public function logout()
    {
        $this->api->logout();
        return redirect('/login')->with('success', 'Sesión cerrada');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}