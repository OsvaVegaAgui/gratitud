@extends('web.layouts.app')

@section('title', 'GratitudMS | Carrito de Compras')

@section('content')

<section class="breadcrumb__area include-bg pt-95 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-xxl-12">
                <div class="breadcrumb__content p-relative z-index-1">
                    <h3 class="breadcrumb__title">Carrito de Compras</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="tp-cart-area pb-120">
    <div class="container">
        <div class="row">
            <div class="col-xl-9 col-lg-8">
                <div class="tp-cart-list mb-25 mr-30">
                    <table class="table">
                        <thead>
                            <tr>
                                <th colspan="2" class="tp-cart-header-product">Producto</th>
                                <th class="tp-cart-header-price">Precio</th>
                                <th class="tp-cart-header-quantity">Cantidad</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($items))
                                @foreach($items as $row)
                                    <tr>
                                        <td class="tp-cart-img">
                                            <a href="{{ route('productos', ['accion' => 'detalle', 'id' => $row->id]) }}?token={{ $row->token }}">
                                                <img src="{{ asset('admin/' . $row->ruta) }}" alt="">
                                            </a>
                                        </td>

                                        <td class="tp-cart-title">
                                            <a href="{{ route('productos', ['accion' => 'detalle', 'id' => $row->id]) }}?token={{ $row->token }}">
                                                {{ $row->nombre }}
                                            </a>
                                        </td>

                                        <td class="tp-cart-price">
                                            <span id="sub-total-{{ $row->id }}" name="subtotal[]">
                                                ₡{{ number_format($row->precio_linea, 2, '.', ',') }}
                                            </span>
                                        </td>

                                        <td class="tp-cart-quantity">
                                            <div class="tp-product-quantity mt-10 mb-10">
                                                <span class="tp-cart-minus" onclick="actualizarPrecios({{ $row->id }}, {{ $row->inventario }})">
                                                    <svg width="10" height="2" viewBox="0 0 10 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>

                                                <input class="tp-cart-input" type="text" value="{{ $row->cantidad }}" id="caja-{{ $row->id }}">

                                                <span class="tp-cart-plus" onclick="actualizarPrecios({{ $row->id }}, {{ $row->inventario }})">
                                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M5 1V9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M1 5H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                            </div>
                                        </td>

                                        <td class="tp-cart-action">
                                            <button class="tp-cart-action-btn" onclick="eliminarCarrito({{ $row->id }})">
                                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.53033 1.53033C9.82322 1.23744 9.82322 0.762563 9.53033 0.46967C9.23744 0.176777 8.76256 0.176777 8.46967 0.46967L5 3.93934L1.53033 0.46967C1.23744 0.176777 0.762563 0.176777 0.46967 0.46967C0.176777 0.762563 0.176777 1.23744 0.46967 1.53033L3.93934 5L0.46967 8.46967C0.176777 8.76256 0.176777 9.23744 0.46967 9.53033C0.762563 9.82322 1.23744 9.82322 1.53033 9.53033L5 6.06066L8.46967 9.53033C8.76256 9.82322 9.23744 9.82322 9.53033 9.53033C9.82322 9.23744 9.82322 8.76256 9.53033 8.46967L6.06066 5L9.53033 1.53033Z" fill="currentColor"/>
                                                </svg>
                                                <span>Remover</span>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5">
                                        <h3 align="center">Carrito Vacio</h3>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="tp-cart-checkout-wrapper">
                    <div class="tp-cart-checkout-top d-flex align-items-center justify-content-between">
                        <span class="tp-cart-checkout-top-title">Total</span>
                        <span class="tp-cart-checkout-top-price" id="subTotal">
                            ₡{{ number_format($subTotal, 2, '.', ',') }}
                        </span>
                    </div>

                    <div class="tp-cart-checkout-proceed">
                        <a href="#" class="tp-cart-checkout-btn w-100">Pagar</a>
                    </div>

                    <br><br>
                    <div style="display:none" class="alert alert-warning" role="alert" id="mensaje2"></div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    function eliminarCarrito(idP) {
        const url = "{{ route('carrito_eliminar') }}";
        const formData = new FormData();
        formData.append('id', idP);

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.ok) {
                location.reload();
            }
        });
    }

    function actualizarPrecios(idP, inventario) {
        setTimeout(function () {
            let canti = document.getElementById("caja-" + idP).value;

            if (parseInt(canti) > inventario) {
                canti = inventario;
                document.getElementById("caja-" + idP).value = canti;

                const msg = document.getElementById("mensaje2");
                msg.innerHTML = "Solo existen " + inventario + " en el inventario";
                msg.style.display = "block";

                setTimeout(function () {
                    msg.style.display = "none";
                }, 5000);
            }

            const url = "{{ route('carrito_actualizar') }}";
            const formData = new FormData();
            formData.append('id', idP);
            formData.append('cantidad', canti);

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.ok) {
                    document.getElementById("sub-total-" + idP).innerHTML = data.sub;
                    document.getElementById("caja-" + idP).value = data.cantidad;

                    let total = 0.00;
                    let lista = document.getElementsByName('subtotal[]');

                    for (let i = 0; i < lista.length; i++) {
                        let canti4 = lista[i].innerHTML.trim();
                        canti4 = canti4.replace('₡', '').replace('$', '').replace(/,/g, '');
                        total += parseFloat(canti4) || 0;
                    }

                    const formatterCRC = new Intl.NumberFormat('es-CR', {
                        style: 'currency',
                        currency: 'CRC',
                        minimumFractionDigits: 2
                    });

                    document.getElementById("subTotal").innerHTML = formatterCRC.format(total);
                }
            });
        }, 500);
    }
</script>
@endsection