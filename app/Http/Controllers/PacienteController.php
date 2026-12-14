<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Tutor;
use App\Models\Especialista;
use App\Models\Sesion;
use App\Models\EstadoSesion;
use Carbon\Carbon;
use App\Models\Pago;
use App\Models\PacienteEspecialista;
use App\Models\Reunion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    /**
     * Mostrar listado de pacientes.
     */
    public function index(Request $request)
    {
        $query = Paciente::where('id_user', Auth::user()->id);

        if ($busqueda = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('colegio', 'like', "%{$busqueda}%")
                    ->orWhere('curso', 'like', "%{$busqueda}%");
            });
        }

        if ($dia = $request->input('dia')) {
            $query->whereHas('sesiones', function ($q) use ($dia) {
                $q->where('dia_semana', $dia)->whereNotNull('tipo');
            });
        }

        $pacientes = $query->with('tutores')->orderBy('nombre')->paginate(12)->withQueryString();
        $sesiones = Sesion::whereIn('id_paciente', $pacientes->pluck('id_paciente'))->get();

        return view('pages.pacientes.index', compact('pacientes', 'sesiones'));
    }

    public function form()
    {
        return view('pages.pacientes.form');
    }

    public function create(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'curso' => 'nullable|string|max:50',
            'colegio' => 'nullable|string|max:100',
            'rut' => 'nullable|string|max:20',
            'sexo' => 'nullable|string|max:10',
            'direccion' => 'nullable|string|max:100',
            'info_adicional' => 'nullable|string|max:255',
            'nombre_tutor' => 'required|string|max:100',
            'telefono_tutor' => 'nullable|string|max:15',
            'mail_tutor' => 'nullable|email|max:100',
            'dia' => 'nullable|required_if:sesiones-anual,1|string',
            'hora_inicio' => 'nullable|required_if:sesiones-anual,1|string',
            'minuto_inicio' => 'nullable|required_if:sesiones-anual,1|string',
            'hora_fin' => 'nullable|required_if:sesiones-anual,1|string',
            'minuto_fin' => 'nullable|required_if:sesiones-anual,1|string',
            'valor' => 'nullable|required_if:sesiones-anual,1|numeric|between:0,99999999.99',
            'nombre_tutor2' => 'nullable|string|max:100',
            'telefono_tutor2' => 'nullable|string|max:15',
            'mail_tutor2' => 'nullable|email|max:100',
            'tipoSesion' => 'nullable|string',
            'year' => 'required|integer',
            'sesiones-anual' => 'nullable|integer',
            'diaNA' => 'nullable|string',
            'hora_inicioNA' => 'nullable|string',
            'minuto_inicioNA' => 'nullable|string',
            'hora_finNA' => 'nullable|string',
            'minuto_finNA' => 'nullable|string',
            'tipoSesionNA' => 'nullable|string',
            'valorNA' => 'nullable|numeric|between:0,99999999.99',
            'yearNA' => 'nullable|integer',
        ], [
            'required_if' => 'Para generar las sesiones del año completa el día, la hora de inicio y término, y el valor de la sesión.',
        ]);

        DB::beginTransaction();
        try {
            // Crear el Paciente
            $paciente = Paciente::create([
                'id_user' => Auth::user()->id,
                'nombre' => $validatedData['nombre'],
                'fecha_nacimiento' => $validatedData['fecha_nacimiento'],
                'curso' => ($validatedData['curso'] ?? null),
                'colegio' => ($validatedData['colegio'] ?? null),
                'rut' => ($validatedData['rut'] ?? null),
                'sexo' => ($validatedData['sexo'] ?? null),
                'direccion' => ($validatedData['direccion'] ?? null),
                'info_adicional' => ($validatedData['info_adicional'] ?? null),
            ]);

            // Crear el Tutor
            $tutor = Tutor::create([
                'nombre' => $validatedData['nombre_tutor'],
                'telefono' => ($validatedData['telefono_tutor'] ?? null),
                'mail' => ($validatedData['mail_tutor'] ?? null),
                'id_paciente' => $paciente->id_paciente,
            ]);

            // Crear el Tutor 2 si existe esta completado el nombre_tutor2
            if (($validatedData['nombre_tutor2'] ?? null)) {
                Tutor::create([
                    'nombre' => ($validatedData['nombre_tutor2'] ?? null),
                    'telefono' => ($validatedData['telefono_tutor2'] ?? null),
                    'mail' => ($validatedData['mail_tutor2'] ?? null),
                    'id_paciente' => $paciente->id_paciente,
                ]);
            }


            // Si el checkbox sesiones-anual está marcado, crear las sesiones por todo el año
            if (isset($validatedData['sesiones-anual']) && $validatedData['sesiones-anual'] == 1) {
                // Obtener el día de la semana de la sesión creada
                $diaSemana = $validatedData['dia'];

                // Obtener el primer día del mes actual
                $fechaActual = Carbon::now();
                $primerDiaMes = $fechaActual->copy()->startOfMonth();
                $horaInicio = $validatedData['hora_inicio'] . ':' . $validatedData['minuto_inicio'];
                $horaFin = $validatedData['hora_fin'] . ':' . $validatedData['minuto_fin'];
                $horaInicio = Carbon::createFromFormat('H:i', $horaInicio)->format('H:i:s');
                $horaFin = Carbon::createFromFormat('H:i', $horaFin)->format('H:i:s');

                // Crear la Sesion
                $sesion = Sesion::create([
                    'dia_semana' => $validatedData['dia'],
                    'hora_inicio' => $horaInicio,
                    'hora_final' => $horaFin,
                    'valor' => $validatedData['valor'],
                    'year' => $validatedData['year'],
                    'id_paciente' => $paciente->id_paciente,
                    'tipo' => ($validatedData['tipoSesion'] ?? null),
                ]);


                // Obtener el último día del mes actual
                $ultimoDiaMes = $fechaActual->copy()->endOfMonth();
                // Iterar sobre los meses de marzo a diciembre
                for ($mes = 3; $mes <= 12; $mes++) {
                    // Establecer el primer y último día del mes actual
                    $primerDiaMes = Carbon::create($sesion->year, $mes, 1);
                    $ultimoDiaMes = $primerDiaMes->copy()->endOfMonth();

                    // Iterar sobre los días del mes actual
                    for ($fecha = $primerDiaMes; $fecha->lte($ultimoDiaMes); $fecha->addDay()) {
                        // Verificar si el día de la semana coincide
                        if ($fecha->locale('es')->translatedFormat('l') === $diaSemana) {
                            // Crear un registro en EstadoSesion
                            EstadoSesion::create([
                                'id_sesion' => $sesion->id_sesion,
                                'fecha' => $fecha->toDateString(),
                                'hora_inicio' => $horaInicio,
                                'hora_final' => $horaFin,
                                'estado' => 'pendiente',
                                'notas' => '',
                            ]);
                        }
                    }
                }
            } else {

                // Crear la Sesion
                $sesion = Sesion::create([
                    'dia_semana' => "no definido",
                    'hora_inicio' => "00:00:00",
                    'hora_final' => "00:00:00",
                    'valor' => ($validatedData['valorNA'] ?? null),
                    'year' => ($validatedData['yearNA'] ?? null),
                    'id_paciente' => $paciente->id_paciente,
                    'tipo' => ($validatedData['tipoSesionNA'] ?? null),
                ]);
            }

            DB::commit();

            // Redirigir a la vista de pacientes con un mensaje de éxito
            return redirect()->route('pacientes.show', $paciente->id_paciente)->with('success', 'Alumno creado exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error('Error al crear el alumno: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al crear el alumno. Por favor intenta de nuevo.']);
        }
    }

    public function show($id)
    {
        $paciente = Paciente::where('id_user', Auth::user()->id)->findOrFail($id);
        $currentYear = Carbon::now('America/Santiago')->year;

        $sesionesPacienteAll = Sesion::where('id_paciente', $id)->get();
        $sesionesPaciente = $sesionesPacienteAll->filter(function ($sesion) use ($currentYear) {
            return $sesion->tipo !== null && (int) $sesion->year === $currentYear;
        })->values();
        $sesionesHistoricas = $sesionesPacienteAll->filter(function ($sesion) use ($currentYear) {
            return $sesion->tipo !== null && (int) $sesion->year < $currentYear;
        })->sortByDesc('year')->values();

        $apoderadosPaciente = Tutor::where('id_paciente', $id)->get();
        $edadPaciente = Carbon::parse($paciente->fecha_nacimiento)->age;
        $especialistas = Especialista::all();
        $PacienteEspecialista = PacienteEspecialista::where('id_paciente', $id)->get();
        $especialistasPaciente = Especialista::whereIn('id_especialista', $PacienteEspecialista->pluck('id_especialista'))->get();

        $pagosPaciente = Pago::where('id_paciente', $id)
            ->orderBy('mes', 'desc')
            ->orderByRaw("FIELD(estado, 'atrasado', 'pendiente', 'pagado')")
            ->get();

        $listIDSesiones = $sesionesPacienteAll->pluck('id_sesion');
        $estadoSesionesAll = EstadoSesion::whereIn('id_sesion', $listIDSesiones)
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();
        $estadoSesiones = $estadoSesionesAll->filter(function ($estadoSesion) use ($currentYear) {
            return Carbon::parse($estadoSesion->fecha)->year === $currentYear;
        })->values();
        $estadoSesionesHistoricas = $estadoSesionesAll->filter(function ($estadoSesion) use ($currentYear) {
            return Carbon::parse($estadoSesion->fecha)->year < $currentYear;
        })->values();

        $sesionesCanceladas = $estadoSesiones->where('estado', 'cancelada')->count();
        $sesionesRealizadas = $estadoSesiones->where('estado', 'realizada')->count();
        $sesionesPendientes = $estadoSesiones->where('estado', 'pendiente')->count();

        $reuniones = Reunion::where('id_paciente', $id)->get();

        return view('pages.pacientes.show', compact(
            'paciente',
            'sesionesPaciente',
            'sesionesHistoricas',
            'apoderadosPaciente',
            'edadPaciente',
            'especialistas',
            'PacienteEspecialista',
            'pagosPaciente',
            'sesionesCanceladas',
            'sesionesRealizadas',
            'sesionesPendientes',
            'especialistasPaciente',
            'estadoSesiones',
            'estadoSesionesHistoricas',
            'currentYear',
            'reuniones',
        ));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'curso' => 'nullable|string|max:50',
            'colegio' => 'nullable|string|max:100',
            'rut' => 'nullable|string|max:20',
            'sexo' => 'nullable|string|max:10',
            'direccion' => 'nullable|string|max:100',
            'info_adicional' => 'nullable|string|max:255',
        ]);

        try {
            $paciente = Paciente::delUsuario()->findOrFail($id);
            $paciente->update($validatedData);

            return redirect()->route('pacientes.show', $id)->with('success', 'Alumno actualizado exitosamente.');
        } catch (\Exception $e) {
            logger()->error('Error al actualizar el alumno: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al actualizar el alumno. Por favor intenta de nuevo.']);
        }
    }
}
