<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;

class Tutor extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = 'paciente';

    protected $table = 'Tutores'; // Nombre de la tabla
    protected $primaryKey = 'id_tutor'; // Clave primaria

    protected $fillable = [
        'id_paciente',
        'nombre',
        'telefono',
        'mail',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }
}
