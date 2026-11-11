<?php

use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckAge;
use App\Http\Middleware\CheckAuth;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| Zonas Públicas (Acceso Libre)
|--------------------------------------------------------------------------
*/

Route::get('/', function (): View {
    return view('home');
})->name('home');

Route::get('/login', function (): View {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request): RedirectResponse {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->route('panel')
            ->with('success', 'Has iniciado sesión correctamente en el resort.');
    }

    return back()->with('error', 'Las credenciales introducidas no son válidas.')->onlyInput('email');
})->name('login.submit');

Route::get('/register', function (): View {
    return view('register');
})->name('register');

Route::post('/register', function (Request $request): RedirectResponse {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'age' => ['required', 'integer', 'min:1', 'max:120'],
        'password' => ['required', 'string', 'min:4'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'age' => $validated['age'],
        'is_admin' => false,
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);

    return redirect()->route('panel')
        ->with('success', 'Cuenta registrada con éxito. ¡Bienvenido a tu habitación!');
})->name('register.submit');

Route::post('/logout', function (Request $request): RedirectResponse {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')
        ->with('success', 'Has cerrado sesión correctamente.');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Zonas Privadas (Protegidas por Middlewares - "Los Porteros")
|--------------------------------------------------------------------------
*/

Route::middleware([CheckAuth::class])->group(function (): void {
    // Habitación del cliente: protegida únicamente por el middleware de autenticación
    Route::get('/panel', function (): View {
        return view('panel-usuario');
    })->name('panel');

    // Sala de juegos: protegida por autenticación y por mayoría de edad (+18)
    Route::get('/casino', function (): View {
        return view('casino');
    })->middleware(CheckAge::class)->name('casino');

    // Oficina de dirección: protegida por autenticación y por rol de administrador
    Route::get('/admin', function (): View {
        return view('panel-admin');
    })->middleware(CheckAdmin::class)->name('admin');
});
