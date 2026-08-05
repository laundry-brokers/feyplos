@extends('layouts.admin')

@section('title', 'Editar categoría')

@section('page-script')
<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>
@endsection

@section('main-content')
<div class="container">
  <div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12 col-xl-12 col-xxl-12">
      <div class="card shadow-lg">
        <div class="card-header">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-primary">Editar categoría</p>

            <a href="/admin/products_categories" class="btn btn-dark btn-sm">
              <i class="fa-solid fa-arrow-left"></i>
              Regresar
            </a>
          </div>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.product_category.update', ['id' => $product_category->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6">
                <div class="form-group">
                  <label>Nombre</label>
                  <input type="text" value="{{ $product_category->name }}" name="name" class="form-control @error('name') is-invaid @enderror" value="{{ old('name') }}" placeholder="Nombre">
                  @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6">
                <div class="form-group">
                  <label>Descripción</label>
                  <textarea rows="1" name="description" class="form-control @error('description') is-invalid @enderror" placeholder="Descripción">{{ $product_category->description }}</textarea>
                  @error('description')
                    <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="d-grid gap-2 col-lg-12 mx-auto mt-4">
                <button type="submit" class="btn btn-primary btn-lg btn-block">Actualizar</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection