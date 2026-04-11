<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';
    protected $primaryKey = 'idBlog';
    public $timestamps = false;

    protected $fillable = [
        'titulo',
        'desc_corta',
        'desc_larga',
        'imagen',
        'autor',
        'fecha',
        'activo',
    ];
}