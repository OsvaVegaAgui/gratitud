@extends('panel.layouts.app')

@section('title', 'Visualizar Producto')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">{{ $producto->nombre }}</h3>

                    <a href="{{ route('panel.productos.editar', $producto->idProducto) }}" class="btn btn-primary">
                        Editar producto
                    </a>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Categorías:</strong> {{ $categorias->implode(', ') }}</p>
                        <p><strong>Precio:</strong> ₡{{ number_format($producto->precio, 2, '.', ',') }}</p>
                        <p><strong>Inventario:</strong> {{ $producto->inventario }}</p>
                        <p><strong>Descuento:</strong> {{ number_format($producto->descuento, 2, '.', ',') }}</p>
                        <p><strong>Video:</strong>
                            @if($producto->video)
                                <a href="{{ $producto->video }}" target="_blank">Ver enlace</a>
                            @else
                                No registrado
                            @endif
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Descripción corta:</strong></p>
                        <div class="border rounded p-3 bg-light">
                            {{ $producto->desc_corta ?: 'Sin descripción corta.' }}
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <h5>Descripción larga</h5>
                    <div class="border rounded p-3 bg-light">
                        {!! $producto->dec_larga ?: 'Sin descripción larga.' !!}
                    </div>
                </div>

                <div class="mb-3">
                    <h5>Fotos del producto</h5>
                </div>

                <div class="row">
                    @forelse($fotos as $foto)
                        <div class="col-md-3 col-sm-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <img src="{{ asset($foto->ruta) }}"
                                         class="img-fluid rounded border mb-2"
                                         style="max-height: 220px; object-fit: cover;"
                                         alt="Foto del producto">

                                    @if($foto->tipo == 1)
                                        <span class="badge bg-primary">Foto principal</span>
                                    @else
                                        <span class="badge bg-secondary">Foto secundaria</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning mb-0">
                                Este producto no tiene fotos registradas.
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>
@endsection