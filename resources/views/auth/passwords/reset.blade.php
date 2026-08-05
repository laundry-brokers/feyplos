@extends('layouts.auth')

@section('main-content')
<div class="d-flex align-items-center justify-content-center vh-100" style="background-color: #264a8e;">
    <div class="card shadow rounded p-4" style="width: 100%; max-width: 460px;">
        <div class="text-center mb-3">
            <img src="{{ asset('img/fix/logo-laundryfix.webp') }}" class="img-fluid" style="max-height: 50px;" alt="Logo Laundry Fix">
        </div>
        <h5 class="text-center mb-4 font-weight-bold">Restablecer contraseña</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-3">
                <label class="form-label small">Correo electrónico</label>
                <input type="email" class="form-control" name="email" value="{{ $email ?? old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label small">Nueva contraseña</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-4">
                <label class="form-label small">Confirmar contraseña</label>
                <input type="password" class="form-control" name="password_confirmation" required>
            </div>

            <div class="d-grid mb-2">
                <button type="submit" class="btn btn-warning text-white" style="background-color: #f9b233; border-color: #f9b233;">
                    Restablecer contraseña
                </button>
            </div>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="btn btn-dark btn-sm">Volver al inicio</a>
        </div>
    </div>
</div>
@endsection
