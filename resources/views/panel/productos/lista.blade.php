@extends('panel.layouts.app')

@section('title', 'Lista Productos')

@push('styles')
    <link href="{{ asset('admin/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <br><br><br><br>

                <div class="table-responsive">
                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>Visualización</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Inventario</th>
                                <th>Descuento</th>
                                <th>Eliminar</th>
                                <th>Editar</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($productos as $producto)
                                <tr>

                                    {{-- VISUAL --}}
                                    <td class="text-center">
                                        @if($producto->foto_principal)
                                            <a href="{{ route('panel.productos.visualizar', $producto->idProducto) }}" target="_blank">
                                                <img src="{{ asset($producto->foto_principal) }}" width="55" style="border-radius:8px;">
                                            </a>
                                        @else
                                            <a href="{{ route('panel.productos.visualizar', $producto->idProducto) }}" class="btn btn-outline-secondary btn-sm">
                                                Ver
                                            </a>
                                        @endif
                                    </td>

                                    {{-- NOMBRE --}}
                                    <td>{{ $producto->nombre }}</td>

                                    {{-- CATEGORIAS --}}
                                    <td>{{ $producto->categorias_texto }}</td>

                                    {{-- PRECIO --}}
                                    <td>
                                        <input
                                            onchange="actualizarDatos({{ $producto->idProducto }}, 'precio', 'p-')"
                                            id="p-{{ $producto->idProducto }}"
                                            style="width:100px"
                                            type="number"
                                            step="0.01"
                                            value="{{ $producto->precio }}"
                                        />
                                    </td>

                                    {{-- INVENTARIO --}}
                                    <td>
                                        <input
                                            onchange="actualizarDatos({{ $producto->idProducto }}, 'inventario', 'i-')"
                                            id="i-{{ $producto->idProducto }}"
                                            style="width:80px"
                                            type="number"
                                            value="{{ $producto->inventario }}"
                                        />
                                    </td>

                                    {{-- DESCUENTO --}}
                                    <td>
                                        <input
                                            onchange="actualizarDatos({{ $producto->idProducto }}, 'descuento', 'd-')"
                                            id="d-{{ $producto->idProducto }}"
                                            style="width:80px"
                                            type="number"
                                            step="0.01"
                                            value="{{ $producto->descuento }}"
                                        />
                                    </td>

                                    {{-- ELIMINAR --}}
                                    <td align="center">
                                        <a href="javascript:void(0)"
                                           onclick="eliminar({{ $producto->idProducto }})"
                                           class="btn btn-outline-danger btn-sm"
                                           title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>

                                    {{-- EDITAR --}}
                                    <td align="center">
                                        <a href="{{ route('panel.productos.editar', $producto->idProducto) }}"
                                           class="btn btn-outline-primary btn-sm"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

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

    <script>
        $(document).ready(function () {
            $('#datatable-buttons').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: ['copy', 'excel', 'pdf', 'print'],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
                }
            });
        });

        function actualizarDatos(idProducto, campo, prefijo) {
            let nuevo = $('#' + prefijo + idProducto).val();

            $.ajax({
                url: "{{ route('panel.productos.actualizarCampo') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    idProducto: idProducto,
                    campo: campo,
                    valor: nuevo
                }
            });
        }

        function eliminar(idProducto) {
            if (!confirm('¿Desea eliminar este producto?')) return;

            $.ajax({
                url: "{{ route('panel.productos.eliminar') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    idProducto: idProducto
                },
                success: function () {
                    location.reload();
                }
            });
        }
    </script>
@endpush