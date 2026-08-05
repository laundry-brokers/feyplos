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

<div class="container login-container">
    <div class="login-card">
        <div class="text-center">
            <img src="/img/feyplos_logo.svg" alt="Laundry Fix" class="mb-3" width="260">
            <h3 class="login-title">Feyplos.com</h3>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-left-danger" role="alert">
                <ul class="pl-4 my-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/login" class="mt-4">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="text" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" name="email" placeholder="Ingresa tu correo electrónico" required autofocus>
                @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3 password-container">
                <label class="form-label">Contraseña</label>
                <input type="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="********" required>
                <span class="toggle-password" onclick="togglePassword()">
                    <i id="eyeIcon" class="fa-solid fa-eye-slash"></i>
                </span>

                @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>

            <div class="text-center mt-3">
                <p class="mb-1">¿No tienes una cuenta?</p>
                <a href="{{ route('register') }}" class="btn btn-outline-primary w-100" style="background-color: #000000; color: white; border-color: #000000;">Crear una cuenta</a>
            </div>

            <div class="text-center mt-2">
                <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePassword() {
        var passwordInput = document.getElementById("password");
        var eyeIcon = document.getElementById("eyeIcon");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        }
    }
</script>
@endsection


