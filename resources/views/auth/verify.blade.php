@extends('layouts.auth')

@section('main-content')
<div class="d-flex align-items-center justify-content-center vh-100" style="background-color: #264a8e;">
    <div class="card shadow rounded p-4" style="width: 100%; max-width: 460px;">
        <div class="text-center mb-3">
            <img src="{{ asset('img/fix/logo-laundryfix.webp') }}" class="img-fluid" style="max-height: 50px;" alt="Logo Laundry Fix">
        </div>
        <h5 class="text-center mb-4 font-weight-bold">Verifica tu correo electrónico</h5>

        @if (session('resent'))
            <div class="alert alert-success small">
                Se ha enviado un nuevo enlace de verificación a tu correo electrónico.
            </div>
        @endif

        <p class="small text-center mb-3">
            Antes de continuar, por favor revisa tu correo para encontrar el enlace de verificación.
            Si no lo recibiste,
        </p>

        <form class="text-center" method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm" style="background-color: #2875AC; border-color: #2875AC;">
                Haz clic aquí para solicitar otro
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="btn btn-dark btn-sm">Volver al inicio</a>
        </div>
    </div>
</div>
@endsection
