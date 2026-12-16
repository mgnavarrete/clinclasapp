<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Pago;
use App\Models\EstadoSesion;
use App\Models\Tutor;
use Carbon\Carbon;
use App\Models\Reunion;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    public function index()
    {
        $this->actualizarPagos();
        // Total de pacientes
        $totalPacientes = Paciente::where("id_user", Auth::user()->id)->count();

        // Fecha actual y fechas de meses anteriores
        $now = Carbon::now('America/Santiago');
        $mesActual = $now->format('Y-m');
        $mesAnterior = $now->subMonth()->format('Y-m');

        // Fecha del mes ante anterior
        $mesAnteAnterior = $now->subMonth(2)->format('Y-m');

        // Total ganado el mes pasado
        $totalGanadoMesPasado = Pago::with('paciente')
            ->whereHas('paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->where('mes', 'LIKE', $mesAnterior . '%')
            ->where('estado', 'pagado')
            ->sum('valor_total');

        // Total ganado aproximado del mes actual
        $estadoSesionesRealizadas = EstadoSesion::with('Sesion')
            ->whereHas('sesion.paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->whereIn('estado', EstadoSesion::COBRABLES)
            ->get();

        $estadoSesionesRealizadasMesActual = $estadoSesionesRealizadas->filter(function ($estadoSesion) use ($mesActual) {
            return strpos($estadoSesion->fecha, $mesActual) === 0;
        });

        $reunionesRealizadas = Reunion::whereIn('estado', ['realizada', 'realizada-sin-costo'])
            ->where('fecha', 'LIKE', $mesActual . '%')
            ->whereHas('paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->get();
        $totalReunionesRealizadas = $reunionesRealizadas->sum(function ($reunion) {
            return $reunion->estado === 'realizada' ? $reunion->valor : 0;
        });

        $totalGanadoMesActual = $estadoSesionesRealizadasMesActual->sum(function ($estadoSesion) {
            return $estadoSesion->sesion->valor;
        });
        $totalGanadoMesActual += $totalReunionesRealizadas;
        // Total ganado el mes ante anterior
        $totalGanadoMesAnteAnterior = Pago::with('paciente')
            ->whereHas('paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->where('mes', 'LIKE', $mesAnteAnterior . '%')
            ->where('estado', 'pagado')
            ->sum('valor_total');

        // Diferencia entre el mes anterior y el mes ante anterior
        $diferenciaIngresos = $totalGanadoMesPasado - $totalGanadoMesAnteAnterior;

        // Pagos pendientes
        $pagosPendientes = Pago::with('Paciente')
            ->whereHas('paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->whereIn('estado', ['pendiente', 'atrasado'])
            ->get();

        $apoderados = Tutor::delUsuario()->get();

        // Próximos eventos: hoy y los 7 días siguientes
        $inicioSemana = Carbon::today('America/Santiago');
        $finSemana = Carbon::today('America/Santiago')->addDays(7)->endOfDay();

        $proximasSesiones = EstadoSesion::with('sesion.paciente')
            ->whereHas('sesion.paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->where('fecha', '>=', $inicioSemana)
            ->where('fecha', '<=', $finSemana)
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->get();

        // Asegurarse de que $proximasSesiones sea una colección
        if (!($proximasSesiones instanceof \Illuminate\Database\Eloquent\Collection)) {
            $proximasSesiones = collect([]);
        }

        $proximasReuniones = Reunion::with('paciente')
            ->whereHas('paciente', function ($query) {
                $query->where('id_user', Auth::user()->id);
            })
            ->where('fecha', '>=', $inicioSemana)
            ->where('fecha', '<=', $finSemana)
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->get();

        // Asegurarse de que $proximasReuniones sea una colección
        if (!($proximasReuniones instanceof \Illuminate\Database\Eloquent\Collection)) {
            $proximasReuniones = collect([]);
        }

        // Sesiones pendientes que quedan esta semana (desde mañana)
        $sesionesPendientes = EstadoSesion::delUsuario()
            ->where('fecha', '>', Carbon::today('America/Santiago'))
            ->where('fecha', '<=', Carbon::now('America/Santiago')->endOfWeek())
            ->where('estado', 'pendiente')
            ->count();

        $hoy = Carbon::today('America/Santiago')->toDateString();

        // Sesiones y reuniones de hoy (para marcarlas con un clic)
        $eventosHoy = $proximasSesiones->where('fecha', $hoy)->map(fn ($e) => [
            'tipo' => 'sesion', 'id' => $e->id_estado, 'modal' => 'editEstado' . $e->id_estado,
            'paciente' => $e->sesion->paciente, 'hora_inicio' => $e->hora_inicio, 'hora_final' => $e->hora_final,
            'estado' => $e->estado, 'notas' => $e->notas,
        ])->concat($proximasReuniones->where('fecha', $hoy)->map(fn ($r) => [
            'tipo' => 'reunion', 'id' => $r->id_reunion, 'modal' => 'editReunion' . $r->id_reunion,
            'paciente' => $r->paciente, 'hora_inicio' => $r->hora_inicio, 'hora_final' => $r->hora_final,
            'estado' => $r->estado, 'notas' => $r->notas,
        ]))->sortBy('hora_inicio')->values();

        // Sesiones de los últimos 30 días que siguen "pendiente" (afectan el cálculo de pagos)
        $porMarcar = EstadoSesion::delUsuario()->with('sesion.paciente')
            ->where('estado', 'pendiente')
            ->where('fecha', '<', $hoy)
            ->where('fecha', '>=', Carbon::today('America/Santiago')->subDays(30)->toDateString())
            ->orderBy('fecha', 'desc')->orderBy('hora_inicio')
            ->get();

        // Cumpleaños en los próximos 7 días
        $cumpleanos = Paciente::delUsuario()->whereNotNull('fecha_nacimiento')->get()
            ->map(function ($p) {
                $nac = Carbon::parse($p->fecha_nacimiento);
                $hoyCl = Carbon::today('America/Santiago');
                $proximo = $nac->copy()->year($hoyCl->year);
                if ($proximo->lt($hoyCl)) {
                    $proximo->addYear();
                }
                return ['paciente' => $p, 'fecha' => $proximo, 'edad' => $proximo->year - $nac->year];
            })
            ->filter(fn ($c) => $c['fecha']->lte(Carbon::today('America/Santiago')->addDays(7)))
            ->sortBy('fecha')->values();

        // Ingresos pagados de los últimos 6 meses (para el gráfico)
        $ingresosMensuales = collect(range(5, 0))->map(function ($i) {
            $mes = Carbon::now('America/Santiago')->startOfMonth()->subMonthsNoOverflow($i);
            return [
                'mes' => ucfirst($mes->locale('es')->translatedFormat('M')),
                'total' => (int) Pago::delUsuario()->where('mes', $mes->toDateString())->where('estado', 'pagado')->sum('valor_total'),
            ];
        });

        // Pasar los datos a la vista
        return view('pages.index', compact(
            'totalPacientes',
            'totalGanadoMesPasado',
            'totalGanadoMesActual',
            'pagosPendientes',
            'proximasSesiones',
            'sesionesPendientes',
            'totalGanadoMesAnteAnterior',
            'diferenciaIngresos',
            'apoderados',
            'estadoSesionesRealizadas',
            'estadoSesionesRealizadasMesActual',
            'proximasReuniones',
            'eventosHoy',
            'porMarcar',
            'cumpleanos',
            'ingresosMensuales'
        ));
    }
    public function actualizarPagos()
    {
        Pago::marcarAtrasados();
    }

    /**
     * Guarda de una vez los estados elegidos en "Revisar día".
     */
    public function cerrarDia(\Illuminate\Http\Request $request)
    {
        $datos = $request->validate([
            'sesiones' => 'array',
            'sesiones.*' => \Illuminate\Validation\Rule::in(array_keys(EstadoSesion::ESTADOS)),
            'reuniones' => 'array',
            'reuniones.*' => 'in:pendiente,cancelada,realizada,realizada-sin-costo',
        ]);

        $n = 0;
        foreach ($datos['sesiones'] ?? [] as $id => $estado) {
            // Uno a uno, para que cada cambio actualice el pago del mes
            $n += EstadoSesion::delUsuario()->whereKey((int) $id)->where('estado', '!=', $estado)->get()->each->update(['estado' => $estado])->count();
        }
        foreach ($datos['reuniones'] ?? [] as $id => $estado) {
            $n += Reunion::delUsuario()->whereKey((int) $id)->where('estado', '!=', $estado)->get()->each->update(['estado' => $estado])->count();
        }

        return redirect()->route('index')->with('success', $n === 0 ? 'No había cambios que guardar.' : ($n === 1 ? '1 actividad actualizada.' : "{$n} actividades actualizadas."));
    }
}
