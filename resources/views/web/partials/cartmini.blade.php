<div class="cartmini__top-wrapper">
    <div class="cartmini__top p-relative">
        <div class="cartmini__top-title">
            <h4>Carrito de compras..</h4>
        </div>
        <div class="cartmini__close">
            <button type="button" class="cartmini__close-btn cartmini-close-btn"><i class="fal fa-times"></i></button>
        </div>
    </div>

    <div class="cartmini__widget">
        @if(!empty($cartItems))
            @foreach($cartItems as $row)
                <div class="cartmini__widget-item">
                    <div class="cartmini__thumb">
                        <a href="{{ route('productos', ['accion' => 'detalle', 'id' => $row->id]) }}?token={{ $row->token }}">
                            <img src="{{ asset('admin/' . $row->ruta) }}" alt="">
                        </a>
                    </div>
                    <div class="cartmini__content">
                        <h5 class="cartmini__title">
                            <a href="{{ route('productos', ['accion' => 'detalle', 'id' => $row->id]) }}?token={{ $row->token }}">
                                {{ $row->nombre }}
                            </a>
                        </h5>
                        <div class="cartmini__price-wrapper">
                            <span class="cartmini__price">₡{{ number_format($row->precio_linea, 2, '.', ',') }}</span>
                            <span class="cartmini__quantity">x{{ $row->cantidad }}</span>
                        </div>
                    </div>
                               <!-- 🔴 BOTÓN ELIMINAR -->
                    <div class="cartmini__del">
                        <button class="cartmini__del-btn" onclick="eliminarCarrito({{ $row->id }})">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
                                <path d="M9.53033 1.53033C9.82322 1.23744 9.82322 0.762563 9.53033 0.46967C9.23744 0.176777 8.76256 0.176777 8.46967 0.46967L5 3.93934L1.53033 0.46967C1.23744 0.176777 0.762563 0.176777 0.46967 0.46967C0.176777 0.762563 0.176777 1.23744 0.46967 1.53033L3.93934 5L0.46967 8.46967C0.176777 8.76256 0.176777 9.23744 0.46967 9.53033C0.762563 9.82322 1.23744 9.82322 1.53033 9.53033L5 6.06066L8.46967 9.53033C8.76256 9.82322 9.23744 9.82322 9.53033 9.53033C9.82322 9.23744 9.82322 8.76256 9.53033 8.46967L6.06066 5L9.53033 1.53033Z" fill="currentColor"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        @else
            <div class="cartmini__empty text-center">
                <img src="{{ asset('web/assets/img/product/cartmini/vacio.png') }}" alt="" height="90px">
                <p>Carrito vacío</p>
                <a href="{{ route('productos', ['accion' => 'lista']) }}" class="tp-btn">Vamos a comprar</a>
            </div>
        @endif
    </div>
</div>

<div class="cartmini__checkout">
    <div class="cartmini__checkout-title mb-30">
        <h4>Subtotal:</h4>
        <span>₡{{ number_format($subTotal ?? $miniSubTotal ?? 0, 2, '.', ',') }}</span>
    </div>
    <div class="cartmini__checkout-btn">
        <a href="{{ route('carrito') }}" class="tp-btn mb-10 w-100">Ver Carrito</a>
        <a href="#" class="tp-btn tp-btn-border w-100">Pagar</a>
    </div>
</div>