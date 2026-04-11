<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function guardar(Request $request)
    {
        $correo = trim((string) $request->input('correo', ''));

        if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return response()->json('Correo inválido', 422);
        }

        
        return response()->json('ok');
    }
}