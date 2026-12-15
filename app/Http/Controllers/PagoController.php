<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use Carbon\Carbon;
use App\Models\Paciente;
use App\Models\EstadoSesion;
use Mockery\Generator\StringManipulation\Pass\Pass;
use App\Models\Sesion;
use App\Models\Reunion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Tutor;
use Spatie\Browsershot\Browsershot;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $this->actualizarPagos();

        $search = trim((string) $request->input('search'));
        $monthFilter = $request->input('month_filter', 'todos');
        $estadoFiltro = $request->input('estado', 'por-cobrar');

        $base = Pago::delUsuario()
            ->when($search !== '', fn ($q) => $q->whereHas('paciente', fn ($p) => $p->where('nombre', 'like', "%{$search}%")))
            ->when($monthFilter !== 'todos', fn ($q) => $q->where('mes', $monthFilter));

        // Totales por estado con los mismos filtros (para las fichas de arriba)
        $totales = (clone $base)->selectRaw('estado, COUNT(*) as n, SUM(valor_total) as monto')
            ->groupBy('estado')->get()->keyBy('estado');

        $pagos = (clone $base)->with('paciente.tutores')
            ->when($estadoFiltro === 'por-cobrar', fn ($q) => $q->whereIn('estado', ['pendiente', 'atrasado']))
            ->when(in_array($estadoFiltro, ['pendiente', 'atrasado', 'pagado']), fn ($q) => $q->where('estado', $estadoFiltro))
            ->orderByRaw("FIELD(estado, 'atrasado', 'pendiente', 'pagado')")
            ->orderBy('mes', 'desc')
            ->get();

        // Meses que tienen pagos, para el filtro
        $meses = Pago::delUsuario()->select('mes')->distinct()->orderBy('mes', 'desc')->pluck('mes');

        $profesional = trim(explode('|', Auth::user()->name)[0]);

        return view('pages.pagos.index', compact('pagos', 'totales', 'meses', 'search', 'monthFilter', 'estadoFiltro', 'profesional'));
    }

    /**
     * Marca varios pagos como pagados de una vez.
     */
    public function marcarPagados(Request $request)
    {
        $ids = $request->validate([
            'pagos' => 'required|array|min:1',
            'pagos.*' => 'integer',
        ])['pagos'];

        $n = Pago::delUsuario()->whereIn('id_pago', $ids)->where('estado', '!=', 'pagado')
            ->update(['estado' => 'pagado', 'fecha_pagado' => Carbon::now('America/Santiago')->toDateString()]);

        return redirect()->back()->with('success', $n === 1 ? '1 pago marcado como pagado.' : "{$n} pagos marcados como pagados.");
    }

    public function actualizarPagos()
    {
        Pago::marcarAtrasados();
    }

    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'estado' => 'required|in:pendiente,pagado,atrasado',
            ]);

            $pago = Pago::delUsuario()->findOrFail($id);
            $pago->update([
                'estado' => $validatedData['estado'],
                'fecha_pagado' => Carbon::now('America/Santiago')->format('Y-m-d'),
            ]);

            return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('pagos.index')->with('error', 'Error al actualizar el pago.');
        }
    }

    public function updatePac(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'estado' => 'required|in:pendiente,pagado,atrasado',
            ]);

            $pago = Pago::delUsuario()->findOrFail($id);
            $pago->update([
                'estado' => $validatedData['estado'],
                'fecha_pagado' => Carbon::now('America/Santiago')->format('Y-m-d'),
            ]);

            return redirect()->route('pagos.index')->with('success', 'Pago actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('pagos.index')->with('error', 'Error al actualizar el pago.');
        }
    }

    public function updateShow(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'estado' => 'required|in:pendiente,pagado,atrasado',
            ]);

            $pago = Pago::delUsuario()->findOrFail($id);
            if ($validatedData['estado'] === 'pagado') {
                $pago->update([
                    'estado' => $validatedData['estado'],
                    'fecha_pagado' => Carbon::now('America/Santiago')->format('Y-m-d'),
                ]);
            } else {
                $pago->update([
                    'estado' => $validatedData['estado'],
                    'fecha_pagado' => null,
                ]);
            }

            return redirect()->route('pagos.show', $id)->with('success', 'Pago actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('pagos.show', $id)->with('error', 'Error al actualizar el pago.');
        }
    }

    public function create(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'mes' => 'required|string',
                'year' => 'required|string',
            ]);

            // MES TIENE EL NUMERO DEL MES EN STRING CONVERTIRLO EN YEAR-MES-PRIMERO DEL MES DONDE AÑO SEA {YEAR}
            $mes = Carbon::create($validatedData['year'], $validatedData['mes'], 1)->format('Y-m-d');

            $pacientes = Paciente::where('id_user', Auth::user()->id)->get();



            foreach ($pacientes as $paciente) {
                try {
                    Log::info("=== Procesando paciente ID: {$paciente->id_paciente} - {$paciente->nombre} ===");

                    $sesionesPaciente = Sesion::where('id_paciente', $paciente->id_paciente)->get();
                    Log::info("Sesiones encontradas: " . $sesionesPaciente->count());

                    if ($sesionesPaciente->isNotEmpty()) {
                        $sesionValor = $sesionesPaciente->first()->valor;
                        Log::info("Valor de sesión: " . $sesionValor);

                        // obtener las estadoSesiones del mes de $mes y-m-d
                        $estadoSesiones = EstadoSesion::whereIn('id_sesion', $sesionesPaciente->pluck('id_sesion'))
                            ->whereIn('estado', ['no avisó', 'realizada'])
                            ->get();

                        Log::info("Estados de sesión encontrados: " . $estadoSesiones->count());
                        $reuniones = Reunion::where('id_paciente', $paciente->id_paciente)
                            ->whereIn('estado', ['realizada', 'realizada-sin-costo'])
                            ->get();

                        $mesComparar = Carbon::parse($mes)->format('Y-m');
                        $valorSesiones = 0;
                        $datainfo = "no entro";
                        foreach ($estadoSesiones as $estadoSesion) {
                            $mesEstado = Carbon::parse($estadoSesion->fecha)->format('Y-m');

                            if ($mesEstado === $mesComparar) {
                                $datainfo = $sesionValor;
                                $valorSesiones += $sesionValor;
                            }
                        }
                        $valorReuniones = 0;
                        foreach ($reuniones as $reunion) {
                            $mesReunion = Carbon::parse($reunion->fecha)->format('Y-m');

                            if ($mesReunion === $mesComparar && $reunion->estado === 'realizada') {
                                $valorReuniones += $reunion->valor;
                            }
                        }

                        $valorTotal = $valorSesiones + $valorReuniones;

                        Log::info("Mes a comparar: {$mesComparar}, Valor sesiones: {$valorSesiones}, Valor reuniones: {$valorReuniones}, Valor total: {$valorTotal}");

                        // buscar pago del paciente de ese mes
                        $pago = Pago::where('id_paciente', $paciente->id_paciente)
                            ->where('mes', $mes)
                            ->first();

                        Log::info("Pago existente: " . ($pago ? "SI (ID: {$pago->id_pago}, Estado: {$pago->estado})" : "NO"));

                        if ($pago === null && $valorTotal > 0) {
                            Log::info("CREANDO NUEVO PAGO para paciente {$paciente->id_paciente}");
                            Pago::create([
                                'id_paciente' => $paciente->id_paciente,
                                'mes' => $mes,
                                'valor_total' => $valorTotal,
                                'estado' => 'pendiente',
                                'fecha_pagado' => null,
                            ]);
                        } elseif ($pago === null && $valorTotal === 0) {
                            Log::info("No se crea pago: valorTotal es 0");
                        } elseif ($pago->estado === 'pagado') {
                            Log::info("No se actualiza pago: ya está pagado");
                        } elseif ($valorTotal > 0) {
                            Log::info("ACTUALIZANDO PAGO existente {$pago->id_pago}");
                            $pago->update([
                                'valor_total' => $valorTotal,
                            ]);
                        }
                    } else {
                        Log::info("Paciente sin sesiones, se omite.");
                    }
                } catch (\Exception $e) {
                    Log::error("ERROR procesando paciente {$paciente->id_paciente}: " . $e->getMessage());
                    Log::error("Stack trace: " . $e->getTraceAsString());
                    continue; // Continuar con el siguiente paciente
                }
            }

            return redirect()->route('pagos.index')->with('success', 'Pagos creados correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('pagos.index')->with('error', 'Error al crear los pagos. Por favor intenta de nuevo.');
        }
    }

    public function show($id)
    {
        $pago = Pago::delUsuario()->findOrFail($id);

        $sesionesPaciente = Sesion::where('id_paciente', $pago->id_paciente);
        $estadoSesionesAll = EstadoSesion::with('sesion')->whereIn('id_sesion', $sesionesPaciente->pluck('id_sesion'))->get();

        $reunionesAll = Reunion::where('id_paciente', $pago->id_paciente)->get();
        // Filtrar sesiones y reuniones del mes del pago
        $mes = Carbon::parse($pago->mes)->format('Y-m');

        $estadoSesiones = $estadoSesionesAll->filter(function ($estadoSesion) use ($mes) {
            return Carbon::parse($estadoSesion->fecha)->format('Y-m') === $mes;
        });

        $reuniones = $reunionesAll->filter(function ($reunion) use ($mes) {
            return Carbon::parse($reunion->fecha)->format('Y-m') === $mes;
        });

        $apoderados = Tutor::where('id_paciente', $pago->id_paciente)->get();
        $eventos = collect();

        foreach ($reuniones as $reunion) {
            $eventos->push([
                'id' => $reunion->id_reunion,
                'tipo' => 'Reunión',
                'fecha' => $reunion->fecha,
                'estado' => $reunion->estado,
                'notas' => $reunion->notas,
                'valor' => $reunion->valor,
                'hora_inicio' => $reunion->hora_inicio,
                'hora_final' => $reunion->hora_final,
                'modal' => 'editReunion',
            ]);
        }

        foreach ($estadoSesiones as $sesion) {
            $eventos->push([
                'id' => $sesion->id_estado,
                'tipo' => 'Sesión',
                'fecha' => $sesion->fecha,
                'estado' => $sesion->estado,
                'notas' => $sesion->notas,
                'valor' => $sesion->sesion->valor,
                'hora_inicio' => $sesion->hora_inicio,
                'hora_final' => $sesion->hora_final,
                'modal' => 'editEstado',
            ]);
        }
        $eventos = $eventos->sortBy('fecha');
        $total_reuniones = 0;
        $total_valor = 0;
        $total_sesiones = 0;
        foreach ($eventos as $evento) {
            if ($evento['tipo'] === 'Reunión' && $evento['estado'] === 'realizada') {
                $total_reuniones += intval($evento['valor']);
            }
            if ($evento['tipo'] === 'Sesión' && $evento['estado'] === 'realizada') {
                $total_sesiones += intval($evento['valor']);
            }
            if ($evento['tipo'] === 'Sesión' && $evento['estado'] === 'no avisó') {
                $total_sesiones += intval($evento['valor']);
            }
        }
        $total_valor = $total_reuniones + $total_sesiones;

        $pago->update([
            'valor_total' => $total_valor,
        ]);

        return view('pages.pagos.show', compact('pago', 'sesionesPaciente', 'reuniones', 'apoderados', 'estadoSesiones', 'eventos', 'total_reuniones', 'total_sesiones', 'total_valor'));
    }



    public function pagePDF($id)
    {
        $pago = Pago::delUsuario()->findOrFail($id);
        $paciente = Paciente::delUsuario()->findOrFail($pago->id_paciente);
        $sesionesPaciente = Sesion::where('id_paciente', $pago->id_paciente);
        $estadoSesionesAll = EstadoSesion::with('sesion')->whereIn('id_sesion', $sesionesPaciente->pluck('id_sesion'))->get();

        $reunionesAll = Reunion::where('id_paciente', $pago->id_paciente)->get();
        // Filtrar sesiones y reuniones del mes del pago
        $mes = Carbon::parse($pago->mes)->format('Y-m');

        $estadoSesiones = $estadoSesionesAll->filter(function ($estadoSesion) use ($mes) {
            return Carbon::parse($estadoSesion->fecha)->format('Y-m') === $mes;
        });
        // Eliminar los estadoSesiones que sean cancelada
        $estadoSesiones = $estadoSesiones->filter(function ($estadoSesion) {
            return $estadoSesion->estado !== 'cancelada';
        });

        $reuniones = $reunionesAll->filter(function ($reunion) use ($mes) {
            return Carbon::parse($reunion->fecha)->format('Y-m') === $mes;
        });

        $reuniones = $reuniones->filter(function ($reunion) {
            return $reunion->estado !== 'cancelada';
        });

        $apoderados = Tutor::where('id_paciente', $pago->id_paciente)->get();
        $eventos = collect();

        foreach ($reuniones as $reunion) {
            $eventos->push([
                'id' => $reunion->id_reunion,
                'tipo' => 'Reunión',
                'fecha' => $reunion->fecha,
                'estado' => $reunion->estado,
                'notas' => $reunion->notas,
                'valor' => $reunion->valor,
                'hora_inicio' => $reunion->hora_inicio,
                'hora_final' => $reunion->hora_final,
            ]);
        }

        foreach ($estadoSesiones as $sesion) {
            $eventos->push([
                'id' => $sesion->id_estado,
                'tipo' => 'Sesión',
                'fecha' => $sesion->fecha,
                'estado' => $sesion->estado,
                'notas' => $sesion->notas,
                'valor' => $sesion->sesion->valor,
                'hora_inicio' => $sesion->hora_inicio,
                'hora_final' => $sesion->hora_final,
            ]);
        }
        $eventos = $eventos->sortBy('fecha');

        $mes = Carbon::parse($pago->mes)->translatedFormat('F');

        return view('pdf.pago', compact('pago', 'sesionesPaciente', 'reuniones', 'apoderados', 'estadoSesiones', 'eventos'));
    }

    public function descargarPDF($id)
    {
        $pago = Pago::delUsuario()->findOrFail($id);
        $url = route('pdf.pago', $id); // Asegúrate de que esta ruta muestre la vista que deseas capturar

        $pdfPath = storage_path('app/public/Pago_' . $pago->mes . '_' . $pago->paciente->nombre . '.pdf');

        Browsershot::url($url)
            ->setNodeBinary('/usr/local/bin/node') // Ajusta la ruta a tu instalación de Node.js si es necesario
            ->setNpmBinary('/usr/local/bin/npm')   // Ajusta la ruta a tu instalación de npm si es necesario
            ->savePdf($pdfPath);

        return response()->download($pdfPath);
    }
}
