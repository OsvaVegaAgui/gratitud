<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GratitudMsController extends Controller
{
    public function resolver(Request $request, $accion = null, $id = null)
    {
        switch ($accion) {
            case null:
            case 'index':
                return $this->index();

            default:
                abort(404);
        }
    }

    private function index()
    {
        return view('web.gratitudms.index');
    }
}