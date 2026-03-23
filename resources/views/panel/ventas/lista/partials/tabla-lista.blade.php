<style>
    input[type=checkbox] {
        transform: scale(2);
    }
</style>

<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
    <thead>
        <tr>
            <th>#Reserva</th>
            <th>Cliente</th>
            <th>Teléfono</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Impresión</th>
            <th>Datos</th>
            <th>Eliminar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ventas as $row)
            @php
                $celular = preg_replace('/[^0-9]/', '', $row->telefono ?? '');
            @endphp

            <tr>
                <td>{{ $row->codigo_reserva }}</td>
                <td>{{ $row->nom_cliente }} {{ $row->apellido }}</td>
                <td>
                    <a href="https://wa.me/{{ $celular }}" target="_blank">
                        {{ $row->telefono }}
                    </a>
                </td>
                <td>₡{{ number_format((float) $row->precio_total, 2, '.', ',') }}</td>

                <td>
                    @if($estado == 2)
                        <select onchange="cambiarEstado({{ $row->idReserva }}, this.value, 'estado')">
                            <option value="2" {{ (int) $row->estado === 2 ? 'selected' : '' }}>Pendiente</option>
                            <option value="1" {{ (int) $row->estado === 1 ? 'selected' : '' }}>Confirmada</option>
                            <option value="3" {{ (int) $row->estado === 3 ? 'selected' : '' }}>Cancelada</option>
                            <option value="4" {{ (int) $row->estado === 4 ? 'selected' : '' }}>Entregada</option>
                        </select>
                    @else
                        @if((int) $row->estado === 1)
                            Confirmada
                        @elseif((int) $row->estado === 2)
                            Pendiente
                        @elseif((int) $row->estado === 3)
                            Cancelada
                        @elseif((int) $row->estado === 4)
                            Entregada
                        @else
                            {{ $row->estado }}
                        @endif
                    @endif
                </td>

                <td align="center">
                    <a id="{{ $row->idReserva }}" class="imprimir btn btn-outline-secondary btn-sm" title="Imprimir">
                        <i class="fas fa-print"></i>
                    </a>
                </td>

                <td align="center">
                    <a
                        onclick="cargarReserva({{ $row->idReserva }})"
                        data-bs-toggle="modal"
                        data-bs-target="#myModal"
                        class="btn btn-outline-secondary btn-sm"
                        title="Datos"
                    >
                        <i class="fas fa-file"></i>
                    </a>
                </td>

                <td align="center">
                    <a
                        onclick="eliminar({{ $row->idReserva }})"
                        class="btn btn-outline-secondary btn-sm"
                        title="Eliminar"
                    >
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>