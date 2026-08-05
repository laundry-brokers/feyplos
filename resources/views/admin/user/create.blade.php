@extends('layouts.admin')

@section('title', 'Nuevo usuario')

@section('page-script')
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
@endsection

@section('main-content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-lg-12 col-xl-12 col-xxl-12">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <p class="text-primary">Nuevo usuario</p>

                            <a href="/admin/users" class="btn btn-dark btn-sm">
                                <i class="fa-solid fa-arrow-left"></i>
                                Regresar
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="/admin/user/store" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                                    <div class="form-group">
                                        <label>Nombre</label>
                                        <input name="first_name" type="text"
                                            class="form-control @error('first_name') is-invalid @enderror"
                                            placeholder="Nombre" value="{{ old('first_name') }}">
                                        @error('first_name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                                    <div class="form-group">
                                        <label>Apellidos</label>
                                        <input name="last_name" type="text"
                                            class="form-control @error('last_name') is-invalid @enderror"
                                            placeholder="Apellidos" value="{{ old('last_name') }}">
                                        @error('last_name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12 col-lg-4 col-xl-4 col-xxl-4">
                                    <div class="form-group">
                                        <label>Correo electrónico</label>
                                        <input name="email" type="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="Correo electrónico" value="{{ old('email') }}">
                                        @error('email')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 col-sm-12 col-lg-3 col-xl-3 col-xxl-3">
                                    <div class="form-group">
                                        <label>Contraseña</label>
                                        <input name="password" type="text"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Contraseña" value="{{ old('password') }}">
                                        @error('password')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12 col-lg-3 col-xl-3 col-xxl-3">
                                    <div class="form-group">
                                        <label>Confirmar contraseña</label>
                                        <input type="text" name="password_confirmation"
                                            class="form-control @error('password_confirmation') is-invalid @enderror"
                                            placeholder="Confirmar contraseña">
                                        @error('password_confirmation')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12 col-lg-3 col-xl-3 col-xxl-3">
                                    <div class="form-group">
                                        <label>Rol de usuario</label>
                                        <select name="role" class="form-control @error('role') is-invalid @enderror">
                                            <option selected value="">Seleccionar Rol de usuario</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12 col-lg-3 col-xl-3 col-xxl-3">
                                    <div class="form-group">
                                        <label class="form-label d-block">¿Usuario activo?</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="isActive" id="isActive"
                                                value="1" {{ old('isActive', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isActive">Activo</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 col-lg-12 mx-auto mt-4">
                                <button type="submit" class="btn btn-primary btn-lg btn-block">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
