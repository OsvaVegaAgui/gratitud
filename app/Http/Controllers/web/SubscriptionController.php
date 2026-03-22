<?php

namespace App\Http\Controllers\web;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function guardar(Request $request)
    {
        $correo = trim((string) $request->input('correo', ''));

        if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return response()->json('Correo inválido', 422);
        }

        // Aquí tú luego guardas en BD si quieres.
        // Por ahora devolvemos ok como tu PHP:
        return response()->json('ok');
    }
}