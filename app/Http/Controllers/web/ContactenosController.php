<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactenosController extends Controller
{
    public function index()
    {
        return view('web.contactenos.index');
    }

    public function enviar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);

        return back()->with('success', 'Tu mensaje fue enviado correctamente.');
    }
}