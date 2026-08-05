@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-card {
        width: 400px;
        border: none;
        border-radius: 10px;
        box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
        background: #fff;
        padding: 30px;
    }

    .login-title {
        font-size: 24px;
        font-weight: bold;
        text-align: center;
    }

    .btn-primary {
        background-color: #48646F !important;
        border-color: #48646F !important;
    }

    .form-control {
        height: 45px;
        border-radius: 5px;
        padding-right: 40px;
    }

    .password-container {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        right: 15px;
        top: 70%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #6c757d;
    }
</style>

<div class="d-flex align-items-center justify-content-center">
    <div class="card shadow rounded p-4" style="width: 450px">
        <div class="text-center mb-3">
            <img src="{{ asset('img/feyplos_logo.svg') }}" class="img-fluid" width="260" alt="Logo Laundry Fix">
        </div>
        <h3 class="login-title">Feyplos.com</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label small">Nombre</label>
                <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Apellidos</label>
                <input type="text" class="form-control" name="last_name" value="{{ old('last_name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Correo electrónico</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label small">Contraseña</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-4">
                <label class="form-label small">Confirmar contraseña</label>
                <input type="password" class="form-control" name="password_confirmation" required>
            </div>

            <div class="d-grid mb-2">
                <button type="submit" class="btn btn-primary btn-block" style="background-color: #2875AC; border-color: #2875AC;">
                    Crear cuenta
                </button>
            </div>
        </form>

        <div class="text-center">
            <span class="small">¿Ya tienes una cuenta?</span><br>
            <a href="{{ route('login') }}" class="btn btn-dark mt-2 btn-block" style="background-color: #000000; border-color: #000000;">Iniciar sesión</a>
        </div>
    </div>
</div>
@endsection
