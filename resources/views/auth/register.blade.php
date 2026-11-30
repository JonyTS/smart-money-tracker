@extends('layouts.app')

@section('title', 'Crear Cuenta - Smart Money Tracker')
@section('body_class', 'sketch-paper d-flex align-items-center justify-content-center')

@push('styles')
    <style>
        body { min-height: 100vh; }
        .register-box { width: 100%; max-width: 440px; }
    </style>
@endpush

@section('content')
    <div class="sketch-card p-4 register-box">
        <h2 class="text-center font-weight-bold mb-1">
            <i class="bi bi-person-plus-fill mr-1"></i> Crear Cuenta
        </h2>
        <p class="text-center text-muted mb-4">Registro de nuevo Trader</p>

        @if($errors->any())
            <div class="alert alert-danger border border-dark py-2 font-weight-bold">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="font-weight-bold">Nombre Completo</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control border-dark font-weight-bold" required autofocus>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control border-dark font-weight-bold" required>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Contraseña (mínimo 6 caracteres)</label>
                <input type="password" name="password" class="form-control border-dark font-weight-bold" required>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="form-control border-dark font-weight-bold" required>
            </div>

            <button type="submit" class="btn btn-success btn-block btn-sketch mt-3">
                <i class="bi bi-check-circle-fill mr-1"></i> Registrarse y Entrar
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="font-weight-bold text-dark">
                ¿Ya tienes cuenta? Inicia sesión aquí
            </a>
        </div>
    </div>
@endsection