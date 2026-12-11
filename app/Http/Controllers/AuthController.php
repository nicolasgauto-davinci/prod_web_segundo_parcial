<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        /** @var Usuario|null $usuario */
        $usuario = Auth::user();

        if ($usuario && $usuario->puedeAccederAlPanel()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request){
        $credenciales = $request->only('email', 'password');

        if (!Auth::attempt($credenciales)){
            return back()->withInput($request->only('email'))
            ->with('error', 'Las credenciales ingresadas no son correctas');
        }

        /** @var Usuario $usuario */
        $usuario = Auth::user();
        $usuario->load('perfil');

        if(!$usuario->puedeAccederAlPanel()){
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withInput($request->only('email'))
            ->with('error', 'Tu cuenta está inactiva o aún no tiene un perfil asignado para ingresar al panel');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    public function showRegister(){
        /** @var Usuario|null $usuario */
        $usuario = Auth::user();

        if ($usuario && $usuario->puedeAccederAlPanel()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.register'); 
    }

    public function register(RegisterRequest $request){
        Usuario::create([
            'nombre' => $request->validated('nombre'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password')
        ]);

        return redirect()->route('login')
        ->with('success', 'Registro exitoso. Un administrador deberá asignarte un perfil para poder ingresar al panel');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente');
    }

}
