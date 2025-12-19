<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'facturas';
    protected $primaryKey = 'id_factura';
    public $timestamps = false;

    protected $fillable = [
        'id_contrato',
        'id_pago',
        'numero',
        'fecha_emision',
        'cliente',
        'cedula',
        'terreno',
        'subtotal',
        'iva',
        'total',
        'estado'
    ];
}
