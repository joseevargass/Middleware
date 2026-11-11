@extends('layouts.app')

@section('title', 'Habitación del Cliente - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>Habitación del Cliente — Panel de Usuario</h1>
    <p>
        ¡Bienvenido a tu habitación privada en el Grand Horizon Resort{{ auth()->check() ? ', ' . auth()->user()->name : '' }}!
        Esta es tu zona personal de descanso para clientes registrados. Desde aquí puedes dirigirte a las demás instalaciones del complejo.
    </p>

    <div class="grid">
        <div class="zone-card">
            <h3>🎰 Visitar el Casino</h3>
            <p>Pon a prueba tu suerte en nuestra sala de juegos exclusiva para mayores de 18 años.</p>
            <a href="{{ route('casino') }}" class="btn btn-primary">Ir al Casino</a>
        </div>

        <div class="zone-card">
            <h3>🏢 Oficina de Dirección</h3>
            <p>Acceso restringido únicamente al personal de administración del resort.</p>
            <a href="{{ route('admin') }}" class="btn btn-secondary">Ir a Dirección</a>
        </div>
    </div>
</div>
@endsection
