<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Impresión Reserva #{{ $venta->codigo_reserva }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 14px;
        }

        .contenedor {
            max-width: 900px;
            margin: 0 auto;
        }

        .titulo {
            text-align: center;
            margin-bottom: 25px;
        }

        .titulo h2 {
            margin: 0;
            font-size: 26px;
        }

        .bloque {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            margin-bottom: 12px;
        }

        .bloque-completo {
            width: 100%;
            margin-bottom: 12px;
        }

        .etiqueta {
            font-weight: bold;
        }

        hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }

        tbody td {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .texto-derecha {
            text-align: right;
        }

        .total-final td {
            font-size: 18px;
            font-weight: bold;
            padding-top: 18px;
        }

        .personalizado {
            color: #BD844C;
            font-weight: bold;
            margin-top: 6px;
            display: inline-block;
        }

        .acciones-no-print {
            text-align: center;
            margin-bottom: 25px;
        }

        .acciones-no-print button {
            padding: 10px 16px;
            border: 0;
            background: #333;
            color: #fff;
            cursor: pointer;
            border-radius: 6px;
            margin: 0 5px;
        }

        @media print {
            .acciones-no-print {
                display: none;
            }

            body {
                margin: 0;
            }

            .contenedor {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <div class="acciones-no-print">
            <button onclick="window.print()">Imprimir</button>
            <button onclick="window.close()">Cerrar</button>
        </div>

        <div class="titulo">
            <h2>Reserva #{{ $venta->codigo_reserva }}</h2>
        </div>

        <div class="bloque">
            <div class="etiqueta">Cliente</div>
            <div>{{ $venta->nom_cliente }} {{ $venta->apellido }}</div>
        </div>

        <div class="bloque">
            <div class="etiqueta">Teléfono</div>
            <div>{{ $venta->telefono }}</div>
        </div>

        <div class="bloque">
            <div class="etiqueta">Correo</div>
            <div>{{ $venta->correo }}</div>
        </div>

        <div class="bloque">
            <div class="etiqueta">Medio de pago</div>
            <div>{{ $tipoMetodo }}</div>
        </div>

        <hr>

        <div class="bloque">
            <div class="etiqueta">Cantón</div>
            <div>{{ $venta->canton }}</div>
        </div>

        <div class="bloque">
            <div class="etiqueta">Distrito</div>
            <div>{{ $venta->distrito }}</div>
        </div>

        <div class="bloque">
            <div class="etiqueta">Fecha de compra</div>
            <div>
                {{ $venta->fecha_compra ? \Carbon\Carbon::parse($venta->fecha_compra)->format('d/m/Y h:i A') : '' }}
            </div>
        </div>

        <div class="bloque">
            <div class="etiqueta">Código postal</div>
            <div>{{ $venta->codigo_postal }}</div>
        </div>

        <div class="bloque-completo">
            <div class="etiqueta">Dirección</div>
            <div>{{ $venta->direccion }}</div>
        </div>

        <div class="bloque-completo">
            <div class="etiqueta">Notas</div>
            <div>{{ $venta->notas }}</div>
        </div>

        <hr>

        <table>
            <thead>
                <tr>
                    <th style="width: 80%;">Producto</th>
                    <th style="width: 20%;" class="texto-derecha">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($detalles as $item)
                    <tr>
                        <td>
                            {{ $item['nombre'] }} x {{ $item['cantidad'] }}

                            @if($item['personalizado'] !== '')
                                <br>
                                <span class="personalizado">
                                    Portada personalizada: {{ $item['personalizado'] }}
                                </span>
                            @endif
                        </td>
                        <td class="texto-derecha">
                            ₡{{ number_format($item['precio'], 2, '.', ',') }}
                        </td>
                    </tr>
                @endforeach

                <tr class="total-final">
                    <td class="texto-derecha">Gran Total</td>
                    <td class="texto-derecha">₡{{ number_format((float) $venta->precio_total, 2, '.', ',') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>