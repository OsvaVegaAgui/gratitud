<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\web\HomeController;
use App\Http\Controllers\web\CartController;
use App\Http\Controllers\web\SubscriptionController;
use App\Http\Controllers\web\ProductoController;
use App\Http\Controllers\web\GratitudMsController;
use App\Http\Controllers\web\BlogController;
use App\Http\Controllers\web\ContactenosController;
use App\Http\Controllers\Panel\VentaController;

/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
*/

Route::prefix('productos')->controller(ProductoController::class)->group(function () {

    Route::get('/', function () {
        return redirect()->route('productos', ['accion' => 'lista']);
    });

    Route::match(['GET', 'POST'], '{accion}/{id?}', 'resolver')->name('productos');
});



Route::prefix('gratitudms')->controller(GratitudMsController::class)->group(function () {

    Route::match(['GET', 'POST'], '{accion?}/{id?}', 'resolver')->name('gratitudms');

});


Route::prefix('blogs')->controller(BlogController::class)->group(function () {

    Route::get('/', function () {

        return redirect()->route('blogs', ['accion' => 'lista']);
    });

    Route::match(['GET', 'POST'], '{accion}/{id?}', 'resolver')->name('blogs');

});


Route::prefix('contactenos')->controller(ContactenosController::class)->group(function () {
    Route::get('/', 'index')->name('contactenos');
    Route::post('/enviar', 'enviar')->name('contactenos_enviar');
});


Route::prefix('carrito')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('carrito');
    Route::post('/agregar', 'agregar')->name('carrito_agregar');
    Route::post('/actualizar', 'actualizar')->name('carrito_actualizar');
    Route::post('/eliminar', 'eliminar')->name('carrito_eliminar');
});

Route::prefix('suscripcion')->controller(SubscriptionController::class)->group(function () {

    Route::post('/guardar', 'guardar')->name('suscripcion_guardar');

});



/*
|--------------------------------------------------------------------------
| Panel protegido
|--------------------------------------------------------------------------
*/





Route::middleware(['auth'])->group(function () {
    Route::get('/main', function () {
        return view('main');
    })->name('main');

    Route::get('/panel', function () {
        return view('panel.index');
    })->name('panel');
});




/*
|--------------------------------------------------------------------------
| admin protegido
|--------------------------------------------------------------------------
*/




Route::middleware(['auth'])->prefix('panel')->name('panel.')->group(function () {
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/lista', [VentaController::class, 'lista'])->name('ventas.lista');
    Route::post('/ventas/{id}/actualizar-estado', [VentaController::class, 'actualizarEstado'])->name('ventas.actualizarEstado');
    Route::delete('/ventas/{id}', [VentaController::class, 'eliminar'])->name('ventas.eliminar');
    Route::get('/ventas/{id}/datos', [VentaController::class, 'datos'])->name('ventas.datos');

    // Luego, cuando migremos impresionVenta.php, agregas esta:
    Route::get('/ventas/{id}/imprimir', [VentaController::class, 'imprimir'])->name('ventas.imprimir');
});

/*
|--------------------------------------------------------------------------
| Home 
|--------------------------------------------------------------------------
*/

Route::controller(HomeController::class)->group(function () {
    Route::match(['GET', 'POST'], '/{accion?}/{id?}', 'resolver')->name('home');
});