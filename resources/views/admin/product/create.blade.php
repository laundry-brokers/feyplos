@extends('layouts.admin')

@section('title', 'Nuevo producto')

@section('page-script')
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
@endsection

@section('main-content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <p class="text-primary">Nuevo producto</p>
                            <a href="/admin/products" class="btn btn-dark btn-sm">
                                <i class="fa-solid fa-arrow-left"></i> Regresar
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                      @if ($errors->any())
                        <div class="alert alert-danger">
                          <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                            @endforeach
                          </ul>
                        </div>
                      @endif
                        <form action="/admin/product/store" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label>SKU</label>
                                    <input type="text" name="sku"
                                        class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}"
                                        placeholder="SKU">
                                    @error('sku')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label>Nombre</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        placeholder="Nombre">
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label>Marca</label>
                                    <select name="mark_id" class="form-control @error('mark_id') is-invalid @enderror">
                                        <option value="" disabled selected>Seleccionar marca</option>
                                        @foreach ($marks as $mark)
                                            <option value="{{ $mark->id }}"
                                                {{ old('mark_id') == $mark->id ? 'selected' : '' }}>
                                                {{ $mark->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mark_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label>Categoría</label>
                                    <select name="category_id"
                                        class="form-control @error('category_id') is-invalid @enderror">
                                        <option value="" disabled selected>Seleccionar categoría</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label>Precio</label>
                                    <input type="text" name="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price') }}" placeholder="Precio">
                                    @error('price')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label>Precio por mayoreo</label>
                                    <input type="text" name="wholesale_price"
                                        class="form-control @error('wholesale_price') is-invalid @enderror"
                                        value="{{ old('wholesale_price') }}" placeholder="Precio por mayoreo">
                                    @error('wholesale_price')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label>Cantidad en stock</label>
                                    <input type="number" name="stock"
                                        class="form-control @error('stock') is-invalid @enderror"
                                        value="{{ old('stock') }}" placeholder="Cantidad">
                                    @error('stock')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-check mt-4">
                                    <input type="hidden" name="available_for_delivery" value="0">

                                    <input class="form-check-input @error('available_for_delivery') is-invalid @enderror"
                                        type="checkbox" id="available_for_delivery" name="available_for_delivery"
                                        value="1" {{ old('available_for_delivery') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="available_for_delivery">
                                        Disponible para entrega a domicilio
                                    </label>

                                    @error('available_for_delivery')
                                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label>Moneda</label>
                                    <select name="currency" class="form-control @error('currency') is-invalid @enderror">
                                        <option value="MXN" {{ old('currency', 'MXN') == 'MXN' ? 'selected' : '' }}>MXN
                                        </option>
                                        <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD
                                        </option>
                                        <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR
                                        </option>
                                    </select>
                                    @error('currency')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label>Descripción</label>
                                    <textarea rows="2" name="description" class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Descripción">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label>Imagen del producto</label>
                                    <input type="file" name="product_image"
                                        class="form-control @error('product_image') is-invalid @enderror">
                                    @error('product_image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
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
