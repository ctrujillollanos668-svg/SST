@php
    $sstLayout = (auth()->check() && (auth()->user()->hasSuperAdmin() || (auth()->user()->roles && auth()->user()->roles->contains('slug', 'sst.admin'))))
        ? 'sst::components.layouts.admin'
        : 'sst::components.layouts.aprendiz';
@endphp
@extends($sstLayout)

@section('title', 'Control de Asistencias • SG-SST')

@section('content')
<style>
    /* Ocultar flecha nativa negra ÚNICAMENTE de inputs con datalist */
    input[list]:not([type="date"]):not([type="datetime-local"])::-webkit-calendar-picker-indicator {
        display: none !important;
        -webkit-appearance: none !important;
        opacity: 0 !important;
        width: 0 !important;
        height: 0 !important;
    }
</style>
<div class="space-y-6 max-w-7xl mx-auto">

    
    @include('sst::components.validation-alerts')
<!-- 1. Encabezado de la Sección (Estilo Dirección Ejecutivo) -->
    <div class="bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-6 sm:p-7 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner shrink-0 text-2xl">
                <i class="fa-solid fa-clipboard-user"></i>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-[#62E31D] text-xs font-bold mb-1 border border-white/15">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#62E31D] animate-pulse"></span> Control Central de Asistencia
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Historial de <span class="text-[#62E31D]">Asistencias SST</span></h1>
                <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Control unificado y planillas de participación en Charlas, Pausas Activas y Sensibilización.</p>
            </div>
        </div>

        <!-- Etiquetas decorativas de actividades SST -->
        <div class="flex items-center gap-2 flex-wrap select-none">
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200 shadow-2xs cursor-default">
                <i class="fa-solid fa-comments text-[11px]"></i>
                <span>Charlas</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 text-[#2d8500] text-xs font-bold border border-emerald-200 shadow-2xs cursor-default">
                <i class="fa-solid fa-person-running text-[11px]"></i>
                <span>Pausas Activas</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-purple-50 text-purple-700 text-xs font-bold border border-purple-200 shadow-2xs cursor-default">
                <i class="fa-solid fa-bullhorn text-[11px]"></i>
                <span>Sensibilización</span>
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-2xs">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-sm shrink-0">
                <i class="fa-solid fa-check"></i>
            </span>
            <p class="text-xs sm:text-sm font-bold">{{ session('success') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-xs font-bold cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    @endif

    <!-- 2. KPIs y Métricas Consolidadas -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Tarjeta 1: Total Asistencias -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Asistencias Realizadas</span>
                <span class="text-2xl sm:text-3xl font-black text-slate-800">{{ $stats['total_realizadas'] }}</span>
                <span class="text-[10px] text-emerald-600 font-bold block mt-0.5">Jornadas completadas</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
        </div>

        <!-- Tarjeta 2: Total Aprendices Asistentes -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Aprendices Asistentes</span>
                <span class="text-2xl sm:text-3xl font-black text-slate-800">{{ $stats['total_asistentes'] }}</span>
                <span class="text-[10px] text-blue-600 font-bold block mt-0.5">Asistencias acumuladas</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Tarjeta 3: Charlas y Pausas Activas -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Charlas / Pausas</span>
                <div class="flex items-center gap-2">
                    <span class="text-lg sm:text-xl font-black text-blue-600">{{ $stats['charlas_count'] }} <span class="text-xs text-slate-400 font-medium">charlas</span></span>
                    <span class="text-slate-300">|</span>
                    <span class="text-lg sm:text-xl font-black text-[#39A900]">{{ $stats['pausas_count'] }} <span class="text-xs text-slate-400 font-medium">pausas</span></span>
                </div>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Con asistencia tomada</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-chart-pie"></i>
            </div>
        </div>

        <!-- Tarjeta 4: Fichas Formativas Impactadas -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Fichas Impactadas</span>
                <span class="text-2xl sm:text-3xl font-black text-purple-700">{{ $stats['fichas_impactadas'] }}</span>
                <span class="text-[10px] text-purple-500 font-bold block mt-0.5">Grupos convocados</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-users-rectangle"></i>
            </div>
        </div>
    </div>

    <!-- 3. Barra de Búsqueda y Filtros -->
    @php
        $asistenciaIndexUrl = request()->routeIs('SST.admin.*')
            ? route('SST.admin.asistencia.index')
            : route('SST.aprendiz.asistencia.index');
    @endphp
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/80 shadow-xs">
        <form method="GET" action="{{ $asistenciaIndexUrl }}" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Buscador de texto -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por tema, ficha, instructor..." class="w-full pl-9 pr-3.5 py-2 text-xs font-medium text-slate-700 bg-slate-50 rounded-2xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition">
                </div>

                <!-- Filtro Tipo de Actividad -->
                <div>
                    <select name="tipo_actividad" class="w-full px-3.5 py-2 text-xs font-semibold text-slate-700 bg-slate-50 rounded-2xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] cursor-pointer transition">
                        <option value="todos" {{ request('tipo_actividad') == 'todos' || !request('tipo_actividad') ? 'selected' : '' }}>Todas las Actividades</option>
                        <option value="Charla" {{ request('tipo_actividad') == 'Charla' ? 'selected' : '' }}>Charlas de Seguridad</option>
                        <option value="Pausa Activa" {{ request('tipo_actividad') == 'Pausa Activa' ? 'selected' : '' }}>Pausas Activas</option>
                        <option value="Sensibilización" {{ request('tipo_actividad') == 'Sensibilización' ? 'selected' : '' }}>Jornadas de Sensibilización</option>
                    </select>
                </div>

                <!-- Filtro Ficha Formativa -->
                <div class="relative">
                    <input type="text" 
                           name="ficha" 
                           list="lista_fichas_filtro_asistencias" 
                           value="{{ request('ficha') }}" 
                           placeholder="Filtrar por ficha o programa..." 
                           autocomplete="off"
                           onclick="this.showPicker ? this.showPicker() : null"
                           class="w-full pl-3.5 pr-8 py-2 text-xs font-semibold text-slate-700 bg-slate-50 rounded-2xl border border-slate-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-slate-400">
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </span>
                    <datalist id="lista_fichas_filtro_asistencias">
                        @if(isset($cursos) && count($cursos) > 0)
                            @foreach($cursos as $c)
                                <option value="{{ $c->code }}">{{ $c->code }} - {{ $c->program->name ?? '' }}</option>
                            @endforeach
                        @endif
                    </datalist>
                </div>

                <!-- Botones Aplicar y Limpiar -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-2xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-bold shadow-xs hover:shadow-md transition cursor-pointer flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-filter text-[11px]"></i>
                        <span>Filtrar</span>
                    </button>
                    @if(request()->hasAny(['search', 'tipo_actividad', 'ficha', 'estado', 'fecha_desde', 'fecha_hasta']))
                    <a href="{{ $asistenciaIndexUrl }}" class="py-2 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition flex items-center justify-center" title="Limpiar filtros">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- 4. Listado Consolidado de Asistencias Registradas -->
    @if(isset($asistencias) && $asistencias->count() > 0)
        <div class="grid grid-cols-1 gap-3.5">
            @foreach($asistencias as $item)
                @php
                    $esCharla = $item->tipo_actividad === 'Charla';
                    $esPausa = $item->tipo_actividad === 'Pausa Activa';
                    $esSensib = $item->tipo_actividad === 'Sensibilización';

                    $colorTema = $esCharla ? 'blue' : ($esPausa ? 'emerald' : 'purple');
                    $iconoTema = $esCharla ? 'fa-comments' : ($esPausa ? 'fa-person-running' : 'fa-bullhorn');

                    $payload = base64_encode(json_encode([
                        'id_actividad' => $item->id_actividad,
                        'tipo_actividad' => $item->tipo_actividad,
                        'titulo' => $item->titulo,
                        'descripcion' => $item->descripcion ?? $item->actividad_a_realizar,
                        'fecha' => $item->fecha,
                        'hora_inicio' => $item->hora_inicio,
                        'hora_fin' => $item->hora_fin,
                        'lugar' => $item->lugar,
                        'instructor' => $item->instructor,
                        'responsable' => $item->responsable,
                        'ficha_programa' => $item->ficha_programa,
                        'numero_asistentes' => $item->numero_asistentes,
                        'participantes' => $item->participantes,
                        'lista_planilla' => $item->lista_planilla ?? [],
                        'observaciones' => $item->observaciones,
                        'estado' => $item->estado
                    ]));
                @endphp

                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 group hover:border-slate-300">
                    
                    <!-- Columna Izquierda: Ícono del Tipo y Título -->
                    <div class="flex items-start sm:items-center gap-3.5 flex-1 min-w-0">
                        <div class="w-12 h-12 rounded-2xl bg-{{ $colorTema }}-50 text-{{ $colorTema }}-600 border border-{{ $colorTema }}-100 flex items-center justify-center text-xl shrink-0 group-hover:scale-105 transition-transform shadow-2xs">
                            <i class="fa-solid {{ $iconoTema }}"></i>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-{{ $colorTema }}-100 text-{{ $colorTema }}-800 border border-{{ $colorTema }}-200/60 uppercase tracking-wider">
                                    {{ $item->tipo_actividad }}
                                </span>

                                @if($item->estado === 'Realizada')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Asistencia Registrada
                                    </span>
                                @elseif($item->estado === 'Cancelada')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Cancelada
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Programada
                                    </span>
                                @endif

                                <span class="text-[11px] font-bold text-slate-500 flex items-center gap-1">
                                    <i class="fa-regular fa-calendar text-[10px] text-slate-400"></i>
                                    {{ \Carbon\Carbon::parse($item->fecha)->translatedFormat('d M, Y') }}
                                </span>
                            </div>

                            <h3 class="font-extrabold text-sm sm:text-base text-slate-900 group-hover:text-{{ $colorTema }}-600 transition truncate">
                                {{ $item->titulo }}
                            </h3>

                            <div class="flex items-center gap-3 text-xs text-slate-500 flex-wrap mt-1">
                                @if($item->ficha_programa)
                                <span class="inline-flex items-center gap-1.5 text-slate-600 font-semibold truncate max-w-xs" title="{{ $item->ficha_programa }}">
                                    <i class="fa-solid fa-users-rectangle text-{{ $colorTema }}-500 text-[11px]"></i>
                                    {{ $item->ficha_programa }}
                                </span>
                                @endif

                                @if($item->instructor)
                                <span class="inline-flex items-center gap-1 text-slate-500">
                                    <i class="fa-solid fa-chalkboard-user text-slate-400 text-[10px]"></i>
                                    {{ $item->instructor }}
                                </span>
                                @endif

                                @if($item->lugar)
                                <span class="inline-flex items-center gap-1 text-slate-400 text-[11px]">
                                    <i class="fa-solid fa-location-dot text-slate-400 text-[10px]"></i>
                                    {{ $item->lugar }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Conteo Asistentes y Botón Ver Planilla -->
                    <div class="flex items-center justify-between md:justify-end gap-3 shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <div class="text-left md:text-right">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-100/90 text-slate-800 font-extrabold text-xs">
                                <i class="fa-solid fa-user-check text-emerald-600"></i>
                                <span>{{ (int) $item->numero_asistentes }} Asistentes</span>
                            </div>
                            <span class="text-[10px] text-slate-400 block mt-0.5">Participación confirmada</span>
                        </div>

                        <button type="button" 
                                onclick="openPlanillaModal('{{ $payload }}')" 
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs hover:shadow-md transition cursor-pointer">
                            <i class="fa-solid fa-file-invoice text-xs text-[#39A900]"></i>
                            <span>Ver Planilla</span>
                        </button>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="pt-4">
            {{ $asistencias->links('sst::components.pagination') }}
        </div>
    @else
        <!-- Estado Vacío -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center flex flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-[#39A900] flex items-center justify-center text-2xl mb-3 shadow-2xs">
                <i class="fa-solid fa-clipboard-user"></i>
            </div>
            <h3 class="font-extrabold text-slate-800 text-base">No hay registros de asistencia</h3>
            <p class="text-xs text-slate-400 mt-1 max-w-sm">No se encontraron actividades con asistencia registrada bajo los filtros seleccionados.</p>
        </div>
    @endif

</div>

<!-- Modal Planilla Oficial de Asistencia SST -->
<div id="modalPlanillaOverlay" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 hidden opacity-0 transition-opacity duration-200" onclick="closePlanillaModal()">
    <div id="modalPlanillaBox" class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-2xl w-full max-h-[92vh] flex flex-col transform transition-transform duration-200 scale-95 overflow-hidden" onclick="event.stopPropagation()">
        
        <!-- Header del Modal Planilla -->
        <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/50 text-[#39A900] border border-emerald-200/80 flex items-center justify-center text-xl shadow-2xs shrink-0">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-extrabold text-base sm:text-lg text-slate-900 tracking-tight leading-tight">Planilla de Asistencia SST</h3>
                        <span id="modalPlanillaTipoBadge" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase"></span>
                    </div>
                    <p class="text-[11px] font-semibold text-slate-400">Control oficial de llamado a lista y autocuidado laboral</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <button type="button" onclick="imprimirPlanilla()" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#2d8500] text-xs font-bold transition flex items-center gap-1.5 cursor-pointer" title="Imprimir Planilla">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span class="hidden sm:inline">Imprimir</span>
                </button>
                <button type="button" onclick="closePlanillaModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xs transition cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Contenido de la Planilla -->
        <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1 printable-area bg-white" id="areaImpresionPlanilla">
            
            <!-- 1. Encabezado Suave Tipo Planilla Moderna -->
            <div class="rounded-2xl bg-[#fdf7f2] border border-[#f5e6d8] p-5 flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#e07a5f]">Planilla Oficial SG-SST • SENA Empresa</span>
                    </div>
                    <h2 class="font-black text-[#1e293b] text-lg sm:text-2xl tracking-tight leading-snug" id="modalPlanillaTitulo"></h2>
                    <p class="text-xs text-slate-500 font-medium mt-1" id="modalPlanillaDescripcion"></p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-[10px] font-bold text-slate-400 tracking-widest block uppercase">Fecha</span>
                    <strong class="text-xs sm:text-sm text-[#1e293b] font-extrabold block mt-0.5" id="modalPlanillaFecha"></strong>
                    <span class="text-[11px] text-slate-500 font-medium block mt-0.5" id="modalPlanillaHorario"></span>
                </div>
            </div>

            <!-- 2. Tres Tarjetas Pastel (01, 02, 03) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 print:grid-cols-3 gap-3 text-xs">
                <div class="p-3.5 rounded-xl bg-[#f1effa] border border-[#e2ddf7]">
                    <span class="text-[10px] font-extrabold text-[#475569] tracking-wider block uppercase mb-1.5">01. Ficha / Programa</span>
                    <strong class="text-[#1e293b] font-bold leading-snug block" id="modalPlanillaFicha"></strong>
                </div>
                <div class="p-3.5 rounded-xl bg-[#e8f5ee] border border-[#cdebd9]">
                    <span class="text-[10px] font-extrabold text-[#475569] tracking-wider block uppercase mb-1.5">02. Instructora a Cargo</span>
                    <span class="text-[#1e293b] font-bold leading-snug block" id="modalPlanillaInstructor"></span>
                </div>
                <div class="p-3.5 rounded-xl bg-[#fef6ec] border border-[#f9e5cc]">
                    <span class="text-[10px] font-extrabold text-[#475569] tracking-wider block uppercase mb-1.5">03. Encargada &amp; Total</span>
                    <span class="text-[#1e293b] font-bold block truncate" id="modalPlanillaResponsable"></span>
                    <strong class="text-[11px] text-[#059669] font-extrabold block mt-0.5" id="modalPlanillaTotalAsistentes"></strong>
                </div>
            </div>

            <!-- 3. Tabla Formal Estilo Checklist Limpio (OK | Aprendiz Presente | Estado / Firma) -->
            <div class="space-y-2">
                <div class="flex items-center justify-between px-1">
                    <span class="text-[11px] font-extrabold text-slate-700 uppercase tracking-wider">Listado de Aprendices Presentes</span>
                    <span class="text-[11px] text-slate-400 font-semibold" id="modalPlanillaSubtituloLista"></span>
                </div>

                <div id="modalPlanillaListaWrapper" class="max-h-64 overflow-y-auto rounded-xl border border-slate-200/80 bg-white">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-[#1e293b] text-white sticky top-0 z-10">
                            <tr>
                                <th class="py-2.5 px-3 text-[11px] font-extrabold uppercase tracking-wider w-16 text-center">OK</th>
                                <th class="py-2.5 px-3 text-[11px] font-extrabold uppercase tracking-wider">Aprendiz Presente</th>
                                <th class="py-2.5 px-3 text-[11px] font-extrabold uppercase tracking-wider w-36 text-right">Asistencia</th>
                            </tr>
                        </thead>
                        <tbody id="modalPlanillaListaAprendices" class="divide-y divide-slate-200/70">
                            <!-- Se inyecta dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Observaciones Registradas -->
            <div id="modalPlanillaObsContainer" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1 hidden">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Observaciones y Acuerdos:</span>
                <p class="text-xs text-slate-700 italic leading-relaxed" id="modalPlanillaObservaciones"></p>
            </div>

        </div>

        <!-- Footer del Modal Planilla -->
        <div id="modalPlanillaFooter" class="p-4 sm:p-5 border-t border-slate-100 flex items-center justify-between bg-slate-50/70 shrink-0">
            <span class="text-[11px] text-slate-400 font-medium">Sistema de Gestión de Seguridad y Salud en el Trabajo SENA</span>
            <button type="button" onclick="closePlanillaModal()" class="px-5 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-2xs cursor-pointer">
                Cerrar Planilla
            </button>
        </div>

        <!-- Pie de firma exclusivo para Impresión / PDF -->
        <div class="hidden print:grid grid-cols-2 gap-10 pt-8 pb-2 px-6 mt-4 border-t border-slate-200 text-center text-[11px] text-slate-600">
            <div class="pt-6">
                <div class="border-t border-slate-400 w-56 mx-auto pt-1.5 font-bold text-slate-800">Instructor(a) / Responsable</div>
                <p class="text-[10px] text-slate-500">SENA • SG-SST</p>
            </div>
            <div class="pt-6">
                <div class="border-t border-slate-400 w-56 mx-auto pt-1.5 font-bold text-slate-800">Encargado(a) SG-SST</div>
                <p class="text-[10px] text-slate-500">Control de Asistencia</p>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function formatFechaHumana(fechaStr) {
        if (!fechaStr) return 'Fecha por confirmar';
        try {
            const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
            const p = fechaStr.split('-');
            if (p.length === 3) {
                const dia = parseInt(p[2], 10);
                const mes = meses[parseInt(p[1], 10) - 1];
                const anio = p[0];
                return `${dia} de ${mes} de ${anio}`;
            }
        } catch(e) {}
        return fechaStr;
    }

    function formatHoraHumana(horaStr) {
        if (!horaStr) return '';
        try {
            const partes = horaStr.split(':');
            if (partes.length >= 2) {
                let horas = parseInt(partes[0], 10);
                const minutos = partes[1];
                const ampm = horas >= 12 ? 'PM' : 'AM';
                horas = horas % 12;
                horas = horas ? horas : 12;
                const horasStr = horas < 10 ? '0' + horas : horas;
                return `${horasStr}:${minutos} ${ampm}`;
            }
        } catch(e) {}
        return horaStr;
    }

    function toggleModal(id, show) {
        const overlay = document.getElementById(id);
        if (!overlay) return;
        const box = overlay.querySelector('div');
        if (show) {
            overlay.classList.remove('hidden');
            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
                if (box) { box.classList.remove('scale-95'); box.classList.add('scale-100'); }
            });
        } else {
            overlay.classList.add('opacity-0');
            if (box) { box.classList.remove('scale-100'); box.classList.add('scale-95'); }
            setTimeout(() => overlay.classList.add('hidden'), 200);
        }
    }

    function openPlanillaModal(payloadBase64) {
        try {
            const binary = atob(payloadBase64);
            const bytes = Uint8Array.from(binary, c => c.charCodeAt(0));
            const data = JSON.parse(new TextDecoder('utf-8').decode(bytes));
            
            document.getElementById('modalPlanillaTitulo').textContent = data.titulo || 'Actividad SST';
            document.getElementById('modalPlanillaDescripcion').textContent = data.descripcion || 'Registro oficial de asistencia preventiva.';
            document.getElementById('modalPlanillaFecha').textContent = formatFechaHumana(data.fecha);
            
            const hIni = formatHoraHumana(data.hora_inicio);
            const hFin = formatHoraHumana(data.hora_fin);
            document.getElementById('modalPlanillaHorario').textContent = hIni ? (hFin ? `${hIni} – ${hFin}` : hIni) : '';

            // Badge de Tipo
            const badgeTipo = document.getElementById('modalPlanillaTipoBadge');
            badgeTipo.textContent = data.tipo_actividad;
            if (data.tipo_actividad === 'Charla') {
                badgeTipo.className = 'px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-blue-100 text-blue-800';
            } else if (data.tipo_actividad === 'Pausa Activa') {
                badgeTipo.className = 'px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800';
            } else {
                badgeTipo.className = 'px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-purple-100 text-purple-800';
            }

            // Datos Ficha Técnica
            document.getElementById('modalPlanillaFicha').textContent = data.ficha_programa || 'General / Sin ficha';
            document.getElementById('modalPlanillaInstructor').textContent = data.instructor || 'Equipo SST';
            document.getElementById('modalPlanillaResponsable').textContent = data.responsable || 'Aprendiz SST';

            const numAsistentes = (data.numero_asistentes !== null && data.numero_asistentes !== undefined) ? parseInt(data.numero_asistentes, 10) : 0;

            // Listado de Aprendices (presentes + no asistentes si hay ficha SICA)
            const listaCont = document.getElementById('modalPlanillaListaAprendices');
            let listaPlanilla = Array.isArray(data.lista_planilla) ? data.lista_planilla : [];

            if (listaPlanilla.length === 0) {
                const participantesRaw = (data.participantes || '').trim();
                if (participantesRaw) {
                    listaPlanilla = participantesRaw
                        .split(/\r?\n|,/)
                        .map(l => l.trim())
                        .filter(l => l.length > 0)
                        .map(nombre => ({ nombre, asistio: true }));
                }
            }

            const totalPresentes = listaPlanilla.length > 0
                ? listaPlanilla.filter(item => item.asistio).length
                : numAsistentes;
            const totalAusentes = listaPlanilla.filter(item => !item.asistio).length;

            document.getElementById('modalPlanillaTotalAsistentes').textContent = totalAusentes > 0
                ? `${totalPresentes} Presentes • ${totalAusentes} No asistieron`
                : `${totalPresentes} Aprendices Presentes`;

            if (listaPlanilla.length > 0) {
                let html = '';
                listaPlanilla.forEach((item, index) => {
                    const num = String(index + 1).padStart(2, '0');
                    const asistio = !!item.asistio;
                    const boxClass = asistio
                        ? 'border-[#1e293b] text-[#1e293b] bg-white'
                        : 'border-rose-500 text-rose-600 bg-rose-50';
                    const iconChar = asistio ? '✓' : '✕';
                    const nameClass = asistio ? 'text-[#1e293b]' : 'text-rose-700';
                    const statusHtml = asistio
                        ? '<span class="inline-block border-b border-slate-300/80 pb-1 text-[11px] font-extrabold text-emerald-700 min-w-[82px] text-center">Presente</span>'
                        : '<span class="inline-block border-b border-rose-300/80 pb-1 text-[11px] font-extrabold text-rose-600 min-w-[82px] text-center">No asistió</span>';

                    html += `
                        <tr class="${asistio ? 'hover:bg-slate-50/70' : 'bg-rose-50/35 hover:bg-rose-50/60'}">
                            <td class="py-2.5 px-3 text-center align-middle">
                                <span class="inline-flex items-center justify-center w-4 h-4 border-2 ${boxClass} rounded-[3px] text-[10px] font-black">${iconChar}</span>
                            </td>
                            <td class="py-2.5 px-3 align-middle">
                                <div class="flex items-baseline gap-2 border-b ${asistio ? 'border-slate-300/80' : 'border-rose-200'} pb-1">
                                    <span class="text-[11px] font-extrabold ${asistio ? 'text-slate-400' : 'text-rose-400'} shrink-0">${num}.</span>
                                    <span class="text-xs font-bold ${nameClass}">${item.nombre}</span>
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-right align-middle">
                                ${statusHtml}
                            </td>
                        </tr>
                    `;
                });
                listaCont.innerHTML = html;
                document.getElementById('modalPlanillaSubtituloLista').textContent = totalAusentes > 0
                    ? `${totalPresentes} presentes / ${totalAusentes} ausentes (${listaPlanilla.length} en ficha)`
                    : `${listaPlanilla.length} aprendices en planilla`;
            } else {
                listaCont.innerHTML = `
                    <tr>
                        <td colspan="3" class="p-6 text-center text-xs text-slate-400">
                            <i class="fa-solid fa-clipboard-user text-lg mb-1 block text-slate-300"></i>
                            <span>No se ingresaron nombres individuales para esta asistencia (conteo registrado: ${numAsistentes}).</span>
                        </td>
                    </tr>
                `;
                document.getElementById('modalPlanillaSubtituloLista').textContent = '';
            }

            // Observaciones
            const obsCont = document.getElementById('modalPlanillaObsContainer');
            if (data.observaciones && data.observaciones.trim()) {
                obsCont.classList.remove('hidden');
                document.getElementById('modalPlanillaObservaciones').textContent = data.observaciones;
            } else {
                obsCont.classList.add('hidden');
            }

            toggleModal('modalPlanillaOverlay', true);
        } catch(e) {
        }
    }

    function closePlanillaModal() {
        toggleModal('modalPlanillaOverlay', false);
    }

    function imprimirPlanilla() {
        document.body.classList.add('sst-printing-planilla');
        const cleanup = () => document.body.classList.remove('sst-printing-planilla');
        window.addEventListener('afterprint', cleanup, { once: true });
        setTimeout(() => window.print(), 80);
    }
</script>
@endpush

<style>
@media print {
    @page {
        size: letter portrait;
        margin: 12mm;
    }
    body.sst-printing-planilla #mainContentWrapper > main > *:not(#modalPlanillaOverlay) {
        display: none !important;
    }
    body.sst-printing-planilla #modalPlanillaOverlay {
        position: static !important;
        inset: auto !important;
        display: block !important;
        width: 100% !important;
        height: auto !important;
        max-height: none !important;
        background: #ffffff !important;
        padding: 0 !important;
        opacity: 1 !important;
        overflow: visible !important;
        backdrop-filter: none !important;
    }
    body.sst-printing-planilla #modalPlanillaBox {
        max-width: 100% !important;
        width: 100% !important;
        max-height: none !important;
        height: auto !important;
        display: block !important;
        overflow: visible !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        transform: none !important;
    }
    body.sst-printing-planilla .printable-area {
        max-height: none !important;
        height: auto !important;
        overflow: visible !important;
        padding: 0 !important;
    }
    body.sst-printing-planilla #modalPlanillaListaWrapper {
        max-height: none !important;
        height: auto !important;
        overflow: visible !important;
        border: none !important;
    }
    body.sst-printing-planilla #modalPlanillaListaWrapper table {
        width: 100% !important;
    }
    body.sst-printing-planilla #modalPlanillaListaWrapper thead {
        display: table-header-group !important;
        position: static !important;
    }
    body.sst-printing-planilla #modalPlanillaListaAprendices tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }
    body.sst-printing-planilla #modalPlanillaFooter,
    body.sst-printing-planilla #modalPlanillaOverlay button {
        display: none !important;
    }
}
</style>
