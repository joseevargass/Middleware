@extends('layouts.app')

@section('title', 'Casino Exclusivo (+18) - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>Casino Exclusivo del Resort — Sala de Juegos</h1>
    <p>
        Bienvenido a la sala de juegos VIP del Grand Horizon Resort. Has superado el control de edad (+18 años)
        y tienes acceso completo a las mesas de póker, ruleta y máquinas recreativas.
    </p>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('panel') }}" class="btn btn-secondary">Volver a mi Habitación</a>
    </div>
</div>
@endsection
