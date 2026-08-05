@extends('layouts.admin')

@section('title', 'Nuevo Role')

@section('page-script')
  <script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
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
            <p class="text-primary">Editar Rol</p>

            <a href="/admin/roles" class="btn btn-dark btn-sm">
              <i class="fa-solid fa-arrow-left"></i>
              Regresar
            </a>
          </div>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.role.update', ['id' => $role->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-12 col-sm-12 col-lg-12 col-xl-12 col-xxl-12">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" value="{{ $role->name }}" class="form-control @error('name') is-invaid @enderror" value="{{ old('name') }}" name="name" placeholder="Nombre">
                        @error('name')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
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