@extends('sst::components.layouts.admin')

@section('title', 'Historial de Inspecciones SST • Administrador')

@section('content')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<div class="space-y-6 max-w-7xl mx-auto pb-12">

    
    @include('sst::components.validation-alerts')
<!-- Mensaje Flash de Éxito -->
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

    <!-- 1. Encabezado General (Idéntico a Respuesta a Eventos) -->
    <div class="bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-6 sm:p-7 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner shrink-0">
                <i class="fa-solid fa-clipboard-check text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-black text-white tracking-tight">Historial de Inspecciones SST</h1>
                <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Seguimiento en tiempo real a inspecciones realizadas por aprendices, evidencias y hallazgos.</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- BLOQUE PRINCIPAL: INSPECCIONES DE SEGURIDAD REPORTADAS                   -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-2xl border border-slate-200/80 border-l-[6px] border-l-[#39A900] shadow-xs overflow-hidden">
        
        <!-- Header del Bloque -->
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#39A900] flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-magnifying-glass-location"></i>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Inspecciones de Seguridad Realizadas</h2>
                    <p class="text-xs text-slate-400 font-semibold">Reportes de campo generados desde el panel de Aprendiz</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs font-black tracking-widest text-slate-400 uppercase">
                    <span class="text-base text-[#39A900] font-extrabold">{{ $inspecciones->total() }}</span> REGISTROS
                </span>
            </div>
        </div>

        <!-- Barra de Filtros: Buscar, Fecha y Estado -->
        <form method="GET" action="{{ route('SST.admin.inspecciones.historial') }}" id="formFiltrosInspecciones" class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-100 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 flex-1">
                <!-- 1. Buscar -->
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" 
                           id="filtroBuscar" 
                           name="search"
                           oninput="filtrarInspecciones()" 
                           value="{{ request('search') }}"
                           placeholder="Buscar por lugar, responsable, líder o hallazgo..." 
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition font-medium">
                </div>

                <!-- 2. Fecha -->
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-regular fa-calendar text-xs"></i>
                    </span>
                    <input type="date" 
                           id="filtroFecha" 
                           name="fecha"
                           onchange="this.form.submit()" 
                           value="{{ request('fecha') }}"
                           title="Filtrar por fecha de inspección"
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white border border-slate-200 text-slate-700 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition font-medium cursor-pointer">
                </div>

                <!-- 3. Estado -->
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-circle-check text-xs"></i>
                    </span>
                    <select id="filtroEstado" 
                            name="estado"
                            onchange="this.form.submit()" 
                            class="w-full pl-9 pr-3 py-2 text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition cursor-pointer">
                        <option value="todos" {{ request('estado') == 'todos' || !request('estado') ? 'selected' : '' }}>Todos los estados</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente (Requiere Revisión)</option>
                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Proceso (En Ejecución)</option>
                        <option value="con_hallazgos" {{ request('estado') == 'con_hallazgos' ? 'selected' : '' }}>Con Hallazgos (Crítico / No Conforme)</option>
                        <option value="completada" {{ request('estado') == 'completada' ? 'selected' : '' }}>Completada (Cerrada)</option>
                    </select>
                </div>
            </div>

            <!-- 4. Botón Limpiar y Buscar -->
            <div class="flex items-center gap-2 self-end md:self-auto shrink-0">
                <button type="submit" 
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-[#39A900] hover:bg-[#2d8500] rounded-xl transition cursor-pointer shadow-xs">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    <span>Buscar</span>
                </button>
                <a href="{{ route('SST.admin.inspecciones.historial') }}" 
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-slate-600 bg-white hover:bg-slate-100 border border-slate-200/90 rounded-xl transition cursor-pointer shadow-2xs" 
                   title="Limpiar todos los filtros">
                    <i class="fa-solid fa-rotate-left text-xs"></i>
                    <span>Limpiar</span>
                </a>
            </div>
        </form>

        <!-- Tabla de Inspecciones -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse table-auto">
                <thead>
                    <tr class="bg-slate-50/90 border-b border-slate-200/80 text-slate-500 text-[10px] font-bold uppercase tracking-wider">
                        <th class="py-3 px-3 text-center w-8">#</th>
                        <th class="py-3 px-3 whitespace-nowrap"><i class="fa-regular fa-calendar mr-1"></i> FECHA / HORA</th>
                        <th class="py-3 px-3 whitespace-nowrap"><i class="fa-solid fa-location-dot mr-1"></i> LUGAR</th>
                        <th class="py-3 px-3 whitespace-nowrap"><i class="fa-solid fa-list-check mr-1"></i> TIPO INSPECCIÓN</th>
                        <th class="py-3 px-3 whitespace-nowrap"><i class="fa-solid fa-user-check mr-1"></i> RESPONSABLE</th>
                        <th class="py-3 px-3 whitespace-nowrap"><i class="fa-solid fa-user-tie mr-1"></i> LÍDER UNIDAD</th>
                        <th class="py-3 px-3 max-w-[160px]"><i class="fa-regular fa-file-lines mr-1"></i> HALLAZGO / DESCRIPCIÓN</th>
                        <th class="py-3 px-3 text-center whitespace-nowrap"><i class="fa-regular fa-image mr-1"></i> EVIDENCIA</th>
                        <th class="py-3 px-3 text-center whitespace-nowrap"><i class="fa-solid fa-circle-check mr-1"></i> ESTADO</th>
                        <th class="py-3 px-3 text-center whitespace-nowrap"><i class="fa-solid fa-comment-dots mr-1"></i> GESTIÓN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-xs font-medium">
                    @forelse($inspecciones as $index => $insp)
                        @php
                            $obs = json_decode($insp->observaciones, true);
                            if (!is_array($obs)) {
                                $obs = ['descripcion' => $insp->observaciones];
                            }
                            $responsable = $obs['responsable'] ?? ($insp->user ? ($insp->user->name ?? $insp->user->nombres) : 'Aprendiz');
                            $lugarNombre = $insp->lugar ? $insp->lugar->nombre : ($obs['lugar_nombre'] ?? 'Ambiente SENA');
                            $lider = $obs['lider_unidad'] ?? 'Coordinación SST';
                            $desc = $obs['descripcion'] ?? 'Sin descripción';
                            $evidencias = $obs['evidencias'] ?? [];
                            $revision = $obs['revision_admin'] ?? null;
                            $tipo = $insp->tipo_inspeccion ?? 'Inspección';

                            $badgeTipo = match(true) {
                                str_contains(strtolower($tipo), 'acto y condición') => 'bg-purple-50 text-purple-700 border-purple-200',
                                str_contains(strtolower($tipo), 'acto') => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-blue-50 text-blue-700 border-blue-200'
                            };

                            $estadoActual = strtolower($insp->estado ?? 'pendiente');
                            $badgeEstado = match($estadoActual) {
                                'completada' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'en_proceso' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'con_hallazgos' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200'
                            };
                        @endphp
                        <tr class="inspeccion-row hover:bg-slate-50/70 transition-colors"
                            data-fecha="{{ \Carbon\Carbon::parse($insp->fecha_inspeccion)->format('Y-m-d') }}"
                            data-estado="{{ $estadoActual }}"
                            data-search="{{ strtolower($lugarNombre . ' ' . $tipo . ' ' . $responsable . ' ' . $lider . ' ' . $desc) }}">
                            <td class="py-3.5 px-3 text-center font-bold text-slate-400">{{ method_exists($inspecciones, 'firstItem') && $inspecciones->firstItem() ? ($inspecciones->firstItem() + $index) : ($index + 1) }}</td>
                            
                            <!-- 1. Fecha / Hora -->
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="font-bold text-slate-900 block">{{ \Carbon\Carbon::parse($insp->fecha_inspeccion)->format('d/m/Y') }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">{{ $insp->hora_inspeccion ? \Carbon\Carbon::parse($insp->hora_inspeccion)->format('h:i A') : 'N/A' }}</span>
                            </td>

                            <!-- 2. Lugar -->
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-[11px] border border-slate-200/80">
                                    <i class="fa-solid fa-location-dot text-[#39A900] text-[10px]"></i>
                                    {{ $lugarNombre }}
                                </span>
                            </td>

                            <!-- 3. Tipo Inspección -->
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $badgeTipo }}">
                                    {{ $tipo }}
                                </span>
                            </td>

                            <!-- 4. Responsable / Aprendiz -->
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-extrabold text-[10px] shrink-0 border border-slate-200">
                                        {{ strtoupper(substr($responsable, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-slate-800 whitespace-nowrap">{{ $responsable }}</span>
                                </div>
                            </td>

                            <!-- 5. Líder Unidad -->
                            <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">
                                {{ $lider }}
                            </td>

                            <!-- 6. Descripción / Hallazgos -->
                            <td class="py-3.5 px-3 max-w-[160px]">
                                @if(!empty($desc) && $desc !== 'Sin descripción')
                                    <p class="line-clamp-2 text-slate-600 cursor-pointer hover:text-[#2d8500] transition-colors" onclick="showFullDesc(event, {{ json_encode($desc) }})" title="Clic para ver descripción completa">
                                        {{ $desc }}
                                    </p>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Sin observaciones</span>
                                @endif
                            </td>

                            <!-- 7. Evidencias -->
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                @if(is_array($evidencias) && count($evidencias) > 0)
                                    <div class="flex items-center justify-center -space-x-2">
                                        @foreach(array_slice($evidencias, 0, 3) as $fotoIndex => $fotoUrl)
                                            <img src="{{ $fotoUrl }}" onclick="openImageModal({{ json_encode($fotoUrl) }})" class="w-8 h-8 rounded-lg object-cover border-2 border-white shadow-xs cursor-pointer hover:scale-110 hover:z-10 transition-transform" alt="Evidencia">
                                        @endforeach
                                        @if(count($evidencias) > 3)
                                            <span class="w-8 h-8 rounded-lg bg-slate-900 text-white font-bold text-[10px] flex items-center justify-center border-2 border-white shadow-xs">
                                                +{{ count($evidencias) - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Sin fotos</span>
                                @endif
                            </td>

                            <!-- 8. Estado -->
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border capitalize {{ $badgeEstado }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $estadoActual === 'completada' ? 'bg-emerald-500' : ($estadoActual === 'con_hallazgos' ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                                    {{ str_replace('_', ' ', $estadoActual) }}
                                </span>
                            </td>

                            <!-- 9. Gestión -->
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                @if($estadoActual === 'completada')
                                    <button type="button" onclick="openManageModal({{ json_encode($insp) }}, {{ json_encode($obs) }}, true)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-bold text-xs border border-slate-200 shadow-xs transition cursor-pointer hover:scale-105">
                                        <i class="fa-regular fa-eye text-xs text-emerald-600"></i>
                                        <span>Ver detalle</span>
                                    </button>
                                @else
                                    <button type="button" onclick="openManageModal({{ json_encode($insp) }}, {{ json_encode($obs) }}, false)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#064e3b] font-bold text-xs border border-emerald-200/90 shadow-xs transition cursor-pointer hover:scale-105">
                                        <i class="fa-regular fa-comment-dots text-xs"></i>
                                        <span>Gestionar</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400 space-y-2">
                                    <i class="fa-solid fa-folder-open text-3xl text-slate-300"></i>
                                    <p class="text-sm font-semibold text-slate-600">No hay inspecciones registradas por los aprendices aún.</p>
                                    <p class="text-xs text-slate-400">Cuando un aprendiz complete una inspección desde su panel, aparecerá automáticamente aquí en tiempo real.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($inspecciones) && method_exists($inspecciones, 'hasPages') && $inspecciones->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $inspecciones->links('sst::components.pagination') }}
            </div>
        @endif
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: GESTIONAR / DETALLE Y TRAZABILIDAD DE INSPECCIÓN                   -->
<!-- ========================================================================= -->
<div id="modalManage" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden p-4" onclick="if(event.target === this) closeManageModal()">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200/80 w-full max-w-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <!-- Header Oscuro SENA SST -->
        <div class="px-6 py-4 bg-gradient-to-r from-[#0B1726] to-[#13263C] text-white flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-[#39A900]/20 border border-[#39A900]/40 text-[#6EE748] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-clipboard-check text-base"></i>
                </div>
                <div class="min-w-0">
                    <h3 id="modalManageTitle" class="text-sm sm:text-base font-extrabold tracking-tight text-white truncate">Gestión y Seguimiento a Inspección</h3>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        <span id="detailTipoBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold text-[10px] bg-white/10 text-emerald-200 border border-white/15"></span>
                        <span id="detailEstadoBadge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-bold text-[10px] border"></span>
                    </div>
                </div>
            </div>
            <button type="button" onclick="closeManageModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition cursor-pointer shrink-0">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formManageInspeccion" action="" method="POST">
            @csrf
            <div class="p-5 sm:p-6 space-y-4 text-xs max-h-[75vh] overflow-y-auto bg-slate-50/40">
                <!-- 1. Resumen de Datos Clave -->
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-3">
                    <div class="flex items-center gap-2 text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">
                        <i class="fa-solid fa-circle-info text-[#39A900]"></i>
                        <span>Información de la Inspección</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-7 h-7 rounded-lg bg-emerald-50 text-[#39A900] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-semibold text-slate-400 block">Lugar / Ambiente</span>
                                <span id="detailLugar" class="font-bold text-slate-900 break-words"></span>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-7 h-7 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                <i class="fa-regular fa-calendar text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-semibold text-slate-400 block">Fecha y Hora de Registro</span>
                                <span id="detailFecha" class="font-bold text-slate-900"></span>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-emerald-50/50 border border-emerald-100">
                            <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user-check text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-semibold text-emerald-700/80 block">Registrado por</span>
                                <span id="detailRegistradoPor" class="font-extrabold text-slate-900 break-words"></span>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-semibold text-slate-400 block">Responsable del Área</span>
                                <span id="detailResponsable" class="font-bold text-slate-900 break-words"></span>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user-tie text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-semibold text-slate-400 block">Líder de Unidad</span>
                                <span id="detailLider" class="font-bold text-slate-900 break-words"></span>
                            </div>
                        </div>

                        <div id="detailPlazoWrap" class="hidden flex items-start gap-2.5 p-2.5 rounded-xl bg-amber-50/60 border border-amber-200/70">
                            <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                <i class="fa-regular fa-clock text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-semibold text-amber-700 block">Plazo de Seguimiento</span>
                                <span id="detailPlazo" class="font-bold text-amber-900"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Descripción Inicial -->
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-[10.5px] font-bold text-slate-500 block mb-1.5">Descripción del Hallazgo</span>
                        <p id="detailDesc" class="text-slate-700 bg-slate-50/90 p-3 rounded-xl border border-slate-200/70 text-xs leading-relaxed whitespace-pre-line"></p>
                    </div>

                    <!-- Galería de Evidencias Iniciales -->
                    <div id="detailEvidenciasWrap" class="pt-2 border-t border-slate-100 hidden">
                        <span class="text-[10.5px] font-bold text-slate-500 block mb-2">Evidencia Fotográfica Inicial <span class="font-normal text-slate-400">(clic para ampliar)</span></span>
                        <div id="detailEvidenciasGrid" class="flex flex-wrap gap-2.5"></div>
                    </div>
                </div>

                <!-- 2. Trazabilidad de Seguimientos (Pasos) -->
                <div id="detailSeguimientosWrap" class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                            <i class="fa-solid fa-clock-rotate-left text-[#39A900]"></i>
                            <span>Trazabilidad de Seguimientos</span>
                        </span>
                        <span id="detailSeguimientosCount" class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full"></span>
                    </div>
                    <div id="detailSeguimientosList" class="space-y-2.5"></div>
                    <div id="detailSeguimientosEmpty" class="hidden p-3 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-slate-500 text-[11.5px] flex items-center gap-2">
                        <i class="fa-regular fa-circle-check text-slate-400"></i>
                        <span id="detailSeguimientosEmptyText">Sin pasos de seguimiento adicionales.</span>
                    </div>
                </div>

                <!-- 3. Revisión Administrativa Previa -->
                <div id="prevRevisionWrap" class="bg-emerald-50/70 rounded-2xl p-4 border border-emerald-200/80 hidden space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10.5px] font-extrabold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-user-shield text-emerald-600"></i>
                            <span>Respuesta del Administrador SST</span>
                        </span>
                        <span id="prevRevisionMeta" class="text-[10px] font-semibold text-emerald-700"></span>
                    </div>
                    <p id="prevRevisionText" class="text-slate-700 bg-white/90 p-3 rounded-xl border border-emerald-200/70 text-xs leading-relaxed whitespace-pre-line"></p>
                </div>

                <!-- Aviso de solo lectura cuando está cerrada -->
                <div id="manageReadOnlyBanner" class="hidden p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-check text-xs"></i>
                    </div>
                    <div>
                        <span class="font-extrabold block">Inspección Finalizada</span>
                        <span class="text-[11px] font-medium text-emerald-700">Este caso ya fue cerrado y se muestra en modo solo lectura para consulta de trazabilidad.</span>
                    </div>
                </div>

                <!-- Formulario de Atención (solo cuando no está cerrada) -->
                <div id="manageFormFieldsWrap" class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-3">
                    <div class="flex items-center gap-2 text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">
                        <i class="fa-solid fa-pen-to-square text-[#39A900]"></i>
                        <span>Actualizar Gestión Administrativa</span>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Estado de la Inspección *</label>
                        <select name="estado" id="manageEstadoSelect" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-xs font-semibold bg-white">
                            <option value="pendiente">Pendiente (Requiere Revisión)</option>
                            <option value="en_proceso">En Proceso (Medidas en Ejecución)</option>
                            <option value="con_hallazgos">Con Hallazgos (Crítico / No Conforme)</option>
                            <option value="completada">Completada (Cerrada y Conforme)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Medidas Correctivas / Observación del Administrador</label>
                        <textarea name="observacion_admin" id="manageObservacionInput" rows="3" maxlength="1000" placeholder="Escriba las acciones tomadas, compromisos asignados o recomendaciones para este hallazgo..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-xs"></textarea>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 bg-white flex justify-end gap-2.5">
                <button type="button" onclick="closeManageModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200/80 transition cursor-pointer">Cerrar</button>
                <button type="submit" id="btnGuardarManage" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#39A900] hover:bg-[#1e5c00] active:bg-[#1e5c00] text-white shadow-xs transition cursor-pointer inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-check"></i>
                    <span>Guardar Respuesta / Estado</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: VISOR DE IMAGEN EN TAMAÑO COMPLETO                                -->
<!-- ========================================================================= -->
<div id="modalImage" class="fixed inset-0 z-50 bg-slate-900/80 backdrop-blur-sm flex items-center justify-center hidden p-4" onclick="closeImageModal()">
    <div class="relative max-w-3xl max-h-[90vh] p-2" onclick="event.stopPropagation()">
        <button onclick="closeImageModal()" class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-white text-slate-800 flex items-center justify-center shadow-lg font-bold hover:bg-slate-100 transition cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img id="modalImageTarget" src="" class="rounded-2xl max-w-full max-h-[85vh] object-contain shadow-2xl border border-white/20" alt="Evidencia">
    </div>
</div>

<!-- ========================================================================= -->
<!-- POPOVER FLOTANTE PARA DESCRIPCIÓN                                        -->
<!-- ========================================================================= -->
<div id="descPopover" class="fixed z-50 hidden bg-white border border-slate-200 text-slate-800 p-4 rounded-2xl shadow-xl max-w-md text-xs leading-relaxed animate-in fade-in zoom-in duration-150">
    <div class="flex items-center justify-between gap-3 pb-2 mb-2 border-b border-slate-100">
        <span class="font-bold text-slate-900 flex items-center gap-1.5">
            <i class="fa-solid fa-align-left text-[#39A900]"></i> Descripción Completa
        </span>
        <button onclick="closeDescPopover()" class="w-6 h-6 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>
    <p id="descPopoverText" class="text-slate-600 text-xs leading-relaxed"></p>
</div>

<script>
    function showFullDesc(event, text) {
        event.stopPropagation();
        const popover = document.getElementById('descPopover');
        const popoverText = document.getElementById('descPopoverText');
        popoverText.innerText = text;

        const rect = event.currentTarget.getBoundingClientRect();
        let top = rect.bottom + 8;
        let left = rect.left;

        const popoverWidth = 380;
        if (left + popoverWidth > window.innerWidth - 20) {
            left = Math.max(10, window.innerWidth - popoverWidth - 20);
        }

        if (top + 160 > window.innerHeight) {
            top = Math.max(10, rect.top - 160);
        }

        popover.style.top = top + 'px';
        popover.style.left = left + 'px';
        popover.classList.remove('hidden');
    }

    function closeDescPopover() {
        document.getElementById('descPopover').classList.add('hidden');
    }

    document.addEventListener('click', function (e) {
        const popover = document.getElementById('descPopover');
        if (popover && !popover.contains(e.target)) {
            popover.classList.add('hidden');
        }
    });

    function openImageModal(url) {
        document.getElementById('modalImageTarget').src = url;
        document.getElementById('modalImage').classList.remove('hidden');
    }

    function closeImageModal() {
        document.getElementById('modalImage').classList.add('hidden');
    }

    function formatFechaLegible(fechaStr, horaStr) {
        let out = fechaStr || 'Sin fecha';
        if (fechaStr && /^\d{4}-\d{2}-\d{2}/.test(fechaStr)) {
            const p = fechaStr.slice(0, 10).split('-');
            out = `${p[2]}/${p[1]}/${p[0]}`;
        }
        if (horaStr) {
            const hm = horaStr.match(/^(\d{1,2}):(\d{2})/);
            if (hm) {
                let h = parseInt(hm[1], 10);
                const m = hm[2];
                const ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12 || 12;
                out += ` • ${h}:${m} ${ampm}`;
            } else {
                out += ` • ${horaStr}`;
            }
        }
        return out;
    }

    function openManageModal(insp, obs, readOnly = false) {
        const form = document.getElementById('formManageInspeccion');
        form.action = "{{ url('Sst/admin/inspecciones/historial') }}/" + insp.id_inspeccion + "/atender";

        document.getElementById('modalManageTitle').innerText = readOnly
            ? 'Detalle y Trazabilidad de Inspección'
            : 'Gestión y Seguimiento a Inspección';

        document.getElementById('detailTipoBadge').innerText = insp.tipo_inspeccion || 'Inspección';

        const estadoActual = String(insp.estado || 'pendiente').toLowerCase();
        const estadoBadge = document.getElementById('detailEstadoBadge');
        const estadoMap = {
            completada: { text: 'Completada', cls: 'bg-emerald-500/20 text-emerald-200 border-emerald-400/40' },
            en_proceso: { text: 'En Proceso', cls: 'bg-sky-500/20 text-sky-200 border-sky-400/40' },
            con_hallazgos: { text: 'Con Hallazgos', cls: 'bg-rose-500/20 text-rose-200 border-rose-400/40' },
            pendiente: { text: 'Pendiente', cls: 'bg-amber-500/20 text-amber-200 border-amber-400/40' },
        };
        const stInfo = estadoMap[estadoActual] || estadoMap.pendiente;
        estadoBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-bold text-[10px] border ' + stInfo.cls;
        estadoBadge.innerText = stInfo.text;

        document.getElementById('detailLugar').innerText = (insp.lugar && insp.lugar.nombre) ? insp.lugar.nombre : (obs.lugar_nombre || 'Ambiente SENA');
        document.getElementById('detailResponsable').innerText = obs.responsable || 'Aprendiz';

        let registradoPor = obs.responsable || 'Aprendiz SST';
        if (insp.user) {
            const p = insp.user.person;
            const fullPerson = p ? [p.first_name, p.first_last_name].filter(Boolean).join(' ').trim() : '';
            registradoPor = fullPerson || insp.user.nickname || insp.user.name || registradoPor;
        }
        document.getElementById('detailRegistradoPor').innerText = registradoPor;

        document.getElementById('detailLider').innerText = obs.lider_unidad || 'Coordinación SST';
        document.getElementById('detailFecha').innerText = formatFechaLegible(insp.fecha_inspeccion, insp.hora_inspeccion);

        const plazoWrap = document.getElementById('detailPlazoWrap');
        if (obs.fecha_seguimiento) {
            document.getElementById('detailPlazo').innerText = formatFechaLegible(obs.fecha_seguimiento, null);
            plazoWrap.classList.remove('hidden');
        } else {
            plazoWrap.classList.add('hidden');
        }

        document.getElementById('detailDesc').innerText = obs.descripcion || 'Sin descripción detallada registrada.';
        document.getElementById('manageEstadoSelect').value = insp.estado || 'pendiente';

        // Evidencias iniciales
        const grid = document.getElementById('detailEvidenciasGrid');
        grid.innerHTML = '';
        if (obs.evidencias && obs.evidencias.length > 0) {
            obs.evidencias.forEach(function(url) {
                const img = document.createElement('img');
                img.src = url;
                img.className = 'w-16 h-16 rounded-xl object-cover border border-slate-200 shadow-2xs cursor-pointer hover:scale-105 hover:border-[#39A900] transition';
                img.onclick = function() { openImageModal(url); };
                grid.appendChild(img);
            });
            document.getElementById('detailEvidenciasWrap').classList.remove('hidden');
        } else {
            document.getElementById('detailEvidenciasWrap').classList.add('hidden');
        }

        // Trazabilidad de Seguimientos (Pasos) — siempre visible para mayor claridad
        const segList = document.getElementById('detailSeguimientosList');
        const segCount = document.getElementById('detailSeguimientosCount');
        const segEmpty = document.getElementById('detailSeguimientosEmpty');
        const segEmptyText = document.getElementById('detailSeguimientosEmptyText');
        const seguimientos = Array.isArray(obs.seguimientos) ? obs.seguimientos : [];
        segList.innerHTML = '';

        if (seguimientos.length > 0) {
            segEmpty.classList.add('hidden');
            segCount.innerText = seguimientos.length + (seguimientos.length === 1 ? ' paso registrado' : ' pasos registrados');
            segCount.className = 'text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full';

            seguimientos.forEach(function(seg, idx) {
                const pasoNum = seg.paso || (idx + 1);
                const esFinal = seg.estado === 'completada';
                const card = document.createElement('div');
                card.className = 'relative pl-4 border-l-2 ' + (esFinal ? 'border-emerald-400' : 'border-sky-400') + ' py-1';

                const inner = document.createElement('div');
                inner.className = 'p-3 rounded-xl bg-slate-50/90 border border-slate-200/80 space-y-1.5 text-[11.5px]';

                const header = document.createElement('div');
                header.className = 'flex flex-wrap items-center justify-between gap-2';

                const autor = document.createElement('span');
                autor.className = 'font-extrabold text-slate-900';
                autor.textContent = 'Paso ' + pasoNum + ' • ' + (seg.usuario || 'Aprendiz SST');

                const rightMeta = document.createElement('div');
                rightMeta.className = 'flex items-center gap-1.5';

                const badge = document.createElement('span');
                badge.className = esFinal
                    ? 'px-2 py-0.5 rounded-full text-[9.5px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200'
                    : 'px-2 py-0.5 rounded-full text-[9.5px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200';
                badge.textContent = esFinal ? 'Finalizado' : 'En Seguimiento';

                const fechaSpan = document.createElement('span');
                fechaSpan.className = 'text-[10px] text-slate-400 font-semibold';
                fechaSpan.textContent = seg.fecha || '';

                rightMeta.appendChild(badge);
                rightMeta.appendChild(fechaSpan);
                header.appendChild(autor);
                header.appendChild(rightMeta);
                inner.appendChild(header);

                const pObs = document.createElement('p');
                pObs.className = 'text-slate-700 whitespace-pre-line leading-relaxed';
                pObs.textContent = seg.observacion || '';
                inner.appendChild(pObs);

                const segFotos = Array.isArray(seg.evidencias) ? seg.evidencias : [];
                if (segFotos.length > 0) {
                    const fotosRow = document.createElement('div');
                    fotosRow.className = 'flex flex-wrap gap-2 pt-1';
                    segFotos.forEach(function(url) {
                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = 'Evidencia paso ' + pasoNum;
                        img.className = 'w-16 h-16 rounded-lg object-cover border border-slate-200 cursor-pointer hover:scale-105 hover:border-[#39A900] transition';
                        img.onclick = function() { openImageModal(url); };
                        fotosRow.appendChild(img);
                    });
                    inner.appendChild(fotosRow);
                }

                card.appendChild(inner);
                segList.appendChild(card);
            });
        } else {
            segCount.innerText = '0 pasos';
            segCount.className = 'text-[10px] font-bold text-slate-500 bg-slate-100 border border-slate-200 px-2.5 py-0.5 rounded-full';
            segEmptyText.textContent = estadoActual === 'completada'
                ? 'Esta inspección se cerró directamente sin requerir pasos de seguimiento adicionales.'
                : 'Aún no se han registrado avances de seguimiento para esta inspección.';
            segEmpty.classList.remove('hidden');
        }

        // Revisión administrativa previa
        const prevWrap = document.getElementById('prevRevisionWrap');
        if (obs.revision_admin) {
            document.getElementById('prevRevisionMeta').innerText =
                (obs.revision_admin.revisado_por || 'Administrador SST') +
                (obs.revision_admin.fecha_revision ? ' • ' + obs.revision_admin.fecha_revision : '');
            document.getElementById('prevRevisionText').innerText =
                obs.revision_admin.observacion || 'Sin observación adicional.';
            prevWrap.classList.remove('hidden');
            document.getElementById('manageObservacionInput').value = obs.revision_admin.observacion || '';
        } else {
            prevWrap.classList.add('hidden');
            document.getElementById('manageObservacionInput').value = '';
        }

        // Modo solo lectura vs edición
        document.getElementById('manageFormFieldsWrap').classList.toggle('hidden', readOnly);
        document.getElementById('btnGuardarManage').classList.toggle('hidden', readOnly);
        document.getElementById('manageReadOnlyBanner').classList.toggle('hidden', !readOnly);

        document.getElementById('modalManage').classList.remove('hidden');
    }

    function closeManageModal() {
        document.getElementById('modalManage').classList.add('hidden');
    }

    // =========================================================================
    // FILTROS EN TIEMPO REAL: BUSCAR, FECHA Y ESTADO
    // =========================================================================
    function filtrarInspecciones() {
        const query = (document.getElementById('filtroBuscar')?.value || '').toLowerCase().trim();
        const fecha = (document.getElementById('filtroFecha')?.value || '').trim();
        const estado = (document.getElementById('filtroEstado')?.value || 'todos').toLowerCase().trim();

        const rows = document.querySelectorAll('.inspeccion-row');
        rows.forEach(function(row) {
            const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();
            const rowFecha = (row.getAttribute('data-fecha') || '').trim();
            const rowEstado = (row.getAttribute('data-estado') || '').toLowerCase().trim();

            const matchSearch = !query || rowSearch.includes(query);
            const matchFecha = !fecha || rowFecha === fecha;
            const matchEstado = !estado || estado === 'todos' || rowEstado === estado;

            if (matchSearch && matchFecha && matchEstado) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function limpiarFiltros() {
        const b = document.getElementById('filtroBuscar');
        const f = document.getElementById('filtroFecha');
        const e = document.getElementById('filtroEstado');
        if (b) b.value = '';
        if (f) f.value = '';
        if (e) e.value = 'todos';
        filtrarInspecciones();
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar filtros si ya vienen con valor
        filtrarInspecciones();
    });
</script>
@endsection
