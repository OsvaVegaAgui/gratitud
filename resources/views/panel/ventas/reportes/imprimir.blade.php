<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 14px;
        }

        .contenedor {
            max-width: 1000px;
            margin: 0 auto;
        }

        .titulo {
            text-align: center;
            margin-bottom: 20px;
        }

        .titulo h2 {
            margin: 0 0 10px;
        }

        .subtitulo {
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid #ddd;
            padding: 10px 6px;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .total-row td {
            font-weight: bold;
            font-size: 16px;
        }

        @media print {
            .acciones-no-print {
                display: none;
            }

            body {
                margin: 0;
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
            <h2>Reporte de Ventas</h2>
        </div>

        <div class="subtitulo">
            @if($fi || $ff)
                <div>
                    Rango:
                    {{ $fi ?: '---' }} a {{ $ff ?: '---' }}
                </div>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Artículo</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Fecha</th>
                    <th>#Reserva</th>
                </tr>
            </thead>
            <tbody>
                @forelse($filas as $fila)
                    <tr>
                        <td>{{ $fila['articulo'] }}</td>
                        <td>{{ $fila['cantidad'] }}</td>
                        <td>₡{{ number_format($fila['precio'], 2, '.', ',') }}</td>
                        <td>{{ $fila['fecha'] }}</td>
                        <td>{{ $fila['codigo_reserva'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-right">No hay datos para imprimir.</td>
                    </tr>
                @endforelse

                <tr class="total-row">
                    <td colspan="4" class="text-right">Total:</td>
                    <td>₡{{ number_format($totalVentas, 2, '.', ',') }}</td>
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