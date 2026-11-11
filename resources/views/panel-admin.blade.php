@extends('layouts.app')

@section('title', 'Oficina de Dirección - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>Oficina de Dirección — Panel de Administración</h1>
    <p>
        Bienvenido al centro de mando ejecutivo del Grand Horizon Resort. Esta sala es de acceso exclusivo para administradores
        autorizados (`is_admin = true`) y permite supervisar las operaciones globales del complejo.
    </p>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('panel') }}" class="btn btn-secondary">Ir a Habitación de Cliente</a>
        <a href="{{ route('casino') }}" class="btn btn-primary" style="margin-left: 0.5rem;">Supervisar el Casino</a>
    </div>
</div>
@endsection
