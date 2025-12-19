<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'id_proyecto';

    protected $fillable = [
        'nombre',
        'codigo',
        'ubicacion',
        'estado',
        'fecha_creacion',
    ];

    public function Terrenos()
    {
        return $this->hasMany( Terrenos::class, 'proyecto_id', 'id_proyecto');
    }
}
