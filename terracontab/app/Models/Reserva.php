<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';
    protected $primaryKey = 'id_reserva';
    public $timestamps = false;

    protected $fillable = [
        'fecha_reserva',
        'monto_reserva',
        'fecha_caducidad',
        'estado',
        'id_cliente',
        'id_lote', // ✅ TU BD LO EXIGE
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    // ✅ id_lote en reservas apunta a id_terreno en terrenos
    public function terreno()
    {
        return $this->belongsTo(Terrenos::class, 'id_lote', 'id_terreno');
    }

    // ✅ Alias si en tu código aún llamas lote()
    public function lote()
    {
        return $this->terreno();
    }

    protected static function booted()
    {
        static::deleting(function (Reserva $reserva) {
            $terreno = $reserva->terreno;

            if ($terreno && $terreno->estado === 'Reservado') {
                $terreno->estado = 'Disponible';
                $terreno->save();
            }
        });
    }
}
