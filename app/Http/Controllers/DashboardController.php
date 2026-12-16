<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pago;
use App\Models\Paciente;
use App\Models\EstadoSesion;
use App\Models\Reunion;
use App\Support\Ingresos;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->id;
        
        // Métricas principales
        $metricas = $this->getMetricasPrincipales($userId);
        
        // Datos para gráficos
        $ingresosPorMes = $this->getIngresosPorMes($userId);
        $comparacionMensual = $this->getComparacionMensual($userId);
        $estadosPagos = $this->getEstadosPagos($userId);
        $topPacientes = $this->getTopPacientes($userId);
        $tendenciaAnual = $this->getTendenciaAnual($userId);
        $ingresosPorTipo = $this->getIngresosPorTipo($userId);
        
        return view('pages.dashboard.index', compact(
            'metricas',
            'ingresosPorMes',
            'comparacionMensual',
            'estadosPagos',
            'topPacientes',
            'tendenciaAnual',
            'ingresosPorTipo'
        ));
    }
    
    private function getMetricasPrincipales($userId)
    {
        $mesActual = Carbon::now('America/Santiago')->startOfMonth();
        $mesAnterior = $mesActual->copy()->subMonth();

        // Pagos pagados más lo pagado por adelantado
        $ingresosMesActual = Ingresos::delMes($mesActual);
        $ingresosMesAnterior = Ingresos::delMes($mesAnterior);
        $ingresosAnuales = Ingresos::porMes($mesActual->copy()->startOfYear(), $mesActual->copy()->endOfYear())->sum();

        // Pagos pendientes
        $pagosPendientes = Pago::whereHas('paciente', function($query) use ($userId) {
            $query->where('id_user', $userId);
        })
        ->where('estado', 'pendiente')
        ->sum('valor_total');
        
        // Pagos atrasados
        $pagosAtrasados = Pago::whereHas('paciente', function($query) use ($userId) {
            $query->where('id_user', $userId);
        })
        ->where('estado', 'atrasado')
        ->sum('valor_total');
        
        // Cálculo de variación porcentual
        $variacionPorcentual = 0;
        if ($ingresosMesAnterior > 0) {
            $variacionPorcentual = (($ingresosMesActual - $ingresosMesAnterior) / $ingresosMesAnterior) * 100;
        }
        
        // Total de pacientes activos
        $pacientesActivos = Paciente::where('id_user', $userId)->count();
        
        return [
            'ingresos_mes_actual' => $ingresosMesActual,
            'ingresos_mes_anterior' => $ingresosMesAnterior,
            'ingresos_anuales' => $ingresosAnuales,
            'adelantado_mes_actual' => Ingresos::adelantado($mesActual, $mesActual),
            'adelantado_anual' => Ingresos::adelantado($mesActual->copy()->startOfYear(), $mesActual->copy()->endOfYear()),
            'pagos_pendientes' => $pagosPendientes,
            'pagos_atrasados' => $pagosAtrasados,
            'variacion_porcentual' => round($variacionPorcentual, 2),
            'pacientes_activos' => $pacientesActivos,
            'mes_actual_nombre' => $mesActual->translatedFormat('F'),
            'mes_anterior_nombre' => $mesAnterior->translatedFormat('F')
        ];
    }
    
    private function getIngresosPorMes($userId)
    {
        $year = Carbon::now('America/Santiago')->year;
        $ingresos = Ingresos::porMes("{$year}-01-01", "{$year}-12-01");

        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        
        $datos = [];
        for ($i = 1; $i <= 12; $i++) {
            $datos[] = [
                'mes' => $meses[$i],
                'total' => $ingresos->get(sprintf('%d-%02d', $year, $i), 0)
            ];
        }
        
        return $datos;
    }
    
    private function getComparacionMensual($userId)
    {
        $mesActual = Carbon::now('America/Santiago')->startOfMonth();
        $ultimosTresMeses = [];

        for ($i = 2; $i >= 0; $i--) {
            $fecha = $mesActual->copy()->subMonths($i);
            $ultimosTresMeses[] = [
                'mes' => $fecha->translatedFormat('F Y'),
                'ingresos' => Ingresos::delMes($fecha)
            ];
        }

        return $ultimosTresMeses;
    }
    
    private function getEstadosPagos($userId)
    {
        $estados = Pago::whereHas('paciente', function($query) use ($userId) {
            $query->where('id_user', $userId);
        })
        ->select('estado', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(valor_total) as total'))
        ->groupBy('estado')
        ->get();
        
        return $estados->map(function($estado) {
            return [
                'estado' => ucfirst($estado->estado),
                'cantidad' => $estado->cantidad,
                'total' => $estado->total
            ];
        });
    }
    
    private function getTopPacientes($userId)
    {
        $pagado = Pago::delUsuario()->where('estado', 'pagado')
            ->selectRaw('id_paciente, SUM(valor_total) as total')->groupBy('id_paciente')->pluck('total', 'id_paciente');
        $adelantado = EstadoSesion::delUsuario()->with('sesion')->where('estado', 'realizada-pagada')->get()
            ->groupBy('sesion.id_paciente')->map(fn ($g) => $g->sum(fn ($e) => (int) $e->sesion->valor));

        return Paciente::delUsuario()->get()
            ->map(fn ($p) => [
                'nombre' => $p->nombre,
                'total' => (int) ($pagado[$p->id_paciente] ?? 0) + ($adelantado[$p->id_paciente] ?? 0),
            ])
            ->where('total', '>', 0)->sortByDesc('total')->take(5)->values();
    }

    private function getTendenciaAnual($userId)
    {
        $añoActual = Carbon::now()->year;
        $añoAnterior = $añoActual - 1;
        
        $ingresos = Ingresos::porMes("{$añoAnterior}-01-01", "{$añoActual}-12-01");
        $tendencia = [];

        for ($mes = 1; $mes <= 12; $mes++) {
            $tendencia[] = [
                'mes' => Carbon::create($añoActual, $mes, 1)->translatedFormat('M'),
                'año_actual' => $ingresos->get(sprintf('%d-%02d', $añoActual, $mes), 0),
                'año_anterior' => $ingresos->get(sprintf('%d-%02d', $añoAnterior, $mes), 0)
            ];
        }

        return $tendencia;
    }
    
    private function getIngresosPorTipo($userId)
    {
        // Ingresos por sesiones
        $ingresosSesiones = EstadoSesion::whereHas('sesion.paciente', function($query) use ($userId) {
            $query->where('id_user', $userId);
        })
        ->whereIn('estado', [...EstadoSesion::COBRABLES, 'realizada-pagada'])
        ->whereYear('created_at', Carbon::now()->year)
        ->with('sesion')
        ->get()
        ->sum(function($estado) {
            return $estado->sesion->valor ?? 0;
        });
        
        // Ingresos por reuniones
        $ingresosReuniones = Reunion::whereHas('paciente', function($query) use ($userId) {
            $query->where('id_user', $userId);
        })
        ->whereIn('estado', ['realizada', 'realizada-sin-costo'])
        ->whereYear('created_at', Carbon::now()->year)
        ->get()
        ->sum(function ($reunion) {
            return $reunion->estado === 'realizada' ? $reunion->valor : 0;
        });
        
        return [
            ['tipo' => 'Sesiones', 'valor' => $ingresosSesiones],
            ['tipo' => 'Reuniones', 'valor' => $ingresosReuniones]
        ];
    }
}
