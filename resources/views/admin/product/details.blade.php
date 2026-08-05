@extends('layouts.admin')

@section('title', 'Detalle del producto')

@section('main-content')
<style>
    .card {
        border: none;
        border-radius: 12px;
    }

    .btn-primary {
        background-color: #6366f1;
        border: none;
    }

    table {
        color: #ffffff;
    }

    .invoice-header,
    .invoice-footer {
        margin-bottom: 1rem;
    }

    .invoice-footer {
        font-size: 0.9rem;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

</style>

<div class="container-fluid">
    <div class="row g-4">
        <div class="col-lg-10 mx-auto">
            <div class="card p-4 shadow-lg">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <p class="text-primary">Detalles del producto</p>

                        <a href="/admin/products" class="btn btn-dark btn-sm">
                            <i class="fa-solid fa-arrow-left"></i>
                            Regresar
                        </a>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4 class="text-primary mb-2">
                            <img src="/img/feyplos_logo.svg" alt="logo" width="250" height="180" class="img-fluid">
                        </h4>
                        <address>
                            Av. Cruz del sur 2340,<br>
                            Guadalajara, México <br>
                            Tel: (33) 1672-8964
                        </address>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h5>Detalles del producto #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</h5>
                        <div>
                            Fecha de creación
                            {{ \Carbon\Carbon::parse($product->created_at)->locale('es')
                                                                ->translatedFormat('j \d\e F \d\e Y') }}
                        </div>
                    </div>
                </div>

                <table class="table table-bordered text-dark">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Marca</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Imagen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->mark->name }}</td>
                            <td>{{ $product->description }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if($product->product_image)
                                    <img src="{{ asset($product->product_image) }}" alt="{{ $product->product_image }}" width="180" class="img-fluid">
                                @else
                                    <p>Sin imagen</p>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.1.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.1.1/js/buttons.bootstrap5.min.js"></script>

<!-- Archivos para data table -->
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            dom: 'lBfrtip'
            , buttons: [{
                extend: 'excel'
                , text: '<i class="fas fa-file-excel"></i> Exportar a Excel'
                , titleAttr: 'EXCEL'
                , className: 'btn btn-success btn-sm mt-3'
                , exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11]
                }
            }]
            , language: {
                "decimal": ""
                , "emptyTable": "No hay información"
                , "info": "Mostrando _START_ a _END_ de _TOTAL_ registros"
                , "infoEmpty": "Mostrando 0 de 0 registros"
                , "infoFiltered": "(filtrado de _MAX_ registros totales)"
                , "infoPostFix": ""
                , "thousands": ","
                , "lengthMenu": "Mostrar _MENU_ registros"
                , "loadingRecords": "Cargando..."
                , "processing": "Procesando..."
                , "search": "Buscar:"
                , "zeroRecords": "No se encontraron resultados"
                , "paginate": {
                    "first": "Primero"
                    , "last": "Último"
                    , "next": "Siguiente"
                    , "previous": "Anterior"
                }
                , "aria": {
                    "sortAscending": ": Activar para ordenar la columna de manera ascendente"
                    , "sortDescending": ": Activar para ordenar la columna de manera descendente"
                }
            },

        });
    });

</script>

<link rel="stylesheet" href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.1.1/css/buttons.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.10/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.1.3/css/buttons.dataTables.min.css">
@endsection
