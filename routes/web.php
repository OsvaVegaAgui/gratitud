<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\web\HomeController;
use App\Http\Controllers\web\CartController;
use App\Http\Controllers\web\SubscriptionController;
use App\Http\Controllers\web\ProductoController as WebProductoController;
use App\Http\Controllers\web\GratitudMsController;
use App\Http\Controllers\web\BlogController;
use App\Http\Controllers\web\ContactenosController;
use App\Http\Controllers\Panel\VentaController;
use App\Http\Controllers\Panel\ReporteVentaController;
use App\Http\Controllers\Panel\CategoriaProductoController;
use App\Http\Controllers\Panel\ProductoController as PanelProductoController;
use App\Http\Controllers\Panel\PanelBlogController;


/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
*/

Route::prefix('productos')->controller(WebProductoController::class)->group(function () {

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
| Panel protegido - login 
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
| admin protegido / ventas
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



Route::middleware(['auth'])->prefix('panel')->name('panel.')->group(function () {
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/lista', [VentaController::class, 'lista'])->name('ventas.lista');
    Route::post('/ventas/{id}/actualizar-estado', [VentaController::class, 'actualizarEstado'])->name('ventas.actualizarEstado');
    Route::delete('/ventas/{id}', [VentaController::class, 'eliminar'])->name('ventas.eliminar');
    Route::get('/ventas/{id}/datos', [VentaController::class, 'datos'])->name('ventas.datos');
    Route::get('/ventas/{id}/imprimir', [VentaController::class, 'imprimir'])->name('ventas.imprimir');

    Route::get('/ventas/reportes', [ReporteVentaController::class, 'index'])->name('ventas.reportes.index');
    Route::get('/ventas/reportes/lista', [ReporteVentaController::class, 'lista'])->name('ventas.reportes.lista');
    Route::get('/ventas/reportes/imprimir', [ReporteVentaController::class, 'imprimir'])->name('ventas.reportes.imprimir');
});



/*
|--------------------------------------------------------------------------
| admin protegido / productos
|--------------------------------------------------------------------------
*/

/*crear producto*/

Route::get('/productos', [WebProductoController::class, 'index'])->name('web.productos.index');
Route::get('/producto/{id}', [WebProductoController::class, 'show'])->name('web.productos.show');

Route::middleware(['auth'])->prefix('panel')->name('panel.')->group(function () {
    Route::get('/productos/crear', [PanelProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [PanelProductoController::class, 'store'])->name('productos.store');

    Route::post('/categorias-producto', [CategoriaProductoController::class, 'store'])->name('categorias-producto.store');
});


/*lista productos*/


Route::middleware(['auth'])->prefix('panel')->name('panel.')->group(function () {

   Route::get('/productos', [PanelProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/lista', [PanelProductoController::class, 'lista'])->name('productos.lista');

Route::get('/productos/actualizar', [PanelProductoController::class, 'actualizarCampo'])->name('productos.actualizar');

Route::get('/productos/eliminar', [PanelProductoController::class, 'desactivar'])->name('productos.eliminar');
Route::get('/productos/reactivar', [PanelProductoController::class, 'reactivar'])->name('productos.reactivar');

Route::get('/productos/{id}/editar', [PanelProductoController::class, 'edit'])->name('productos.edit');
Route::put('/productos/{id}', [PanelProductoController::class, 'update'])->name('productos.update');
});



/*
|--------------------------------------------------------------------------
| admin protegido / productos
|--------------------------------------------------------------------------
*/

/*crear blog*/


Route::middleware(['auth'])->prefix('panel')->name('panel.')->group(function () {
    Route::get('/blogs/crear', [PanelBlogController::class, 'create'])->name('blogs.crear');
    Route::post('/blogs/guardar', [PanelBlogController::class, 'store'])->name('blogs.guardar');



/*lista blog*/

 Route::get('/blogs/lista', [PanelBlogController::class, 'index'])->name('blogs.lista');

Route::get('/blogs/crear', [PanelBlogController::class, 'create'])->name('blogs.crear');
Route::post('/blogs/guardar', [PanelBlogController::class, 'store'])->name('blogs.guardar');

Route::get('/blogs/{id}/editar', [PanelBlogController::class, 'edit'])->name('blogs.editar');
Route::put('/blogs/{id}', [PanelBlogController::class, 'update'])->name('blogs.actualizar');

Route::delete('/blogs/{id}', [PanelBlogController::class, 'destroy'])->name('blogs.eliminar');
});



/*
|--------------------------------------------------------------------------
| Home 
|--------------------------------------------------------------------------
*/

Route::controller(HomeController::class)->group(function () {
    Route::match(['GET', 'POST'], '/{accion?}/{id?}', 'resolver')->name('home');
});