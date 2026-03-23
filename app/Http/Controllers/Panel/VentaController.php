<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        return view('panel.ventas.lista.index');
    }

    public function lista(Request $request)
    {
        $estado = (int) $request->get('estado', 2);

        $ventas = Venta::where('pagada', 1)
            ->where('estado', $estado)
            ->orderByDesc('idReserva')
            ->get();

        return view('panel.ventas.lista.partials.tabla-lista', compact('ventas', 'estado'));
    }

    public function actualizarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => ['required', 'integer'],
            'campo' => ['required', 'string'],
        ]);

        if ($request->campo !== 'estado') {
            return response()->json('Campo no permitido.', 422);
        }

        $venta = Venta::find($id);

        if (!$venta) {
            return response()->json('La reserva no existe.', 404);
        }

        DB::beginTransaction();

        try {
            if ((int) $request->estado === 3 && (int) $venta->estado !== 3) {
                $this->devolverInventario($venta);
            }

            $venta->estado = (int) $request->estado;
            $venta->save();

            DB::commit();

            return response()->json('ok');
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }

    public function eliminar($id)
    {
        $venta = Venta::find($id);

        if (!$venta) {
            return response()->json('La reserva no existe.', 404);
        }

        DB::beginTransaction();

        try {
            if ((int) $venta->estado !== 3) {
                $this->devolverInventario($venta);
            }

            $venta->delete();

            DB::commit();

            return response()->json('ok');
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }

    public function datos($id)
    {
        $venta = Venta::findOrFail($id);

        [$tipoMetodo, $detalles] = $this->armarDetalleVenta($venta);

        return view('panel.ventas.lista.partials.datos-lista', [
            'venta' => $venta,
            'tipoMetodo' => $tipoMetodo,
            'detalles' => $detalles,
        ]);
    }

    public function imprimir($id)
    {
        $venta = Venta::findOrFail($id);

        [$tipoMetodo, $detalles] = $this->armarDetalleVenta($venta);

        return view('panel.ventas.lista.imprimir', [
            'venta' => $venta,
            'tipoMetodo' => $tipoMetodo,
            'detalles' => $detalles,
        ]);
    }

    private function armarDetalleVenta(Venta $venta): array
    {
        $metodosPago = [
            1 => 'Tarjeta',
            2 => 'Transferencia',
            3 => 'Efectivo',
            4 => 'Sinpe',
        ];

        $tipoMetodo = $metodosPago[(int) $venta->metodo_pago] ?? 'No definido';

        $arrayPro = explode('|', (string) $venta->id_productos);
        $arrayPre = explode('|', (string) $venta->precios_individuales);
        $arrayCanti = explode('|', (string) $venta->cantidades);
        $arrayNombres = explode('|', (string) $venta->nombres_personalizados);

        $detalles = [];

        for ($i = 1; $i < count($arrayPro); $i++) {
            $idProducto = (int) ($arrayPro[$i] ?? 0);

            if ($idProducto <= 0) {
                continue;
            }

            $producto = Producto::where('activo', 1)->find($idProducto);

            $detalles[] = [
                'nombre' => $producto->nombre ?? 'Producto no encontrado',
                'cantidad' => (int) ($arrayCanti[$i] ?? 0),
                'precio' => (float) ($arrayPre[$i] ?? 0),
                'personalizado' => trim($arrayNombres[$i] ?? ''),
            ];
        }

        return [$tipoMetodo, $detalles];
    }

    private function devolverInventario(Venta $venta): void
    {
        $arrayPro = explode('|', (string) $venta->id_productos);
        $arrayCanti = explode('|', (string) $venta->cantidades);

        for ($i = 1; $i < count($arrayPro); $i++) {
            $idProducto = (int) ($arrayPro[$i] ?? 0);
            $cantidad = (int) ($arrayCanti[$i] ?? 0);

            if ($idProducto <= 0 || $cantidad <= 0) {
                continue;
            }

            $producto = Producto::where('activo', 1)->find($idProducto);

            if (!$producto) {
                continue;
            }

            $producto->inventario = (int) $producto->inventario + $cantidad;
            $producto->save();
        }
    }
}