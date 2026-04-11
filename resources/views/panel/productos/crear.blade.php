@extends('panel.layouts.app')

@section('title', 'Crear Productos')

@push('styles')
    <link href="{{ asset('admin/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css">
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
    <form id="formCrearProducto" enctype="multipart/form-data">
    @csrf

    <div class="row">

        <div class="col-md-6">
            <div class="card card-body">
                <div class="mb-3">
                    <label class="form-label" for="txtNombre">NOMBRE DEL PRODUCTO</label>
                    <input type="text" class="form-control form-control-lg" id="txtNombre" name="nombre" placeholder="Digite el nombre del producto">
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label id="lblCategorias" class="form-label mb-0" for="slcCategorias">CATEGORÍA DEL PRODUCTO</label>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalCategoria">
                            Agregar categoría
                        </button>
                    </div>

                    <select class="select2 form-control select2-multiple" multiple="multiple" data-placeholder="Seleccione las categorías" id="slcCategorias" name="categorias[]">
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->idCategoriaProducto }}">{{ $categoria->nom_categoria }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="txtVideo">VIDEO DEL PRODUCTO</label>
                    <input type="url" class="form-control form-control-lg" id="txtVideo" name="video" placeholder="Digite el link">
                </div>

                <div class="mb-3">
                    <label id="lblFp" class="form-label" for="archivo4">FOTO PRINCIPAL DEL PRODUCTO</label>
                    <input id="archivo4" name="foto_principal" type="file" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label id="lblFs" class="form-label" for="archivo5">FOTOS DEL PRODUCTO</label>
                    <input id="archivo5" name="fotos[]" type="file" class="form-control" accept="image/*" multiple>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-body">
                <div class="mb-3">
                    <label class="form-label" for="txtInventario">CANTIDAD EN INVENTARIO</label>
                    <input type="number" class="form-control form-control-lg" id="txtInventario" name="inventario" placeholder="Digite la cantidad en inventario">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="txtPrecio">PRECIO DEL PRODUCTO</label>
                    <input type="number" step="0.01" class="form-control form-control-lg" id="txtPrecio" name="precio" placeholder="Digite el precio del producto">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="txtDescuento">DESCUENTO DEL PRODUCTO</label>
                    <input type="number" class="form-control form-control-lg" id="txtDescuento" name="descuento" value="0" placeholder="Digite el descuento del producto">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="textDescCorta">DESCRIPCIÓN CORTA DEL PRODUCTO</label>
                    <textarea id="textDescCorta" name="desc_corta" class="form-control" rows="3" placeholder="Digite la descripción"></textarea>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="elm1">DESCRIPCIÓN LARGA DEL PRODUCTO</label>
                        <textarea id="elm1" name="dec_larga"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div style="display:none;" id="mensajeOk" class="alert alert-info" role="alert"></div>
                    <div style="display:none;" id="mensajeError" class="alert alert-danger" role="alert"></div>

                    <div style="text-align:center;display:none;" id="cargando">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>

                    <div align="center">
                        <button id="btnGuardarProducto" class="btn btn-primary w-md waves-effect waves-light" type="button">
                            Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</form>

<div id="modalCategoria" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="txtNuevaCategoria">Nombre de la categoría</label>
                <input type="text" id="txtNuevaCategoria" name="nom_categoria" class="form-control" placeholder="Digite el nombre">
                <div id="errorCategoria" class="text-danger mt-2" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnGuardarCategoria" class="btn btn-primary">Guardar categoría</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('admin/assets/libs/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/tinymce/tinymce.min.js') }}"></script>

    <script>
        function showMessage(type, message) {
            const okBox = document.getElementById('mensajeOk');
            const errorBox = document.getElementById('mensajeError');

            okBox.style.display = 'none';
            errorBox.style.display = 'none';
            okBox.textContent = '';
            errorBox.textContent = '';

            if (!message) return;

            if (type === 'success') {
                okBox.textContent = message;
                okBox.style.display = 'block';
            } else {
                errorBox.textContent = message;
                errorBox.style.display = 'block';
            }
        }

        $(document).ready(function () {
            if (!window.__crearProductoInit) {
                window.__crearProductoInit = true;
            } else {
                return;
            }

            $('.select2').select2({
                width: '100%'
            });

            tinymce.init({
                selector: '#elm1',
                height: 300
            });

            let guardandoCategoria = false;
            let guardandoProducto = false;

            $('#btnGuardarCategoria').off('click').on('click', async function () {
                if (guardandoCategoria) return;

                const btn = this;
                const nombre = $('#txtNuevaCategoria').val().trim();

                $('#errorCategoria').hide().text('');

                if (nombre === '') {
                    $('#errorCategoria').text('Debes escribir el nombre de la categoría.').show();
                    return;
                }

                guardandoCategoria = true;
                btn.disabled = true;

                try {
                    const resp = await fetch("{{ route('panel.categorias-producto.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            nom_categoria: nombre
                        })
                    });

                    const data = await resp.json();

                    if (data.ok) {
                        const valor = String(data.id);

                        // evitar duplicar option en el select
                        let optionExistente = $('#slcCategorias option[value="' + valor + '"]');

                        if (optionExistente.length) {
                            optionExistente.prop('selected', true);
                        } else {
                            const option = new Option(data.nombre, data.id, true, true);
                            $('#slcCategorias').append(option);
                        }

                        $('#slcCategorias').trigger('change');
                        $('#txtNuevaCategoria').val('');

                        const modalEl = document.getElementById('modalCategoria');
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) {
                            modal.hide();
                        }
                    } else {
                        $('#errorCategoria').text(data.message || 'No se pudo guardar la categoría.').show();
                    }
                } catch (error) {
                    $('#errorCategoria').text('Ocurrió un error al guardar la categoría.').show();
                } finally {
                    guardandoCategoria = false;
                    btn.disabled = false;
                }
            });

            $('#btnGuardarProducto').off('click').on('click', async function () {
                if (guardandoProducto) return;

                const btnAdd = document.getElementById('btnGuardarProducto');
                const loadAdd = document.getElementById('cargando');
                const form = document.getElementById('formCrearProducto');

                showMessage('error', '');

                const editor = tinymce.get('elm1');
                if (editor) {
                    editor.save();
                }

                const fd = new FormData(form);

                guardandoProducto = true;
                btnAdd.disabled = true;
                btnAdd.classList.add('d-none');
                loadAdd.style.display = 'block';

                try {
                    const resp = await fetch("{{ route('panel.productos.store') }}", {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    });

                    const data = await resp.json();

                    if (data.ok || data.success) {
                        showMessage('success', data.message || 'Guardado correctamente.');

                        form.reset();
                        $('#slcCategorias').val(null).trigger('change');

                        if (editor) {
                            editor.setContent('');
                        }
                    } else {
                        let mensaje = data.message || 'Solicitud procesada, pero sin confirmación explícita.';

                        if (data.errors) {
                            mensaje = Object.values(data.errors).flat().join(' ');
                        }

                        showMessage('error', mensaje);
                    }
                } catch (error) {
                    showMessage('error', 'Ocurrió un error al guardar el producto.');
                } finally {
                    guardandoProducto = false;
                    btnAdd.disabled = false;
                    btnAdd.classList.remove('d-none');
                    loadAdd.style.display = 'none';
                }
            });
        });
    </script>
@endpush