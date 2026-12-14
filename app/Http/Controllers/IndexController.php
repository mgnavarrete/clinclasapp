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
            ->whereIn('estado', ['realizada', 'no avisó'])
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

        // Próximas sesiones (semana actual)
        $inicioSemana = Carbon::now('America/Santiago')->today();

        $finSemana = Carbon::now('America/Santiago')->endOfWeek();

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
            'proximasReuniones'
        ));
    }
    public function actualizarPagos()
    {
        Pago::marcarAtrasados();
    }
}
