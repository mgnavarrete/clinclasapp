<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;

class Reunion extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = 'paciente';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'Reuniones';
    protected $primaryKey = 'id_reunion';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_paciente',
        'fecha',
        'hora_inicio',
        'hora_final',
        'estado',
        'valor',
        'notas',
    ];

    /**
     * Relaciones
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }
}
