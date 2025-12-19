<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CronogramaPago extends Model
{
    protected $table = 'cronograma_pagos';
    protected $primaryKey = 'id_cronograma';
    public $timestamps = false;

    protected $fillable = [
        'n_cuota',
        'capital',
        'interes',
        'monto_total',
        'fecha_vencimiento',
        'saldo_restante',
        'estado_cuota',
        'id_contrato',
    ];

    public function contrato()
    {
        return $this->belongsTo(Contrato::class, 'id_contrato', 'id_contrato');
    }
}
