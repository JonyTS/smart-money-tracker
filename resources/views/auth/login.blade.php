@extends('layouts.app')

@section('title', 'Iniciar Sesión - Smart Money Tracker')
@section('body_class', 'sketch-paper d-flex align-items-center justify-content-center')

@push('styles')
    <style>
        body { min-height: 100vh; }
        .login-box { width: 100%; max-width: 420px; }
    </style>
@endpush

@section('content')
    <div class="sketch-card p-4 login-box">
        <h2 class="text-center font-weight-bold mb-1">
            <i class="bi bi-shield-lock-fill mr-1"></i> Smart Money Tracker
        </h2>
        <p class="text-center text-muted mb-4">Validación de Sesión (Auth + Policy)</p>

        @if($errors->any())
            <div class="alert alert-danger border border-dark py-2 font-weight-bold">
                <i class="bi bi-exclamation-triangle-fill mr-1"></i> {{ $errors->first() }}
            </div>
        @endif

        @if(session('msg'))
            <div class="alert alert-success border border-dark py-2 font-weight-bold">
                <i class="bi bi-check-circle-fill mr-1"></i> {{ session('msg') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="font-weight-bold">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control border-dark font-weight-bold" required autofocus>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Contraseña</label>
                <input type="password" name="password" class="form-control border-dark font-weight-bold" required>
            </div>
            <button type="submit" class="btn btn-warning btn-block btn-sketch mt-3">
                <i class="bi bi-box-arrow-in-right mr-1"></i> Entrar al Dashboard
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('register') }}" class="font-weight-bold text-dark">
                ¿No tienes cuenta? Regístrate aquí
            </a>
        </div>
    </div>
@endsection