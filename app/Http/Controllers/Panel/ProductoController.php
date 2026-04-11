<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CategoriaProducto;
use App\Models\FotoProducto;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;

class ProductoController extends Controller
{
    /* =========================
       CREAR PRODUCTO
    ========================= */
    public function create()
    {
        $categorias = CategoriaProducto::where('activo', 1)
            ->orderBy('nom_categoria')
            ->get();

        return view('panel.productos.crear', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:300'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['integer'],
            'inventario' => ['required', 'integer', 'min:0'],
            'precio' => ['required', 'numeric', 'min:0'],
            'descuento' => ['nullable', 'integer', 'min:0'],
            'desc_corta' => ['nullable', 'string'],
            'dec_larga' => ['nullable', 'string'],
            'video' => ['nullable', 'url', 'max:200'],
            'foto_principal' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
            'fotos.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
        ]);

        DB::beginTransaction();

        try {
            $producto = Producto::create([
                'nombre' => $request->nombre,
                'desc_corta' => $request->desc_corta,
                'dec_larga' => $request->dec_larga,
                'inventario' => $request->inventario,
                'precio' => $request->precio,
                'descuento' => $request->descuento ?? 0,
                'activo' => 1,
                'video' => $request->video,
                'personalizable' => $request->personalizable ?? 0,
            ]);

            $categoriasUnicas = array_unique(array_map('intval', $request->categorias));

            foreach ($categoriasUnicas as $idCategoria) {
                DB::table('productos_categorias')->insert([
                    'id_producto' => $producto->idProducto,
                    'id_categoria' => $idCategoria,
                ]);
            }

            $productoId = $producto->idProducto;
            $baseDir = public_path('admin/fotos/fotos_productos/' . $productoId);

            if (!File::exists($baseDir)) {
                File::makeDirectory($baseDir, 0777, true, true);
            }

            $manager = new ImageManager(new Driver());

            if ($request->hasFile('foto_principal')) {
                $file = $request->file('foto_principal');

                if ($file instanceof UploadedFile && $file->isValid()) {
                    $filename = 'principal_' . time() . '_' . Str::random(6) . '.jpg';
                    $rutaCompleta = $baseDir . '/' . $filename;

                    $img = $manager->read(file_get_contents($file->getPathname()));
                    $img->cover(600, 600)->save($rutaCompleta);

                    FotoProducto::create([
                        'id_producto' => $productoId,
                        'ruta' => 'admin/fotos/fotos_productos/' . $productoId . '/' . $filename,
                        'tipo' => 1,
                    ]);
                }
            }

            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $file) {
                    if (!($file instanceof UploadedFile) || !$file->isValid()) {
                        continue;
                    }

                    $filename = 'galeria_' . time() . '_' . Str::random(6) . '.jpg';
                    $rutaCompleta = $baseDir . '/' . $filename;

                    $img = $manager->read(file_get_contents($file->getPathname()));
                    $img->cover(600, 600)->save($rutaCompleta);

                    FotoProducto::create([
                        'id_producto' => $productoId,
                        'ruta' => 'admin/fotos/fotos_productos/' . $productoId . '/' . $filename,
                        'tipo' => 0,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'ok' => true,
                'message' => 'Producto creado correctamente.',
                'id' => $productoId,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'ok' => false,
                'message' => 'Ocurrió un error al crear el producto.',
                'errors' => [
                    'server' => [$e->getMessage()],
                ],
            ], 500);
        }
    }

    /* =========================
       LISTA PRODUCTOS
    ========================= */
    public function index()
    {
        return view('panel.productos.lista.index');
    }

    public function lista(Request $request)
    {
        $tipo = $request->get('tipo', 'activos');

        $query = Producto::with(['categorias', 'fotoPrincipal'])
            ->orderByDesc('idProducto');

        if ($tipo === 'papelera') {
            $query->where('activo', 0);
        } else {
            $query->where('activo', 1);
        }

        $productos = $query->get();

        return view('panel.productos.lista.partials.tabla-lista', compact('productos', 'tipo'));
    }

    /* =========================
       PAPELERA
    ========================= */
    public function actualizarCampo(Request $request)
    {
        $producto = Producto::find($request->idP);

        if (!$producto) {
            return response()->json('Error');
        }

        if (!in_array($request->campo, ['precio', 'inventario', 'descuento'])) {
            return response()->json('Campo no permitido');
        }

        $producto->{$request->campo} = $request->valor;
        $producto->save();

        return response()->json('ok');
    }

    public function desactivar(Request $request)
    {
        $producto = Producto::find($request->id);

        if (!$producto) {
            return response()->json('Error');
        }

        $producto->activo = 0;
        $producto->save();

        return response()->json('ok');
    }

    public function reactivar(Request $request)
    {
        $producto = Producto::find($request->id);

        if (!$producto) {
            return response()->json('Error');
        }

        $producto->activo = 1;
        $producto->save();

        return response()->json('ok');
    }

    /* =========================
       EDITAR PRODUCTO
    ========================= */
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);

        return view('panel.productos.editar', compact('producto'));
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => ['required', 'string', 'max:300'],
            'desc_corta' => ['nullable', 'string'],
            'dec_larga' => ['nullable', 'string'],
            'inventario' => ['nullable', 'integer', 'min:0'],
            'precio' => ['nullable', 'numeric', 'min:0'],
            'descuento' => ['nullable', 'integer', 'min:0'],
            'activo' => ['required', 'in:0,1'],
            'video' => ['nullable', 'max:200'],
            'personalizable' => ['nullable', 'in:0,1'],
        ]);

        $producto->update([
            'nombre' => $request->nombre,
            'desc_corta' => $request->desc_corta,
            'dec_larga' => $request->dec_larga,
            'inventario' => $request->inventario,
            'precio' => $request->precio,
            'descuento' => $request->descuento ?? 0,
            'activo' => $request->activo,
            'video' => $request->video,
            'personalizable' => $request->personalizable ?? 0,
        ]);

        return redirect()->route('panel.productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }
}