<style>
input[type=checkbox] {
    transform: scale(2);
}

.img-producto-tabla {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ddd;
    background: #f8f8f8;
}
</style>

<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Producto</th>
            <th>Categoria</th>
            <th>Precio</th>
            <th>Inventario</th>
            <th>Descuento</th>
            <th>Editar</th>
            <th>{{ $tipo === 'papelera' ? 'Reactivar' : 'Eliminar' }}</th>
        </tr>
    </thead>

    <tbody>
        @foreach($productos as $row)

            @php
                $rutaImagen = $row->fotoPrincipal?->ruta
                    ? asset($row->fotoPrincipal->ruta)
                    : 'https://via.placeholder.com/60x60?text=IMG';
            @endphp

            <tr>

                <td align="center">
                    <img src="{{ $rutaImagen }}" class="img-producto-tabla">
                </td>

                <td>{{ $row->nombre }}</td>

                <td>
                    @foreach($row->categorias as $cat)
                        {{ $cat->nom_categoria }}@if(!$loop->last), @endif
                    @endforeach
                </td>

                <td>
                    @if($tipo === 'papelera')
                        {{ $row->precio }}
                    @else
                        <input
                            onchange='actualizarDatos({{ $row->idProducto }},"precio","p-")'
                            id='p-{{ $row->idProducto }}'
                            style='width:100px'
                            type='number'
                            step="0.01"
                            value='{{ $row->precio }}'
                        />
                    @endif
                </td>

                <td>
                    @if($tipo === 'papelera')
                        {{ $row->inventario }}
                    @else
                        <input
                            onchange='actualizarDatos({{ $row->idProducto }},"inventario","i-")'
                            id='i-{{ $row->idProducto }}'
                            style='width:80px'
                            type='number'
                            value='{{ $row->inventario }}'
                        />
                    @endif
                </td>

                <td>
                    @if($tipo === 'papelera')
                        {{ $row->descuento }}
                    @else
                        <input
                            onchange='actualizarDatos({{ $row->idProducto }},"descuento","d-")'
                            id='d-{{ $row->idProducto }}'
                            style='width:80px'
                            type='number'
                            value='{{ $row->descuento }}'
                        />
                    @endif
                </td>

                <td align="center">
                    <a href="{{ route('panel.productos.edit', $row->idProducto) }}"
                       target="_blank"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                </td>

                <td align="center">
                    @if($tipo === 'papelera')
                        <a onclick='reactivar({{ $row->idProducto }})'
                           class='btn btn-outline-success btn-sm'>
                            <i class='fas fa-undo'></i>
                        </a>
                    @else
                        <a onclick='eliminar({{ $row->idProducto }})'
                           class='btn btn-outline-secondary btn-sm'>
                            <i class='fas fa-trash-alt'></i>
                        </a>
                    @endif
                </td>

            </tr>
        @endforeach
    </tbody>
</table>