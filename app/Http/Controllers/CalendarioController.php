<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Tutor;
use App\Models\Especialista;
use App\Models\Sesion;
use App\Models\EstadoSesion;
use App\Models\Reunion;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CalendarioController extends Controller
{

    public function index()
    {
        // Los eventos se cargan por rango desde eventos(); aquí solo se necesitan
        // los alumnos para los formularios de agendar.
        $pacientes = Paciente::delUsuario()->orderBy('nombre')->get();

        return view('pages.calendario.index', compact('pacientes'));
    }

    /**
     * Eventos (sesiones, reuniones y cumpleaños) entre ?start y ?end, en el
     * formato que espera FullCalendar.
     */
    public function eventos(Request $request)
    {
        $request->validate(['start' => 'required|date', 'end' => 'required|date']);
        $inicio = Carbon::parse($request->input('start'))->toDateString();
        $fin = Carbon::parse($request->input('end'))->toDateString();

        $colorSesion = fn ($estado) => match ($estado) {
            'realizada', 'realizada-pagada', 'realizada-sin-costo' => '#2E9A78', 'cancelada', 'no avisó' => '#D9675B', default => '#3F8A9C',
        };
        $colorReunion = fn ($estado) => match ($estado) {
            'realizada', 'realizada-sin-costo' => '#2E9A78', 'cancelada' => '#D9675B', default => '#9C6B98',
        };

        $sesiones = EstadoSesion::delUsuario()->with('sesion.paciente')
            ->where('fecha', '>=', $inicio)->where('fecha', '<', $fin)->get()
            ->map(fn ($e) => [
                'id' => 's' . $e->id_estado,
                'title' => '📓 ' . $e->sesion->paciente->nombre,
                'start' => $e->fecha . 'T' . $e->hora_inicio,
                'end' => $e->fecha . 'T' . $e->hora_final,
                'color' => $colorSesion($e->estado),
                'extendedProps' => [
                    'tipo' => 'sesion', 'idReal' => $e->id_estado, 'estado' => $e->estado, 'notas' => $e->notas,
                    'paciente' => $e->sesion->paciente->nombre,
                    'urlPaciente' => route('pacientes.show', $e->sesion->paciente->id_paciente),
                    'urlGuardar' => route('estado.updateCal', $e->id_estado),
                    'urlMover' => route('calendario.mover', ['sesion', $e->id_estado]),
                ],
            ]);

        $reuniones = Reunion::delUsuario()->with('paciente')
            ->where('fecha', '>=', $inicio)->where('fecha', '<', $fin)->get()
            ->map(fn ($r) => [
                'id' => 'r' . $r->id_reunion,
                'title' => '📋 ' . $r->paciente->nombre,
                'start' => $r->fecha . 'T' . $r->hora_inicio,
                'end' => $r->fecha . 'T' . $r->hora_final,
                'color' => $colorReunion($r->estado),
                'extendedProps' => [
                    'tipo' => 'reunion', 'idReal' => $r->id_reunion, 'estado' => $r->estado, 'notas' => $r->notas,
                    'paciente' => $r->paciente->nombre,
                    'urlPaciente' => route('pacientes.show', $r->id_paciente),
                    'urlGuardar' => route('reuniones.updateCal', $r->id_reunion),
                    'urlMover' => route('calendario.mover', ['reunion', $r->id_reunion]),
                ],
            ]);

        // Cumpleaños que caen dentro del rango (puede abarcar dos años)
        $cumpleanos = collect();
        $anios = array_unique([Carbon::parse($inicio)->year, Carbon::parse($fin)->year]);
        foreach (Paciente::delUsuario()->whereNotNull('fecha_nacimiento')->get() as $p) {
            foreach ($anios as $anio) {
                $nac = Carbon::parse($p->fecha_nacimiento);
                if ($nac->month === 2 && $nac->day === 29 && !Carbon::create($anio)->isLeapYear()) {
                    continue;
                }
                $dia = Carbon::create($anio, $nac->month, $nac->day)->toDateString();
                if ($dia >= $inicio && $dia < $fin) {
                    $cumpleanos->push([
                        'id' => 'c' . $p->id_paciente . '-' . $anio,
                        'title' => '🎂 ' . $p->nombre . ' (' . ($anio - $nac->year) . ')',
                        'start' => $dia,
                        'allDay' => true,
                        'color' => '#E9B44C',
                        'textColor' => '#3A2A05',
                        'editable' => false,
                        'extendedProps' => ['tipo' => 'cumpleanos', 'urlPaciente' => route('pacientes.show', $p->id_paciente)],
                    ]);
                }
            }
        }

        return response()->json($sesiones->concat($reuniones)->concat($cumpleanos)->values());
    }

    /**
     * Reagenda una sesión o reunión arrastrándola en el calendario.
     */
    public function mover(Request $request, string $tipo, int $id)
    {
        $datos = $request->validate([
            'fecha' => 'required|date_format:Y-m-d',
            'hora_inicio' => 'required|date_format:H:i:s',
            'hora_final' => 'required|date_format:H:i:s|after:hora_inicio',
        ]);

        $evento = match ($tipo) {
            'sesion' => EstadoSesion::delUsuario()->findOrFail($id),
            'reunion' => Reunion::delUsuario()->findOrFail($id),
            default => abort(404),
        };
        $evento->update($datos);

        return response()->json(['ok' => true, 'mensaje' => 'Evento reagendado.']);
    }

    public function createReunion(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'paciente_reunion' => ['required', 'integer', Rule::exists('Pacientes', 'id_paciente')->where('id_user', Auth::id())],
            'fecha_reunion' => 'required|date',
            'hora_inicioReunion' => 'required|string',
            'minuto_inicioReunion' => 'required|string',
            'hora_finReunion' => 'required|string',
            'minuto_finReunion' => 'required|string',
            'valor_reunion' => 'required|numeric|between:0,99999999.99',
            'notas_reunion' => 'nullable|string',
        ]);

        try {

            // Separar la hora en hora_inicio y hora_fin
            $hora_inicio = $validatedData['hora_inicioReunion'] . ':' . $validatedData['minuto_inicioReunion'];
            $hora_final = $validatedData['hora_finReunion'] . ':' . $validatedData['minuto_finReunion'];
            $hora_inicio = Carbon::createFromFormat('H:i', $hora_inicio)->format('H:i:s');
            $hora_final = Carbon::createFromFormat('H:i', $hora_final)->format('H:i:s');


            $reunion = Reunion::create([
                'id_paciente' => $validatedData['paciente_reunion'],
                'fecha' => $validatedData['fecha_reunion'],
                'hora_inicio' => $hora_inicio,
                'hora_final' => $hora_final,
                'valor' => $validatedData['valor_reunion'],
                'estado' => 'pendiente',
                'notas' => $validatedData['notas_reunion'] ?? null,
            ]);


            // Redirigir a la vista de pacientes con un mensaje de éxito
            return redirect()->route('calendario.index')->with('success', 'Reunión creada exitosamente.');
        } catch (\Exception $e) {
            logger()->error('Error al crear la reunión: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al crear la reunión. Por favor intenta de nuevo.']);
        }
    }


    public function createSesion(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'paciente_sesion' => ['required', 'integer', Rule::exists('Pacientes', 'id_paciente')->where('id_user', Auth::id())],
            'fecha_sesionAgendar' => 'required|date',
            'hora_inicioSesion' => 'required|string',
            'minuto_inicioSesion' => 'required|string',
            'hora_finSesion' => 'required|string',
            'minuto_finSesion' => 'required|string',
            'notas_sesionAgendar' => 'nullable|string',
        ]);

        try {

            // Separar la hora en hora_inicio y hora_fin
            $hora_inicio = $validatedData['hora_inicioSesion'] . ':' . $validatedData['minuto_inicioSesion'];
            $hora_final = $validatedData['hora_finSesion'] . ':' . $validatedData['minuto_finSesion'];
            $hora_inicio = Carbon::createFromFormat('H:i', $hora_inicio)->format('H:i:s');
            $hora_final = Carbon::createFromFormat('H:i', $hora_final)->format('H:i:s');

            $sesion = Paciente::delUsuario()->findOrFail($validatedData['paciente_sesion'])->sesionVigente();
            if (!$sesion) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Este alumno aún no tiene horario ni valor configurado. Usa "Generar Sesiones Anuales" en su ficha para definirlo.']);
            }

            $estadoSesion = EstadoSesion::create([
                'id_sesion' => $sesion->id_sesion,
                'fecha' => $validatedData['fecha_sesionAgendar'],
                'hora_inicio' => $hora_inicio,
                'hora_final' => $hora_final,
                'estado' => 'pendiente',
                'notas' => $validatedData['notas_sesionAgendar'] ?? '',
            ]);


            // Redirigir a la vista de pacientes con un mensaje de éxito
            return redirect()->route('calendario.index')->with('success', 'Sesión creada exitosamente.');
        } catch (\Exception $e) {
            logger()->error('Error al crear la sesión: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al crear la sesión. Por favor intenta de nuevo.']);
        }
    }
}
