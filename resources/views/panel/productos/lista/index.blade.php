@extends('panel.layouts.app')

@section('title', 'Lista de Productos')

@push('styles')
    <link href="{{ asset('admin/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">

    <style>
        div.dt-buttons {
            margin-bottom: 10px;
        }

        .dt-buttons .btn {
            margin-right: 5px;
        }

        .dataTables_filter {
            float: right;
            margin-bottom: 10px;
        }
    </style>
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div style="margin-bottom: 20px;">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="cargarProductos('activos')">
                        Lista de productos
                    </button>

                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cargarProductos('papelera')">
                        Papelera
                    </button>
                </div>

                <div id="listaProductos">Cargando productos...</div>

            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('admin/assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/pdfmake/build/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/pdfmake/build/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js') }}"></script>

    <script src="{{ asset('admin/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('admin/assets/js/bootbox.all.min.js') }}"></script>

    <script>
        let tipoActual = 'activos';

       function iniciarDataTableProductos() {
    if ($.fn.DataTable.isDataTable('#datatable-buttons')) {
        $('#datatable-buttons').DataTable().destroy();
    }

    $('#datatable-buttons').DataTable({
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copy',
                text: 'Copy',
                exportOptions: {
                    format: {
                        body: function (data, row, column, node) {
                            let input = $(node).find('input');
                            if (input.length) {
                                return input.val();
                            }
                            return $(node).text().trim();
                        }
                    }
                }
            },
            {
                extend: 'excel',
                text: 'Excel',
                exportOptions: {
                    format: {
                        body: function (data, row, column, node) {
                            let input = $(node).find('input');
                            if (input.length) {
                                return input.val();
                            }
                            return $(node).text().trim();
                        }
                    }
                }
            },
            {
                extend: 'pdf',
                text: 'PDF',
                exportOptions: {
                    format: {
                        body: function (data, row, column, node) {
                            let input = $(node).find('input');
                            if (input.length) {
                                return input.val();
                            }
                            return $(node).text().trim();
                        }
                    }
                }
            },
            {
                extend: 'colvis',
                text: 'Column visibility'
            }
        ],
        language: {
            search: "Search:",
            buttons: {
                copy: "Copy",
                excel: "Excel",
                pdf: "PDF",
                colvis: "Column visibility"
            }
        }
    });
}

        function cargarProductos(tipo = 'activos') {
            tipoActual = tipo;

            $("#listaProductos").load("{{ route('panel.productos.lista') }}?tipo=" + tipo, function(response, status, xhr) {
                if (status === "error") {
                    $("#listaProductos").html('<div class="alert alert-danger">Error cargando la lista.</div>');
                    return;
                }

                iniciarDataTableProductos();
            });
        }

        function actualizarDatos(idP, campo, idInput) {
            var nuevo = $("#" + idInput + idP).val();

            $.ajax({
                type: "GET",
                url: "{{ route('panel.productos.actualizar') }}",
                dataType: 'json',
                data: {
                    idP: idP,
                    campo: campo,
                    valor: nuevo
                },
                success: function(response) {
                    if (response != 'ok') {
                        alert(response);
                    }
                }
            });
        }

        function eliminar(id) {
            bootbox.confirm({
                size: 'small',
                message: 'Realmente desea ELIMINAR este producto?',
                callback: function(result) {
                    if (result == true) {
                        $.ajax({
                            type: "GET",
                            url: "{{ route('panel.productos.eliminar') }}",
                            dataType: 'json',
                            data: { id: id },
                            success: function(response) {
                                if (response == 'ok') {
                                    cargarProductos('activos');
                                } else {
                                    alert(response);
                                }
                            }
                        });
                    }
                }
            });
        }

        function reactivar(id) {
            bootbox.confirm({
                size: 'small',
                message: 'Realmente desea REACTIVAR este producto?',
                callback: function(result) {
                    if (result == true) {
                        $.ajax({
                            type: "GET",
                            url: "{{ route('panel.productos.reactivar') }}",
                            dataType: 'json',
                            data: { id: id },
                            success: function(response) {
                                if (response == 'ok') {
                                    cargarProductos('papelera');
                                } else {
                                    alert(response);
                                }
                            }
                        });
                    }
                }
            });
        }

        $(document).ready(function() {
            cargarProductos('activos');
        });
    </script>
@endpush