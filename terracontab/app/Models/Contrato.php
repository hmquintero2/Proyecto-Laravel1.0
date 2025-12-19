<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    protected $table = 'contratos';
    protected $primaryKey = 'id_contrato';
    public $timestamps = false;

    protected $fillable = [
        'tipo_pago',
        'precio_final',
        'enganche',
        'n_cuotas',
        'tasa_interes',
        'estado_contrato',
        'id_cliente',
        'id_lote',
        'fecha_contrato',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function terreno()
    {
        return $this->belongsTo(Terrenos::class, 'id_lote', 'id_terreno');
    }

    public function cronograma()
    {
        return $this->hasMany(CronogramaPago::class, 'id_contrato', 'id_contrato');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_contrato', 'id_contrato');
    }
}
