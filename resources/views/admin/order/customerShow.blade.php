@extends('layouts.admin')

@section('title', 'detalle del pedido')

@section('main-content')
<style>
  .timeline span {
    font-size: 18px;
  }
</style>

<div class="container my-4">
    <div class="row">
        <!-- Order Details -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detalle del pedido</h5>
                    <a href="/admin/order/customerIndex" class="btn btn-md btn-link">Regresar</a>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>PRODUCTO</th>
                                <th>PRECIO</th>
                                <th>CANTIDAD</th>
                                <th>TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-4">
                                        <img src="{{ asset('storage/' . $item->product->product_image) }}"
                                        alt="{{ $item->product->product_image }}"
                                        width="150"
                                        class="rounded" />
                                        <div style="margin-left: 10px;">
                                            <div>{{ $item->product_name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="px-4 py-3 text-end">
                        <p>Subtotal: <strong>${{ number_format($order->total, 2) }}</strong></p>
                        <p>Descuento: <strong>${{ number_format($order->discount, 2) }}</strong></p>
                        <h5>Total: ${{ number_format($order->total, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer & Addresses -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <img src="https://placehold.co/50x50" class="rounded-circle mb-3" width="80" />
                    <h5 class="mb-1">{{ $order->first_name }} {{ $order->last_name }}</h5>
                    <p class="mt-2 mb-1"><strong>{{ $order->orders_count ?? 1 }}</strong> pedido</p>
                    <p class="mb-0"><strong>Correo electrónico:</strong> {{ $order->email }}<br><strong>Teléfono:</strong> {{ $order->phone }}</p>
                </div>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="mb-2">Dirección de envío</h6>
                    <p class="mb-0">{{ $order->street_address }}<br>{{ $order->postal_code }}, {{ $order->city }}<br>{{ $order->state }}, {{ $order->country }}</p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-2">Información de facturación</h6>
                    <p class="mb-0">{{ $order->street_address }}<br>{{ $order->postal_code }}, {{ $order->city }}<br>{{ $order->state }}, {{ $order->country }}</p>
                    <hr>
                    <h6 class="mb-2">Método de pago</h6>
                    <p class="mb-0">Mastercard<br>Número de tarjeta: ******{{ substr($order->card_last_four ?? '4291', -4) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipping Activity -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-4">Actividad de envío</h5>
            <ul class="timeline list-unstyled">
                <li class="mb-4">
                    <div class="d-flex">
                        <span class="me-3 text-primary">&#9679;</span>
                        <div style="margin-left: 10px;">
                            <strong>Pedido realizado (Pedido ID: #{{ $order->id }})</strong><br>
                            <small>Su pedido se realizó correctamente.</small><br>
                            <small class="text-muted">{{ $order->created_at->format('l h:i A') }}</small>
                        </div>
                    </div>
                </li>
                <li class="mb-4">
                    <div class="d-flex">
                        <span class="me-3 text-info">&#9679;</span>
                        <div style="margin-left: 10px;">
                            <strong>Recogida</strong><br>
                            <small>Recogida programada con el mensajero</small><br>
                            <small class="text-muted">Miércoles 11:29 AM</small>
                        </div>
                    </div>
                </li>
                <li class="mb-4">
                    <div class="d-flex">
                        <span class="me-3 text-warning">&#9679;</span>
                        <div style="margin-left: 10px;">
                            <strong>Enviado</strong><br>
                            <small>El mensajero ha recogido el artículo</small><br>
                            <small class="text-muted">Jueves 11:29 AM</small>
                        </div>
                    </div>
                </li>
                <li class="mb-4">
                    <div class="d-flex">
                        <span class="me-3 text-success">&#9679;</span>
                        <div style="margin-left: 10px;">
                            <strong>Paquete llegando</strong><br>
                            <small>El paquete llegó a Calle vallarta 24
                                47914, Guadalajara
                                Jalisco, México</small><br>
                            <small class="text-muted">Sábado 15:20 AM</small>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="d-flex">
                        <span class="me-3 text-secondary">&#9679;</span>
                        <div style="margin-left: 10px;">
                            <strong>Entrega</strong><br>
                            <small>El paquete se entregará mañana</small><br>
                            <small class="text-muted">Hoy 14:12 PM</small>
                        </div>
                    </div>
                </li>
            </ul>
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
<script>
    function handleFileSelect(event) {
        const input = event.target;
        const fileName = input.files[0] ? .name || 'Ningún archivo seleccionado';
        document.getElementById('fileName').textContent = fileName;

        document.getElementById('submitExcelBtn').style.display = 'inline-block';
    }

</script>
@endsection

@push('notif')
@if (session('success'))
<div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif


@if (session('status'))
<div class="alert alert-success border-left-success" role="alert">
    {{ session('status') }}
</div>
@endif
