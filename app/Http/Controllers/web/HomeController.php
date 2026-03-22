<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function resolver(Request $request, $accion = null, $id = null)
    {
        if ($accion === null) {
            return $this->inicio($request);
        }

        switch ($accion) {
            case 'lista-carrito':
                return $this->listaCarrito($request);

            default:
                abort(404);
        }
    }

    private function inicio(Request $request)
    {
        $carrito = $request->session()->get('web.carrito.productos', []);
        $numCart = count($carrito);

        $productosHome = DB::select('CALL buscarProductosPaginaHome()');
        $blogs = DB::select('CALL buscarUltimosBlogs()');
        $comentarios = DB::select('CALL buscarComentariosPagina()');

        [$cartItems, $subTotal] = $this->armarMiniCarrito($carrito);

        return view('web.home.index', compact(
            'numCart',
            'productosHome',
            'blogs',
            'comentarios',
            'cartItems',
            'subTotal'
        ));
    }

    private function listaCarrito(Request $request)
    {
        $carrito = $request->session()->get('web.carrito.productos', []);
        $numCart = count($carrito);

        [$cartItems, $subTotal] = $this->armarMiniCarrito($carrito);

        return view('web.partials.cartmini', compact('numCart', 'cartItems', 'subTotal'));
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