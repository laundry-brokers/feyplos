@extends('layouts.admin')

@section('title', 'Asignar permisos al usuario')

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
                            <p class="text-primary">Lista de permisos</p>

                            <a href="/admin/users" class="btn btn-dark btn-sm">
                                <i class="fa-solid fa-arrow-left"></i>
                                Regresar
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.user.permissions.update', $selectedUser->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                @foreach ($permissions->chunk(ceil($permissions->count() / 3)) as $chunk)
                                    <div class="col-md-4 col-sm-6 col-12">
                                        @foreach ($chunk as $permission)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                                    value="{{ $permission->name }}"
                                                    {{ $selectedUser->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                <label class="form-check-label">{{ $permission->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-grid gap-2 col-lg-12 mx-auto mt-4">
                                <button type="submit" class="btn btn-primary btn-lg btn-block">Guardar permisos</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
