@php
    $celular = preg_replace('/[^0-9]/', '', $venta->telefono ?? '');
@endphp

<h3 align="center">Reserva #{{ $venta->codigo_reserva }}</h3>
<br>

<div style="width:46%;margin-right:20px;display:inline-block;vertical-align:top;">
    <p><b>Cliente:</b><br> {{ $venta->nom_cliente }} {{ $venta->apellido }}</p>
</div>

<div style="width:48%;display:inline-block;vertical-align:top;">
    <p>
        <b>Teléfono</b><br>
        <a href="https://wa.me/{{ $celular }}" target="_blank">{{ $venta->telefono }}</a>
    </p>
</div>

<div style="width:46%;margin-right:20px;display:inline-block;vertical-align:top;">
    <p>
        <b>Correo</b><br>
        <a href="mailto:{{ $venta->correo }}">{{ $venta->correo }}</a>
    </p>
</div>

<div style="width:48%;display:inline-block;vertical-align:top;">
    <p><b>Medio de Pago</b><br> {{ $tipoMetodo }}</p>
</div>

<hr>

<div style="width:46%;margin-right:20px;display:inline-block;vertical-align:top;">
    <p><b>Cantón</b><br> {{ $venta->canton }}</p>
</div>

<div style="width:48%;display:inline-block;vertical-align:top;">
    <p><b>Distrito</b><br> {{ $venta->distrito }}</p>
</div>

<div style="width:46%;margin-right:20px;display:inline-block;vertical-align:top;">
    <p>
        <b>Fecha de compra</b><br>
        {{ $venta->fecha_compra ? \Carbon\Carbon::parse($venta->fecha_compra)->format('d/m/Y h:i A') : '' }}
    </p>
</div>

<div style="width:48%;display:inline-block;vertical-align:top;">
    <p><b>Código postal</b><br> {{ $venta->codigo_postal }}</p>
</div>

<p><b>Dirección</b>: {{ $venta->direccion }}</p>
<p><b>Notas</b>: {{ $venta->notas }}</p>

<hr>

<table style="width:100%">
    <tr>
        <th style="width:80%;text-align:left;border-bottom:1px solid #E0E2E3;padding-bottom:20px">Producto</th>
        <th style="width:20%;text-align:right;border-bottom:1px solid #E0E2E3;padding-bottom:20px">Total</th>
    </tr>

    @foreach($detalles as $item)
        <tr>
            <td style="width:80%;text-align:left;border-bottom:1px solid #E0E2E3">
                <p>
                    {{ $item['nombre'] }} <span>x {{ $item['cantidad'] }}</span>
                    @if($item['personalizado'] !== '')
                        <br>
                        <b style="color:#BD844C">Portada personalizada: {{ $item['personalizado'] }}</b>
                    @endif
                </p>
            </td>
            <td style="width:20%;text-align:right;border-bottom:1px solid #E0E2E3">
                <span>₡{{ number_format($item['precio'], 2, '.', ',') }}</span>
            </td>
        </tr>
    @endforeach

    <tr>
        <td style="width:80%;text-align:right;border-bottom:1px solid #E0E2E3;padding-top:20px">
            <h4 style="padding-right:20px">Gran Total</h4>
        </td>
        <td style="width:20%;text-align:right;border-bottom:1px solid #E0E2E3;padding-top:20px">
            <h4>₡{{ number_format((float) $venta->precio_total, 2, '.', ',') }}</h4>
        </td>
    </tr>
</table>