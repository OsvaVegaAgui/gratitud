@extends('panel.layouts.app')

@section('title', 'Crear Blogs')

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
                <h4 align="center" class="card-title">Formulario Crear Blogs</h4>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('panel.blogs.guardar') }}" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <!-- COLUMNA IZQUIERDA -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label" for="titulo">TÍTULO DEL BLOG</label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('titulo') is-invalid @enderror"
                            id="titulo"
                            name="titulo"
                            value="{{ old('titulo') }}"
                            placeholder="Digite el título del blog"
                        >
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="autor">AUTOR DEL BLOG</label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('autor') is-invalid @enderror"
                            id="autor"
                            name="autor"
                            value="{{ old('autor') }}"
                            placeholder="Digite el autor del blog"
                        >
                        @error('autor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="imagen">FOTO PRINCIPAL DEL BLOG</label>
                        <input
                            id="imagen"
                            name="imagen"
                            type="file"
                            class="filestyle @error('imagen') is-invalid @enderror"
                            data-buttonname="btn-secondary"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        @error('imagen')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label" for="fecha">FECHA DE CREACIÓN DEL BLOG</label>
                        <input
                            type="date"
                            class="form-control form-control-lg @error('fecha') is-invalid @enderror"
                            id="fecha"
                            name="fecha"
                            value="{{ old('fecha') }}"
                        >
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label" for="desc_corta">DESCRIPCIÓN CORTA DEL BLOG</label>
                        <textarea
                            id="desc_corta"
                            name="desc_corta"
                            class="form-control @error('desc_corta') is-invalid @enderror"
                            rows="8"
                            placeholder="Digite la descripción corta del blog"
                        >{{ old('desc_corta') }}</textarea>
                        @error('desc_corta')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- DESCRIPCIÓN LARGA ABAJO -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-0">
                        <label class="form-label" for="elm1">DESCRIPCIÓN LARGA DEL BLOG</label>
                        <textarea id="elm1" name="desc_larga" class="@error('desc_larga') is-invalid @enderror">{{ old('desc_larga') }}</textarea>
                        @error('desc_larga')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MENSAJE Y BOTÓN -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-info" role="alert">
                            <strong>Información</strong> almacenada satisfactoriamente.
                        </div>
                    @endif

                    <div align="center">
                        <button class="btn btn-primary w-md waves-effect waves-light" type="submit">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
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
    <script src="{{ asset('admin/assets/js/pages/form-editor.init.js') }}"></script>
@endpush