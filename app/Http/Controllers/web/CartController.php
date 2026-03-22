<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $carrito = $request->session()->get('web.carrito.productos', []);
        $numCart = count($carrito);

        $items = [];
        $subTotal = 0;

        if (!empty($carrito)) {
            foreach ($carrito as $idProducto => $cantidad) {
                $rows = DB::select('CALL buscarProductosPaginaXid(?)', [(int) $idProducto]);

                if (!empty($rows)) {
                    $row = $rows[0];

                    $precioUnitario = $row->precio - ($row->precio * ($row->descuento / 100));
                    $precioLinea = $precioUnitario * (int) $cantidad;
                    $subTotal += $precioLinea;

                    $token = hash_hmac('sha1', $row->id, config('app.key'));

                    $items[] = (object) [
                        'id' => $row->id,
                        'nombre' => $row->nombre,
                        'ruta' => $row->ruta,
                        'inventario' => $row->inventario,
                        'cantidad' => (int) $cantidad,
                        'precio_unitario' => $precioUnitario,
                        'precio_linea' => $precioLinea,
                        'token' => $token,
                    ];
                }
            }
        }

        [$cartItems, $miniSubTotal] = $this->armarMiniCarrito($carrito);

        return view('web.carrito.index', compact(
            'numCart',
            'items',
            'subTotal',
            'cartItems',
            'miniSubTotal'
        ));
    }

    public function agregar(Request $request)
    {
        $id = (int) $request->input('id');
        $token = $request->input('token');

        if (!$id || !$token) {
            return response()->json(['ok' => false]);
        }

        $tokenTmp = hash_hmac('sha1', $id, config('app.key'));

        if (!hash_equals($tokenTmp, $token)) {
            return response()->json(['ok' => false]);
        }

        $carrito = $request->session()->get('web.carrito.productos', []);
        

        if (isset($carrito[$id])) {
            $carrito[$id]++;
        } else {
            $carrito[$id] = 1;
        }

        $request->session()->put('web.carrito.productos', $carrito);

        return response()->json([
            'ok' => true,
            'numero' => count($carrito),
        ]);
    }

    public function actualizar(Request $request)
    {
        $id = (int) $request->input('id');
        $cantidad = (int) $request->input('cantidad');

        $carrito = $request->session()->get('web.carrito.productos', []);

        if (!isset($carrito[$id])) {
            return response()->json(['ok' => false]);
        }

        $rows = DB::select('CALL buscarProductosPaginaXid(?)', [$id]);

        if (empty($rows)) {
            return response()->json(['ok' => false]);
        }

        $producto = $rows[0];
        $inventario = (int) $producto->inventario;

        if ($cantidad < 1) {
            $cantidad = 1;
        }

        if ($cantidad > $inventario) {
            $cantidad = $inventario;
        }

        $carrito[$id] = $cantidad;
        $request->session()->put('web.carrito.productos', $carrito);

        $precioUnitario = $producto->precio - ($producto->precio * ($producto->descuento / 100));
        $precioLinea = $precioUnitario * $cantidad;

        return response()->json([
            'ok' => true,
            'sub' => '₡' . number_format($precioLinea, 2, '.', ','),
            'cantidad' => $cantidad,
            'inventario' => $inventario,
        ]);
    }

    public function eliminar(Request $request)
    {
        $id = (int) $request->input('id');

        $carrito = $request->session()->get('web.carrito.productos', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
        }

        $request->session()->put('web.carrito.productos', $carrito);

        return response()->json([
            'ok' => true,
            'numero' => count($carrito),
        ]);
    }

    private function armarMiniCarrito(array $carrito)
    {
        $cartItems = [];
        $subTotal = 0;

        if (empty($carrito)) {
            return [$cartItems, $subTotal];
        }

        foreach ($carrito as $idProducto => $cantidad) {
            $rows = DB::select('CALL buscarProductosPaginaXid(?)', [(int) $idProducto]);

            if (!empty($rows)) {
                $p = $rows[0];

                $precioUnit = $p->precio - ($p->precio * ($p->descuento / 100));
                $precioLinea = $precioUnit * (int) $cantidad;

                $subTotal += $precioLinea;

                $token = hash_hmac('sha1', $p->id, config('app.key'));

                $cartItems[] = (object) [
                    'id' => $p->id,
                    'nombre' => $p->nombre,
                    'ruta' => $p->ruta,
                    'cantidad' => (int) $cantidad,
                    'precio_linea' => $precioLinea,
                    'token' => $token,
                ];
            }
        }

        return [$cartItems, $subTotal];
    }
}