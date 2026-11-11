@extends('layouts.app')

@section('title', '403 Acceso Denegado - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>403 — Acceso Denegado</h1>
    <p>
        {{ $exception->getMessage() ?: 'No tienes permisos de administrador para entrar en la Oficina de Dirección.' }}
    </p>
    <div style="margin-top: 1.5rem;">
        <a href="{{ route('home') }}" class="btn btn-primary">Volver al Inicio</a>
        <a href="{{ route('panel') }}" class="btn btn-secondary" style="margin-left: 0.5rem;">Ir a mi Habitación</a>
    </div>
</div>
@endsection
