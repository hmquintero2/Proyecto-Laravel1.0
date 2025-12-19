<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terrenos extends Model
{
    protected $table = 'terrenos';

    // ✅ TU PK REAL (corrige aquí)
    protected $primaryKey = 'id_terreno';

    // ✅ si tu PK NO es autoincrement o no es int, ajusta
    public $incrementing = true;
    protected $keyType = 'int';

    // ✅ si tu tabla NO usa created_at / updated_at
    public $timestamps = false;

    protected $fillable = [
        'proyecto_id',
        'numero_terreno',
        'area_m2',
        'precio_base',
        'precio_m2',
        'estado',
        'plano_path',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id', 'id_proyecto');
    }
}
