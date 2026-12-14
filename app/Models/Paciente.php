<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\PerteneceAlUsuario;

class Paciente extends Model
{
    use HasFactory, PerteneceAlUsuario;

    public const RUTA_PACIENTE = null;

    protected $table = 'Pacientes'; // Especifica el nombre de la tabla
    protected $primaryKey = 'id_paciente'; // Clave primaria

    protected $fillable = [
        'id_user',
        'nombre',
        'fecha_nacimiento',
        'curso',
        'colegio',
        'rut',
        'sexo',
        'info_adicional',
        'direccion',
    ];

    public function tutores()
    {
        return $this->hasMany(Tutor::class, 'id_paciente', 'id_paciente');
    }

    public function sesiones()
    {
        return $this->hasMany(Sesion::class, 'id_paciente', 'id_paciente');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_paciente', 'id_paciente');
    }

    public function especialistas()
    {
        return $this->belongsToMany(Especialista::class, 'paciente_especialista', 'id_paciente', 'id_especialista');
    }

    /**
     * Sesión (horario y valor) vigente del alumno: la del año en curso que no esté
     * eliminada (tipo null = eliminada); si no hay, la más reciente no eliminada.
     */
    public function sesionVigente(): ?Sesion
    {
        $sesiones = $this->sesiones()->whereNotNull('tipo')->orderByDesc('year')->orderByDesc('id_sesion')->get();
        $anio = now('America/Santiago')->year;

        return $sesiones->firstWhere('year', $anio) ?? $sesiones->first();
    }
}
