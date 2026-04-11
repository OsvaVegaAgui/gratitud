<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoProducto extends Model
{
    protected $table = 'fotos_productos';
    protected $primaryKey = 'idFoto';
    public $timestamps = false;

    protected $fillable = [
        'id_producto',
        'ruta',
        'tipo',
    ];

    public function getRutaUrlAttribute()
    {
        return asset($this->ruta);
    }
}