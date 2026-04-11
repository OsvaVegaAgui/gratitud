<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'idProducto';
    public $timestamps = false;

    protected $fillable = [
            'nombre',
            'desc_corta',
            'dec_larga',
            'inventario',
            'precio',
            'descuento',
            'activo',
            'video',
            'personalizable'
    ];

 public function categorias()
    {
        return $this->belongsToMany(
            CategoriaProducto::class,
            'productos_categorias',
            'id_producto',
            'id_categoria'
        );
    }

    public function fotoPrincipal()
    {
        return $this->hasOne(FotoProducto::class, 'id_producto', 'idProducto')
            ->where('tipo', 1);
    }


}