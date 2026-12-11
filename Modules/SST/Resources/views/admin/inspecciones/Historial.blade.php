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

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="openNuevaInspeccionModal()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>Nueva Inspección</span>
            </button>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-[#064e3b] text-xs font-bold border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Conectado con Aprendices
            </span>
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
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    @if($estadoActual === 'completada')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-slate-100 text-slate-500 font-semibold text-xs border border-slate-200 select-none">
                                            <i class="fa-solid fa-check text-[11px] text-emerald-600"></i>
                                            <span>Cerrada</span>
                                        </span>
                                    @else
                                        <button onclick="openManageModal({{ json_encode($insp) }}, {{ json_encode($obs) }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#064e3b] font-bold text-xs border border-emerald-200/90 shadow-xs transition cursor-pointer hover:scale-105">
                                            <i class="fa-regular fa-comment-dots text-xs"></i>
                                            <span>Gestionar</span>
                                        </button>
                                    @endif
                                    <form method="POST" action="{{ route('SST.admin.inspecciones.destroy', $insp->id_inspeccion) }}" onsubmit="return confirm('¿Deseas eliminar esta inspección permanentemente?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 transition cursor-pointer" title="Eliminar inspección">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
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
<!-- MODAL: NUEVA INSPECCIÓN SST (FUNCIONES DE APRENDIZ EN PANEL ADMIN)        -->
<!-- ========================================================================= -->
<div id="modalNuevaInspeccion" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden p-4" onclick="closeNuevaInspeccionModal()">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden" onclick="event.stopPropagation()">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#39A900] border border-emerald-200 flex items-center justify-center text-base">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Registrar Nueva Inspección SST</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Registra hallazgos, evidencias y seguimiento desde el panel administrativo</p>
                </div>
            </div>
            <button type="button" onclick="closeNuevaInspeccionModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('SST.admin.inspecciones.store') }}" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <div class="p-6 space-y-4 overflow-y-auto flex-1 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lugar / Ambiente *</label>
                        <select name="lugar_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-[#39A900] font-semibold text-slate-800 cursor-pointer">
                            <option value="">-- Seleccionar lugar --</option>
                            @foreach($lugares ?? [] as $lugar)
                                <option value="{{ $lugar->id_lugar ?? $lugar->id }}">{{ $lugar->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Fecha de Inspección *</label>
                        <input type="date" name="fecha_inspeccion" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-[#39A900] font-semibold text-slate-800">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Responsable *</label>
                        <input type="text" name="responsable" required maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')" placeholder="Nombre del responsable" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-[#39A900] font-semibold text-slate-800">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Líder de Unidad</label>
                        <input type="text" name="lider_unidad" maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')" placeholder="Ej: Coordinación SST" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-[#39A900] font-semibold text-slate-800">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tipo de Inspección</label>
                    <div class="flex flex-wrap gap-3">
                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer font-semibold text-slate-700">
                            <input type="checkbox" name="check_actos" value="1" class="rounded text-[#39A900] focus:ring-[#39A900]">
                            <span>Acto Inseguro</span>
                        </label>
                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer font-semibold text-slate-700">
                            <input type="checkbox" name="check_condiciones" value="1" checked class="rounded text-[#39A900] focus:ring-[#39A900]">
                            <span>Condición Insegura</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center p-3 rounded-xl bg-amber-50/60 border border-amber-200/70">
                    <label class="inline-flex items-center gap-2 font-bold text-amber-900 cursor-pointer">
                        <input type="checkbox" name="seguimiento" id="adminInspSeguimiento" value="1" onchange="document.getElementById('adminInspFechaSegWrap').classList.toggle('hidden', !this.checked)" class="rounded text-[#39A900] focus:ring-[#39A900]">
                        <span>Requiere seguimiento / hallazgo</span>
                    </label>
                    <div id="adminInspFechaSegWrap" class="hidden">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-amber-800 mb-1">Fecha de Seguimiento</label>
                        <input type="date" name="fecha_seguimiento" class="w-full px-3 py-1.5 rounded-lg border border-amber-200 bg-white font-semibold text-slate-800">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Descripción y Hallazgos</label>
                    <textarea name="descripcion" rows="3" maxlength="1000" placeholder="Describe las observaciones, riesgos o hallazgos encontrados..." class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-[#39A900] font-medium text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Evidencias Fotográficas (Máx. 3)</label>
                    <input type="file" name="fotos[]" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full px-3 py-2 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-xs text-slate-600 cursor-pointer">
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2 bg-slate-50/70 shrink-0">
                <button type="button" onclick="closeNuevaInspeccionModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-100 transition cursor-pointer">Cancelar</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-extrabold shadow-xs transition cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Guardar Inspección</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: GESTIONAR INSPECCIÓN (ESTADO Y OBSERVACIÓN DEL ADMINISTRADOR)      -->
<!-- ========================================================================= -->
<div id="modalManage" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 w-full max-w-xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-clipboard-check text-[#39A900]"></i>
                <span>Gestión y Seguimiento a Inspección</span>
            </h3>
            <button onclick="closeManageModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="formManageInspeccion" action="" method="POST">
            @csrf
            <div class="p-6 space-y-4 text-xs max-h-[75vh] overflow-y-auto">
                <!-- Tarjeta Resumen -->
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200/80 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Detalle del Reporte</span>
                        <span id="detailTipoBadge" class="px-2 py-0.5 rounded font-bold text-[10px] bg-emerald-100 text-[#064e3b]"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-slate-700">
                        <div>
                            <span class="text-slate-400 block text-[10px]">Lugar / Ambiente:</span>
                            <span id="detailLugar" class="font-bold text-slate-900"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">Responsable (Aprendiz):</span>
                            <span id="detailResponsable" class="font-bold text-slate-900"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">Líder de Unidad:</span>
                            <span id="detailLider" class="font-bold text-slate-900"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">Fecha Registro:</span>
                            <span id="detailFecha" class="font-bold text-slate-900"></span>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-slate-200/60">
                        <span class="text-slate-400 block text-[10px] mb-0.5">Hallazgo / Observaciones del Aprendiz:</span>
                        <p id="detailDesc" class="text-slate-700 italic bg-white p-2.5 rounded-lg border border-slate-200/70 text-xs"></p>
                    </div>

                    <!-- Galería de Evidencias en Modal -->
                    <div id="detailEvidenciasWrap" class="pt-2 border-t border-slate-200/60 hidden">
                        <span class="text-slate-400 block text-[10px] mb-1.5 font-bold uppercase">Fotografías de Evidencia:</span>
                        <div id="detailEvidenciasGrid" class="flex flex-wrap gap-2"></div>
                    </div>

                    <!-- Revisión Previa -->
                    <div id="prevRevisionWrap" class="pt-2 border-t border-slate-200/60 hidden">
                        <span class="text-emerald-700 block text-[10px] mb-0.5 font-bold">Última Gestión Registrada:</span>
                        <p id="prevRevisionText" class="text-slate-600 bg-emerald-50/60 p-2.5 rounded-lg border border-emerald-200/60 text-xs"></p>
                    </div>
                </div>

                <!-- Formulario de Atención -->
                <div class="space-y-3 pt-2">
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

            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                <button type="button" onclick="closeManageModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200/70 transition cursor-pointer">Cerrar</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#39A900] hover:bg-[#1e5c00] active:bg-[#1e5c00] text-white shadow-xs transition cursor-pointer">Guardar Respuesta / Estado</button>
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

    function openManageModal(insp, obs) {
        const form = document.getElementById('formManageInspeccion');
        form.action = "{{ url('Sst/admin/inspecciones/historial') }}/" + insp.id_inspeccion + "/atender";

        document.getElementById('detailTipoBadge').innerText = insp.tipo_inspeccion || 'Inspección';
        document.getElementById('detailLugar').innerText = (insp.lugar && insp.lugar.nombre) ? insp.lugar.nombre : (obs.lugar_nombre || 'Ambiente SENA');
        document.getElementById('detailResponsable').innerText = obs.responsable || 'Aprendiz';
        document.getElementById('detailLider').innerText = obs.lider_unidad || 'Coordinación SST';
        document.getElementById('detailFecha').innerText = insp.fecha_inspeccion + (insp.hora_inspeccion ? ' (' + insp.hora_inspeccion + ')' : '');
        document.getElementById('detailDesc').innerText = obs.descripcion || 'Sin descripción detallada registrada.';

        document.getElementById('manageEstadoSelect').value = insp.estado || 'pendiente';

        // Evidencias
        const grid = document.getElementById('detailEvidenciasGrid');
        grid.innerHTML = '';
        if (obs.evidencias && obs.evidencias.length > 0) {
            obs.evidencias.forEach(function(url) {
                const img = document.createElement('img');
                img.src = url;
                img.className = 'w-14 h-14 rounded-xl object-cover border border-slate-200 cursor-pointer hover:scale-105 transition';
                img.onclick = function() { openImageModal(url); };
                grid.appendChild(img);
            });
            document.getElementById('detailEvidenciasWrap').classList.remove('hidden');
        } else {
            document.getElementById('detailEvidenciasWrap').classList.add('hidden');
        }

        // Revisión previa
        const prevWrap = document.getElementById('prevRevisionWrap');
        if (obs.revision_admin) {
            document.getElementById('prevRevisionText').innerText = 
                (obs.revision_admin.revisado_por || 'Admin') + ' (' + (obs.revision_admin.fecha_revision || '') + '): ' + 
                (obs.revision_admin.observacion || 'Sin nota');
            prevWrap.classList.remove('hidden');
            document.getElementById('manageObservacionInput').value = obs.revision_admin.observacion || '';
        } else {
            prevWrap.classList.add('hidden');
            document.getElementById('manageObservacionInput').value = '';
        }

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

    function openNuevaInspeccionModal() {
        const modal = document.getElementById('modalNuevaInspeccion');
        if (modal) modal.classList.remove('hidden');
    }

    function closeNuevaInspeccionModal() {
        const modal = document.getElementById('modalNuevaInspeccion');
        if (modal) modal.classList.add('hidden');
    }
</script>
@endsection
