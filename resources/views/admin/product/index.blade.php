@extends('layouts.admin')

@section('title', 'Lista de products')

@section('main-content')
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-lg-12 col-xl-12 col-xxl-12">
        <div class="card shadow-lg">
          <div class="card-header">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <p class="text-primary">Lista de productos</p>

              <a href="/admin/product/create" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i>
                Nuevo producto
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable">
                <div>
                  <a class="btn btn-success btn-sm" href="{{ url('/admin/product/export') }}">
                    <i class="fa-solid fa-file-excel"></i>
                    Exportar
                  </a>

                  <form action="/admin/product/import" method="POST" enctype="multipart/form-data" class="d-inline" id="excelUploadForm">
                      @csrf

                      <input type="file" name="excel_file" id="excelFileInput" accept=".xlsx,.xls"
                            style="display: none;" onchange="handleFileSelect(event)" required>

                      <label for="excelFileInput" class="btn btn-danger btn-sm ml-2 mb-0">
                          <i class="fa-solid fa-cloud-arrow-up"></i> Importar
                      </label>

                      <span id="fileName" class="ml-2 text-muted" style="font-size: 0.9rem;"></span>

                      <button type="submit" class="btn btn-success btn-sm ml-2" id="submitExcelBtn" style="display: none;">
                          Importar archivo
                      </button>
                  </form>
                </div>
                
                <br><br>

                <thead>
                  <tr>
                    <th>Producto</th>
                    <th>Marca</th>
                    <th>Descrpción</th>
                    <th>Divisa</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Precio mayoreo</th>
                    <th>Cantidad</th>
                    <th>Disponible para entrega</th>
                    <th>Imagen</th>

                    @auth
                        @role('administrador')
                          <th>Editar</th>
                        @endrole
                    @endauth

                    @auth
                        @role('administrador')
                          <th>Eliminar</th>
                        @endrole
                    @endauth

                    @auth
                        @role('administrador')
                          <th>Detalles del producto</th>
                        @endrole
                    @endauth
                  </tr>
                </thead>
                <tbody>
                  @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->mark->name }}</td>
                        <td class="text-wrap" style="max-width: 300px;">
                            {!! nl2br(e($product->description)) !!}
                        </td>
                        <td>{{ $product->currency }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>{{ number_format($product->wholesale_price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                          @if (!$product->available_for_delivery)
                              <span class="badge bg-danger text-white">No disponible</span>
                          @else
                            <span class="badge bg-success text-white">Disponible</span>
                          @endif
                        </td>
                        <td>
                          @if($product->product_image)
                            <img src="{{ asset('storage/' . $product->product_image) }}" class="card-img img-fluid" alt="" width="120" height="120">
                          @else
                            <p>Sin imagen</p>
                          @endif     
                        </td>

                      @auth
                          @role('administrador')
                            <td>
                              <a class="btn btn-success" href="{{ route('admin.product.edit', ['id' => $product->id]) }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                              </a>
                            </td>
                          @endrole
                      @endauth

                      @auth
                          @role('administrador')
                            <td>
                              <form action="{{ route('admin.product.delete', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <input type="hidden" name="id" value="{{ $product->id }}">

                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                              </form>
                            </td>
                          @endrole
                      @endauth

                       @auth
                          @role('administrador')
                            <td>
                              <a class="btn btn-primary" href="{{ route('admin.product.details', $product->id) }}">
                                <i class="fa-solid fa-file"></i>
                              </a>
                            </td>
                          @endrole
                      @endauth
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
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
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Exportar a Excel',
                    titleAttr: 'EXCEL',
                    className: 'btn btn-success btn-sm mt-3',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11]
                    }
                }
            ],
            language: {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                "infoEmpty": "Mostrando 0 de 0 registros",
                "infoFiltered": "(filtrado de _MAX_ registros totales)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ registros",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "No se encontraron resultados",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                },
                "aria": {
                    "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sortDescending": ": Activar para ordenar la columna de manera descendente"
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
    const fileName = input.files[0]?.name || 'Ningún archivo seleccionado';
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