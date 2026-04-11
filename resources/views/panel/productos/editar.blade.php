@extends('panel.layouts.app')

@section('title', 'Editar Producto')

@push('styles')
    <link href="{{ asset('admin/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 align="center" class="card-title">Editar Producto</h4>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('panel.productos.update', $producto->idProducto) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- IZQUIERDA --}}
            <div class="col-md-6">
                <div class="card card-body">

                    <div class="mb-3">
                        <label class="form-label">NOMBRE DEL PRODUCTO</label>
                        <input type="text" class="form-control form-control-lg" name="nombre" value="{{ $producto->nombre }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">VIDEO DEL PRODUCTO</label>
                        <input type="url" class="form-control form-control-lg" name="video" value="{{ $producto->video }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">FOTO PRINCIPAL</label>
                        <input type="file" name="foto_principal" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">FOTOS DEL PRODUCTO</label>
                        <input type="file" name="fotos[]" class="form-control" accept="image/*" multiple>
                    </div>

                </div>
            </div>

            {{-- DERECHA --}}
            <div class="col-md-6">
                <div class="card card-body">

                    <div class="mb-3">
                        <label class="form-label">INVENTARIO</label>
                        <input type="number" class="form-control form-control-lg" name="inventario" value="{{ $producto->inventario }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">PRECIO</label>
                        <input type="number" step="0.01" class="form-control form-control-lg" name="precio" value="{{ $producto->precio }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">DESCUENTO</label>
                        <input type="number" class="form-control form-control-lg" name="descuento" value="{{ $producto->descuento }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">DESCRIPCIÓN CORTA</label>
                        <textarea name="desc_corta" class="form-control" rows="3">{{ $producto->desc_corta }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ESTADO</label>
                        <select name="activo" class="form-control">
                            <option value="1" {{ $producto->activo == 1 ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ $producto->activo == 0 ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">¿PERSONALIZABLE?</label>
                        <select name="personalizable" class="form-control">
                            <option value="0" {{ $producto->personalizable == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $producto->personalizable == 1 ? 'selected' : '' }}>Sí</option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- DESCRIPCIÓN LARGA (TINYMCE) --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">DESCRIPCIÓN LARGA DEL PRODUCTO</label>
                            <textarea id="elm1" name="dec_larga">
{!! $producto->dec_larga !!}
                            </textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BOTÓN --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <button type="submit" class="btn btn-success">
                            Actualizar Producto
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('admin/assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/tinymce/tinymce.min.js') }}"></script>

    <script>
        $(document).ready(function () {

            // SELECT2 (por si luego agregas categorías)
            $('.select2').select2({
                width: '100%'
            });

            // TINYMCE (igual que crear)
            tinymce.init({
                selector: '#elm1',
                height: 300
            });

        });
    </script>
@endpush