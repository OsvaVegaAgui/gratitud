@extends('panel.layouts.app')

@section('title', 'Lista Reservas')

@push('styles')
    <link href="{{ asset('admin/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
@endpush

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Filtros</h4>

                    <select
                        style="width: 250px;display: inline-block;margin-right: 20px;margin-top: 20px"
                        class="form-select"
                        id="slcEstado"
                    >
                        <option value="2">Reservas Pendientes</option>
                        <option value="1">Reservas Confirmadas</option>
                    </select>

                    <br><br><br><br>

                    <div id="listaReservas">
                        <div class="text-center py-3">Cargando...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Cargando...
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
        function filtros() {
            let estado = $('#slcEstado').val();

            $('#listaReservas').load("{{ route('panel.ventas.lista') }}?estado=" + estado, function () {
                if ($.fn.DataTable.isDataTable('#datatable-buttons')) {
                    $('#datatable-buttons').DataTable().destroy();
                }

                $('#datatable-buttons').DataTable({
                    responsive: true,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
                    }
                });
            });
        }

        function cargarReserva(idR) {
            $('.modal-body').load('/panel/ventas/' + idR + '/datos');
        }

        function cambiarEstado(idR, valor, campo) {
            $.ajax({
                type: 'POST',
                url: '/panel/ventas/' + idR + '/actualizar-estado',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    estado: valor,
                    campo: campo
                },
                success: function(response) {
                    if (response === 'ok') {
                        filtros();
                    } else {
                        alert(response);
                    }
                },
                error: function(xhr) {
                    alert(xhr.responseText);
                }
            });
        }

        function eliminar(id) {
            bootbox.confirm({
                size: 'small',
                message: 'Realmente desea ELIMINAR esta reserva?',
                callback: function(result) {
                    if (result === true) {
                        $.ajax({
                            type: 'POST',
                            url: '/panel/ventas/' + id,
                            dataType: 'json',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(response) {
                                if (response === 'ok') {
                                    filtros();
                                } else {
                                    alert(response);
                                }
                            },
                            error: function(xhr) {
                                alert(xhr.responseText);
                            }
                        });
                    }
                }
            });
        }

        $(document).on('click', '.imprimir', function () {
            let id = $(this).attr('id');
            window.open('/panel/ventas/' + id + '/imprimir', '_blank');
        });

        $(document).ready(function () {
            filtros();

            $('#slcEstado').on('change', function () {
                filtros();
            });
        });
    </script>
@endpush