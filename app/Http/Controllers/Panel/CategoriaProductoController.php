<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CategoriaProducto;
use Illuminate\Http\Request;

class CategoriaProductoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom_categoria' => ['required', 'string', 'max:255'],
        ]);

        $nombre = trim($request->nom_categoria);

        $categoriaExistente = CategoriaProducto::whereRaw('LOWER(nom_categoria) = ?', [mb_strtolower($nombre)])
            ->first();

        if ($categoriaExistente) {
            if ((int) $categoriaExistente->activo !== 1) {
                $categoriaExistente->activo = 1;
                $categoriaExistente->save();
            }

            return response()->json([
                'ok' => true,
                'id' => $categoriaExistente->idCategoriaProducto,
                'nombre' => $categoriaExistente->nom_categoria,
                'message' => 'La categoría ya existía.',
            ]);
        }

        $categoria = CategoriaProducto::create([
            'nom_categoria' => $nombre,
            'activo' => 1,
        ]);

        return response()->json([
            'ok' => true,
            'id' => $categoria->idCategoriaProducto,
            'nombre' => $categoria->nom_categoria,
            'message' => 'Categoría creada correctamente.',
        ]);
    }
}