{{-- Navegación inferior para celular (se oculta en pantallas grandes, ver public/css/clinclas.css) --}}
<nav class="cc-bottom-nav" aria-label="Navegación principal">
    <a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'active' : '' }}">
        <i class="bx bx-home"></i><span>Inicio</span>
    </a>
    <a href="{{ route('pacientes.index') }}" class="{{ request()->routeIs('pacientes.*') ? 'active' : '' }}">
        <i class="ti ti-users"></i><span>Alumnos</span>
    </a>
    <a href="{{ route('calendario.index') }}" class="{{ request()->routeIs('calendario.*') ? 'active' : '' }}">
        <i class="bx bx-calendar"></i><span>Calendario</span>
    </a>
    <a href="{{ route('pagos.index') }}" class="{{ request()->routeIs('pagos.*') ? 'active' : '' }}">
        <i class="bx bx-money"></i><span>Pagos</span>
    </a>
    <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
        <i class="ti ti-chart-bar"></i><span>Métricas</span>
    </a>
</nav>
