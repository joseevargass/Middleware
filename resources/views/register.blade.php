@extends('layouts.app')

@section('title', 'Registro de Huéspedes - Grand Horizon Resort')

@section('content')
<div class="card">
    <h1>Registro de Cuentas de Huéspedes</h1>
    <p>
        Completa el formulario de registro para crear tu cuenta de cliente en el Grand Horizon Digital Resort.
        Tu edad y rol determinarán a qué salas del complejo tendrás acceso.
    </p>

    <form action="{{ route('register.submit') }}" method="POST" style="margin-top: 1.5rem;">
        @csrf
        <div class="form-group">
            <label for="name">Nombre completo</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ej. Ana García">
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="ana@resort.com">
        </div>

        <div class="form-group">
            <label for="age">Edad</label>
            <input type="number" id="age" name="age" value="{{ old('age', 21) }}" min="1" max="120" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" value="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Completar Registro</button>
    </form>
</div>
@endsection
