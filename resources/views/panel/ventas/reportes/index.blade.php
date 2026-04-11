@extends('panel.layouts.app')

@section('title', 'Reporte de Ventas')

@push('styles')
    <link href="{{ asset('admin/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/libs/spectrum-colorpicker2/spectrum.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/libs/admin-resources/rwd-table/rwd-table.min.css') }}" rel="stylesheet" type="text/css">

    <style>
        .imprimir {
            font: 700 1em;
            color: #fff;
            background-color: #0e2834;
            border: 1px solid #f7c4a9;
            border-radius: 5px;
            cursor: pointer;
            width: 70%;
            overflow: visible;
            padding: 3px 8px 2px 6px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div style="width:300px;display:inline-block; margin-right:20px">
                        <fieldset>
                            <legend>Fechas de Compras</legend>

                            <div style="width:120px;display:inline-block; margin-right:20px">
                                <input onchange="filtros()" id="fi" type="text" class="form-control" placeholder="Fecha de Inicio" onfocus="(this.type='date')"/>
                            </div>

                            <div style="width:120px;display:inline-block; margin-right:20px">
                                <input onchange="filtros()" id="ff" type="text" class="form-control" placeholder="Fecha de Fin" onfocus="(this.type='date')"/>
                            </div>
                        </fieldset>
                    </div>

                    <div style="width:300px;display:inline-block; margin-right:20px">
                        <fieldset>
                            <legend>Artículos</legend>
                            <select onchange="filtros()" class="select2 form-control select2-multiple" multiple="multiple" id="slcArt">
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->idProducto }}">{{ $producto->nombre }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div style="width:300px;display:inline-block; margin-right:20px">
                        <fieldset>
                            <legend>Generar Reporte</legend>
                            <button type="button" class="imprimir">
                                <img style="margin-right: 20px;" src="{{ asset('admin/assets/images/impresora.png') }}" alt="x" />
                                Imprimir
                            </button>
                        </fieldset>
                    </div>

                    <br><br><br><br>

                    <div id="listaReportes">
                        <div class="table-rep-plugin">
                            <div class="table-responsive mb-0" data-bs-pattern="priority-columns">
                                <table id="tech-companies-1" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Artículo</th>
                                            <th data-priority="6">Cantidad</th>
                                            <th data-priority="1">Precio</th>
                                            <th data-priority="3">Fecha</th>
                                            <th data-priority="6">#Reserva</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('admin/assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/spectrum-colorpicker2/spectrum.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/admin-resources/bootstrap-filestyle/bootstrap-filestyle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/pages/form-advanced.init.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/admin-resources/rwd-table/rwd-table.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/pages/table-responsive.init.js') }}"></script>

    <script>
        function construirParametros() {
            let fi = $('#fi').val();
            let ff = $('#ff').val();
            let art = $('#slcArt').val();

            let params = new URLSearchParams();
            let camposLlenos = false;

            if (fi !== '') {
                params.append('fi', fi);
                camposLlenos = true;
            }

            if (ff !== '') {
                params.append('ff', ff);
                camposLlenos = true;
            }

            if (art && art.length > 0) {
                art.forEach(function(item) {
                    params.append('art[]', item);
                });
                camposLlenos = true;
            }

            return {
                query: params.toString(),
                tieneFiltros: camposLlenos
            };
        }

        function filtros() {
            let data = construirParametros();

            if (data.tieneFiltros) {
                $('#listaReportes').load("{{ route('panel.ventas.reportes.lista') }}?" + data.query);
            } else {
                $('#listaReportes').html(`
                    <div class="table-rep-plugin">
                        <div class="table-responsive mb-0" data-bs-pattern="priority-columns">
                            <table id="tech-companies-1" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Artículo</th>
                                        <th data-priority="6">Cantidad</th>
                                        <th data-priority="1">Precio</th>
                                        <th data-priority="3">Fecha</th>
                                        <th data-priority="6">#Reserva</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                `);
            }
        }

        $(document).ready(function () {
            $('.select2').select2();

            $('.imprimir').on('click', function () {
                let data = construirParametros();

                if (data.tieneFiltros) {
                    window.open("{{ route('panel.ventas.reportes.imprimir') }}?" + data.query, '_blank');
                } else {
                    alert('Debes seleccionar al menos un filtro para generar el reporte.');
                }
            });
        });
    </script>
@endpush