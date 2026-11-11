@extends('layouts.app')

@section('title', 'Bienvenida - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>Bienvenido al Grand Horizon Digital Resort</h1>
    <p>
        Disfruta de nuestras exclusivas instalaciones digitales. Este complejo cuenta con áreas públicas de recepción,
        habitaciones privadas para nuestros clientes registrados, un exclusivo casino para mayores de edad (+18)
        y la oficina de dirección reservada para la administración del resort.
    </p>

    <div class="grid">
        <div class="zone-card">
            <h3>🛏️ Habitación del Cliente</h3>
            <p>Espacio privado de descanso. Requiere haber iniciado sesión como huésped del resort.</p>
            <a href="{{ route('panel') }}" class="btn btn-secondary">Ir a mi Habitación</a>
        </div>

        <div class="zone-card">
            <h3>🎰 Sala de Casino (+18)</h3>
            <p>Juegos y entretenimiento nocturno exclusivo para huéspedes autenticados mayores de 18 años.</p>
            <a href="{{ route('casino') }}" class="btn btn-secondary">Entrar al Casino</a>
        </div>

        <div class="zone-card">
            <h3>🏢 Oficina de Dirección</h3>
            <p>Panel de gestión y control exclusivo para los administradores del resort.</p>
            <a href="{{ route('admin') }}" class="btn btn-secondary">Ir a Dirección</a>
        </div>
    </div>
</div>
@endsection
