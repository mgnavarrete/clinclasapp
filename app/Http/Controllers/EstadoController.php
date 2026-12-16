<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Paciente;
use App\Models\Tutor;
use App\Models\Especialista;
use App\Models\Sesion;
use App\Models\EstadoSesion;
use Carbon\Carbon;
use App\Models\Pago;
use App\Models\PacienteEspecialista;

class EstadoController extends Controller
{

    public function index()
    {

        return view('pages.estado.index');
    }



    public function update(Request $request, $id)
    {
        try {
            // Validar los datos del formulario
            $validatedData = $request->validate([
                'estado' => ['required', Rule::in(array_keys(EstadoSesion::ESTADOS))],
                'notas' => 'nullable|string',
            ]);

            $estadoSesion = EstadoSesion::delUsuario()->findOrFail($id);
            $estadoSesion->update([
                'estado' => $validatedData['estado'],
                'notas' => $validatedData['notas'],
            ]);

            $sesion = Sesion::delUsuario()->findOrFail($estadoSesion->id_sesion);

            // Redirigir a la página anterior con un mensaje de éxito
            return redirect()->route('pacientes.show', $sesion->id_paciente)->with('success', 'Actualización exitosa.');
        } catch (\Exception $e) {
            logger()->error('Error al actualizar: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al actualizar. Por favor intenta de nuevo.']);
        }
    }


    public function updateCal(Request $request, $id)
    {
        try {
            // Validar los datos del formulario
            $validatedData = $request->validate([
                'estado' => ['required', Rule::in(array_keys(EstadoSesion::ESTADOS))],
                'notas' => 'nullable|string',
            ]);

            $estadoSesion = EstadoSesion::delUsuario()->findOrFail($id);
            $estadoSesion->update([
                'estado' => $validatedData['estado'],
                'notas' => $validatedData['notas'],
            ]);

            $sesion = Sesion::delUsuario()->findOrFail($estadoSesion->id_sesion);

            // Redirigir a la página anterior con un mensaje de éxito
            return redirect()->route('calendario.index')->with('success', 'Actualización exitosa.');
        } catch (\Exception $e) {
            logger()->error('Error al actualizar: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al actualizar. Por favor intenta de nuevo.']);
        }
    }

    public function updatePago(Request $request, $id_estado, $id_pago)
    {
        try {
            // Validar los datos del formulario
            $validatedData = $request->validate([
                'estado' => ['required', Rule::in(array_keys(EstadoSesion::ESTADOS))],
                'notas' => 'nullable|string',
            ]);

            $estadoSesion = EstadoSesion::delUsuario()->findOrFail($id_estado);
            $estadoSesion->update([
                'estado' => $validatedData['estado'],
                'notas' => $validatedData['notas'],
            ]);

            $sesion = Sesion::delUsuario()->findOrFail($estadoSesion->id_sesion);

            // Redirigir a la página anterior con un mensaje de éxito
            return redirect()->route('pagos.show', $id_pago)->with('success', 'Actualización exitosa.');
        } catch (\Exception $e) {
            logger()->error('Error al actualizar: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al actualizar. Por favor intenta de nuevo.']);
        }
    }


    public function updateIdx(Request $request, $id)
    {
        try {
            // Validar los datos del formulario
            $validatedData = $request->validate([
                'estado' => ['required', Rule::in(array_keys(EstadoSesion::ESTADOS))],
                'notas' => 'nullable|string',
            ]);

            $estadoSesion = EstadoSesion::delUsuario()->findOrFail($id);
            $estadoSesion->update([
                'estado' => $validatedData['estado'],
                'notas' => $validatedData['notas'],
            ]);

            $sesion = Sesion::delUsuario()->findOrFail($estadoSesion->id_sesion);

            // Redirigir a la página anterior con un mensaje de éxito
            return redirect()->route('index')->with('success', 'Actualización exitosa.');
        } catch (\Exception $e) {
            logger()->error('Error al actualizar: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al actualizar. Por favor intenta de nuevo.']);
        }
    }


    public function create(Request $request, $id)
    {
        // El alumno debe pertenecer al usuario conectado
        Paciente::delUsuario()->findOrFail($id);

        try {
            // Validar los datos del formulario
            $validatedData = $request->validate([
                'fecha_sesionAgendar' => 'required|date',
                'hora_inicioSesion' => 'required|string',
                'minuto_inicioSesion' => 'required|string',
                'hora_finSesion' => 'required|string',
                'minuto_finSesion' => 'required|string',
                'notas_sesionAgendar' => 'nullable|string',
            ]);

            // Separar la hora en hora_inicio y hora_fin
            $hora_inicio = $validatedData['hora_inicioSesion'] . ':' . $validatedData['minuto_inicioSesion'];
            $hora_final = $validatedData['hora_finSesion'] . ':' . $validatedData['minuto_finSesion'];
            $hora_inicio = Carbon::createFromFormat('H:i', $hora_inicio)->format('H:i:s');
            $hora_final = Carbon::createFromFormat('H:i', $hora_final)->format('H:i:s');


            $sesion = Paciente::delUsuario()->findOrFail($id)->sesionVigente();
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
            return redirect()->route('pacientes.show', $id)->with('success', 'Sesión creada exitosamente.');
        } catch (\Exception $e) {
            logger()->error('Error al crear la sesión: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al crear la sesión. Por favor intenta de nuevo.']);
        }
    }

    public function createAnual(Request $request, $id)
    {
        // El alumno debe pertenecer al usuario conectado
        Paciente::delUsuario()->findOrFail($id);


        try {
            // Validar los datos del formulario
            $validatedData = $request->validate([
                'diaSesionAnual' => 'required|string',
                'hora_inicioSesionAnual' => 'required|string',
                'minuto_inicioSesionAnual' => 'required|string',
                'hora_finSesionAnual' => 'required|string',
                'minuto_finSesionAnual' => 'required|string',
                'valorSesionAnual' => 'required|numeric',
                'yearSesionAnual' => 'required|numeric',
                'tipoSesionAnual' => 'required|string',
            ]);

            // Obtener el día de la semana de la sesión creada
            $diaSemana = $validatedData['diaSesionAnual'];

            // Separar la hora en hora_inicio y hora_fin
            $hora_inicio = $validatedData['hora_inicioSesionAnual'] . ':' . $validatedData['minuto_inicioSesionAnual'];
            $hora_final = $validatedData['hora_finSesionAnual'] . ':' . $validatedData['minuto_finSesionAnual'];
            $hora_inicio = Carbon::createFromFormat('H:i', $hora_inicio)->format('H:i:s');
            $hora_final = Carbon::createFromFormat('H:i', $hora_final)->format('H:i:s');


            // Crear la Sesion
            $sesion = Sesion::create([
                'dia_semana' => $validatedData['diaSesionAnual'],
                'hora_inicio' => $hora_inicio,
                'hora_final' => $hora_final,
                'valor' => $validatedData['valorSesionAnual'],
                'year' => $validatedData['yearSesionAnual'],
                'id_paciente' => $id,
                'tipo' => $validatedData['tipoSesionAnual'],
            ]);



            // Una sesión pendiente por semana desde hoy (o marzo) hasta diciembre
            foreach (Sesion::fechasAnuales($diaSemana, (int) $sesion->year) as $fecha) {
                EstadoSesion::create([
                    'id_sesion' => $sesion->id_sesion,
                    'fecha' => $fecha,
                    'hora_inicio' => $hora_inicio,
                    'hora_final' => $hora_final,
                    'estado' => 'pendiente',
                    'notas' => '',
                ]);
            }

            // Redirigir a la vista de pacientes con un mensaje de éxito
            return redirect()->route('pacientes.show', $id)->with('success', 'Sesión creada exitosamente.');
        } catch (\Exception $e) {
            logger()->error('Error al crear la sesión: ' . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Error al crear la sesión. Por favor intenta de nuevo.']);
        }
    }
}
