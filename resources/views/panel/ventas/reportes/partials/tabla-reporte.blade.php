<div class="table-rep-plugin">
    <div class="table-responsive mb-0" data-bs-pattern="priority-columns">
        <table id="tech-companies-1" class="table table-striped">
            <thead>
                <tr>
                    <th>Artículo</th>
                    <th data-priority="6">Cantidad</th>
                    <th data-priority="1">Precio</th>
                    <th data-priority="3">Fecha</th>
                    <th data-priority="6">#Reserva</th>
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
                        <td colspan="5" class="text-center">No hay resultados para esos filtros.</td>
                    </tr>
                @endforelse

                <tr>
                    <td colspan="4" align="right"><h4>Total:</h4></td>
                    <td>₡{{ number_format($totalVentas, 2, '.', ',') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>