<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function resolver(Request $request, $accion, $id = null)
    {
        switch ($accion) {
            case 'lista':
                return $this->lista($request);

            case 'detalle':
                return $this->detalle($request, $id);

            default:
                abort(404);
        }
    }

    private function lista(Request $request)
    {
        $categoria = (int) $request->query('cat', 0);

        $productos = DB::select('CALL buscarProductosPaginaXCategoria(?)', [$categoria]);
        $productos = collect($productos);

        return view('web.productos.index', [
            'productos' => $productos,
            'categoria' => $categoria,
        ]);
    }

    private function detalle(Request $request, $id)
    {
        $id = (int) $id;
        $token = (string) $request->query('token', '');

        $tokenEsperado = hash_hmac('sha1', $id, config('app.key'));

        if ($token === '' || !hash_equals($tokenEsperado, $token)) {
            abort(404);
        }

        $productoArr = DB::select('CALL buscarProductosPaginaXid(?)', [$id]);

        if (empty($productoArr)) {
            abort(404);
        }

        $producto = $productoArr[0];

        $fotos = DB::select(
            "SELECT ruta FROM fotos_productos WHERE id_producto = ? ORDER BY tipo DESC",
            [$id]
        );

        $relacionados = DB::select('CALL buscarProductosPaginaXCategoria(?)', [0]);

        return view('web.productos.detalle', [
            'producto' => $producto,
            'fotos' => $fotos,
            'relacionados' => $relacionados,
            'tokenEsperado' => $tokenEsperado,
        ]);
    }
}