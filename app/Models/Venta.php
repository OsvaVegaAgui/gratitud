<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'reservas';
    protected $primaryKey = 'idReserva';
    public $timestamps = false;

    protected $fillable = [
        'codigo_reserva',
        'id_productos',
        'cantidades',
        'precios_individuales',
        'nombres_personalizados',
        'precio_total',
        'fecha_compra',
        'nom_cliente',
        'apellido',
        'pais',
        'provincia',
        'canton',
        'distrito',
        'direccion',
        'codigo_postal',
        'telefono',
        'correo',
        'notas',
        'estado',
        'pagada',
        'metodo_pago',
    ];

    protected $casts = [
        'precio_total' => 'float',
        'fecha_compra' => 'datetime',
        'estado' => 'integer',
        'pagada' => 'integer',
        'metodo_pago' => 'integer',
    ];
}