@extends('layouts.master')

@section('styles')
<!-- DATE & TIME PICKER JS -->
<script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
<script src="{{asset('build/assets/libs/flatpickr/l10n/es.js')}}"></script>
@vite('resources/assets/js/date&time_pickers.js')
@endsection


@section('content')

@php
    \Carbon\Carbon::setLocale('es');

@endphp

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Nuevo Alumno</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Agregar Alumno</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->


    <form action="{{ route('pacientes.create') }}" method="POST" id="formPaciente">
        @csrf
        <ol class="cc-pasos" id="pasos" aria-label="Pasos">
            <li class="activo" data-ir="1"><span>1</span>Alumno</li>
            <li data-ir="2"><span>2</span>Apoderados</li>
            <li data-ir="3"><span>3</span>Sesiones</li>
        </ol>
        <div class="row d-flex align-items-stretch justify-content-center">
            <div class="col-lg-8" data-paso="1">
                <div class="card custom-card">
                    <div class="card-header">
                        <h5 class="card-title">Información del Alumno</h5>
                    </div>
                    <div class="card-body">

                        <!-- Nombre -->
                        <div class="col-xl-12 mb-3">
                            <label for="nombre" class="form-label text-default ">Nombre</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="nombre" name="nombre" placeholder="Nombre" required>
                        </div>

                        <!-- Fecha de nacimiento -->
                        <div class="col-xl-12 mb-3">
                            <label for="humanfrienndlydate" class="form-label text-default">Fecha de nacimiento</label>
                            <div class="form-group bg-outline-primary">
                                <div class="input-group">
                                    <div class="input-group-text text-muted"> <i class="ri-calendar-line"></i> </div>
                                    <input type="text" class="form-control" id="humanfrienndlydate" name="fecha_nacimiento" placeholder="Seleccionar fecha de nacimiento" required>
                                </div>
                            </div>
                        </div>

                        <!-- Curso -->
                        <div class="col-xl-12 mb-3">
                            <label for="curso" class="form-label text-default">Curso</label>
                            <select class="form-select form-select-lg bg-outline-primary" id="curso" name="curso" required>
                                <option value="">Seleccionar curso</option>
                                <option value="pre-kinder">Pre-Kinder</option>
                                <option value="kinder">Kinder</option>
                                <option value="1° Básico">1° Básico</option>
                                <option value="2° Básico">2° Básico</option>
                                <option value="3° Básico">3° Básico</option>
                                <option value="4° Básico">4° Básico</option>
                                <option value="5° Básico">5° Básico</option>
                                <option value="6° Básico">6° Básico</option>
                                <option value="7° Básico">7° Básico</option>
                                <option value="8° Básico">8° Básico</option>
                                <option value="1° Medio">1° Medio</option>
                                <option value="2° Medio">2° Medio</option>
                                <option value="3° Medio">3° Medio</option>
                                <option value="4° Medio">4° Medio</option>
                            </select>
                        </div>

                        <!-- Colegio -->
                        <div class="col-xl-12 mb-3">
                            <label for="colegio" class="form-label text-default">Colegio</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="colegio" name="colegio" placeholder="Colegio" required>
                        </div>


                        <!-- RUT formato 12.345.113-8 -->
                        <div class="col-xl-12 mb-3">
                            <label for="rut" class="form-label text-default">RUT</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="rut" name="rut" placeholder="RUT" oninput="formatRUT(this)" required>
                        </div>

                        <!-- Sexo -->
                        <div class="col-xl-12 mb-3">
                            <label for="sexo" class="form-label text-default">Sexo</label>
                            <select class="form-select form-select-lg bg-outline-primary" id="sexo" name="sexo" required>
                                <option value="">Seleccionar sexo</option>
                                <option value="Hombre">Hombre</option>
                                <option value="Mujer">Mujer</option>
                            </select>
                        </div>

                        <!-- Dirección -->
                        <div class="col-xl-12 mb-3">
                            <label for="direccion" class="form-label text-default">Dirección</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="direccion" name="direccion" placeholder="Dirección" required>
                        </div>

                        <!-- Información Adicional del Paciente -->
                        <div class="col-xl-12 h-100">
                            <label for="info_adicional" class="form-label text-default mb-3">Información Adicional <span class="text-muted">(Opcional)</span></label>
                            <textarea class=" form-control form-control-lg bg-outline-primary mb-2" id="info_adicional" name="info_adicional" placeholder="Escribe aquí cualquier información adicional sobre el paciente"></textarea>
                        </div>
                        <br>
                    </div>

                </div>
            </div>

            <div class="col-lg-8" data-paso="2">
                <div class="card custom-card">
                    <div class="card-header">
                        <h5 class="card-title">Información de Apoderado</h5>
                    </div>

                    <div class="card-body">

                        <!-- Nombre -->
                        <div class="col-xl-12 mb-3">
                            <label for="nombre_tutor" class="form-label text-default ">Nombre</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="nombre_tutor" name="nombre_tutor" placeholder="Nombre" required>
                        </div>
                        <!-- Telefono -->
                        <div class="col-xl-12 mb-3">
                            <label for="telefono_tutor" class="form-label text-default ">Teléfono</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="telefono_tutor" name="telefono_tutor" placeholder="Teléfono" oninput="addPrefix(this)" required>
                        </div>

                        <!-- Mail -->
                        <div class="col-xl-12 mb-3">
                            <label for="mail_tutor" class="form-label text-default ">Mail</label>
                            <input type="email" class="form-control form-control-lg bg-outline-primary" id="mail_tutor" name="mail_tutor" placeholder="Mail (opcional)">
                        </div>
                    </div>

                </div>

                <div class="card custom-card">
                    <div class="card-header">
                        <h5 class="card-title">Información de Apoderado 2 <span class="text-muted">(Opcional)</span></h5>
                    </div>

                    <div class="card-body">

                        <!-- Nombre -->
                        <div class="col-xl-12 mb-3">
                            <label for="nombre_tutor2" class="form-label text-default ">Nombre</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="nombre_tutor2" name="nombre_tutor2" placeholder="Nombre">
                        </div>
                        <!-- Telefono -->
                        <div class="col-xl-12 mb-3">
                            <label for="telefono_tutor2" class="form-label text-default ">Teléfono</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="telefono_tutor2" name="telefono_tutor2" placeholder="Teléfono" oninput="addPrefix(this)">
                        </div>

                        <!-- Mail -->
                        <div class="col-xl-12 mb-3">
                            <label for="mail_tutor2" class="form-label text-default ">Mail</label>
                            <input type="email" class="form-control form-control-lg bg-outline-primary" id="mail_tutor2" name="mail_tutor2" placeholder="Mail">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row d-flex justify-content-center" data-paso="3">
          <div class="col-lg-8">
            <div class="card custom-card">
                <div class="card-header">
                    <h5 class="card-title">Información de Sesión</h5>
                </div>
                
            
                <div class="card-body">
                    <!-- Crear Sesiones por todo el año -->
                    <div class="col-xl-12 mb-3">
                        <div class="form-check form-check-lg d-flex align-items-center">
                            <input class="form-check-input" type="checkbox" value="1" id="sesiones-anual" name="sesiones-anual" checked="">
                            <label class="form-check-label" for="sesiones-anual">
                                Crear Sesiones por todo el año
                            </label>
                        </div>
                    </div>
                    <!-- Contenido para sesiones anuales -->
                    <div id="contenido-anual">
                        <!-- Dia de la semana -->
                        <div class="col-xl-12 mb-3">
                            <label for="dia" class="form-label text-default">Día de la semana</label>
                            <select class="form-select form-select-lg bg-outline-primary" id="dia" name="dia" >
                                <option value="">Seleccionar día</option>
                                <option value="lunes">Lunes</option>
                                <option value="martes">Martes</option>
                                <option value="miércoles">Miércoles</option>
                                <option value="jueves">Jueves</option>
                                <option value="viernes">Viernes</option>
                            </select>
                        </div>

                        <!-- Hora Inicio Sesión-->
                        <div class="col-xl-12 mb-3">
                            <label for="hora_inicio" class="form-label text-default">Horario Inicio Sesión</label>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-lg bg-outline-primary" id="hora_inicio" name="hora_inicio" >
                                    <option value="">Hora</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                    <option value="09">09</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                </select>
                                <select class="form-select form-select-lg bg-outline-primary" id="minuto_inicio" name="minuto_inicio" >
                                    <option value="">Min</option>
                                    <option value="00">00</option>
                                    <option value="05">05</option>
                                    <option value="10">10</option>
                                    <option value="15">15</option>
                                    <option value="20">20</option>
                                    <option value="25">25</option>
                                    <option value="30">30</option>
                                    <option value="35">35</option>
                                    <option value="40">40</option>
                                    <option value="45">45</option>
                                    <option value="50">50</option>
                                    <option value="55">55</option>
                                </select>
                            </div>
                        </div>

                        <!-- Hora Fin Sesión-->
                        <div class="col-xl-12 mb-3">
                            <label for="hora_fin" class="form-label text-default">Horario Final Sesión</label>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-lg bg-outline-primary" id="hora_fin" name="hora_fin" >
                                    <option value="">Hora</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                    <option value="09">09</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                </select>
                                <select class="form-select form-select-lg bg-outline-primary" id="minuto_fin" name="minuto_fin" >
                                    <option value="">Min</option>
                                    <option value="00">00</option>
                                    <option value="05">05</option>
                                    <option value="10">10</option>
                                    <option value="15">15</option>
                                    <option value="20">20</option>
                                    <option value="25">25</option>
                                    <option value="30">30</option>
                                    <option value="35">35</option>
                                    <option value="40">40</option>
                                    <option value="45">45</option>
                                    <option value="50">50</option>
                                    <option value="55">55</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tipo de sesión -->
                        <div class="col-xl-12 mb-3">
                            <label for="tipoSesion" class="form-label text-default">Tipo de sesión</label>
                            <select class="form-select form-select-lg bg-outline-primary" id="tipoSesion" name="tipoSesion" >
                                <option value="">Seleccionar tipo</option>
                                <option value="individual">Individual</option>
                                <option value="grupal">Grupal</option>
                            </select>
                        </div>

                        <!-- Valor-->
                        <div class="col-xl-12 mb-3">
                            <label for="valor" class="form-label text-default">Valor</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="valor" name="valor" placeholder="Valor" oninput="formatCurrency(this)" >
                        </div>

                        <!-- Year -->
                        <div class="col-xl-12 mb-3">
                            <label for="year" class="form-label text-default">Año</label>
                            <select class="form-select form-select-lg bg-outline-primary" id="year" name="year" >
                                <option value="{{ \Carbon\Carbon::now()->year }}">{{ \Carbon\Carbon::now()->year }}</option>
                                <option value="{{ \Carbon\Carbon::now()->year + 1 }}">{{ \Carbon\Carbon::now()->year + 1 }}</option>
                                <option value="{{ \Carbon\Carbon::now()->year + 2 }}">{{ \Carbon\Carbon::now()->year + 2 }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Contenido para sesiones individuales -->
                    <div id="contenido-individual" style="display: none;">
                        
                        <!-- Dia de la semana -->
                        <input type="hidden" id="diaNA" name="diaNA"  value="">
                          
                       

                        <!-- Hora Inicio Sesión-->
                        <input type="hidden" id="hora_inicioNA" name="hora_inicioNA"  value="00">
                        <input type="hidden"id="minuto_inicioNA" name="minuto_inicioNA"  value="00">
                    

                        <!-- Hora Fin Sesión-->
                        <input type="hidden" id="hora_finNA" name="hora_finNA"  value="00">
                        <input type="hidden"id="minuto_finNA" name="minuto_finNA"  value="00">
                        
                        <!-- Tipo de sesión -->
                        <div class="col-xl-12 mb-3">
                            <label for="tipoSesion" class="form-label text-default">Tipo de sesión</label>
                            <select class="form-select form-select-lg bg-outline-primary" id="tipoSesionNA" name="tipoSesionNA" >
                                <option value="">Seleccionar tipo</option>
                                <option value="individual">Individual</option>
                                <option value="grupal">Grupal</option>
                            </select>
                        </div>

                        <!-- Valor-->
                        <div class="col-xl-12 mb-3">
                            <label for="valor" class="form-label text-default">Valor</label>
                            <input type="text" class="form-control form-control-lg bg-outline-primary" id="valorNA" name="valorNA" placeholder="Valor" oninput="formatCurrency(this)" >
                        </div>

                        <!-- Year -->
                        <input type="hidden" id="yearNA" name="yearNA"  value="{{ \Carbon\Carbon::now()->year }}">
                    </div>
                    <div class="cc-resumen-sesiones mt-3" id="resumenSesiones" aria-live="polite"></div>
                    </div>
                </div>
            </div>


          </div>     
        </div>    

        <div class="row justify-content-center">
            <div class="col-lg-8 d-flex align-items-center gap-2 mb-5">
                <a href="{{ route('pacientes.index') }}" class="btn btn-link text-muted me-auto">Cancelar</a>
                <button type="button" class="btn btn-light" id="btnAtras" hidden><i class="ri-arrow-left-line me-1"></i>Atrás</button>
                <button type="button" class="btn btn-primary" id="btnSiguiente">Siguiente<i class="ri-arrow-right-line ms-1"></i></button>
                <div class="spinner-border text-primary d-none" role="status" id="spinnerPaciente"><span class="visually-hidden">Guardando…</span></div>
                <button type="submit" class="btn btn-success" id="guardarBtnPaciente" hidden><i class="ri-check-line me-1"></i>Crear alumno</button>
            </div>
        </div>
    </form>

    
    
</div>


@endsection

@section('scripts')
<script>
    // Asistente en 3 pasos: muestra un paso a la vez y valida antes de avanzar
    (function () {
        var form = document.getElementById('formPaciente');
        var paso = 1, total = 3;
        var bloques = function (n) { return form.querySelectorAll('[data-paso="' + n + '"]'); };

        function invalido(n) {
            var campos = [];
            bloques(n).forEach(function (b) { campos.push.apply(campos, b.querySelectorAll('input, select, textarea')); });
            for (var i = 0; i < campos.length; i++) {
                var c = campos[i];
                if (c.closest('[style*="display: none"]')) continue;
                // flatpickr deja el campo real oculto: se revisa a mano
                if (c.type === 'hidden') {
                    if (c.required && !c.value) {
                        var visible = c.nextElementSibling && c.nextElementSibling.tagName === 'INPUT' ? c.nextElementSibling : c;
                        clinclasAviso('warning', 'Completa la fecha de nacimiento.');
                        visible.focus && visible.focus();
                        return c;
                    }
                    continue;
                }
                if (!c.checkValidity()) { c.reportValidity(); return c; }
            }
            if (n === 3 && document.getElementById('sesiones-anual').checked) {
                var ini = val('hora_inicio') + val('minuto_inicio'), fin = val('hora_fin') + val('minuto_fin');
                if (ini && fin && fin <= ini) { clinclasAviso('warning', 'La hora de término debe ser después del inicio.'); return document.getElementById('hora_fin'); }
            }
            return null;
        }

        function mostrar(n) {
            paso = n;
            for (var i = 1; i <= total; i++) bloques(i).forEach(function (b) { b.hidden = i !== n; });
            document.querySelectorAll('#pasos li').forEach(function (li) {
                var k = +li.dataset.ir;
                li.classList.toggle('activo', k === n);
                li.classList.toggle('hecho', k < n);
            });
            document.getElementById('btnAtras').hidden = n === 1;
            document.getElementById('btnSiguiente').hidden = n === total;
            document.getElementById('guardarBtnPaciente').hidden = n !== total;
            if (n === total) resumen();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        document.getElementById('btnSiguiente').addEventListener('click', function () { if (!invalido(paso)) mostrar(paso + 1); });
        document.getElementById('btnAtras').addEventListener('click', function () { mostrar(paso - 1); });
        document.querySelectorAll('#pasos li').forEach(function (li) {
            li.addEventListener('click', function () {
                var k = +li.dataset.ir;
                for (var i = 1; i < k; i++) if (invalido(i)) { mostrar(i); invalido(i); return; }
                mostrar(k);
            });
        });
        form.addEventListener('submit', function (e) {
            for (var i = 1; i <= total; i++) {
                if (invalido(i)) { e.preventDefault(); e.stopImmediatePropagation(); mostrar(i); setTimeout(function () { invalido(paso); }, 50); return; }
            }
        }, true);
        // Enter en un campo avanza en vez de enviar
        form.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && paso < total) { e.preventDefault(); document.getElementById('btnSiguiente').click(); }
        });

        // --- Vista previa de sesiones ---
        function val(id) { var el = document.getElementById(id); return el ? el.value : ''; }
        function resumen() {
            var caja = document.getElementById('resumenSesiones');
            if (!document.getElementById('sesiones-anual').checked) { caja.innerHTML = ''; return; }
            var dia = val('dia'), hi = val('hora_inicio'), mi = val('minuto_inicio'), hf = val('hora_fin'), mf = val('minuto_fin');
            var year = +val('year') || new Date().getFullYear();
            if (!dia) { caja.innerHTML = '<div class="text-muted"><i class="ri-calendar-line me-1"></i>Elige el día y la hora para ver cuántas sesiones se crearán.</div>'; return; }
            var nums = { 'domingo': 0, 'lunes': 1, 'martes': 2, 'miércoles': 3, 'jueves': 4, 'viernes': 5, 'sábado': 6 };
            var desde = new Date(year, 2, 1), hoy = new Date(); hoy.setHours(0, 0, 0, 0);
            if (hoy > desde) desde = hoy;
            var hasta = new Date(year, 11, 31), fechas = [];
            for (var d = new Date(desde); d <= hasta; d.setDate(d.getDate() + 1)) if (d.getDay() === nums[dia]) fechas.push(new Date(d));
            var f = function (x) { return x.toLocaleDateString('es-CL', { day: 'numeric', month: 'long' }); };
            var horario = hi && mi ? ' de ' + hi + ':' + mi + (hf && mf ? ' a ' + hf + ':' + mf : '') : '';
            var valor = val('valor');
            caja.innerHTML = fechas.length
                ? '<i class="ri-calendar-check-line me-2 fs-18"></i><div>Se crearán <strong>' + fechas.length + (fechas.length === 1 ? ' sesión' : ' sesiones') + '</strong> los ' + dia + horario +
                  ', del ' + f(fechas[0]) + ' al ' + f(fechas[fechas.length - 1]) + ' de ' + year + '.' + (valor ? ' Valor por sesión: <strong>$' + valor + '</strong>.' : '') + '</div>'
                : '<i class="ri-information-line me-2 fs-18"></i><div>No quedan ' + dia + ' en ' + year + '. Elige el año siguiente.</div>';
        }
        form.addEventListener('change', function (e) {
            // Sugiere un término de 45 minutos al elegir la hora de inicio
            if ((e.target.id === 'hora_inicio' || e.target.id === 'minuto_inicio') && val('hora_inicio') && val('minuto_inicio') && !val('hora_fin')) {
                var t = (+val('hora_inicio')) * 60 + (+val('minuto_inicio')) + 45;
                var h = String(Math.floor(t / 60)).padStart(2, '0'), m = String(t % 60).padStart(2, '0');
                if (document.querySelector('#hora_fin option[value="' + h + '"]')) { document.getElementById('hora_fin').value = h; document.getElementById('minuto_fin').value = m; }
            }
            if (paso === total) resumen();
        });
        form.addEventListener('input', function () { if (paso === total) resumen(); });

        mostrar(1);
    })();
</script>

<!-- Scripts para el formulario -->
<script>
    document.getElementById('formPaciente').addEventListener('submit', function() {
        document.getElementById('guardarBtnPaciente').classList.add('d-none');
        document.getElementById('spinnerPaciente').classList.remove('d-none');
    });

    // Manejar el cambio del checkbox de sesiones anuales
    document.getElementById('sesiones-anual').addEventListener('change', function() {
        const contenidoAnual = document.getElementById('contenido-anual');
        const contenidoIndividual = document.getElementById('contenido-individual');
        
        if (this.checked) {
            contenidoAnual.style.display = 'block';
            contenidoIndividual.style.display = 'none';
            // Hacer los campos de sesión anual requeridos
            document.querySelectorAll('#contenido-anual input, #contenido-anual select').forEach(element => {
                element.required = true;
            });
            // Hacer los campos de sesión individual no requeridos
            document.querySelectorAll('#contenido-individual input, #contenido-individual select').forEach(element => {
                element.required = false;
            });
        } else {
            contenidoAnual.style.display = 'none';
            contenidoIndividual.style.display = 'block';
            // Hacer los campos de sesión anual no requeridos
            document.querySelectorAll('#contenido-anual input, #contenido-anual select').forEach(element => {
                element.required = false;
            });
            // Hacer los campos de sesión individual requeridos
            document.querySelectorAll('#contenido-individual input, #contenido-individual select').forEach(element => {
                element.required = true;
            });
        }
    });

    // Inicializar el estado al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('sesiones-anual');
        const contenidoAnual = document.getElementById('contenido-anual');
        const contenidoIndividual = document.getElementById('contenido-individual');
        
        if (checkbox.checked) {
            contenidoAnual.style.display = 'block';
            contenidoIndividual.style.display = 'none';
        } else {
            contenidoAnual.style.display = 'none';
            contenidoIndividual.style.display = 'block';
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#humanfrienndlydate", {
            locale: "es",
        });
        flatpickr("#fecha_sesion", {
            locale: "es",
        });
    });

    function formatRUT(input) {
        let value = input.value.replace(/\./g, '').replace('-', '');
        if (value.length > 1) {
            value = value.slice(0, -1).replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + value.slice(-1);
        }
        input.value = value;
    }

    function formatCurrency(input) {
        let value = input.value.replace(/\D/g, '');
        input.value = value;
    }

    function addPrefix(input) {
        if (!input.value.startsWith('+569')) {
            input.value = '+569' + input.value.replace(/^\+569/, '');
        }
    }

    function addPrefixToPlaceholder(input) {
        if (input.placeholder !== '+569') {
            input.placeholder = '+569';
        }
    }
</script>






    
@endsection