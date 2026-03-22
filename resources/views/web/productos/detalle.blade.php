@extends('web.layouts.app')

@section('title', 'GratitudMS | Detalle producto')

@section('content')

@php
    $id = (int) ($producto->id ?? 0);
    $nombre = $producto->nombre ?? '';
    $des = $producto->des ?? '';
    $descuento = (float) ($producto->descuento ?? 0);
    $inven = (int) ($producto->inventario ?? 0);
    $video = $producto->video ?? '';
    $precioOriginal = (float) ($producto->precio ?? 0);

    $precio = $precioOriginal - ($precioOriginal * ($descuento / 100));
@endphp

<section class="breadcrumb__area breadcrumb__style-2 include-bg pt-50 pb-20">
    <div class="container">
        <div class="row">
            <div class="col-xxl-12">
                <div class="breadcrumb__content p-relative z-index-1">
                    <div class="breadcrumb__list has-icon"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="tp-product-details-area">
    <div class="tp-product-details-top pb-115">
        <div class="container">
            <div class="row">

                <div class="col-xl-7 col-lg-6">
                    <div class="tp-product-details-thumb-wrapper tp-tab">

                        <div class="tab-content m-img" id="productDetailsNavContent">
                            @php $x=1; @endphp
                            @foreach($fotos as $foto)
                                @php $active = ($x===1) ? 'active show' : ''; @endphp
                                <div class="tab-pane fade {{ $active }}"
                                     id="nav-{{ $x }}"
                                     role="tabpanel"
                                     aria-labelledby="nav-{{ $x }}-tab"
                                     tabindex="0">
                                    <div class="tp-product-details-nav-main-thumb">
                                        <img src="{{ asset('admin/' . $foto->ruta) }}" alt="">

                                        @if($video != '' && $x===1)
                                            <div class="tp-product-details-thumb-video">
                                                <a href="{{ $video }}" class="tp-product-details-thumb-video-btn popup-video">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @php $x++; @endphp
                            @endforeach
                        </div>

                        <div class="tp-product-details-thumb-nav mt-10">
                            <nav>
                                <div class="nav nav-tabs" id="productDetailsNavThumb" role="tablist">
                                    @php $x=1; @endphp
                                    @foreach($fotos as $foto)
                                        @php $active = ($x===1) ? 'active' : ''; @endphp
                                        <button class="nav-link {{ $active }}"
                                                id="nav-{{ $x }}-tab"
                                                data-bs-toggle="tab"
                                                data-bs-target="#nav-{{ $x }}"
                                                type="button"
                                                role="tab"
                                                aria-controls="nav-{{ $x }}"
                                                aria-selected="{{ $x===1 ? 'true' : 'false' }}">
                                            <img src="{{ asset('admin/' . $foto->ruta) }}" alt="">

                                            @if($video != '' && $x===1)
                                                <span class="nav-video-btn">
                                                    <i class="fas fa-play"></i>
                                                </span>
                                            @endif
                                        </button>
                                        @php $x++; @endphp
                                    @endforeach
                                </div>
                            </nav>
                        </div>

                    </div>
                </div>

                <div class="col-xl-5 col-lg-6">
                    <div class="tp-product-details-wrapper">

                        <h3 class="tp-product-details-title">{{ $nombre }}</h3>

                        <div class="tp-product-details-inventory d-flex align-items-center mb-10">
                            <div class="tp-product-details-stock mb-10">
                                @if($inven > 0)
                                    <span>En Stock</span>
                                @else
                                    <span>Agotado</span>
                                @endif
                            </div>
                        </div>

                        {!! $des !!}

                        <div class="tp-product-details-price-wrapper mb-20">
                            <span class="tp-product-details-price new-price" id="subTotal">₡{{ number_format($precio, 2, '.', ',') }}</span>
                            @if($descuento > 0)
                                <span class="tp-product-details-price old-price">${{ number_format($precioOriginal, 2, '.', ',') }}</span>
                            @endif
                        </div>

                        @if(in_array($id, [136,135,134]))
                            <div class="col-md-12">
                                <div class="tp-checkout-input">
                                    <label>✨ Personaliza tu portada (Opcional - ₡2000)</label><br>
                                    <span>¿Quieres que tu diario tenga tu nombre? Escribe cómo te llaman: Sofi, Dani, Nico…</span>
                                    <input class="mt-2" id="nomCliente" type="text" maxlength="10" placeholder="Tu nombre o diminutivo">
                                    <small id="nomClienteContador" class="text-muted d-block">0/10 caracteres</small>
                                </div>
                            </div>
                        @endif

                        <div class="tp-product-details-action-wrapper">
                            <h3 class="tp-product-details-action-title">Cantidad</h3>
                            <div class="tp-product-details-action-item-wrapper d-flex align-items-center">
                                <div class="tp-product-details-quantity">
                                    <div class="tp-product-quantity mb-15 mr-15">
                                        <span class="tp-cart-minus" onclick="actualizarPrecios({{ $id }}, {{ (int)$precio }}, {{ $inven }})">
                                            <svg width="11" height="2" viewBox="0 0 11 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 1H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <input class="tp-cart-input" type="text" value="1" id="caja-{{ $id }}">
                                        <span class="tp-cart-plus" onclick="actualizarPrecios({{ $id }}, {{ (int)$precio }}, {{ $inven }})">
                                            <svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 6H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M5.5 10.5V1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                <div class="tp-product-details-add-to-cart mb-15 w-100">
                                    @if($inven > 0)
                                        <button class="tp-product-details-add-to-cart-btn w-100" onclick='agregarProducto({{ $id }}, "{{ $tokenEsperado }}", 1)'>Agregar al carrito</button>
                                    @else
                                        <button class="tp-product-details-add-to-cart-btn w-100">Producto Agotado</button>
                                    @endif
                                </div>
                            </div>

                            @if($inven > 0)
                                <button class="tp-product-details-buy-now-btn w-100" onclick='agregarProducto({{ $id }}, "{{ $tokenEsperado }}", 2)'>Comprar ahora</button>
                            @endif

                            <br><br>
                            <div style="display:none" class="alert alert-warning" role="alert" id="mensaje2"></div>
                        </div>

                        <div class="tp-product-details-msg mb-15">
                            <ul>
                                <li>En 30 dias le devolvemos el dinero</li>
                                <li>Ordene antes de las 2:30pm</li>
                            </ul>
                        </div>

                        <div class="tp-product-details-payment d-flex align-items-center flex-wrap justify-content-between">
                            <p>Seguiridad <br> & Garantia en sus compras</p>
                            <img src="{{ asset('web/assets/img/product/icons/payment-option.png') }}" alt="">
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="tp-related-product pb-120">
    <div class="container">
        <div class="row">
            <div class="tp-section-title-wrapper-6 text-center mb-40">
                <span class="tp-section-title-pre-6">Otros Productos</span>
                <h3 class="tp-section-title-6">Productos Relacionados</h3>
            </div>
        </div>

        <div class="row">
            <div class="tp-product-related-slider">
                <div class="tp-product-related-slider-active swiper-container mb-10">
                    <div class="swiper-wrapper">
                        @foreach($relacionados as $row)
                            @php
                                $precioRel = ($row->precio - ($row->precio * ($row->descuento / 100)));
                                $tokenRel = hash_hmac('sha1', $row->id, config('app.key'));
                                $linkRel = route('productos', ['accion' => 'detalle', 'id' => $row->id]) . '?token=' . $tokenRel;
                            @endphp

                            <div class="swiper-slide">
                                <div class="tp-product-item-3 tp-product-style-primary mb-50">
                                    <div class="tp-product-thumb-3 mb-15 fix p-relative z-index-1">
                                        <a href="{{ $linkRel }}">
                                            <img src="{{ asset('admin/' . $row->ruta) }}" alt="">
                                        </a>
                                    </div>
                                    <div class="tp-product-content-3">
                                        <h3 class="tp-product-title-3">
                                            <a href="{{ $linkRel }}">{{ $row->nombre }}</a>
                                        </h3>
                                        <div class="tp-product-price-wrapper-3">
                                            <span class="tp-product-price-3">${{ number_format($precioRel, 2, ',', ' ') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="tp-related-swiper-scrollbar tp-swiper-scrollbar"></div>
            </div>
        </div>
    </div>
</section>
<style>

/* CONTENEDOR GENERAL (igual ancho que imagen principal) */
.tp-product-details-thumb-wrapper {
    width: 100%;
}

/* CONTENEDOR DE MINIATURAS */
.tp-product-details-thumb-nav {
    margin-top: 15px;
    width: 100%;
}

/* FILA DE MINIATURAS */
.tp-product-details-thumb-nav .nav-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    border: none;
    width: 100%;
}

/* CADA MINIATURA (4 por fila como plantilla) */
.tp-product-details-thumb-nav .nav-tabs .nav-link {
    flex: 0 0 calc(25% - 9px); /* 🔥 4 por fila exacto */
    max-width: calc(25% - 9px);
    padding: 0;
    border: none !important;
    background: none;
    box-shadow: none !important;
}

/* IMAGEN */
.tp-product-details-thumb-nav .nav-tabs .nav-link img {
    width: 100%;
    height: 110px;
    object-fit: cover;
    display: block;
    border: 1px solid #ddd;
}

/* HOVER */
.tp-product-details-thumb-nav .nav-tabs .nav-link:hover img {
    transform: scale(1.03);
    transition: 0.3s;
}

/* ACTIVO */
.tp-product-details-thumb-nav .nav-tabs .nav-link.active img {
    border: 2px solid #000;
}

/* ELIMINAR DOBLE BORDE */
.tp-product-details-thumb-nav .nav-tabs .nav-link::before,
.tp-product-details-thumb-nav .nav-tabs .nav-link::after {
    display: none !important;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .tp-product-details-thumb-nav .nav-tabs .nav-link {
        flex: 0 0 calc(33.33% - 8px); /* 3 por fila */
        max-width: calc(33.33% - 8px);
    }

    .tp-product-details-thumb-nav .nav-tabs .nav-link img {
        height: 90px;
    }
}
<style>

/* Quitar espacios internos que desalinean */
.tp-product-details-thumb-wrapper {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

.tp-product-details-wrapper {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

/* Asegurar que ambas columnas inicien igual */
.tp-product-details-top .row {
    align-items: flex-start;
}

/* Quitar espacios ocultos del tab */
.tp-product-details-thumb-wrapper .tab-content {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

/* 🔥 ESTE ES CLAVE */
.tp-product-details-nav-main-thumb img {
    display: block;
}

</style>

</style>
@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputNombre = document.getElementById('nomCliente');
    const contador = document.getElementById('nomClienteContador');
    const maxChars = 10;

    if (contador) contador.textContent = `0/${maxChars} caracteres`;

    if (inputNombre && contador) {
        inputNombre.addEventListener('input', function () {
            contador.textContent = `${inputNombre.value.length}/${maxChars} caracteres`;
        });
    }
});

function actualizarPrecios(idP, precio, inventario){
    setTimeout(function() {
        let canti = parseInt($("#caja-"+idP).val());

        if (canti <= inventario) {
            let total = Math.round(precio) * canti;

            const formatterCRC = new Intl.NumberFormat('es-CR', {
                style: 'currency',
                currency: 'CRC',
                minimumFractionDigits: 2
            });

            $("#subTotal").html(formatterCRC.format(total));
        } else {
            $("#caja-"+idP).val(inventario);

            let total = Math.round(precio) * inventario;

            const formatterCRC = new Intl.NumberFormat('es-CR', {
                style: 'currency',
                currency: 'CRC',
                minimumFractionDigits: 2
            });

            $("#subTotal").html(formatterCRC.format(total));

            $("#mensaje2").html("Solo existen "+inventario+" en el inventario");
            $("#mensaje2").show("slow");
            setTimeout(function(){ $("#mensaje2").hide("slow"); }, 5000);
        }
    }, 500);
}

function agregarProducto(id, token, origen){
    var cantidad = $("#caja-"+id).val();

    var nomClienteInput = document.getElementById('nomCliente');
    var nomCliente = '';
    if (nomClienteInput) nomCliente = nomClienteInput.value.trim();

    const url = "{{ route('carrito_agregar') }}";

    let formData = new FormData();
    formData.append('id', id);
    formData.append('token', token);
    formData.append('cantidad', cantidad);
    formData.append('nomCliente', nomCliente);

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            $("#num_cart").html(data.numero);

            if (origen == 2) {
                window.location.replace("{{ url('comprar') }}");
            }
        }
    });
}
</script>
@endsection