@extends('layouts.admin')

@section('title', 'Nuevo movimiento')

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
                        <p class="text-primary">Nuevo registro de movimiento</p>

                        <a href="/admin/inventories" class="btn btn-dark btn-sm">
                            <i class="fa-solid fa-arrow-left"></i>
                            Regresar
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form action="/admin/inventory/store" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6">
                                <div class="form-group">
                                    <label>Producto</label>
                                    <select name="product_id" class="form-control @error('product_id') is-invalid @enderror">
                                            <option value="">Seleccionar producto</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ old('product_id')==$product->id ? 'selected':'' }}>
                                                    {{ $product->name }} (Stock actual: {{ $product->stock }})
                                                </option>
                                        @endforeach
                                    </select>

                                    @error('product_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6">
                                <div class="form-group">
                                    <label>Tipo de movimiento</label>
                                    <select name="type" class="form-control @error('type') is-invalid @enderror">
                                        <option value="">Seleccionar tipo de movimiento</option>
                                        <option value="in" {{ old('type')=='in'?'selected':'' }}>Entrada</option>
                                        <option value="out" {{ old('type')=='out'?'selected':'' }}>Salida</option>
                                        <option value="adjustment" {{ old('type')=='adjustment'?'selected':'' }}>Ajuste</option>
                                    </select>

                                    @error('type')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6">
                                <div class="form-group">
                                    <label>Cantidad</label>
                                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" class="form-control @error('quantity') is-invalid @enderror" min="1">
                                    @error('quantity')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12 col-lg-6 col-xl-6 col-xxl-6">
                                <div class="form-group">
                                    <label>Referencia (opcional)</label>
                                    <input placeholder="Rerencia (opcional)" type="text" name="reference" value="{{ old('reference') }}" class="form-control">
                                    @error('reference')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid gap-2 col-lg-12 mx-auto mt-4">
                                <button type="submit" class="btn btn-primary btn-lg btn-block">Guardar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection