<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $carrito = Session::get('web.carrito.productos', []);
            $numCart = count($carrito);

            $cartItems = [];
            $subTotal = 0;

            if (!empty($carrito)) {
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
            }

            $view->with([
                'numCart' => $numCart,
                'cartItems' => $cartItems,
                'subTotal' => $subTotal,
                'miniSubTotal' => $subTotal,
            ]);
        });
    }
}