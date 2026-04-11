@extends('panel.layouts.app')

@section('title', 'Editar Blog')

@section('content')

<form method="POST" action="{{ route('panel.blogs.actualizar', $blog->idBlog) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">

        <!-- IZQUIERDA -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <label>Título</label>
                    <input 
                        type="text" 
                        name="titulo" 
                        class="form-control" 
                        value="{{ old('titulo', $blog->titulo) }}"
                    >

                    <br>

                    <label>Autor</label>
                    <input 
                        type="text" 
                        name="autor" 
                        class="form-control" 
                        value="{{ old('autor', $blog->autor) }}"
                    >

                    <br>

                    <label>Imagen</label>
                    <input 
                        type="file" 
                        name="imagen" 
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <br>

                    @if($blog->imagen)
                        <img 
                            src="{{ asset('admin/' . $blog->imagen) }}" 
                            style="width:180px; height:120px; object-fit:cover; border-radius:10px;"
                        >
                    @endif

                </div>
            </div>
        </div>

        <!-- DERECHA -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">

                    <label>Fecha</label>
                    <input 
                        type="date" 
                        name="fecha" 
                        class="form-control" 
                        value="{{ old('fecha', $blog->fecha) }}"
                    >

                    <br>

                    <label>Descripción corta</label>
                    <textarea 
                        name="desc_corta" 
                        class="form-control"
                        rows="5"
                    >{{ old('desc_corta', $blog->desc_corta) }}</textarea>

                </div>
            </div>
        </div>

        <!-- DESCRIPCIÓN LARGA -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <label>Descripción larga</label>

                    <textarea 
                        id="elm1" 
                        name="desc_larga"
                    >{{ old('desc_larga', $blog->desc_larga) }}</textarea>

                </div>
            </div>
        </div>

        <!-- BOTÓN -->
        <div class="col-12 text-center">
            <button class="btn btn-primary mt-3">
                Actualizar
            </button>
        </div>

    </div>

</form>

@endsection


@push('scripts')

<!-- TinyMCE -->
<script src="{{ asset('admin/assets/libs/tinymce/tinymce.min.js') }}"></script>

<script>
    tinymce.init({
        selector: '#elm1',
        height: 400,
        menubar: false,
        plugins: 'lists link image table code fullscreen',
        toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link | alignleft aligncenter alignright | code fullscreen'
    });
</script>

@endpush