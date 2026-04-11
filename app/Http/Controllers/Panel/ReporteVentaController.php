<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReporteVentaController extends Controller
{
    public function index()
    {
        $productos = Producto::where('activo', 1)
            ->orderBy('nombre')
            ->get();

        return view('panel.ventas.reportes.index', compact('productos'));
    }

    public function lista(Request $request)
    {
        $fi = $request->get('fi');
        $ff = $request->get('ff');
        $articulos = $request->get('art', []);

        if (!is_array($articulos)) {
            $articulos = array_filter(explode(',', (string) $articulos));
        }

        $ventas = Venta::query()
            ->where('estado', 1)
            ->where('pagada', 1)
            ->when($fi, function ($query) use ($fi) {
                $query->whereDate('fecha_compra', '>=', $fi);
            })
            ->when($ff, function ($query) use ($ff) {
                $query->whereDate('fecha_compra', '<=', $ff);
            })
            ->orderByDesc('idReserva')
            ->get();

        $filas = [];
        $totalVentas = 0;

        foreach ($ventas as $venta) {
            $arrayPro = explode('|', (string) $venta->id_productos);
            $arrayPre = explode('|', (string) $venta->precios_individuales);
            $arrayCanti = explode('|', (string) $venta->cantidades);

            for ($i = 1; $i < count($arrayPro); $i++) {
                $idProducto = (int) ($arrayPro[$i] ?? 0);
                $cantidad = (int) ($arrayCanti[$i] ?? 0);
                $precio = (float) ($arrayPre[$i] ?? 0);

                if ($idProducto <= 0) {
                    continue;
                }

                if (!empty($articulos) && !in_array($idProducto, array_map('intval', $articulos), true)) {
                    continue;
                }

                $producto = Producto::where('activo', 1)->find($idProducto);

                $filas[] = [
                    'articulo' => $producto->nombre ?? 'Producto no encontrado',
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'fecha' => $venta->fecha_compra
                        ? Carbon::parse($venta->fecha_compra)->format('d-m-Y')
                        : '',
                    'codigo_reserva' => $venta->codigo_reserva,
                ];

                $totalVentas += $precio;
            }
        }

        return view('panel.ventas.reportes.partials.tabla-reporte', [
            'filas' => $filas,
            'totalVentas' => $totalVentas,
        ]);
    }

    public function imprimir(Request $request)
    {
        $fi = $request->get('fi');
        $ff = $request->get('ff');
        $articulos = $request->get('art', []);

        if (!is_array($articulos)) {
            $articulos = array_filter(explode(',', (string) $articulos));
        }

        $ventas = Venta::query()
            ->where('estado', 1)
            ->where('pagada', 1)
            ->when($fi, function ($query) use ($fi) {
                $query->whereDate('fecha_compra', '>=', $fi);
            })
            ->when($ff, function ($query) use ($ff) {
                $query->whereDate('fecha_compra', '<=', $ff);
            })
            ->orderByDesc('idReserva')
            ->get();

        $filas = [];
        $totalVentas = 0;

        foreach ($ventas as $venta) {
            $arrayPro = explode('|', (string) $venta->id_productos);
            $arrayPre = explode('|', (string) $venta->precios_individuales);
            $arrayCanti = explode('|', (string) $venta->cantidades);

            for ($i = 1; $i < count($arrayPro); $i++) {
                $idProducto = (int) ($arrayPro[$i] ?? 0);
                $cantidad = (int) ($arrayCanti[$i] ?? 0);
                $precio = (float) ($arrayPre[$i] ?? 0);

                if ($idProducto <= 0) {
                    continue;
                }

                if (!empty($articulos) && !in_array($idProducto, array_map('intval', $articulos), true)) {
                    continue;
                }

                $producto = Producto::where('activo', 1)->find($idProducto);

                $filas[] = [
                    'articulo' => $producto->nombre ?? 'Producto no encontrado',
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'fecha' => $venta->fecha_compra
                        ? Carbon::parse($venta->fecha_compra)->format('d-m-Y')
                        : '',
                    'codigo_reserva' => $venta->codigo_reserva,
                ];

                $totalVentas += $precio;
            }
        }

        return view('panel.ventas.reportes.imprimir', [
            'filas' => $filas,
            'totalVentas' => $totalVentas,
            'fi' => $fi,
            'ff' => $ff,
        ]);
    }
}