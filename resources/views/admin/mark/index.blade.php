@extends('layouts.admin')

@section('title', 'Lista de categorias')

@section('main-content')
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-lg-12 col-xl-12 col-xxl-12">
        <div class="card shadow-lg">
          <div class="card-header">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <p class="text-primary">Lista de marcas</p>
              
              <a href="/admin/mark/create" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i>
                Nueva marca
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable">

                <div>
                  <a class="btn btn-success btn-sm" href="{{ url('/admin/mark/export') }}">
                    <i class="fa-solid fa-file-excel"></i>
                    Exportar
                  </a>

                  <form action="/admin/mark/import" method="POST" enctype="multipart/form-data" class="d-inline" id="excelUploadForm">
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
                    <th>Nombre</th>
                    <th>Descripción</th>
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
                  </tr>
                </thead>
                <tbody>
                  @foreach ($marks as $mark)
                    <tr>
                        <td>{{ $mark->name }}</td>
                        <td>
                            @if(isset($product_category) && !empty($product_category->description))
                                <p>No hay descripción</p>
                            @else
                                {{ $mark->description }}
                            @endif
                        </td>
                         <td>
                          @if($mark->logo_path)
                            <img 
                              src="{{ asset('storage/'.$mark->logo_path) }}" 
                              alt="Logo de {{ $mark->name }}" 
                              style="max-height:50px;"
                            >
                          @else
                            <span class="text-muted">Sin logo</span>
                          @endif
                        </td>
                      @auth
                          @role('administrador')
                            <td>
                              <a class="btn btn-success" href="{{ route('admin.mark.edit', $mark->id) }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                              </a>
                            </td>
                          @endrole
                      @endauth

                      @auth
                          @role('administrador')
                            <td>
                              <form action="{{ route('admin.mark.delete', $mark->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <input type="hidden" name="id" value="{{ $mark->id }}">

                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                              </form>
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