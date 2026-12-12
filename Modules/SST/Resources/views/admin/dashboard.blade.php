@extends('sst::components.layouts.admin')

@section('title', 'Dashboard General • SST')

@section('content')
<style>
    @keyframes sstFadeSlideUp {
        0% {
            opacity: 0;
            transform: translateY(16px) scale(0.985);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    .sst-card-animate {
        animation: sstFadeSlideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .sst-card-delay-1 { animation-delay: 0.06s; }
    .sst-card-delay-2 { animation-delay: 0.14s; }
    .sst-card-delay-3 { animation-delay: 0.22s; }

    .sst-kpi-tile {
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .sst-kpi-tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px -6px rgba(15, 23, 42, 0.12);
    }

    @media print {
        @page {
            size: letter landscape;
            margin: 12mm;
        }
        body {
            background: #ffffff !important;
        }
        .sst-card-animate {
            animation: none !important;
        }
        .sst-print-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 12px !important;
        }
        .sst-print-card {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
        .sst-print-canvas-wrap {
            height: 220px !important;
        }
    }
</style>

<div class="space-y-4 max-w-7xl mx-auto pb-8 -mt-2 sm:-mt-3">

    <!-- Encabezado exclusivo para Impresión / PDF -->
    <div class="hidden print:flex items-center justify-between border-b-2 border-emerald-600 pb-4 mb-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl border border-slate-200 p-1 flex items-center justify-center bg-white">
                <img src="{{ asset('img/logodesst.jpeg') }}" alt="Logo SST" class="max-w-full max-h-full object-contain">
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">SENA • Centro de Formación Agroindustrial La Angostura</p>
                <h1 class="text-lg font-black text-slate-900 leading-tight">Reporte Ejecutivo de Gestión SG-SST</h1>
                <p class="text-[11px] text-slate-600">Consolidado de Actividades, Tipos de Eventos e Inspecciones de Seguridad</p>
            </div>
        </div>
        <div class="text-right text-[10px] text-slate-600 space-y-0.5">
            <p><span class="font-bold text-slate-800">Generado:</span> <span id="sstPrintDate">{{ now()->format('d/m/Y h:i A') }}</span></p>
            <p><span class="font-bold text-slate-800">Responsable:</span> {{ auth()->user()->name ?? 'Administrador SG-SST' }}</p>
            <p><span class="font-bold text-slate-800">Sistema:</span> SG-SST • SENA Empresa</p>
        </div>
    </div>

    <!-- 1. Encabezado del Dashboard Principal -->
    <div class="print:hidden sst-card-animate bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-5 sm:p-6 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner shrink-0">
                <i class="fa-solid fa-chart-line text-xl"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold text-[#62E31D] mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#62E31D] animate-pulse"></span> Panel de Control y Monitoreo SG-SST
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">Dashboard General de Administración</h1>
                <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Indicadores y analítica en tiempo real de actividades, eventos e inspecciones de seguridad.</p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('SST.admin.cronograma.calendario') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-bold shadow-md shadow-[#39A900]/30 transition hover:-translate-y-0.5 border border-[#62E31D]/40">
                <i class="fa-solid fa-calendar-days text-xs"></i> Cronograma
            </a>
            <button type="button" onclick="window.printSSTReport()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition hover:-translate-y-0.5 border border-white/15 cursor-pointer">
                <i class="fa-solid fa-print text-xs"></i> Imprimir Reporte
            </button>
        </div>
    </div>

    <!-- 2. DASHBOARD GRÁFICO: 3 GRÁFICAS DE GESTIÓN SST -->
    <div class="space-y-3.5">
        <div class="print:hidden flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-5 rounded-full bg-[#39A900] inline-block"></span>
                    <span>Métricas y Gráficas de Gestión SST</span>
                </h2>
                <p class="text-xs text-slate-500 font-medium">Análisis visual en tiempo real de actividades, tipos de eventos e inspecciones de seguridad.</p>
            </div>
            <!-- Filtro de Período: Día, Semana, Mes, Año, Todo -->
            <div class="print:hidden flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200/90 shadow-2xs self-start sm:self-auto" id="filtrosPeriodoSST">
                <span class="text-[10px] font-bold text-slate-400 px-2 hidden sm:inline-flex items-center gap-1">
                    <i class="fa-regular fa-calendar text-[#39A900]"></i> Período:
                </span>
                @foreach(['todo' => 'Todo', 'dia' => 'Día', 'semana' => 'Semana', 'mes' => 'Mes', 'anio' => 'Año'] as $pKey => $pLabel)
                    <button type="button"
                            data-periodo="{{ $pKey }}"
                            onclick="window.setPeriodoFilter('{{ $pKey }}')"
                            class="periodo-filter-btn px-2.5 py-1 rounded-lg text-[11px] transition-all duration-200 cursor-pointer {{ ($periodoActivo ?? 'todo') === $pKey ? 'bg-[#001A29] text-white font-extrabold shadow-xs' : 'text-slate-600 font-bold hover:bg-slate-100 hover:text-slate-900' }}">
                        {{ $pLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="sst-print-grid grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch">

            <!-- GRÁFICA 1: ACTIVIDADES SST (BARRAS 3D CON FILTRO GENERAL / INDIVIDUAL) -->
            <div class="sst-print-card sst-card-animate sst-card-delay-1 bg-white rounded-2xl border border-slate-200/90 border-t-4 border-t-teal-500 shadow-sm p-5 flex flex-col gap-3.5 hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3 min-h-[56px]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-50 to-emerald-50 text-teal-600 flex items-center justify-center font-bold text-base shrink-0 border border-teal-200/70 shadow-2xs">
                            <i class="fa-solid fa-person-running"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-extrabold text-slate-900 truncate">Actividades SST</h3>
                            <p id="actSubtituloFiltro" class="text-[11px] text-slate-400 font-semibold truncate">Vista General</p>
                        </div>
                    </div>
                    <span id="actBadgeCumplimiento" class="px-2.5 py-1 rounded-full text-[10px] font-black bg-teal-50 text-teal-700 border border-teal-200 whitespace-nowrap shadow-2xs shrink-0">
                        {{ $actividadesStats['cumplimiento_pct'] }}% Cumplimiento
                    </span>
                </div>

                <!-- Pestañas interactivas: General + Cada Actividad Individual -->
                <div id="filtrosActividadesSST" class="print:hidden flex flex-wrap items-center justify-between gap-1 bg-slate-100/90 p-1 rounded-xl border border-slate-200/70">
                    <button type="button" data-act-filter="general" onclick="window.setActividadFilter('general')" class="act-filter-btn px-2 py-1 rounded-lg text-[10px] font-extrabold bg-[#001A29] text-white shadow-xs transition-all duration-200 cursor-pointer whitespace-nowrap">
                        General
                    </button>
                    @foreach(array_keys($actividadesStats['por_tipo'] ?? []) as $tipoAct)
                        <button type="button" data-act-filter="{{ $tipoAct }}" onclick="window.setActividadFilter({{ json_encode($tipoAct) }})" class="act-filter-btn px-2 py-1 rounded-lg text-[10px] font-bold text-slate-600 hover:text-slate-900 hover:bg-white/70 transition-all duration-200 cursor-pointer whitespace-nowrap">
                            {{ $tipoAct }}
                        </button>
                    @endforeach
                </div>

                <!-- Mini KPIs compactos y estilizados (texto arriba, número + ícono abajo sin chocarse) -->
                <div class="grid grid-cols-3 gap-2">
                    <div class="sst-kpi-tile px-2.5 py-2 rounded-xl bg-gradient-to-br from-emerald-50/80 to-white border border-emerald-200/70 shadow-2xs flex flex-col justify-between gap-1">
                        <span class="text-[10px] font-semibold text-emerald-700 leading-none truncate">Realizadas</span>
                        <div class="flex items-center justify-between gap-1">
                            <span id="actCountRealizadas" class="text-base font-black text-emerald-800 leading-none tabular-nums">{{ $actividadesStats['realizadas'] }}</span>
                            <span class="w-5 h-5 rounded-md bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-circle-check text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                    <div class="sst-kpi-tile px-2.5 py-2 rounded-xl bg-gradient-to-br from-amber-50/80 to-white border border-amber-200/70 shadow-2xs flex flex-col justify-between gap-1">
                        <span class="text-[10px] font-semibold text-amber-700 leading-none truncate">Programadas</span>
                        <div class="flex items-center justify-between gap-1">
                            <span id="actCountProgramadas" class="text-base font-black text-amber-800 leading-none tabular-nums">{{ $actividadesStats['programadas'] }}</span>
                            <span class="w-5 h-5 rounded-md bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-clock text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                    <div class="sst-kpi-tile px-2.5 py-2 rounded-xl bg-gradient-to-br from-rose-50/80 to-white border border-rose-200/70 shadow-2xs flex flex-col justify-between gap-1">
                        <span class="text-[10px] font-semibold text-rose-700 leading-none truncate">Canceladas</span>
                        <div class="flex items-center justify-between gap-1">
                            <span id="actCountCanceladas" class="text-base font-black text-rose-800 leading-none tabular-nums">{{ $actividadesStats['canceladas'] }}</span>
                            <span class="w-5 h-5 rounded-md bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-ban text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Fondo profesional del gráfico (altura fija h-60) -->
                <div class="sst-print-canvas-wrap relative h-60 rounded-2xl bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 border border-slate-200/70 p-2.5 shadow-inner flex items-center justify-center mt-auto">
                    <canvas id="chartActividadesSST" class="cursor-pointer"></canvas>
                </div>
            </div>

            <!-- GRÁFICA 2: TIPOS DE EVENTOS (TORTA 3D ANIMADA + LEYENDA CLARA) -->
            <div class="sst-print-card sst-card-animate sst-card-delay-2 bg-white rounded-2xl border border-slate-200/90 border-t-4 border-t-rose-500 shadow-sm p-5 flex flex-col gap-3.5 hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3 min-h-[56px]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-50 to-orange-50 text-rose-600 flex items-center justify-center font-bold text-base shrink-0 border border-rose-200/70 shadow-2xs">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-extrabold text-slate-900 truncate">Tipos de Eventos</h3>
                            <p class="text-[11px] text-slate-400 font-semibold truncate">Incidentes, Accidentes y Riesgos</p>
                        </div>
                    </div>
                    <span id="evBadgeTotal" class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap shadow-2xs shrink-0">
                        {{ $eventosStats['total'] }} Registrados
                    </span>
                </div>

                <!-- Mini KPIs ejecutivos uniformes -->
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="sst-kpi-tile p-2.5 rounded-xl bg-gradient-to-br from-emerald-50/90 to-white border border-emerald-200/80 shadow-2xs flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10.5px] font-semibold text-emerald-700 block">Eventos Activos</span>
                            <span id="evCountActivos" data-count-target="{{ $eventosStats['activos'] }}" class="sst-count-up text-xl font-black text-slate-900 leading-tight tabular-nums">{{ $eventosStats['activos'] }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#39A900] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-dot text-xs"></i>
                        </div>
                    </div>
                    <div class="sst-kpi-tile p-2.5 rounded-xl bg-gradient-to-br from-slate-100/80 to-white border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10.5px] font-semibold text-slate-600 block">Categorías BD</span>
                            <span id="evCountCategorias" data-count-target="{{ count($eventosStats['por_categoria']) }}" class="sst-count-up text-xl font-black text-slate-800 leading-tight tabular-nums">{{ count($eventosStats['por_categoria']) }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-xl bg-slate-200/70 text-[#001A29] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-layer-group text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Fondo profesional de Torta 3D -->
                <div class="sst-print-canvas-wrap relative h-52 rounded-2xl bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 border border-slate-200/70 p-2 shadow-inner flex items-center justify-center">
                    <canvas id="chartEventosSST" class="w-full h-full cursor-pointer"></canvas>
                    <div id="tooltipEventos3D" class="pointer-events-none hidden absolute z-20 px-3 py-2 rounded-xl bg-[#001A29] text-white text-xs shadow-xl border border-white/10 whitespace-nowrap"></div>
                </div>

                <!-- Leyenda en 2 filas exactas -->
                <div id="leyendaEventosSST" class="flex flex-wrap items-center justify-center gap-1 pt-1 border-t border-slate-100 mt-auto">
                </div>
            </div>

            <!-- GRÁFICA 3: INSPECCIONES DE SEGURIDAD (TORTA 3D ESCALONADA) -->
            <div class="sst-print-card sst-card-animate sst-card-delay-3 bg-white rounded-2xl border border-slate-200/90 border-t-4 border-t-purple-500 shadow-sm p-5 flex flex-col gap-3.5 hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-start justify-between gap-1.5 border-b border-slate-100 pb-3 min-h-[56px]">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-50 to-indigo-50 text-purple-600 flex items-center justify-center font-bold text-sm shrink-0 border border-purple-200/70 shadow-2xs">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[13px] font-extrabold text-slate-900 leading-tight">Inspecciones de Seguridad</h3>
                            <p class="text-[10.5px] text-slate-400 font-semibold leading-tight mt-0.5">Control de Condiciones y Hallazgos</p>
                        </div>
                    </div>
                    <span id="inspBadgeEfectividad" class="px-2 py-0.5 rounded-full text-[9.5px] font-black bg-purple-50 text-purple-700 border border-purple-200 whitespace-nowrap shadow-2xs shrink-0">
                        {{ $inspeccionesStats['efectividad_pct'] }}% Atendidas
                    </span>
                </div>

                <!-- Mini KPIs ejecutivos uniformes (sin duplicar abajo) -->
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="sst-kpi-tile p-2.5 rounded-xl bg-gradient-to-br from-emerald-50/90 to-white border border-emerald-200/80 shadow-2xs flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10.5px] font-semibold text-emerald-700 block">Atendidas</span>
                            <span id="inspCountRealizadas" data-count-target="{{ $inspeccionesStats['realizadas'] }}" class="sst-count-up text-xl font-black text-emerald-700 leading-tight tabular-nums">{{ $inspeccionesStats['realizadas'] }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-check text-xs"></i>
                        </div>
                    </div>
                    <div class="sst-kpi-tile p-2.5 rounded-xl bg-gradient-to-br from-amber-50/90 to-white border border-amber-200/80 shadow-2xs flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10.5px] font-semibold text-amber-700 block">Pendientes</span>
                            <span id="inspCountPendientes" data-count-target="{{ $inspeccionesStats['pendientes'] }}" class="sst-count-up text-xl font-black text-amber-700 leading-tight tabular-nums">{{ $inspeccionesStats['pendientes'] }}</span>
                        </div>
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-hourglass-half text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Fondo profesional del gráfico 3D escalonado -->
                <div class="sst-print-canvas-wrap relative h-52 rounded-2xl bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 border border-slate-200/70 p-2 shadow-inner flex items-center justify-center">
                    <canvas id="chartInspeccionesSST" class="w-full h-full cursor-pointer"></canvas>
                    <div id="tooltipInspecciones3D" class="pointer-events-none hidden absolute z-20 px-3 py-2 rounded-xl bg-[#001A29] text-white text-xs shadow-xl border border-white/10 whitespace-nowrap"></div>
                </div>

                <!-- Leyenda clara de Inspecciones (o mensaje cuando no hay registros) -->
                <div id="leyendaInspeccionesSST" class="flex items-center justify-center gap-3 pt-1 border-t border-slate-100 text-[11px] font-bold text-slate-600 mt-auto">
                </div>
            </div>

        </div>
    </div>

    <!-- Pie de firma exclusivo para Impresión / PDF -->
    <div class="hidden print:grid grid-cols-2 gap-12 pt-8 mt-6 border-t border-slate-200 text-center text-[11px] text-slate-600">
        <div class="pt-6">
            <div class="border-t border-slate-400 w-64 mx-auto pt-1.5 font-bold text-slate-800">Responsable SG-SST</div>
            <p class="text-[10px] text-slate-500">SENA Empresa • La Angostura</p>
        </div>
        <div class="pt-6">
            <div class="border-t border-slate-400 w-64 mx-auto pt-1.5 font-bold text-slate-800">Vo. Bo. Coordinación / Dirección</div>
            <p class="text-[10px] text-slate-500">Control y Seguimiento</p>
        </div>
    </div>

</div>

<script>
    var dataActividades = @json($actividadesStats);
    var dataEventos = @json($eventosStats);
    var dataInspecciones = @json($inspeccionesStats);
    window.currentActividadFilter = 'general';

    window.animateCounter = function(el, targetVal, duration = 550) {
        if (!el) return;
        const startVal = Number(el.textContent.replace(/[^\d.-]/g, '')) || 0;
        const endVal = Number(targetVal) || 0;
        if (startVal === endVal) {
            el.textContent = endVal;
            return;
        }
        const startTime = performance.now();
        function step(now) {
            const p = Math.min(1, (now - startTime) / duration);
            const ease = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(startVal + (endVal - startVal) * ease);
            if (p < 1) requestAnimationFrame(step);
            else el.textContent = endVal;
        }
        requestAnimationFrame(step);
    };

    window.renderActividad3DChart = function(filterKey) {
        const canvasAct = document.getElementById('chartActividadesSST');
        if (!canvasAct || typeof Chart === 'undefined') return;

        if (window.sstCharts && window.sstCharts.actividades) {
            window.sstCharts.actividades.destroy();
            window.sstCharts.actividades = null;
        }

        const subEl = document.getElementById('actSubtituloFiltro');
        const badgeEl = document.getElementById('actBadgeCumplimiento');
        const realEl = document.getElementById('actCountRealizadas');
        const progEl = document.getElementById('actCountProgramadas');
        const cancEl = document.getElementById('actCountCanceladas');

        const isGeneral = !filterKey || filterKey === 'general';
        const porTipoEstado = dataActividades.por_tipo_estado || {};

        let labelsAct = [];
        let datasetAct = [];
        let palettesAct = [];
        let hasAct = false;

        if (isGeneral) {
            const tiposKeys = Object.keys(dataActividades.por_tipo || {});
            const tiposVals = Object.values(dataActividades.por_tipo || {});
            hasAct = tiposKeys.length > 0;

            labelsAct = hasAct ? tiposKeys : ['Sin actividades'];
            datasetAct = hasAct ? tiposVals.map(Number) : [0];

            const barActPalettes = [
                { front: '#0d9488', top: '#2dd4bf', side: '#0f766e' },
                { front: '#f59e0b', top: '#fbbf24', side: '#b45309' },
                { front: '#6366f1', top: '#818cf8', side: '#4338ca' },
                { front: '#39A900', top: '#62E31D', side: '#236b00' },
                { front: '#0ea5e9', top: '#38bdf8', side: '#0369a1' },
                { front: '#ec4899', top: '#f472b6', side: '#be185d' }
            ];
            palettesAct = hasAct
                ? labelsAct.map((_, i) => barActPalettes[i % barActPalettes.length])
                : [{ front: '#cbd5e1', top: '#e2e8f0', side: '#94a3b8' }];

            if (subEl) subEl.textContent = 'Vista General';
            if (badgeEl) badgeEl.textContent = `${dataActividades.cumplimiento_pct || 0}% Cumplimiento`;
            window.animateCounter(realEl, dataActividades.realizadas || 0);
            window.animateCounter(progEl, dataActividades.programadas || 0);
            window.animateCounter(cancEl, dataActividades.canceladas || 0);
        } else {
            const st = porTipoEstado[filterKey] || { total: 0, realizadas: 0, programadas: 0, canceladas: 0 };
            hasAct = (st.realizadas + st.programadas + st.canceladas) > 0;
            labelsAct = ['Realizadas', 'Programadas', 'Canceladas'];
            datasetAct = [Number(st.realizadas || 0), Number(st.programadas || 0), Number(st.canceladas || 0)];
            palettesAct = [
                { front: '#10b981', top: '#34d399', side: '#047857' },
                { front: '#f59e0b', top: '#fbbf24', side: '#b45309' },
                { front: '#f43f5e', top: '#fb7185', side: '#be123c' }
            ];

            const pctInd = st.total > 0 ? Math.round((st.realizadas / st.total) * 1000) / 10 : 0;
            if (subEl) subEl.textContent = `Detalle • ${filterKey}`;
            if (badgeEl) badgeEl.textContent = `${pctInd}% Cumplimiento`;
            window.animateCounter(realEl, st.realizadas || 0);
            window.animateCounter(progEl, st.programadas || 0);
            window.animateCounter(cancEl, st.canceladas || 0);
        }

        const totalActSum = datasetAct.reduce((a, b) => a + b, 0);

        const sst3dBarPlugin = {
            id: 'sst3dBarPlugin',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                const meta = chart.getDatasetMeta(0);
                if (!meta || !meta.data) return;

                meta.data.forEach((bar, index) => {
                    const val = Number(chart.data.datasets[0].data[index] || 0);
                    const pal = palettesAct[index] || palettesAct[0];
                    const w = Math.min(34, bar.width * 0.72);
                    const x = bar.x - w / 2;
                    const y = bar.y;
                    const base = bar.base;
                    const h = Math.max(0, base - y);
                    const d = Math.min(11, Math.max(6, w * 0.32));
                    const dy = d * 0.65;

                    ctx.save();

                    if (h > 1) {
                        ctx.fillStyle = 'rgba(15, 23, 42, 0.08)';
                        ctx.beginPath();
                        ctx.moveTo(x + 2, base + 2);
                        ctx.lineTo(x + w + d + 2, base - dy + 2);
                        ctx.lineTo(x + w + d + 2, base - dy + 5);
                        ctx.lineTo(x + 2, base + 5);
                        ctx.closePath();
                        ctx.fill();

                        const grad = ctx.createLinearGradient(x, y, x, base);
                        grad.addColorStop(0, pal.front);
                        grad.addColorStop(1, pal.side);
                        ctx.fillStyle = grad;
                        ctx.fillRect(x, y, w, h);

                        ctx.fillStyle = pal.top;
                        ctx.beginPath();
                        ctx.moveTo(x, y);
                        ctx.lineTo(x + d, y - dy);
                        ctx.lineTo(x + w + d, y - dy);
                        ctx.lineTo(x + w, y);
                        ctx.closePath();
                        ctx.fill();

                        ctx.fillStyle = pal.side;
                        ctx.beginPath();
                        ctx.moveTo(x + w, y);
                        ctx.lineTo(x + w + d, y - dy);
                        ctx.lineTo(x + w + d, base - dy);
                        ctx.lineTo(x + w, base);
                        ctx.closePath();
                        ctx.fill();
                    }

                    if (hasAct && val > 0) {
                        const pct = totalActSum > 0 ? Math.round((val / totalActSum) * 100) : 0;
                        ctx.fillStyle = '#0f172a';
                        ctx.font = "800 11px 'Plus Jakarta Sans', sans-serif";
                        ctx.textAlign = 'center';
                        ctx.fillText(`${val} (${pct}%)`, bar.x + d * 0.35, y - dy - 6);
                    }

                    ctx.restore();
                });
            }
        };

        window.sstCharts.actividades = new Chart(canvasAct.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labelsAct,
                datasets: [{
                    label: 'Total',
                    data: datasetAct,
                    backgroundColor: 'rgba(0,0,0,0)',
                    borderColor: 'rgba(0,0,0,0)',
                    hoverBackgroundColor: 'rgba(0,0,0,0)',
                    maxBarThickness: 42
                }]
            },
            plugins: [sst3dBarPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: function(event, elements) {
                    if (isGeneral && elements && elements.length > 0 && hasAct) {
                        const clickedLabel = labelsAct[elements[0].index];
                        if (clickedLabel && porTipoEstado[clickedLabel]) {
                            window.setActividadFilter(clickedLabel);
                        }
                    }
                },
                layout: {
                    padding: { top: 22, right: 12 }
                },
                animation: {
                    duration: 950,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#001A29',
                        titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '700' },
                        bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: Math.max(1, ...datasetAct) + Math.max(1, Math.ceil(Math.max(...datasetAct) * 0.15)),
                        ticks: {
                            maxTicksLimit: 6,
                            precision: 0,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' },
                            color: '#64748b'
                        },
                        grid: { color: '#e2e8f0' }
                    },
                    x: {
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '700' },
                            color: '#334155'
                        },
                        grid: { display: false }
                    }
                }
            }
        });
    };

    window.setActividadFilter = function(filterKey) {
        window.currentActividadFilter = filterKey;
        document.querySelectorAll('.act-filter-btn').forEach(btn => {
            const isTarget = btn.getAttribute('data-act-filter') === filterKey;
            if (isTarget) {
                btn.classList.add('bg-[#001A29]', 'text-white', 'font-extrabold', 'shadow-xs');
                btn.classList.remove('text-slate-600', 'font-bold', 'hover:text-slate-900', 'hover:bg-white/70');
            } else {
                btn.classList.remove('bg-[#001A29]', 'text-white', 'font-extrabold', 'shadow-xs');
                btn.classList.add('text-slate-600', 'font-bold', 'hover:text-slate-900', 'hover:bg-white/70');
            }
        });
        window.renderActividad3DChart(filterKey);
    };

    window.initSSTCharts = function() {
        if (typeof Chart === 'undefined') {
            setTimeout(window.initSSTCharts, 100);
            return;
        }

        window.sstCharts = window.sstCharts || {};
        ['actividades', 'eventos', 'inspecciones'].forEach(key => {
            if (window.sstCharts[key]) {
                window.sstCharts[key].destroy();
                window.sstCharts[key] = null;
            }
        });

        // Animar contadores iniciales
        document.querySelectorAll('.sst-count-up').forEach(el => {
            const target = Number(el.getAttribute('data-count-target') || 0);
            el.textContent = '0';
            window.animateCounter(el, target, 750);
        });

        // 1. Actividades SST (General o por actividad)
        window.renderActividad3DChart(window.currentActividadFilter || 'general');

        // 2. Gráfica de Tipos de Eventos (TORTA 3D isométrica animada e interactiva)
        const canvasEv = document.getElementById('chartEventosSST');
        const legendEvEl = document.getElementById('leyendaEventosSST');
        const tooltipEvEl = document.getElementById('tooltipEventos3D');
        if (canvasEv) {
            canvasEv.onmousemove = null;
            canvasEv.onmouseleave = null;
            if (tooltipEvEl) tooltipEvEl.classList.add('hidden');

            const evEntries = Object.entries(dataEventos.por_categoria || {});
            const hasEvents = evEntries.length > 0;
            const labelsEv = hasEvents ? evEntries.map(([k]) => k) : ['Sin eventos'];
            const datasetEv = hasEvents ? evEntries.map(([, v]) => Number(v)) : [1];
            const totalEvSum = hasEvents ? datasetEv.reduce((a, b) => a + b, 0) : 0;

            const pie3dPalettes = [
                { top: '#ef4444', side: '#b91c1c' },
                { top: '#f97316', side: '#c2410c' },
                { top: '#e11d48', side: '#9f1239' },
                { top: '#8b5cf6', side: '#5b21b6' },
                { top: '#06b6d4', side: '#0e7490' },
                { top: '#39A900', side: '#236b00' },
                { top: '#64748b', side: '#334155' }
            ];
            const palettesEv = hasEvents
                ? labelsEv.map((_, i) => pie3dPalettes[i % pie3dPalettes.length])
                : [{ top: '#e2e8f0', side: '#cbd5e1' }];

            const shortLabelMap = {
                'Accidentes de Trabajo': 'Accidentes',
                'Incidentes Laborales': 'Incidentes',
                'Factores de Riesgo': 'Riesgos',
                'Actos Inseguros': 'Actos Inseguros',
                'Condiciones Inseguras': 'Cond. Inseguras',
                'Lesiones': 'Lesiones',
                'Emergencias / Simulacros': 'Emergencias'
            };

            if (legendEvEl) {
                legendEvEl.innerHTML = hasEvents
                    ? labelsEv.map((label, i) => {
                        const shortLabel = shortLabelMap[label] || label;
                        return `
                            <div data-slice="${i}" title="${label}: ${datasetEv[i]}" class="sst-ev-legend-item inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-slate-50/90 hover:bg-slate-100 border border-slate-200/70 text-[9.5px] transition cursor-pointer">
                                <span class="w-2 h-2 rounded-xs shrink-0" style="background-color: ${palettesEv[i].top};"></span>
                                <span class="font-bold text-slate-700 whitespace-nowrap">${shortLabel}</span>
                            </div>
                        `;
                    }).join('')
                    : '<div class="text-center text-[11px] font-semibold text-slate-400 py-1 animate-pulse">Sin eventos registrados en este período</div>';
            }

            const sum = datasetEv.reduce((a, b) => a + b, 0) || 1;
            let cursorAngle = -Math.PI / 2;
            const slices = datasetEv.map((val, idx) => {
                const sweep = (val / sum) * Math.PI * 2;
                const s = {
                    index: idx,
                    label: labelsEv[idx],
                    val: val,
                    pct: totalEvSum > 0 ? ((val / totalEvSum) * 100).toFixed(1) : '0.0',
                    start: cursorAngle,
                    end: cursorAngle + sweep,
                    mid: cursorAngle + sweep / 2,
                    color: palettesEv[idx],
                    explode: 0
                };
                cursorAngle += sweep;
                return s;
            });

            let hoveredIndex = -1;
            let rafId = null;
            const startTime = performance.now();
            const animDuration = 1100;

            function draw3dPie(now) {
                const rect = canvasEv.getBoundingClientRect();
                const dpr = window.devicePixelRatio || 1;
                const width = Math.max(220, rect.width || 300);
                const height = Math.max(160, rect.height || 176);

                if (canvasEv.width !== Math.round(width * dpr) || canvasEv.height !== Math.round(height * dpr)) {
                    canvasEv.width = Math.round(width * dpr);
                    canvasEv.height = Math.round(height * dpr);
                }

                const ctx = canvasEv.getContext('2d');
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, width, height);

                const elapsed = now - startTime;
                const rawT = Math.min(1, elapsed / animDuration);
                const animProgress = 1 - Math.pow(1 - rawT, 3);

                const cx = width / 2;
                const cy = height / 2 - 8;
                const rx = Math.min(width * 0.39, height * 0.58);
                const ry = rx * 0.58;
                const depth = 20;
                const maxAngle = -Math.PI / 2 + animProgress * Math.PI * 2;

                let needsMoreFrames = rawT < 1;
                slices.forEach(s => {
                    const target = s.index === hoveredIndex ? 9 : 0;
                    if (Math.abs(target - s.explode) > 0.2) {
                        s.explode += (target - s.explode) * 0.22;
                        needsMoreFrames = true;
                    } else {
                        s.explode = target;
                    }
                });

                ctx.save();
                ctx.fillStyle = 'rgba(15, 23, 42, 0.09)';
                ctx.beginPath();
                ctx.ellipse(cx, cy + depth + 6, rx * 0.96, ry * 0.96, 0, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();

                const visibleSlices = slices
                    .filter(s => s.start < maxAngle)
                    .map(s => ({
                        ...s,
                        drawEnd: Math.min(s.end, maxAngle),
                        order: Math.sin((s.start + Math.min(s.end, maxAngle)) / 2)
                    }))
                    .sort((a, b) => a.order - b.order);

                visibleSlices.forEach(s => {
                    const ox = Math.cos(s.mid) * s.explode;
                    const oy = Math.sin(s.mid) * s.explode * 0.58;
                    const sx = cx + ox;
                    const sy = cy + oy;
                    const steps = Math.max(12, Math.ceil((s.drawEnd - s.start) * 24));

                    ctx.beginPath();
                    for (let i = 0; i <= steps; i++) {
                        const a = s.start + ((s.drawEnd - s.start) * i) / steps;
                        const px = sx + Math.cos(a) * rx;
                        const py = sy + Math.sin(a) * ry;
                        if (i === 0) ctx.moveTo(px, py);
                        else ctx.lineTo(px, py);
                    }
                    for (let i = steps; i >= 0; i--) {
                        const a = s.start + ((s.drawEnd - s.start) * i) / steps;
                        const px = sx + Math.cos(a) * rx;
                        const py = sy + Math.sin(a) * ry + depth;
                        ctx.lineTo(px, py);
                    }
                    ctx.closePath();
                    ctx.fillStyle = s.color.side;
                    ctx.fill();

                    ctx.beginPath();
                    ctx.moveTo(sx, sy);
                    for (let i = 0; i <= steps; i++) {
                        const a = s.start + ((s.drawEnd - s.start) * i) / steps;
                        ctx.lineTo(sx + Math.cos(a) * rx, sy + Math.sin(a) * ry);
                    }
                    ctx.closePath();
                    ctx.fillStyle = s.color.top;
                    ctx.fill();
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#ffffff';
                    ctx.stroke();
                });

                if (needsMoreFrames) {
                    rafId = requestAnimationFrame(draw3dPie);
                } else {
                    rafId = null;
                }
            }

            function triggerDraw() {
                if (!rafId) {
                    rafId = requestAnimationFrame(draw3dPie);
                }
            }

            canvasEv.onmousemove = function(e) {
                if (!hasEvents) return;
                const rect = canvasEv.getBoundingClientRect();
                const mx = e.clientX - rect.left;
                const my = e.clientY - rect.top;
                const cx = rect.width / 2;
                const cy = rect.height / 2 - 8;
                const rx = Math.min(rect.width * 0.39, rect.height * 0.58);
                const ry = rx * 0.58;

                const dx = (mx - cx) / rx;
                const dy = (my - cy) / ry;
                const dist = Math.sqrt(dx * dx + dy * dy);

                let found = -1;
                if (dist <= 1.12) {
                    let angle = Math.atan2(dy, dx);
                    if (angle < -Math.PI / 2) angle += Math.PI * 2;
                    for (const s of slices) {
                        if (angle >= s.start && angle <= s.end) {
                            found = s.index;
                            break;
                        }
                    }
                }

                if (found !== hoveredIndex) {
                    hoveredIndex = found;
                    triggerDraw();
                }

                if (tooltipEvEl) {
                    if (found !== -1) {
                        const s = slices[found];
                        tooltipEvEl.innerHTML = `<div class="font-extrabold flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm inline-block" style="background:${s.color.top}"></span>${s.label}</div><div class="text-white/80 font-semibold mt-0.5">${s.val} registros (${s.pct}%)</div>`;
                        tooltipEvEl.classList.remove('hidden');
                        tooltipEvEl.style.left = `${Math.min(rect.width - 150, Math.max(8, mx + 12))}px`;
                        tooltipEvEl.style.top = `${Math.max(8, my - 46)}px`;
                    } else {
                        tooltipEvEl.classList.add('hidden');
                    }
                }
            };

            canvasEv.onmouseleave = function() {
                hoveredIndex = -1;
                if (tooltipEvEl) tooltipEvEl.classList.add('hidden');
                triggerDraw();
            };

            if (legendEvEl && hasEvents) {
                legendEvEl.querySelectorAll('.sst-ev-legend-item').forEach(el => {
                    el.onmouseenter = () => {
                        hoveredIndex = Number(el.dataset.slice);
                        triggerDraw();
                    };
                    el.onmouseleave = () => {
                        hoveredIndex = -1;
                        triggerDraw();
                    };
                });
            }

            window.sstCharts.eventos = {
                destroy() {
                    if (rafId) cancelAnimationFrame(rafId);
                },
                resize() {
                    triggerDraw();
                }
            };

            triggerDraw();
        }

        // 3. Gráfica de Inspecciones SST (Torta 3D escalonada con callouts contenidos)
        const canvasInsp = document.getElementById('chartInspeccionesSST');
        const tooltipInspEl = document.getElementById('tooltipInspecciones3D');
        const legendInspEl = document.getElementById('leyendaInspeccionesSST');
        if (canvasInsp) {
            canvasInsp.onmousemove = null;
            canvasInsp.onmouseleave = null;
            if (tooltipInspEl) tooltipInspEl.classList.add('hidden');
            document.querySelectorAll('[data-insp-slice]').forEach(el => {
                el.onmouseenter = null;
                el.onmouseleave = null;
            });

            const realizadas = Number(dataInspecciones.realizadas || 0);
            const pendientes = Number(dataInspecciones.pendientes || 0);
            const total = realizadas + pendientes;
            const hasInsp = total > 0;

            if (legendInspEl) {
                legendInspEl.innerHTML = hasInsp
                    ? `
                        <span data-insp-slice="0" class="sst-insp-legend-item inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50/90 hover:bg-emerald-50 border border-slate-200/70 transition cursor-pointer">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#10b981]"></span>
                            <span>Atendidas (${realizadas})</span>
                        </span>
                        <span data-insp-slice="1" class="sst-insp-legend-item inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50/90 hover:bg-amber-50 border border-slate-200/70 transition cursor-pointer">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#f59e0b]"></span>
                            <span>Pendientes (${pendientes})</span>
                        </span>
                    `
                    : '<div class="text-center text-[11px] font-semibold text-slate-400 py-1 animate-pulse">Sin inspecciones registradas en este período</div>';
            }

            const inspSlicesRaw = hasInsp
                ? [
                    { label: 'Atendidas', val: realizadas, top: '#10b981', side: '#047857', depth: 24 },
                    { label: 'Pendientes', val: pendientes, top: '#f59e0b', side: '#b45309', depth: 16 }
                ].filter(s => s.val > 0)
                : [{ label: 'Sin inspecciones', val: 1, top: '#e2e8f0', side: '#cbd5e1', depth: 15 }];

            const sumInsp = inspSlicesRaw.reduce((a, b) => a + b.val, 0) || 1;
            let curInspAngle = -Math.PI * 0.45;
            const inspSlices = inspSlicesRaw.map((item, idx) => {
                const sweep = (item.val / sumInsp) * Math.PI * 2;
                const s = {
                    index: idx,
                    label: item.label,
                    val: item.val,
                    pct: hasInsp ? Math.round((item.val / sumInsp) * 100) : 0,
                    start: curInspAngle,
                    end: curInspAngle + sweep,
                    mid: curInspAngle + sweep / 2,
                    top: item.top,
                    side: item.side,
                    targetDepth: item.depth,
                    explode: 0
                };
                curInspAngle += sweep;
                return s;
            });

            let hoveredInsp = -1;
            let rafInspId = null;
            const startInsp = performance.now();
            const durInsp = 1200;

            function drawInsp3D(now) {
                const rect = canvasInsp.getBoundingClientRect();
                const dpr = window.devicePixelRatio || 1;
                const width = Math.max(220, rect.width || 300);
                const height = Math.max(170, rect.height || 192);

                if (canvasInsp.width !== Math.round(width * dpr) || canvasInsp.height !== Math.round(height * dpr)) {
                    canvasInsp.width = Math.round(width * dpr);
                    canvasInsp.height = Math.round(height * dpr);
                }

                const ctx = canvasInsp.getContext('2d');
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, width, height);

                const elapsed = now - startInsp;
                const rawT = Math.min(1, elapsed / durInsp);
                const ease = 1 - Math.pow(1 - rawT, 3);
                const depthScale = Math.min(1, Math.max(0, (rawT - 0.15) / 0.85));
                const labelAlpha = Math.min(1, Math.max(0, (rawT - 0.55) / 0.45));

                const cx = width / 2;
                const cy = height / 2;
                const rx = Math.min(width * 0.23, height * 0.40);
                const ry = rx * 0.6;
                const maxAngle = -Math.PI * 0.45 + ease * Math.PI * 2;

                let needsMore = rawT < 1;
                inspSlices.forEach(s => {
                    const target = s.index === hoveredInsp ? 8 : 0;
                    if (Math.abs(target - s.explode) > 0.2) {
                        s.explode += (target - s.explode) * 0.22;
                        needsMore = true;
                    } else {
                        s.explode = target;
                    }
                });

                ctx.save();
                ctx.fillStyle = 'rgba(15, 23, 42, 0.08)';
                ctx.beginPath();
                ctx.ellipse(cx, cy + 25 * depthScale, rx * 0.98, ry * 0.98, 0, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();

                const visible = inspSlices
                    .filter(s => s.start < maxAngle)
                    .map(s => ({
                        ...s,
                        drawEnd: Math.min(s.end, maxAngle),
                        order: Math.sin((s.start + Math.min(s.end, maxAngle)) / 2)
                    }))
                    .sort((a, b) => a.order - b.order);

                visible.forEach(s => {
                    const ox = Math.cos(s.mid) * s.explode;
                    const oy = Math.sin(s.mid) * s.explode * 0.6;
                    const sx = cx + ox;
                    const sy = cy + oy - (s.targetDepth - 16) * 0.35 * depthScale;
                    const curDepth = s.targetDepth * depthScale;
                    const steps = Math.max(14, Math.ceil((s.drawEnd - s.start) * 26));

                    ctx.beginPath();
                    for (let i = 0; i <= steps; i++) {
                        const a = s.start + ((s.drawEnd - s.start) * i) / steps;
                        const px = sx + Math.cos(a) * rx;
                        const py = sy + Math.sin(a) * ry;
                        if (i === 0) ctx.moveTo(px, py);
                        else ctx.lineTo(px, py);
                    }
                    for (let i = steps; i >= 0; i--) {
                        const a = s.start + ((s.drawEnd - s.start) * i) / steps;
                        const px = sx + Math.cos(a) * rx;
                        const py = sy + Math.sin(a) * ry + curDepth;
                        ctx.lineTo(px, py);
                    }
                    ctx.closePath();
                    ctx.fillStyle = s.side;
                    ctx.fill();

                    ctx.beginPath();
                    ctx.moveTo(sx, sy);
                    for (let i = 0; i <= steps; i++) {
                        const a = s.start + ((s.drawEnd - s.start) * i) / steps;
                        ctx.lineTo(sx + Math.cos(a) * rx, sy + Math.sin(a) * ry);
                    }
                    ctx.closePath();
                    ctx.fillStyle = s.top;
                    ctx.fill();
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = '#ffffff';
                    ctx.stroke();

                    // Callouts siempre contenidos dentro del canvas
                    if (hasInsp && labelAlpha > 0.02) {
                        ctx.save();
                        ctx.globalAlpha = labelAlpha;
                        const anchorX = sx + Math.cos(s.mid) * (rx * 0.65);
                        const anchorY = sy + Math.sin(s.mid) * (ry * 0.65);
                        const dirX = Math.cos(s.mid) >= 0 ? 1 : -1;
                        const elbowX = sx + Math.cos(s.mid) * (rx + 10);
                        const elbowY = Math.max(18, Math.min(height - 16, sy + Math.sin(s.mid) * (ry + 8) - 6));
                        const endX = dirX > 0
                            ? Math.min(width - 42, elbowX + 16)
                            : Math.max(42, elbowX - 16);

                        ctx.strokeStyle = '#334155';
                        ctx.lineWidth = 1.5;
                        ctx.setLineDash([3, 3]);
                        ctx.beginPath();
                        ctx.moveTo(anchorX, anchorY);
                        ctx.lineTo(elbowX, elbowY);
                        ctx.lineTo(endX, elbowY);
                        ctx.stroke();
                        ctx.setLineDash([]);

                        ctx.fillStyle = '#0f172a';
                        ctx.beginPath();
                        ctx.arc(anchorX, anchorY, 2.8, 0, Math.PI * 2);
                        ctx.fill();

                        ctx.fillStyle = '#0f172a';
                        ctx.font = "800 12px 'Plus Jakarta Sans', sans-serif";
                        ctx.textAlign = dirX > 0 ? 'left' : 'right';
                        ctx.fillText(`${s.pct}%`, endX + dirX * 4, elbowY + 4);
                        ctx.restore();
                    }
                });

                if (needsMore) {
                    rafInspId = requestAnimationFrame(drawInsp3D);
                } else {
                    rafInspId = null;
                }
            }

            function triggerInspDraw() {
                if (!rafInspId) {
                    rafInspId = requestAnimationFrame(drawInsp3D);
                }
            }

            canvasInsp.onmousemove = function(e) {
                if (!hasInsp) return;
                const rect = canvasInsp.getBoundingClientRect();
                const mx = e.clientX - rect.left;
                const my = e.clientY - rect.top;
                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const rx = Math.min(rect.width * 0.23, rect.height * 0.40);
                const ry = rx * 0.6;

                const dx = (mx - cx) / rx;
                const dy = (my - cy) / ry;
                const dist = Math.sqrt(dx * dx + dy * dy);

                let found = -1;
                if (dist <= 1.2) {
                    let angle = Math.atan2(dy, dx);
                    if (angle < -Math.PI * 0.45) angle += Math.PI * 2;
                    for (const s of inspSlices) {
                        if (angle >= s.start && angle <= s.end) {
                            found = s.index;
                            break;
                        }
                    }
                }

                if (found !== hoveredInsp) {
                    hoveredInsp = found;
                    triggerInspDraw();
                }

                if (tooltipInspEl) {
                    if (found !== -1) {
                        const s = inspSlices[found];
                        tooltipInspEl.innerHTML = `<div class="font-extrabold flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm inline-block" style="background:${s.top}"></span>${s.label}</div><div class="text-white/80 font-semibold mt-0.5">${s.val} inspecciones (${s.pct}%)</div>`;
                        tooltipInspEl.classList.remove('hidden');
                        tooltipInspEl.style.left = `${Math.min(rect.width - 150, Math.max(8, mx + 12))}px`;
                        tooltipInspEl.style.top = `${Math.max(8, my - 46)}px`;
                    } else {
                        tooltipInspEl.classList.add('hidden');
                    }
                }
            };

            canvasInsp.onmouseleave = function() {
                hoveredInsp = -1;
                if (tooltipInspEl) tooltipInspEl.classList.add('hidden');
                triggerInspDraw();
            };

            if (hasInsp) {
                document.querySelectorAll('[data-insp-slice]').forEach(el => {
                    const targetLabel = Number(el.dataset.inspSlice) === 0 ? 'Atendidas' : 'Pendientes';
                    const matched = inspSlices.find(s => s.label === targetLabel);
                    if (!matched) return;
                    el.onmouseenter = () => {
                        hoveredInsp = matched.index;
                        triggerInspDraw();
                    };
                    el.onmouseleave = () => {
                        hoveredInsp = -1;
                        triggerInspDraw();
                    };
                });
            }

            window.sstCharts.inspecciones = {
                destroy() {
                    if (rafInspId) cancelAnimationFrame(rafInspId);
                },
                resize() {
                    triggerInspDraw();
                }
            };

            triggerInspDraw();
        }
    }

    window.setPeriodoFilter = async function(periodo) {
        document.querySelectorAll('.periodo-filter-btn').forEach(btn => {
            const isTarget = btn.getAttribute('data-periodo') === periodo;
            if (isTarget) {
                btn.classList.add('bg-[#001A29]', 'text-white', 'font-extrabold', 'shadow-xs');
                btn.classList.remove('text-slate-600', 'font-bold', 'hover:bg-slate-100', 'hover:text-slate-900');
            } else {
                btn.classList.remove('bg-[#001A29]', 'text-white', 'font-extrabold', 'shadow-xs');
                btn.classList.add('text-slate-600', 'font-bold', 'hover:bg-slate-100', 'hover:text-slate-900');
            }
        });

        try {
            const url = new URL("{{ route('SST.admin.dashboard') }}", window.location.origin);
            url.searchParams.set('periodo', periodo);
            url.searchParams.set('ajax', '1');

            const resp = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!resp.ok) return;
            const json = await resp.json();

            dataActividades = json.actividadesStats;
            dataEventos = json.eventosStats;
            dataInspecciones = json.inspeccionesStats;

            // Actualizar filtros de actividades por si cambia el conjunto de tipos
            const filtrosActEl = document.getElementById('filtrosActividadesSST');
            if (filtrosActEl) {
                const tipos = Object.keys(dataActividades.por_tipo || {});
                filtrosActEl.innerHTML = `<button type="button" data-act-filter="general" onclick="window.setActividadFilter('general')" class="act-filter-btn px-2 py-1 rounded-lg text-[10px] font-extrabold bg-[#001A29] text-white shadow-xs transition-all duration-200 cursor-pointer whitespace-nowrap">General</button>`
                    + tipos.map(t => `<button type="button" data-act-filter="${t}" onclick='window.setActividadFilter(${JSON.stringify(t)})' class="act-filter-btn px-2 py-1 rounded-lg text-[10px] font-bold text-slate-600 hover:text-slate-900 hover:bg-white/70 transition-all duration-200 cursor-pointer whitespace-nowrap">${t}</button>`).join('');
            }
            window.currentActividadFilter = 'general';

            // Actualizar KPIs de Eventos e Inspecciones con animación y sincronizar data-count-target
            const evBadge = document.getElementById('evBadgeTotal');
            if (evBadge) evBadge.textContent = `${dataEventos.total || 0} Registrados`;
            const evActEl = document.getElementById('evCountActivos');
            const evCatEl = document.getElementById('evCountCategorias');
            if (evActEl) evActEl.setAttribute('data-count-target', dataEventos.activos || 0);
            if (evCatEl) evCatEl.setAttribute('data-count-target', Object.keys(dataEventos.por_categoria || {}).length);

            const inspBadge = document.getElementById('inspBadgeEfectividad');
            if (inspBadge) inspBadge.textContent = `${dataInspecciones.efectividad_pct || 0}% Atendidas`;
            const inspRealEl = document.getElementById('inspCountRealizadas');
            const inspPendEl = document.getElementById('inspCountPendientes');
            if (inspRealEl) inspRealEl.setAttribute('data-count-target', dataInspecciones.realizadas || 0);
            if (inspPendEl) inspPendEl.setAttribute('data-count-target', dataInspecciones.pendientes || 0);

            window.initSSTCharts();
        } catch (err) {
            console.error(err);
        }
    };

    // Función de impresión limpia con actualización de fecha y gráficas
    window.printSSTReport = function() {
        const dateEl = document.getElementById('sstPrintDate');
        if (dateEl) {
            dateEl.textContent = new Date().toLocaleString('es-CO', {
                day: '2-digit', month: '2-digit', year: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });
        }
        if (window.sstCharts) {
            Object.values(window.sstCharts).forEach(chart => {
                if (chart && typeof chart.resize === 'function') {
                    chart.resize();
                }
            });
        }
        setTimeout(() => window.print(), 120);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.initSSTCharts);
    } else {
        setTimeout(window.initSSTCharts, 50);
    }
</script>
@endsection
