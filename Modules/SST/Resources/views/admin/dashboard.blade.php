@extends('sst::components.layouts.admin')

@section('title', 'Dashboard • SG-SST')

@section('content')
<style>
    @keyframes modalPopIn {
        0% { opacity: 0; transform: scale(0.95) translateY(8px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    .animate-modal-pop {
        animation: modalPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @media print {
        @page {
            size: letter landscape;
            margin: 10mm;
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
            padding: 12px !important;
        }
        .sst-print-canvas-wrap {
            height: 195px !important;
        }
    }
</style>

<div class="space-y-6 max-w-7xl mx-auto">

    <!-- Mensaje Flash -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 flex items-center justify-between shadow-xs animate-in fade-in duration-200">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-check text-sm"></i>
                </span>
                <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    @endif

    <!-- Encabezado Formal Exclusivo para Impresión / PDF -->
    <div class="hidden print:flex items-center justify-between border-b-2 border-[#39A900] pb-3 mb-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#39A900] text-white flex items-center justify-center font-black text-base">
                <i class="fa-solid fa-shield-halved"></i>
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
    <div class="print:hidden bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-6 sm:p-7 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner shrink-0">
                    <i class="fa-solid fa-chart-line text-xl"></i>
                </div>
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold text-[#62E31D] mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#62E31D] animate-pulse"></span> Panel de Control y Monitoreo SG-SST
                    </div>
                    <h1 class="text-2xl font-black text-white tracking-tight">Dashboard General de Administración</h1>
                    <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Indicadores y analítica en tiempo real de actividades, eventos e inspecciones de seguridad.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('SST.admin.cronograma.calendario') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-bold shadow-md shadow-[#39A900]/30 transition border border-[#62E31D]/40">
                <i class="fa-solid fa-calendar-days text-xs"></i> Cronograma
            </a>
            <button type="button" onclick="window.printSSTReport()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition border border-white/15 cursor-pointer">
                <i class="fa-solid fa-print text-xs"></i> Imprimir Reporte
            </button>
        </div>
    </div>

    <!-- 2. DASHBOARD GRÁFICO: 3 GRÁFICAS DE GESTIÓN SST (ACTIVIDADES, EVENTOS, INSPECCIONES) -->
    <div class="space-y-4">
        <div class="print:hidden flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-2.5 h-6 rounded-full bg-emerald-500 inline-block"></span>
                    <span>Métricas y Gráficas de Gestión SST</span>
                </h2>
                <p class="text-xs text-slate-500 font-medium">Análisis visual en tiempo real de actividades, tipos de eventos e inspecciones de seguridad.</p>
            </div>
            <div class="flex items-center gap-2 text-xs font-bold text-slate-600 bg-white px-3 py-1.5 rounded-xl border border-slate-200/80 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Datos sincronizados en vivo</span>
            </div>
        </div>

        <div class="sst-print-grid grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- GRÁFICA 1: ACTIVIDADES SST -->
            <div class="sst-print-card bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between space-y-4 hover:shadow-sm transition">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-base shrink-0 border border-teal-100">
                            <i class="fa-solid fa-person-running"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Actividades SST</h3>
                            <p class="text-[11px] text-slate-400 font-semibold">Pausas, Charlas y Sensibilización</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-teal-50 text-teal-700 border border-teal-200">
                        {{ $actividadesStats['cumplimiento_pct'] }}% Cumplimiento
                    </span>
                </div>

                <!-- Resumen rápido en píldoras -->
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="p-2 rounded-xl bg-emerald-50/70 border border-emerald-100">
                        <span class="text-[10px] font-bold text-emerald-600 block uppercase">Realizadas</span>
                        <span class="text-base font-black text-emerald-700">{{ $actividadesStats['realizadas'] }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-amber-50/70 border border-amber-100">
                        <span class="text-[10px] font-bold text-amber-600 block uppercase">Programadas</span>
                        <span class="text-base font-black text-amber-700">{{ $actividadesStats['programadas'] }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-rose-50/70 border border-rose-100">
                        <span class="text-[10px] font-bold text-rose-600 block uppercase">Canceladas</span>
                        <span class="text-base font-black text-rose-700">{{ $actividadesStats['canceladas'] }}</span>
                    </div>
                </div>

                <!-- Canvas del gráfico -->
                <div class="sst-print-canvas-wrap relative h-64 flex items-center justify-center">
                    <canvas id="chartActividadesSST"></canvas>
                </div>
            </div>

            <!-- GRÁFICA 2: TIPOS DE EVENTOS -->
            <div class="sst-print-card bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between space-y-4 hover:shadow-sm transition">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-base shrink-0 border border-rose-100">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Tipos de Eventos</h3>
                            <p class="text-[11px] text-slate-400 font-semibold">Incidentes, Accidentes y Riesgos</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                        {{ $eventosStats['total'] }} Registrados
                    </span>
                </div>

                <!-- Resumen rápido de estados -->
                <div class="grid grid-cols-2 gap-2 text-center">
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-500 block uppercase">Eventos Activos</span>
                        <span class="text-base font-black text-slate-800">{{ $eventosStats['activos'] }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Categorías en BD</span>
                        <span class="text-base font-black text-slate-700">{{ count($eventosStats['por_categoria']) }}</span>
                    </div>
                </div>

                <!-- Canvas del gráfico -->
                <div class="sst-print-canvas-wrap relative h-64 flex items-center justify-center">
                    <canvas id="chartEventosSST"></canvas>
                </div>
            </div>

            <!-- GRÁFICA 3: INSPECCIONES SST -->
            <div class="sst-print-card bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between space-y-4 hover:shadow-sm transition">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-base shrink-0 border border-purple-100">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Inspecciones de Seguridad</h3>
                            <p class="text-[11px] text-slate-400 font-semibold">Control de Condiciones y Hallazgos</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-purple-50 text-purple-700 border border-purple-200">
                        {{ $inspeccionesStats['efectividad_pct'] }}% Atendidas
                    </span>
                </div>

                <!-- Resumen rápido -->
                <div class="grid grid-cols-2 gap-2 text-center">
                    <div class="p-2 rounded-xl bg-emerald-50/70 border border-emerald-100">
                        <span class="text-[10px] font-bold text-emerald-600 block uppercase">Atendidas / Realizadas</span>
                        <span class="text-base font-black text-emerald-700">{{ $inspeccionesStats['realizadas'] }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-amber-50/70 border border-amber-100">
                        <span class="text-[10px] font-bold text-amber-600 block uppercase">Pendientes</span>
                        <span class="text-base font-black text-amber-700">{{ $inspeccionesStats['pendientes'] }}</span>
                    </div>
                </div>

                <!-- Canvas del gráfico -->
                <div class="sst-print-canvas-wrap relative h-64 flex items-center justify-center">
                    <canvas id="chartInspeccionesSST"></canvas>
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
    // Datos pasados desde el controlador SST
    var dataActividades = @json($actividadesStats);
    var dataEventos = @json($eventosStats);
    var dataInspecciones = @json($inspeccionesStats);

    window.initSSTCharts = function() {
        if (typeof Chart === 'undefined') {
            setTimeout(window.initSSTCharts, 100);
            return;
        }

        // Destruir instancias previas si existen (al navegar en SPA)
        window.sstCharts = window.sstCharts || {};
        ['actividades', 'eventos', 'inspecciones'].forEach(key => {
            if (window.sstCharts[key]) {
                window.sstCharts[key].destroy();
                window.sstCharts[key] = null;
            }
        });

        // 1. Gráfica de Actividades SST (Doughnut por tipo de actividad)
        const canvasAct = document.getElementById('chartActividadesSST');
        if (canvasAct) {
            const tiposKeys = Object.keys(dataActividades.por_tipo || {});
            const tiposVals = Object.values(dataActividades.por_tipo || {});
            
            const labelsAct = tiposKeys.length > 0 ? tiposKeys : ['Sin actividades'];
            const datasetAct = tiposKeys.length > 0 ? tiposVals : [1];
            const colorsAct = tiposKeys.length > 0 
                ? ['#0d9488', '#f59e0b', '#6366f1', '#3b82f6', '#ec4899', '#10b981'] 
                : ['#e2e8f0'];

            window.sstCharts.actividades = new Chart(canvasAct.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: labelsAct,
                    datasets: [{
                        data: datasetAct,
                        backgroundColor: colorsAct,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                boxHeight: 10,
                                padding: 12,
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '700' },
                            bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }

        // 2. Gráfica de Tipos de Eventos (Barras estilizadas)
        const canvasEv = document.getElementById('chartEventosSST');
        if (canvasEv) {
            const evCategories = Object.keys(dataEventos.por_categoria || {});
            const evCounts = Object.values(dataEventos.por_categoria || {});

            const labelsEv = evCategories.length > 0 ? evCategories : ['Sin eventos'];
            const datasetEv = evCategories.length > 0 ? evCounts : [0];
            const barColors = [
                '#ef4444', '#f97316', '#e11d48', '#8b5cf6', '#06b6d4', '#64748b'
            ];

            window.sstCharts.eventos = new Chart(canvasEv.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labelsEv,
                    datasets: [{
                        label: 'Total Reportados',
                        data: datasetEv,
                        backgroundColor: barColors.slice(0, labelsEv.length),
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 36
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '700' },
                            bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 10, weight: '600' },
                                color: '#94a3b8'
                            },
                            grid: { color: '#f1f5f9' },
                            border: { dash: [4, 4] }
                        },
                        x: {
                            ticks: {
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 10, weight: '700' },
                                color: '#475569',
                                callback: function(val, index) {
                                    const text = this.getLabelForValue(val);
                                    return text.length > 14 ? text.substr(0, 12) + '...' : text;
                                }
                            },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // 3. Gráfica de Inspecciones SST (Doughnut Atendidas vs Pendientes)
        const canvasInsp = document.getElementById('chartInspeccionesSST');
        if (canvasInsp) {
            const realizadas = Number(dataInspecciones.realizadas || 0);
            const pendientes = Number(dataInspecciones.pendientes || 0);
            const total = realizadas + pendientes;

            const labelsInsp = total > 0 ? ['Atendidas / Realizadas', 'Pendientes'] : ['Sin inspecciones'];
            const datasetInsp = total > 0 ? [realizadas, pendientes] : [1];
            const colorsInsp = total > 0 ? ['#10b981', '#f59e0b'] : ['#e2e8f0'];

            window.sstCharts.inspecciones = new Chart(canvasInsp.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: labelsInsp,
                    datasets: [{
                        data: datasetInsp,
                        backgroundColor: colorsInsp,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                boxHeight: 10,
                                padding: 12,
                                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '700' },
                            bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }
    }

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

    // Inicializar al cargar o tras SPA mount
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.initSSTCharts);
    } else {
        setTimeout(window.initSSTCharts, 50);
    }
</script>
@endsection
