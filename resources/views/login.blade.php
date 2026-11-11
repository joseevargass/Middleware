@extends('layouts.app')

@section('title', 'Iniciar Sesión - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>Iniciar Sesión en el Resort</h1>
    <p>
        Identifícate en recepción para obtener tu llave digital y acceder a tu habitación privada, al casino o a la oficina de dirección según tus permisos.
    </p>

    <form action="{{ route('login.submit') }}" method="POST" style="margin-top: 1.5rem;">
        @csrf
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email', 'adulto@resort.com') }}" required placeholder="ejemplo@resort.com">
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" value="password" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-primary">Entrar al Resort</button>
    </form>

    <hr style="border: 0; border-top: 1px solid var(--border); margin: 2rem 0;">

    <h3 style="color: var(--gold-light); margin-bottom: 0.75rem;">Acceso Rápido con Usuarios de Prueba (Seeder)</h3>
    <p style="font-size: 0.9rem;">Haz clic en cualquiera de los perfiles del Seeder para probar los distintos porteros (middlewares):</p>

    <div class="grid">
        <div class="zone-card">
            <h3>👑 Administrador (+18)</h3>
            <p style="font-size: 0.85rem;">Email: <code>admin@resort.com</code><br>Edad: 35 años | Admin: Sí</p>
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="admin@resort.com">
                <input type="hidden" name="password" value="password">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Entrar como Admin</button>
            </form>
        </div>

        <div class="zone-card">
            <h3>🧑 Cliente Adulto (+18)</h3>
            <p style="font-size: 0.85rem;">Email: <code>adulto@resort.com</code><br>Edad: 25 años | Admin: No</p>
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="adulto@resort.com">
                <input type="hidden" name="password" value="password">
                <button type="submit" class="btn btn-secondary" style="width: 100%;">Entrar como Adulto</button>
            </form>
        </div>

        <div class="zone-card">
            <h3>🧒 Cliente Menor (-18)</h3>
            <p style="font-size: 0.85rem;">Email: <code>menor@resort.com</code><br>Edad: 16 años | Admin: No</p>
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="menor@resort.com">
                <input type="hidden" name="password" value="password">
                <button type="submit" class="btn btn-secondary" style="width: 100%;">Entrar como Menor</button>
            </form>
        </div>
    </div>
</div>
@endsection
