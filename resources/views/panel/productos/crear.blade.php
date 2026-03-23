@extends('panel.layouts.app')

@section('title', 'Crear Productos')

@push('styles')
    <link href="{{ asset('admin/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/libs/spectrum-colorpicker2/spectrum.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 align="center" class="card-title">Formulario Crear Producto</h4>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('panel.productos.guardar') }}" enctype="multipart/form-data" id="formCrearProducto">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">

                    <div class="mb-3">
                        <label class="form-label" for="nombre">NOMBRE DEL PRODUCTO</label>
                        <input type="text" class="form-control form-control-lg" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Digite el nombre del producto">
                    </div>

                    <div class="mb-3">
                        <label id="lblCategorias" class="form-label" for="categorias">CATEGORIA DEL PRODUCTO</label>
                        <select class="select2 form-control select2-multiple" multiple="multiple" data-placeholder="Seleccione las categorías" id="categorias" name="categorias[]">
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->idCategoriaProducto }}"
                                    {{ collect(old('categorias'))->contains($categoria->idCategoriaProducto) ? 'selected' : '' }}>
                                    {{ $categoria->nom_categoria }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="video">VIDEO DEL PRODUCTO</label>
                        <input type="url" class="form-control form-control-lg" id="video" name="video" value="{{ old('video') }}" placeholder="Digite el link">
                    </div>

                    <div class="mb-3">
                        <label id="lblFp" class="form-label" for="foto_principal">FOTO PRINCIPAL DEL PRODUCTO</label>
                        <input id="foto_principal" name="foto_principal" type="file" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label id="lblFs" class="form-label" for="fotos_producto">FOTOS DEL PRODUCTO</label>
                        <input id="fotos_producto" name="fotos_producto[]" type="file" class="form-control" multiple>
                    </div>

                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-body">

                    <div class="mb-3">
                        <label class="form-label" for="inventario">CANTIDAD EN INVENTARIO</label>
                        <input type="number" class="form-control form-control-lg" id="inventario" name="inventario" value="{{ old('inventario') }}" placeholder="Digite la cantidad en inventario">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="precio">PRECIO DEL PRODUCTO</label>
                        <input type="number" step="0.01" class="form-control form-control-lg" id="precio" name="precio" value="{{ old('precio') }}" placeholder="Digite el precio del producto">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="descuento">DESCUENTO DEL PRODUCTO</label>
                        <input type="number" step="0.01" class="form-control form-control-lg" id="descuento" name="descuento" value="{{ old('descuento', 0) }}" placeholder="Digite el descuento del producto">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="desc_corta">DESCRIPCIÓN CORTA DEL PRODUCTO</label>
                        <textarea id="desc_corta" name="desc_corta" class="form-control" rows="3" placeholder="Digite la descripción">{{ old('desc_corta') }}</textarea>
                    </div> 

                </div>
            </div> 

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="elm1">DESCRIPCIÓN LARGA DEL PRODUCTO</label>
                            <textarea id="elm1" name="dec_larga">{{ old('dec_larga') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        @if (session('success'))
                            <div id="mensaje" class="alert alert-info" role="alert">
                                <strong>Información</strong> almacenada satisfactoriamente.
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                Completa correctamente los campos requeridos.
                            </div>
                        @endif

                        <div style="text-align:center; display:none;" id="cargando">
                            <img src="{{ asset('admin/assets/images/cargando.gif') }}" height="50px">
                        </div>

                        <div align="center">
                            <button class="btn btn-primary w-md waves-effect waves-light crearProducto" type="submit">
                                Guardar
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('admin/assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/spectrum-colorpicker2/spectrum.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/pages/form-editor.init.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('.select2').select2();

            $('.crearProducto').on('click', function () {
                $('#cargando').show();
            });
        });
    </script>
@endpush