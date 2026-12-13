@php
    $sstLayout = (auth()->check() && (auth()->user()->hasSuperAdmin() || (auth()->user()->roles && auth()->user()->roles->contains('slug', 'sst.admin'))))
        ? 'sst::components.layouts.admin'
        : 'sst::components.layouts.aprendiz';
@endphp
@extends($sstLayout)

@section('title', 'Seguimiento de Inspecciones • SST')

@section('content')
<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<div class="max-w-6xl mx-auto space-y-4 pb-12">

    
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

    <!-- Tarjeta Principal Unificada -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs min-h-[460px] flex flex-col justify-between border-t-4 border-t-[#39A900]">
        
        <div>
            <!-- Encabezado Superior -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl border border-amber-200/80 shadow-2xs shrink-0">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Seguimiento de Inspecciones</h1>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                                Seguimiento Activo
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-400 font-medium mt-0.5">Control y verificación de reportes con seguimiento activo</p>
                    </div>
                </div>

            </div>

            <!-- Contenido Principal -->
            <div class="pt-6">

                <!-- Barra de Búsqueda -->
                <div class="mb-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-600">
                        <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center gap-2">
                            <i class="fa-regular fa-clock text-amber-500"></i>
                            <span>Reportes en Seguimiento:</span>
                            <span class="px-1.5 py-0.2 rounded-md bg-amber-100 text-amber-800 text-[10px] font-extrabold">{{ $inspecciones->count() }}</span>
                        </span>
                    </div>

                    <!-- Buscador -->
                    <div class="w-full sm:w-72 relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <input type="text" id="inputBuscarInspeccion" onkeyup="filtrarInspecciones()" placeholder="Buscar en seguimiento..." 
                            class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition">
                    </div>
                </div>

                <!-- Listado Dinámico de Tarjetas desde la Base de Datos -->
                <div class="space-y-4" id="contenedorInspecciones">
                    @forelse($inspecciones as $item)
                        @php
                            $meta = json_decode($item->observaciones, true);
                            if (!is_array($meta)) {
                                $meta = [
                                    'responsable' => $item->user ? $item->user->name : 'Aprendiz SST',
                                    'lider_unidad' => 'Coordinación SST',
                                    'descripcion' => $item->observaciones ?? 'Sin descripción adicional.',
                                    'seguimiento' => in_array($item->estado, ['pendiente', 'en_proceso']),
                                    'fecha_seguimiento' => null,
                                    'evidencias' => []
                                ];
                            }
                            $evidencias = $meta['evidencias'] ?? [];
                            $fotoPrincipal = !empty($evidencias) ? $evidencias[0] : null;
                            $totalFotos = count($evidencias);
                            $lugarNombre = $item->lugar ? $item->lugar->nombre : ($meta['lugar_nombre'] ?? 'Ambiente de Formación');
                            $responsable = $meta['responsable'] ?? ($item->user ? $item->user->name : 'Aprendiz SST');
                            $unidad = $meta['lider_unidad'] ?? 'Coordinación SST';
                            $desc = $meta['descripcion'] ?? ($item->observaciones ?? 'Sin descripción');
                            $esSeguimiento = $item->estado !== 'completada' && (in_array($item->estado, ['pendiente', 'en_proceso', 'con_hallazgos']) || (!empty($meta['seguimiento'])));
                            $fechaSeguimientoPlazo = !empty($meta['fecha_seguimiento']) ? \Carbon\Carbon::parse($meta['fecha_seguimiento'])->format('d/m/Y') : ($esSeguimiento ? \Carbon\Carbon::parse($item->fecha_inspeccion ?? now())->addDays(7)->format('d/m/Y') : null);
                            $fechaSolo = $item->fecha_inspeccion ? \Carbon\Carbon::parse($item->fecha_inspeccion)->format('d/m/Y') : now()->format('d/m/Y');
                            $payloadItem = [
                                'id' => $item->id_inspeccion,
                                'lugar_id' => $item->lugar_id,
                                'lugar_nombre' => $lugarNombre,
                                'responsable' => $responsable,
                                'lider_unidad' => (!empty($unidad) && $unidad !== 'Coordinación SST') ? $unidad : 'Sin asignar',
                                'fecha_inspeccion' => $item->fecha_inspeccion ? \Carbon\Carbon::parse($item->fecha_inspeccion)->format('Y-m-d') : date('Y-m-d'),
                                'fecha_inspeccion_formato' => $fechaSolo,
                                'fecha_hora_texto' => $fechaSolo,
                                'tipo_inspeccion' => $item->tipo_inspeccion,
                                'descripcion' => $desc !== 'Sin descripción' ? $desc : '',
                                'seguimiento' => $esSeguimiento,
                                'fecha_seguimiento' => !empty($meta['fecha_seguimiento']) ? \Carbon\Carbon::parse($meta['fecha_seguimiento'])->format('Y-m-d') : ($esSeguimiento ? \Carbon\Carbon::parse($item->fecha_inspeccion ?? now())->addDays(7)->format('Y-m-d') : ''),
                                'fecha_seguimiento_formato' => $fechaSeguimientoPlazo,
                                'evidencias' => $evidencias,
                                'seguimientos' => $meta['seguimientos'] ?? []
                            ];
                            $encodedItem = base64_encode(json_encode($payloadItem, JSON_UNESCAPED_UNICODE));
                        @endphp
                        
                        <!-- Tarjeta de Inspección -->
                        <div class="item-card bg-slate-50/70 hover:bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/80 shadow-2xs hover:shadow-md hover:border-emerald-300 transition-all flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-5 cursor-pointer group"
                             onclick="abrirModalDetalle(this)"
                             data-raw="{{ $encodedItem }}"
                             data-item="{{ htmlspecialchars(json_encode($payloadItem, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') }}"
                             data-es-seguimiento="{{ $esSeguimiento ? '1' : '0' }}">
                            
                            <!-- Miniatura de Imagen con Contador O Ícono si no hay foto -->
                            @if(!empty($fotoPrincipal))
                                <div onclick="event.stopPropagation(); abrirVisorImagen('{{ $fotoPrincipal }}', {{ json_encode($evidencias) }}, 0)"
                                     title="Ver fotografía de evidencia"
                                     class="relative w-16 h-16 sm:w-16 sm:h-16 rounded-2xl overflow-hidden border-2 border-emerald-200 bg-slate-900/5 shrink-0 group-hover:border-[#39A900] transition shadow-2xs cursor-pointer group/thumb">
                                    <img src="{{ $fotoPrincipal }}" alt="Evidencia" class="w-full h-full object-cover group-hover/thumb:scale-110 transition duration-300">
                                    @if($totalFotos > 1)
                                        <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded-md bg-slate-900/85 text-white text-[8px] font-extrabold flex items-center gap-0.5 shadow-xs">
                                            <i class="fa-solid fa-camera text-[#39A900] text-[7px]"></i> +{{ $totalFotos }}
                                        </span>
                                    @endif
                                    <div class="absolute inset-0 bg-slate-900/25 opacity-0 group-hover/thumb:opacity-100 transition flex items-center justify-center">
                                        <i class="fa-solid fa-expand text-white text-xs drop-shadow-xs"></i>
                                    </div>
                                </div>
                            @else
                                <div class="w-16 h-16 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-200/80 flex flex-col items-center justify-center text-[#39A900] shrink-0 shadow-2xs group-hover:border-[#39A900]/60 transition">
                                    <i class="fa-solid fa-clipboard-check text-2xl text-[#39A900]"></i>
                                </div>
                            @endif

                            <!-- Cuerpo de la Tarjeta -->
                            <div class="flex-1 flex flex-col justify-between space-y-2.5 w-full">
                                
                                <!-- Fila 1: Título (Tipo de Hallazgo) y En Seguimiento -->
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-extrabold text-slate-900 text-sm sm:text-base flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full {{ str_contains(strtolower($item->tipo_inspeccion), 'condici') ? 'bg-rose-500' : 'bg-emerald-500' }} shrink-0"></span>
                                        <span class="group-hover:text-[#39A900] transition-colors">{{ $item->tipo_inspeccion }}</span>
                                    </h3>

                                    <div class="flex items-center gap-2">
                                        @php $totalPasos = count($meta['seguimientos'] ?? []); @endphp
                                        @if($totalPasos > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sky-50 text-sky-700 border border-sky-200 shadow-2xs select-none">
                                                <i class="fa-solid fa-list-check text-[9px]"></i>
                                                <span>{{ $totalPasos }} {{ $totalPasos === 1 ? 'avance' : 'avances' }}</span>
                                            </span>
                                        @endif
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-800 border border-amber-300 shadow-2xs select-none">
                                            <i class="fa-regular fa-clock text-[9px] text-amber-600"></i> 
                                            <span>Seguimiento @if($fechaSeguimientoPlazo)<span class="text-amber-900 font-extrabold">({{ $fechaSeguimientoPlazo }})</span>@endif</span>
                                        </span>
                                    </div>
                                </div>

                                <!-- Fila 2: Chips informativos con TODOS los campos del formulario -->
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-medium text-slate-600">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-slate-200/80 shadow-2xs" title="Lugar de Formación">
                                        <i class="fa-solid fa-location-dot text-[#39A900] text-[10px]"></i>
                                        <span class="text-slate-400 font-semibold">Lugar de Formación:</span>
                                        <strong class="font-bold text-slate-700">{{ $lugarNombre }}</strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-slate-200/80 shadow-2xs" title="Fecha de Inspección">
                                        <i class="fa-regular fa-calendar text-[#39A900] text-[10px]"></i>
                                        <span class="text-slate-400 font-semibold">Fecha de Inspección:</span>
                                        <strong class="font-bold text-slate-700">{{ $fechaSolo }}</strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-slate-200/80 shadow-2xs" title="Nombre del Responsable">
                                        <i class="fa-solid fa-user text-[#39A900] text-[10px]"></i>
                                        <span class="text-slate-400 font-semibold">Responsable:</span>
                                        <strong class="font-bold text-slate-700">{{ $responsable }}</strong>
                                    </span>
                                    @php
                                        $autorInsp = $item->user
                                            ? (trim(($item->user->person->first_name ?? '').' '.($item->user->person->first_last_name ?? '')) ?: ($item->user->nickname ?? $item->user->name ?? null))
                                            : null;
                                    @endphp
                                    @if(!empty($autorInsp))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-sky-50 border border-sky-200/80 text-sky-800 shadow-2xs" title="Usuario que registró la inspección">
                                        <i class="fa-solid fa-user-pen text-sky-600 text-[10px]"></i>
                                        <span class="font-semibold">Registrado por:</span>
                                        <strong class="font-bold">{{ $autorInsp }}</strong>
                                    </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-slate-200/80 shadow-2xs" title="Líder de Unidad">
                                        <i class="fa-solid fa-building-user text-[#39A900] text-[10px]"></i>
                                        <span class="text-slate-400 font-semibold">Líder de Unidad:</span>
                                        <strong class="font-bold text-slate-700">{{ (!empty($unidad) && $unidad !== 'Coordinación SST') ? $unidad : 'Sin asignar' }}</strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-slate-200/80 shadow-2xs" title="Evidencia Fotográfica">
                                        <i class="fa-solid fa-camera text-[#39A900] text-[10px]"></i>
                                        <span class="text-slate-400 font-semibold">Evidencia Fotográfica:</span>
                                        <strong class="font-bold text-slate-700">{{ $totalFotos > 0 ? $totalFotos . ' foto(s)' : 'Sin fotografías' }}</strong>
                                    </span>
                                </div>

                                <!-- Fila 3: Descripción y Acciones -->
                                <div class="flex items-center justify-between gap-3 pt-0.5">
                                    <p class="text-xs text-slate-500 line-clamp-1 flex-1 leading-relaxed">
                                        <strong class="font-bold text-slate-700">Descripción:</strong> {{ $desc }}
                                    </p>
                                    
                                    <div class="flex items-center gap-1.5 shrink-0" onclick="event.stopPropagation()">
                                        @can('update', $item)
                                            <button type="button" onclick="event.stopPropagation(); abrirModalAvance(this.closest('.item-card'))" class="inline-flex items-center gap-1.5 px-3 h-8 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-[11px] font-bold transition cursor-pointer shadow-2xs" title="Registrar avance o finalizar seguimiento">
                                                <i class="fa-solid fa-comment-medical text-xs"></i>
                                                <span>Seguimiento</span>
                                            </button>
                                            <button type="button" onclick="event.stopPropagation(); abrirModalEdicion(this.closest('.item-card'))" class="w-8 h-8 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#39A900] border border-emerald-200/80 flex items-center justify-center transition cursor-pointer shadow-2xs" title="Editar reporte">
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            </button>
                                        @endcan
                                        @can('delete', $item)
                                            <form action="{{ route('SST.aprendiz.inspecciones.destroy', $item->id_inspeccion) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDeleteInspeccion(this)" class="w-8 h-8 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 flex items-center justify-center transition cursor-pointer shadow-2xs" title="Eliminar">
                                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center bg-slate-50/60 rounded-3xl border border-dashed border-slate-200">
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 border border-amber-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-clock text-2xl"></i>
                            </div>
                            <h3 class="text-base font-bold text-slate-800">
                                No hay inspecciones con seguimiento activo
                            </h3>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                Todas las inspecciones se encuentran atendidas o sin seguimiento pendiente en este momento.
                            </p>
                            <div class="mt-4">
                                <a href="{{ route('SST.aprendiz.inspecciones.registrar') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:text-[#39A900] hover:border-emerald-300 transition shadow-2xs">
                                    <i class="fa-solid fa-plus text-[#39A900]"></i> Registrar nueva inspección
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ============================================================== -->
<!-- MODAL: VER DETALLE / INFORMACIÓN DE INSPECCIÓN (SOLO LECTURA)  -->
<!-- ============================================================== -->
<div id="modalDetalle" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity duration-200" onclick="closeModalDetalle()">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-xl w-full p-6 transform transition-transform duration-200 scale-95 max-h-[90vh] flex flex-col overflow-hidden" onclick="event.stopPropagation()">
        
        <!-- Encabezado del Modal -->
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200/80 text-[#39A900] flex items-center justify-center text-sm shadow-2xs shrink-0">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 leading-tight">
                        Detalle de Inspección
                    </h2>
                    <p class="text-[11px] text-slate-400 font-medium">
                        Información registrada del reporte en seguimiento
                    </p>
                </div>
            </div>
            
            <button type="button" onclick="closeModalDetalle()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center text-xs transition cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Contenido Desplazable -->
        <div class="pt-4 space-y-4 overflow-y-auto pr-1 flex-1 text-xs">
            
            <!-- Fila 1: Título y Badges -->
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 id="detalleTipo" class="text-base sm:text-lg font-extrabold text-slate-900 flex items-center gap-2">
                    <span id="detalleDotTipo" class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span id="detalleTipoTexto"></span>
                </h3>

                <div class="flex items-center gap-2">
                    <span id="detalleBadgeEstado" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold"></span>
                </div>
            </div>

            <!-- Fila 2: Cuadrícula de Datos Clave -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-slate-50/80 p-3.5 rounded-2xl border border-slate-200/80">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1">
                        <i class="fa-solid fa-location-dot text-[#39A900] text-[9px]"></i> Lugar de Formación
                    </span>
                    <p id="detalleLugar" class="font-extrabold text-slate-800 text-xs sm:text-sm"></p>
                </div>

                <div class="space-y-0.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1">
                        <i class="fa-regular fa-calendar text-[#39A900] text-[9px]"></i> Fecha de Inspección
                    </span>
                    <p id="detalleFecha" class="font-semibold text-slate-800 text-xs sm:text-sm"></p>
                </div>

                <div class="space-y-0.5 pt-1 border-t border-slate-200/50 sm:border-0 sm:pt-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1">
                        <i class="fa-solid fa-user text-[#39A900] text-[9px]"></i> Responsable
                    </span>
                    <p id="detalleResponsable" class="font-bold text-[#39A900] text-xs sm:text-sm"></p>
                </div>

                <div class="space-y-0.5 pt-1 border-t border-slate-200/50 sm:border-0 sm:pt-0">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1">
                        <i class="fa-solid fa-building-user text-[#39A900] text-[9px]"></i> Líder de Unidad
                    </span>
                    <p id="detalleLider" class="font-semibold text-slate-700 text-xs sm:text-sm"></p>
                </div>
            </div>

            <!-- Fila 3: Banner de Seguimiento -->
            <div id="detalleBannerSeguimiento" class="hidden p-3 rounded-2xl bg-amber-50/90 border border-amber-200/90 text-amber-900 flex items-center gap-2.5 shadow-2xs">
                <div class="w-7 h-7 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xs shrink-0 font-bold">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div class="text-xs">
                    <p class="font-bold text-amber-950">Inspección con Seguimiento Activo</p>
                    <p class="text-[11px] text-amber-800 font-medium">
                        Fecha límite de verificación: <strong id="detalleFechaSeguimientoTexto" class="font-extrabold text-amber-950"></strong>
                    </p>
                </div>
            </div>

            <!-- Fila 4: Descripción Completa -->
            <div class="space-y-1">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Descripción del Hallazgo
                </label>
                <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs leading-relaxed text-slate-700 whitespace-pre-line text-xs font-medium" id="detalleDescripcion">
                </div>
            </div>

            <!-- Fila 5: Galería de Evidencias Fotográficas -->
            <div id="detalleFotosContainer" class="space-y-1.5 hidden">
                <div class="flex items-center justify-between">
                    <label class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-camera text-[#39A900]"></i> Evidencias Fotográficas
                    </label>
                    <span id="detalleTotalFotosTexto" class="text-[10px] font-bold text-slate-400"></span>
                </div>
                <div id="detalleFotosGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                </div>
            </div>

            <!-- Fila 6: Historial de Seguimientos Paso a Paso -->
            <div id="detalleHistorialSeguimientos" class="space-y-2 hidden pt-2 border-t border-slate-100">
                <label class="text-[11px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                    <i class="fa-solid fa-clock-rotate-left text-sky-600"></i> Historial de Seguimientos
                </label>
                <div id="detalleHistorialLista" class="space-y-2.5">
                </div>
            </div>

        </div>

        <!-- Footer con botones -->
        <div class="flex items-center justify-between gap-3 pt-3.5 border-t border-slate-100 shrink-0">
            <button type="button" onclick="closeModalDetalle()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                Cerrar
            </button>

            <button type="button" id="btnEditarDesdeDetalle" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200 text-[#2d8500] border border-emerald-200 text-xs font-bold shadow-xs transition cursor-pointer">
                <i class="fa-solid fa-pen-to-square text-xs"></i>
                <span>Editar Inspección</span>
            </button>
        </div>

    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: REGISTRAR AVANCE DE SEGUIMIENTO / FINALIZAR             -->
<!-- ============================================================== -->
<div id="modalAvanceSeguimiento" class="fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-xs flex items-center justify-center p-4 hidden" onclick="if(event.target === this) closeModalAvance()">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-2xl w-full p-6 space-y-4 animate-modal-pop max-h-[92vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center">
                    <i class="fa-solid fa-comment-medical text-sm"></i>
                </span>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Registrar Avance de Seguimiento</h3>
                    <p id="avanceSubtitulo" class="text-[11px] text-slate-400 font-semibold"></p>
                </div>
            </div>
            <button type="button" onclick="closeModalAvance()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <!-- Historial previo de seguimientos -->
        <div id="avanceHistorialBox" class="hidden space-y-2 bg-slate-50/90 p-3.5 rounded-2xl border border-slate-200/80 max-h-52 overflow-y-auto">
            <span class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
                <i class="fa-solid fa-clock-rotate-left text-sky-600"></i> Seguimientos Registrados
            </span>
            <div id="avanceHistorialLista" class="space-y-2"></div>
        </div>

        <form id="formAvanceSeguimiento" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf

            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <label class="block text-[11px] font-bold text-slate-700">Nueva Observación / Avance *</label>
                    <span id="avanceContadorCaracteres" class="text-[10px] font-bold text-slate-400">0/1000 caracteres</span>
                </div>
                <textarea name="observacion" id="avanceObservacion" rows="3" required maxlength="1000" oninput="actualizarContadorAvanceObservacion(this)" placeholder="Ej: Se realizó la corrección de la condición insegura, se cambió el cableado..." class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white focus:bg-white focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 transition text-xs font-medium text-slate-800 resize-none"></textarea>
                <p id="avanceObservacionLimiteMsg" class="hidden text-[10.5px] font-semibold text-amber-600 flex items-center gap-1">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Solo se permiten máximo 1000 caracteres.</span>
                </p>
            </div>

            <!-- Evidencia del Avance (Máx. 1) -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="block text-[11px] font-bold text-slate-700">Evidencia Fotográfica del Avance (Máx. 1)</label>
                    <span id="avanceContadorFotos" class="text-[10px] font-bold text-slate-400">0/1 foto</span>
                </div>
                <label id="dropZoneAvanceFoto" class="flex items-center justify-center gap-2 p-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 hover:bg-emerald-50/50 hover:border-emerald-300 transition cursor-pointer text-slate-600 font-bold text-xs">
                    <i class="fa-solid fa-camera text-[#39A900]"></i>
                    <span>Adjuntar fotografía de este avance</span>
                    <input type="file" id="avanceInputFotos" name="fotos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="hidden" onchange="procesarFotosAvance(this)">
                </label>
                <div id="avancePreviewFotos" class="grid grid-cols-1 max-w-[200px] gap-2 hidden"></div>
            </div>

            <!-- Toggle Mantener Seguimiento / Finalizar -->
            <div class="p-3 rounded-2xl border border-amber-200/80 bg-amber-50/50 space-y-2.5">
                <label class="flex items-center justify-between cursor-pointer select-none">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-clock text-amber-600"></i>
                        <div>
                            <span class="block text-xs font-extrabold text-slate-800">Mantener en Seguimiento</span>
                            <span id="avanceEstadoHint" class="block text-[10.5px] text-amber-800 font-medium">Si lo desmarcas, esta inspección quedará Finalizada.</span>
                        </div>
                    </div>
                    <input type="checkbox" name="mantener_seguimiento" id="checkMantenerSeguimiento" value="1" checked onchange="toggleMantenerSeguimientoAvance(this)" class="w-4 h-4 rounded text-[#39A900] border-slate-300 accent-[#39A900] cursor-pointer">
                </label>

                <div id="avanceSeccionFecha" class="pt-2 border-t border-amber-200/60">
                    <label class="block text-[10.5px] font-bold text-amber-900 mb-1">Próxima Fecha Límite de Seguimiento</label>
                    <input type="date" name="fecha_seguimiento" id="avanceFechaSeguimiento" min="{{ \Carbon\Carbon::now('America/Bogota')->format('Y-m-d') }}" class="w-full px-3 py-1.5 rounded-xl border border-amber-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#39A900]">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeModalAvance()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                    Cancelar
                </button>
                <button type="submit" id="btnGuardarAvance" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-bold shadow-md shadow-[#39A900]/25 transition cursor-pointer">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Guardar Avance</span>
                </button>
            </div>
        </form>
    </div>
</div>
<!-- ============================================================== -->
<div id="modalVisorImagen" class="fixed inset-0 z-[60] bg-slate-950/80 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden transition-opacity duration-200" onclick="cerrarVisorImagen()">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-lg sm:max-w-xl w-full overflow-hidden transform transition-all duration-200 scale-95 flex flex-col my-auto relative" onclick="event.stopPropagation()">
        
        <!-- Header del Visor -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 shrink-0 bg-white">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-200 text-[#39A900] flex items-center justify-center text-xs">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <div>
                    <h4 class="text-xs font-extrabold text-slate-800 leading-tight">Evidencia Fotográfica</h4>
                    <p class="text-[10px] text-slate-400 font-medium">Inspección de Seguridad</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <span id="visorContador" class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">1 / 1</span>
                <button type="button" onclick="cerrarVisorImagen()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xs transition cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Área de la Imagen -->
        <div class="relative bg-slate-950 flex items-center justify-center p-2 min-h-[260px] max-h-[60vh] overflow-hidden select-none">
            <img id="visorImagenSrc" src="" alt="Evidencia" class="max-h-[58vh] max-w-full w-auto h-auto object-contain rounded-xl shadow-lg transition-transform duration-200">

            <!-- Botones Prev / Next (si hay más de 1 imagen) -->
            <button type="button" id="btnVisorPrev" onclick="cambiarFotoVisor(-1)" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white flex items-center justify-center text-xs backdrop-blur-xs transition shadow-md cursor-pointer hidden">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" id="btnVisorNext" onclick="cambiarFotoVisor(1)" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white flex items-center justify-center text-xs backdrop-blur-xs transition shadow-md cursor-pointer hidden">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <!-- Footer del Visor -->
        <div class="flex items-center justify-between px-4 py-2.5 border-t border-slate-100 bg-slate-50/70 shrink-0">
            <span class="text-[10px] text-slate-400 font-medium flex items-center gap-1">
                <i class="fa-regular fa-eye text-[#39A900] text-[10px]"></i> Visualización en pantalla
            </span>
            <button type="button" onclick="cerrarVisorImagen()" class="px-4 py-1.5 rounded-xl bg-white border border-slate-200/80 hover:bg-slate-100 text-slate-700 text-xs font-bold transition shadow-2xs cursor-pointer">
                Cerrar
            </button>
        </div>

    </div>
</div>

<!-- ================================================================= -->
<!-- MODAL DE EDICIÓN                                                  -->
<!-- ================================================================= -->
<div id="modalEdicion" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center hidden p-3 sm:p-4 overflow-y-auto" onclick="closeModalEdicion()">
    <div class="bg-white rounded-3xl shadow-2xl border-t-[6px] border-[#39A900] border-x border-b border-slate-100 w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-150 my-auto relative" onclick="event.stopPropagation()">

        <div class="p-5 sm:p-6">
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200/80 text-[#39A900] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 leading-tight">
                            Editar Inspección
                        </h2>
                        <p class="text-[11px] text-slate-400 font-medium">
                            Modificar reporte en seguimiento
                        </p>
                    </div>
                </div>

                <button onclick="closeModalEdicion()" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <form id="formEdicion" action="" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3 text-xs" onsubmit="return validarTipoHallazgo(this)">
                @csrf
                @method('PUT')
                <input type="hidden" id="editInspeccionId" name="id">

                <!-- 1. Responsable -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Nombre del Responsable *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-user text-[11px]"></i>
                        </span>
                        <input type="text" name="responsable" id="editInputResponsable" required maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$" title="Solo letras y espacios" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')" class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white focus:bg-white focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 transition text-xs font-semibold text-slate-800 placeholder:text-slate-400">
                    </div>
                </div>

                <!-- 2. Lugar y Líder de Unidad (2 columnas) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <!-- Lugar de Formación -->
                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">Lugar de Formación *</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-location-dot text-[11px]"></i>
                            </span>
                            <select name="lugar_id" id="editInputLugar" required class="w-full pl-8 pr-7 py-2 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white focus:bg-white focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 transition text-xs font-semibold text-slate-800 appearance-none cursor-pointer">
                                <option value="" disabled>Ambiente...</option>
                                @forelse($lugares as $lug)
                                    <option value="{{ $lug->id_lugar }}">{{ $lug->nombre }}</option>
                                @empty
                                    <option value="" disabled>Sin lugares registrados</option>
                                @endforelse
                            </select>
                            <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                <i class="fa-solid fa-chevron-down text-[9px]"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Líder de Unidad -->
                    <div class="space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">Líder de Unidad</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-building-user text-[11px]"></i>
                            </span>
                            <input type="text" name="lider_unidad" id="editInputLiderUnidad" maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$" title="Solo letras y espacios" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')" placeholder="Ej: Ing. Carlos / TIC" class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white focus:bg-white focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 transition text-xs font-semibold text-slate-800 placeholder:text-slate-400">
                        </div>
                    </div>
                </div>

                <!-- 3. Fecha de Inspección -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Fecha de Inspección *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-calendar text-[11px]"></i>
                        </span>
                        <input type="date" name="fecha_inspeccion" id="editInputFechaInspeccion" min="{{ \Carbon\Carbon::now('America/Bogota')->format('Y-m-d') }}" required class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white focus:bg-white focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 transition text-xs font-semibold text-slate-800">
                    </div>
                </div>

                <!-- 4. Actos / Condiciones -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Tipo de Hallazgo *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <div id="editCardActos" onclick="toggleEditReporte('Actos')" class="p-2 rounded-xl border border-slate-200 bg-white hover:border-emerald-300 transition-all cursor-pointer select-none flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-800">Actos Inseguros</span>
                            <div id="editCheckIndicatorActos" class="w-4 h-4 rounded border border-slate-300 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-check text-[9px] text-white opacity-0"></i>
                            </div>
                            <input type="checkbox" name="check_actos" id="editCheckActos" value="1" class="hidden">
                        </div>

                        <div id="editCardCondiciones" onclick="toggleEditReporte('Condiciones')" class="p-2 rounded-xl border border-slate-200 bg-white hover:border-emerald-300 transition-all cursor-pointer select-none flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-800">Condiciones Inseguras</span>
                            <div id="editCheckIndicatorCondiciones" class="w-4 h-4 rounded border border-slate-300 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-check text-[9px] text-white opacity-0"></i>
                            </div>
                            <input type="checkbox" name="check_condiciones" id="editCheckCondiciones" value="1" class="hidden">
                        </div>
                    </div>
                </div>

                <!-- 5. Descripción -->
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-bold text-slate-700">Descripción *</label>
                        <span class="text-[10px] font-bold text-slate-400 font-mono" id="editContadorPalabras">0/700 palabras</span>
                    </div>
                    <textarea name="descripcion" id="editInputDescripcion" rows="2" required maxlength="1000" oninput="contarPalabrasEdit(this)" placeholder="Describa el hallazgo..." class="w-full p-2.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white focus:bg-white focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-[#39A900]/20 transition text-xs font-medium text-slate-800 resize-none leading-snug"></textarea>
                </div>

                <!-- 6. Evidencia Fotográfica -->
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-bold text-slate-700">Evidencia Fotográfica</label>
                        <span class="text-[10px] font-bold text-[#39A900] font-mono" id="editContadorFotos">0/3 imágenes</span>
                    </div>
                    <input type="file" name="fotos[]" id="editInputFotosFiles" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple onchange="manejarFotosEdit(event)" class="hidden">
                    <input type="hidden" name="fotos_base64" id="editInputFotosBase64">
                    
                    <label for="editInputFotosFiles" class="border border-dashed border-slate-300 hover:border-[#39A900]/60 hover:bg-emerald-50/30 rounded-xl px-3 py-2 flex items-center justify-between cursor-pointer bg-slate-50/40 transition">
                        <span class="text-[11px] font-semibold text-slate-700"><i class="fa-solid fa-camera mr-1 text-[#39A900]"></i> Cambiar / Añadir fotografías</span>
                        <span class="text-[10px] text-slate-400">Máx. 3</span>
                    </label>
                    <div id="editFotosPreviewContainer" class="flex flex-wrap gap-2 pt-1 hidden"></div>
                </div>

                <!-- 7. Sección Condicional: Fecha de Seguimiento -->
                <div id="editSeccionFechaSeguimiento" class="p-3 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 space-y-1.5 transition-all">
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-bold text-emerald-800">
                            <i class="fa-regular fa-calendar-check mr-1 text-[#39A900]"></i> Fecha Límite de Seguimiento *
                        </label>
                        <span class="text-[10px] text-[#39A900] font-semibold">Plazo de verificación</span>
                    </div>
                    <input type="date" name="fecha_seguimiento" id="editInputFechaSeguimiento" min="{{ \Carbon\Carbon::now('America/Bogota')->format('Y-m-d') }}" class="w-full px-3 py-1.5 rounded-xl border border-emerald-200 bg-white focus:outline-none focus:border-[#39A900] text-xs font-semibold text-slate-800">
                </div>

                <!-- 8. Fila Inferior: Toggle Seguimiento y Botones -->
                <div class="flex items-center justify-between pt-2.5 border-t border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="seguimiento" id="editCheckSeguimiento" value="1" onchange="toggleEditSeguimientoCalendario(this)" class="w-4 h-4 rounded text-[#39A900] focus:ring-[#39A900]/20 focus:border-[#39A900] border-slate-300 accent-[#39A900] cursor-pointer">
                        <span class="text-[11px] font-bold text-slate-700">En Seguimiento</span>
                    </label>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeModalEdicion()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#2d8500] border border-emerald-200 hover:border-emerald-300 text-xs font-bold shadow-xs transition cursor-pointer">
                            <i class="fa-solid fa-check text-xs"></i>
                            <span>Guardar</span>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    var editImagenesCargadas = [];
    var currentCardElementForEdit = null;
    var urlActualizarBase = "{{ url('Sst/aprendiz/inspecciones/actualizar') }}";

    // Visor de Imágenes en Modal Mediano (Lightbox interno)
    var visorGaleria = [];
    var visorIndiceActual = 0;

    function abrirVisorImagen(src, galeria = [], idx = 0) {
        if (Array.isArray(galeria) && galeria.length > 0) {
            visorGaleria = galeria;
            visorIndiceActual = (idx >= 0 && idx < galeria.length) ? idx : 0;
        } else {
            visorGaleria = [src];
            visorIndiceActual = 0;
        }
        actualizarVistaVisor();
        const modal = document.getElementById('modalVisorImagen');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function cerrarVisorImagen() {
        const modal = document.getElementById('modalVisorImagen');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function cambiarFotoVisor(delta) {
        if (visorGaleria.length <= 1) return;
        visorIndiceActual = (visorIndiceActual + delta + visorGaleria.length) % visorGaleria.length;
        actualizarVistaVisor();
    }

    function actualizarVistaVisor() {
        const imgEl = document.getElementById('visorImagenSrc');
        const contadorEl = document.getElementById('visorContador');
        const btnPrev = document.getElementById('btnVisorPrev');
        const btnNext = document.getElementById('btnVisorNext');

        if (imgEl && visorGaleria.length > 0) {
            imgEl.src = visorGaleria[visorIndiceActual];
        }
        if (contadorEl) {
            contadorEl.textContent = `${visorIndiceActual + 1} / ${visorGaleria.length}`;
        }
        if (btnPrev && btnNext) {
            if (visorGaleria.length > 1) {
                btnPrev.classList.remove('hidden');
                btnNext.classList.remove('hidden');
            } else {
                btnPrev.classList.add('hidden');
                btnNext.classList.add('hidden');
            }
        }
    }

    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('modalVisorImagen');
        if (modal && !modal.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                cerrarVisorImagen();
            } else if (e.key === 'ArrowLeft') {
                cambiarFotoVisor(-1);
            } else if (e.key === 'ArrowRight') {
                cambiarFotoVisor(1);
            }
        }
    });

    function closeModalEdicion() {
        document.getElementById('modalEdicion').classList.add('hidden');
    }

    function closeModalDetalle() {
        document.getElementById('modalDetalle').classList.add('hidden');
    }

    // Abre el modal para ver la información detallada (solo lectura) al tocar la tarjeta
    function abrirModalDetalle(card) {
        currentCardElementForEdit = card;
        let data;
        const rawBase64 = card.getAttribute('data-raw');
        if (rawBase64) {
            try {
                const decoded = decodeURIComponent(escape(atob(rawBase64)));
                data = JSON.parse(decoded);
            } catch (e) {
                try {
                    data = JSON.parse(atob(rawBase64));
                } catch (e2) {
                }
            }
        }
        if (!data) {
            const raw = card.getAttribute('data-item');
            try {
                data = typeof raw === 'string' ? JSON.parse(raw) : raw;
            } catch (e) {
                return;
            }
        }
        if (!data) return;

        // Tipo de inspección
        const tipo = data.tipo_inspeccion || 'Inspección de Seguridad';
        document.getElementById('detalleTipoTexto').textContent = tipo;
        const dot = document.getElementById('detalleDotTipo');
        if (tipo.toLowerCase().includes('condici')) {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0';
        } else {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0';
        }

        // Estado Badge
        const badgeEstado = document.getElementById('detalleBadgeEstado');
        if (data.seguimiento) {
            badgeEstado.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-800 border border-amber-300';
            const fSeg = data.fecha_seguimiento_formato || data.fecha_seguimiento;
            badgeEstado.innerHTML = `<i class="fa-regular fa-clock text-[10px]"></i> <span>Seguimiento ${fSeg ? `(${fSeg})` : ''}</span>`;
        } else {
            badgeEstado.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-300';
            badgeEstado.innerHTML = '<i class="fa-solid fa-check text-[10px]"></i> <span>Finalizada</span>';
        }

        // Ficha técnica
        document.getElementById('detalleLugar').textContent = data.lugar_nombre || 'Ambiente de Formación';
        document.getElementById('detalleFecha').textContent = data.fecha_inspeccion_formato || data.fecha_hora_texto || (data.fecha_inspeccion || 'Sin fecha');
        document.getElementById('detalleResponsable').textContent = data.responsable || 'Aprendiz SST';
        document.getElementById('detalleLider').textContent = data.lider_unidad || 'Sin asignar';

        // Banner de seguimiento
        const bannerSeg = document.getElementById('detalleBannerSeguimiento');
        if (data.seguimiento && (data.fecha_seguimiento || data.fecha_seguimiento_formato)) {
            bannerSeg.classList.remove('hidden');
            document.getElementById('detalleFechaSeguimientoTexto').textContent = data.fecha_seguimiento_formato || data.fecha_seguimiento;
        } else {
            bannerSeg.classList.add('hidden');
        }

        // Descripción
        document.getElementById('detalleDescripcion').textContent = data.descripcion || 'Sin observaciones registradas.';

        // Galería de fotos
        const fotos = Array.isArray(data.evidencias) ? data.evidencias : [];
        const contFotos = document.getElementById('detalleFotosContainer');
        const gridFotos = document.getElementById('detalleFotosGrid');
        gridFotos.innerHTML = '';
        contFotos.classList.remove('hidden');

        if (fotos.length > 0) {
            document.getElementById('detalleTotalFotosTexto').textContent = `${fotos.length}/3 imágenes`;
            fotos.forEach((url, idx) => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-900/5 aspect-video group cursor-pointer shadow-2xs hover:shadow-md transition';
                itemDiv.innerHTML = `
                    <img src="${url}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="Evidencia #${idx+1}">
                    <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded-md bg-slate-900/80 text-white text-[9px] font-bold">Foto #${idx+1}</span>
                    <div class="absolute inset-0 bg-slate-900/25 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="px-2.5 py-1 rounded-xl bg-slate-900/85 text-white text-[10px] font-bold flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-expand text-[9px]"></i> Ver imagen
                        </span>
                    </div>
                `;
                itemDiv.onclick = (e) => {
                    e.stopPropagation();
                    abrirVisorImagen(url, fotos, idx);
                };
                gridFotos.appendChild(itemDiv);
            });
        } else {
            document.getElementById('detalleTotalFotosTexto').textContent = '0/3 imágenes';
            gridFotos.innerHTML = `
                <div class="col-span-2 sm:col-span-3 p-3 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-slate-400 text-center text-xs flex items-center justify-center gap-2">
                    <i class="fa-regular fa-image text-slate-400"></i>
                    <span>Sin fotografías adjuntas en este reporte (0/3)</span>
                </div>
            `;
        }

        // Renderizar historial de seguimientos en el modal de detalle
        const contHist = document.getElementById('detalleHistorialSeguimientos');
        const listaHist = document.getElementById('detalleHistorialLista');
        const seguimientos = Array.isArray(data.seguimientos) ? data.seguimientos : [];
        if (contHist && listaHist) {
            if (seguimientos.length > 0) {
                contHist.classList.remove('hidden');
                listaHist.innerHTML = '';
                seguimientos.forEach((seg, sIdx) => {
                    const card = document.createElement('div');
                    card.className = 'p-3 rounded-2xl bg-slate-50/90 border border-slate-200/80 space-y-2 text-xs';
                    const pasoNum = seg.paso || (sIdx + 1);
                    const esFinal = seg.estado === 'completada';
                    const badgeHtml = esFinal
                        ? '<span class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">Finalizado</span>'
                        : '<span class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200">En Seguimiento</span>';

                    card.innerHTML = `
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-extrabold text-slate-900">Paso ${pasoNum} • ${seg.usuario || 'Aprendiz SST'}</span>
                            <div class="flex items-center gap-1.5">
                                ${badgeHtml}
                                <span class="text-[10px] text-slate-400 font-semibold">${seg.fecha || ''}</span>
                            </div>
                        </div>
                        <p class="text-slate-700 whitespace-pre-line leading-relaxed">${seg.observacion || ''}</p>
                    `;

                    const segFotos = Array.isArray(seg.evidencias) ? seg.evidencias : [];
                    if (segFotos.length > 0) {
                        const grid = document.createElement('div');
                        grid.className = 'grid grid-cols-3 gap-2 pt-1';
                        segFotos.forEach((url, fIdx) => {
                            const thumb = document.createElement('div');
                            thumb.className = 'relative rounded-xl overflow-hidden border border-slate-200 aspect-video cursor-pointer group';
                            thumb.innerHTML = `<img src="${url}" class="w-full h-full object-cover group-hover:scale-105 transition" alt="Evidencia paso ${pasoNum}">`;
                            thumb.onclick = (ev) => {
                                ev.stopPropagation();
                                abrirVisorImagen(url, segFotos, fIdx);
                            };
                            grid.appendChild(thumb);
                        });
                        card.appendChild(grid);
                    }
                    listaHist.appendChild(card);
                });
            } else {
                contHist.classList.add('hidden');
                listaHist.innerHTML = '';
            }
        }

        // Botón editar desde detalle
        const btnEdit = document.getElementById('btnEditarDesdeDetalle');
        btnEdit.onclick = function() {
            closeModalDetalle();
            abrirModalEdicion(currentCardElementForEdit);
        };

        // Mostrar modal
        document.getElementById('modalDetalle').classList.remove('hidden');
    }

    var fotosAvanceBase64 = [];

    function abrirModalAvance(cardElement) {
        if (!cardElement) return;
        let data;
        const rawBase64 = cardElement.getAttribute('data-raw');
        if (rawBase64) {
            try { data = JSON.parse(decodeURIComponent(escape(atob(rawBase64)))); } catch(e) {}
        }
        if (!data) {
            try { data = JSON.parse(cardElement.getAttribute('data-item')); } catch(e) { return; }
        }

        document.getElementById('formAvanceSeguimiento').action = "{{ url('Sst/aprendiz/inspecciones/atender') }}/" + data.id;
        document.getElementById('avanceSubtitulo').textContent = `${data.tipo_inspeccion || 'Inspección'} • ${data.lugar_nombre || ''}`;
        const obsInput = document.getElementById('avanceObservacion');
        obsInput.value = '';
        actualizarContadorAvanceObservacion(obsInput, false);
        document.getElementById('avanceFechaSeguimiento').value = data.fecha_seguimiento || '';

        const chk = document.getElementById('checkMantenerSeguimiento');
        chk.checked = true;
        toggleMantenerSeguimientoAvance(chk);

        fotosAvanceBase64 = [];
        renderPreviewFotosAvance();

        // Renderizar historial previo dentro del modal de avance
        const histBox = document.getElementById('avanceHistorialBox');
        const histList = document.getElementById('avanceHistorialLista');
        const seguimientos = Array.isArray(data.seguimientos) ? data.seguimientos : [];
        if (seguimientos.length > 0) {
            histBox.classList.remove('hidden');
            histList.innerHTML = '';
            seguimientos.forEach((seg, sIdx) => {
                const div = document.createElement('div');
                div.className = 'p-2.5 rounded-xl bg-white border border-slate-200/80 space-y-1.5 text-[11px]';
                div.innerHTML = `
                    <div class="flex items-center justify-between">
                        <strong class="text-slate-900">Paso ${seg.paso || (sIdx + 1)} • ${seg.usuario || 'Aprendiz SST'}</strong>
                        <span class="text-[10px] text-slate-400 font-semibold">${seg.fecha || ''}</span>
                    </div>
                    <p class="text-slate-700 whitespace-pre-line">${seg.observacion || ''}</p>
                `;
                const segFotos = Array.isArray(seg.evidencias) ? seg.evidencias : [];
                if (segFotos.length > 0) {
                    const g = document.createElement('div');
                    g.className = 'flex items-center gap-1.5 flex-wrap pt-0.5';
                    segFotos.forEach((url, fIdx) => {
                        const imgWrap = document.createElement('img');
                        imgWrap.src = url;
                        imgWrap.className = 'w-12 h-12 rounded-lg object-cover border border-slate-200 cursor-pointer hover:opacity-80';
                        imgWrap.onclick = () => abrirVisorImagen(url, segFotos, fIdx);
                        g.appendChild(imgWrap);
                    });
                    div.appendChild(g);
                }
                histList.appendChild(div);
            });
        } else {
            histBox.classList.add('hidden');
            histList.innerHTML = '';
        }

        document.getElementById('modalAvanceSeguimiento').classList.remove('hidden');
    }

    function actualizarContadorAvanceObservacion(textarea, fueRecortado = false) {
        if (!textarea) return;
        const maxLen = parseInt(textarea.getAttribute('maxlength') || '1000', 10);
        let valor = textarea.value.replace(/\r\n?/g, '\n');
        let recortado = Boolean(fueRecortado);

        if (valor.length > maxLen) {
            valor = valor.slice(0, maxLen);
            recortado = true;
        }
        if (textarea.value !== valor) {
            textarea.value = valor;
        }

        const len = valor.length;
        const contador = document.getElementById('avanceContadorCaracteres');
        const msg = document.getElementById('avanceObservacionLimiteMsg');

        if (contador) {
            contador.textContent = `${len}/${maxLen} caracteres`;
            contador.classList.toggle('text-amber-600', len >= maxLen);
            contador.classList.toggle('text-slate-400', len < maxLen);
        }

        if (msg) {
            const span = msg.querySelector('span');
            if (recortado) {
                if (span) span.textContent = `Solo se permiten máximo ${maxLen} caracteres (el texto se recortó al límite).`;
                msg.classList.remove('hidden');
            } else if (len >= maxLen) {
                if (span) span.textContent = `Solo se permiten máximo ${maxLen} caracteres.`;
                msg.classList.remove('hidden');
            } else {
                msg.classList.add('hidden');
            }
        }
    }

    (function initAvanceObservacionLimite() {
        const obs = document.getElementById('avanceObservacion');
        if (!obs || obs.dataset.limiteInit) return;
        obs.dataset.limiteInit = '1';

        obs.addEventListener('paste', function(e) {
            const maxLen = parseInt(obs.getAttribute('maxlength') || '1000', 10);
            const clip = (e.clipboardData || window.clipboardData);
            if (!clip) return;
            const pasted = (clip.getData('text') || '').replace(/\r\n?/g, '\n');
            const selLen = Math.max(0, (obs.selectionEnd || 0) - (obs.selectionStart || 0));
            const totalEstimado = (obs.value.length - selLen) + pasted.length;
            if (totalEstimado > maxLen) {
                setTimeout(() => actualizarContadorAvanceObservacion(obs, true), 0);
            }
        });

        obs.addEventListener('keydown', function(e) {
            const maxLen = parseInt(obs.getAttribute('maxlength') || '1000', 10);
            const selLen = Math.max(0, (obs.selectionEnd || 0) - (obs.selectionStart || 0));
            if (obs.value.length >= maxLen && selLen === 0 && !e.ctrlKey && !e.metaKey && !e.altKey && e.key && e.key.length === 1) {
                actualizarContadorAvanceObservacion(obs, false);
            }
        });
    })();

    function closeModalAvance() {
        document.getElementById('modalAvanceSeguimiento').classList.add('hidden');
    }

    function toggleMantenerSeguimientoAvance(checkbox) {
        const secFecha = document.getElementById('avanceSeccionFecha');
        const hint = document.getElementById('avanceEstadoHint');
        const btn = document.getElementById('btnGuardarAvance');
        if (checkbox.checked) {
            secFecha.classList.remove('hidden');
            hint.textContent = 'Si lo desmarcas, esta inspección quedará Finalizada.';
            btn.querySelector('span').textContent = 'Guardar Avance';
        } else {
            secFecha.classList.add('hidden');
            hint.textContent = 'Al guardar, la inspección se marcará como Finalizada.';
            btn.querySelector('span').textContent = 'Finalizar Inspección';
        }
    }

    var avanceSelectedFiles = [];

    function syncAvanceFileInput() {
        const input = document.getElementById('avanceInputFotos');
        if (!input) return;
        const dt = new DataTransfer();
        avanceSelectedFiles.forEach(f => dt.items.add(f));
        input.files = dt.files;
    }

    function procesarFotosAvance(input) {
        const validFiles = typeof window.sstFiltrarImagenesEvidencia === 'function'
            ? window.sstFiltrarImagenesEvidencia(input.files, 'dropZoneAvanceFoto')
            : Array.from(input.files || []);
        const file = validFiles[0];
        if (!file) {
            syncAvanceFileInput();
            return;
        }
        avanceSelectedFiles = [file];
        syncAvanceFileInput();
        const reader = new FileReader();
        reader.onload = function(e) {
            fotosAvanceBase64 = [e.target.result];
            renderPreviewFotosAvance();
        };
        reader.readAsDataURL(file);
    }

    function eliminarFotoAvance(idx) {
        fotosAvanceBase64.splice(idx, 1);
        avanceSelectedFiles.splice(idx, 1);
        syncAvanceFileInput();
        renderPreviewFotosAvance();
    }

    function renderPreviewFotosAvance() {
        const container = document.getElementById('avancePreviewFotos');
        const counter = document.getElementById('avanceContadorFotos');
        if (!container) return;

        if (fotosAvanceBase64.length === 0 && avanceSelectedFiles.length > 0) {
            avanceSelectedFiles = [];
            syncAvanceFileInput();
        }
        if (counter) counter.textContent = `${fotosAvanceBase64.length}/1 foto`;

        if (fotosAvanceBase64.length === 0) {
            container.classList.add('hidden');
            container.innerHTML = '';
            return;
        }

        container.classList.remove('hidden');
        container.innerHTML = fotosAvanceBase64.map((src, idx) => `
            <div class="relative rounded-xl overflow-hidden border border-slate-200 aspect-video bg-slate-50">
                <img src="${src}" class="w-full h-full object-cover" alt="Preview ${idx + 1}">
                <button type="button" onclick="eliminarFotoAvance(${idx})" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] flex items-center justify-center shadow-xs cursor-pointer hover:bg-rose-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        `).join('');
    }

    // Abre el modal con los campos del formulario llenos para la inspección seleccionada
    function abrirModalEdicion(elementOrData) {
        let data;
        if (elementOrData instanceof HTMLElement) {
            const rawBase64 = elementOrData.getAttribute('data-raw');
            if (rawBase64) {
                try {
                    const decoded = decodeURIComponent(escape(atob(rawBase64)));
                    data = JSON.parse(decoded);
                } catch (e) {
                    try {
                        data = JSON.parse(atob(rawBase64));
                    } catch (e2) {
                    }
                }
            }
            if (!data) {
                const raw = elementOrData.getAttribute('data-item');
                try {
                    data = typeof raw === 'string' ? JSON.parse(raw) : raw;
                } catch (e) {
                    return;
                }
            }
        } else {
            data = elementOrData;
        }

        if (!data) return;

        document.getElementById('editInspeccionId').value = data.id;
        document.getElementById('formEdicion').action = `${urlActualizarBase}/${data.id}`;
        
        document.getElementById('editInputResponsable').value = data.responsable || '';
        document.getElementById('editInputLugar').value = data.lugar_id || '';
        document.getElementById('editInputLiderUnidad').value = data.lider_unidad || '';
        document.getElementById('editInputFechaInspeccion').value = data.fecha_inspeccion || '';
        document.getElementById('editInputDescripcion').value = data.descripcion || '';
        contarPalabrasEdit(document.getElementById('editInputDescripcion'));

        // Configurar tipo de inspección (Actos / Condiciones)
        const tipo = (data.tipo_inspeccion || '').toLowerCase();
        const tieneActos = tipo.includes('acto');
        const tieneCondiciones = tipo.includes('condici');

        setCheckboxEstado('edit', 'Actos', tieneActos);
        setCheckboxEstado('edit', 'Condiciones', tieneCondiciones);

        // Configurar seguimiento y calendario
        const checkSeg = document.getElementById('editCheckSeguimiento');
        checkSeg.checked = !!data.seguimiento;
        toggleEditSeguimientoCalendario(checkSeg);
        document.getElementById('editInputFechaSeguimiento').value = data.fecha_seguimiento || '';

        // Cargar fotos existentes
        editImagenesCargadas = Array.isArray(data.evidencias) ? [...data.evidencias] : [];
        renderizarPrevisualizacionesEdit();

        document.getElementById('modalEdicion').classList.remove('hidden');
    }

    function setCheckboxEstado(prefix, tipo, activo) {
        const checkId = prefix ? `${prefix}Check${tipo}` : `check${tipo}`;
        const cardId = prefix ? `${prefix}Card${tipo}` : `card${tipo}`;
        const indicatorId = prefix ? `${prefix}CheckIndicator${tipo}` : `checkIndicator${tipo}`;

        const checkbox = document.getElementById(checkId);
        const card = document.getElementById(cardId);
        const indicator = document.getElementById(indicatorId);
        const icon = indicator ? indicator.querySelector('i') : null;

        if (!checkbox || !card || !indicator) return;

        checkbox.checked = activo;
        if (activo) {
            card.classList.add('border-[#39A900]', 'bg-emerald-50/50');
            card.classList.remove('border-slate-200', 'bg-white');
            indicator.classList.add('border-[#39A900]', 'bg-emerald-500');
            indicator.classList.remove('border-slate-300');
            if (icon) icon.classList.remove('opacity-0');
        } else {
            card.classList.remove('border-[#39A900]', 'bg-emerald-50/50');
            card.classList.add('border-slate-200', 'bg-white');
            indicator.classList.remove('border-[#39A900]', 'bg-emerald-500');
            indicator.classList.add('border-slate-300');
            if (icon) icon.classList.add('opacity-0');
        }
    }

    function toggleEditSeguimientoCalendario(checkbox) {
        const seccion = document.getElementById('editSeccionFechaSeguimiento');
        const input = document.getElementById('editInputFechaSeguimiento');
        if (checkbox.checked) {
            seccion.classList.remove('hidden');
            if (input && !input.value) {
                const hoy = new Date();
                hoy.setDate(hoy.getDate() + 7);
                input.value = hoy.toISOString().split('T')[0];
            }
        } else {
            seccion.classList.add('hidden');
        }
    }

    function toggleEditReporte(tipo) {
        const checkbox = document.getElementById(`editCheck${tipo}`);
        setCheckboxEstado('edit', tipo, !checkbox.checked);
    }

    function validarTipoHallazgo(form) {
        const checkActos = form.querySelector('[name="check_actos"]');
        const checkCond = form.querySelector('[name="check_condiciones"]');
        const actosActivo = checkActos && checkActos.checked;
        const condActivo = checkCond && checkCond.checked;

        if (!actosActivo && !condActivo) {
            alert('Por favor, selecciona al menos un Tipo de Hallazgo (Actos Inseguros o Condiciones Inseguras).');
            return false;
        }
        return true;
    }

    function contarPalabrasEdit(textarea) {
        const texto = textarea.value.trim();
        const numPalabras = texto ? texto.split(/\s+/).length : 0;
        document.getElementById('editContadorPalabras').textContent = `${numPalabras}/700 palabras`;
    }

    function mostrarAvisoLimiteFotosEdit(mostrar) {
        const container = document.getElementById('editFotosPreviewContainer');
        if (!container || !container.parentElement) return;
        const msgId = 'editFotosPreviewContainer_limite_msg';
        let msgEl = document.getElementById(msgId);
        if (mostrar) {
            if (!msgEl) {
                msgEl = document.createElement('p');
                msgEl.id = msgId;
                msgEl.className = 'text-[10.5px] font-semibold text-amber-600 flex items-center gap-1 mt-1';
                msgEl.innerHTML = '<i class="fa-solid fa-circle-info"></i><span>Solo se permiten máximo 3 imágenes en este formulario.</span>';
                container.insertAdjacentElement('afterend', msgEl);
            }
            msgEl.classList.remove('hidden');
        } else if (msgEl) {
            msgEl.classList.add('hidden');
        }
    }

    // Fotos Edición (Máx. 3 estricto)
    function manejarFotosEdit(event) {
        const input = event.target;
        const files = Array.from(input.files || []);
        const disponibles = Math.max(0, 3 - editImagenesCargadas.length);
        const excedio = files.length > disponibles;
        mostrarAvisoLimiteFotosEdit(excedio);

        files.slice(0, disponibles).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (editImagenesCargadas.length >= 3) return;
                editImagenesCargadas.push(e.target.result);
                renderizarPrevisualizacionesEdit();
            };
            reader.readAsDataURL(file);
        });
        input.value = '';
    }

    function renderizarPrevisualizacionesEdit() {
        const container = document.getElementById('editFotosPreviewContainer');
        container.innerHTML = '';
        document.getElementById('editContadorFotos').textContent = `${editImagenesCargadas.length}/3 imágenes`;
        document.getElementById('editInputFotosBase64').value = JSON.stringify(editImagenesCargadas);
        if (editImagenesCargadas.length < 3) {
            mostrarAvisoLimiteFotosEdit(false);
        }

        if (editImagenesCargadas.length > 0) {
            container.classList.remove('hidden');
            editImagenesCargadas.forEach((src, idx) => {
                const div = document.createElement('div');
                div.className = 'relative inline-block';
                div.innerHTML = `
                    <img src="${src}" class="w-12 h-12 object-cover rounded-lg border border-slate-200">
                    <button type="button" onclick="eliminarFotoEdit(${idx})" class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-500 text-white flex items-center justify-center text-[9px] hover:bg-rose-600 transition shadow-xs cursor-pointer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                `;
                container.appendChild(div);
            });
        } else {
            container.classList.add('hidden');
        }
    }

    function eliminarFotoEdit(idx) {
        editImagenesCargadas.splice(idx, 1);
        renderizarPrevisualizacionesEdit();
    }

    var paginaActualInspeccion = 1;
    var itemsPorPaginaInspeccion = 10;

    function renderPaginacionInspecciones(matchingCards) {
        const total = matchingCards.length;
        const totalPaginas = Math.ceil(total / itemsPorPaginaInspeccion) || 1;
        if (paginaActualInspeccion > totalPaginas) paginaActualInspeccion = totalPaginas;
        if (paginaActualInspeccion < 1) paginaActualInspeccion = 1;

        matchingCards.forEach((card, idx) => {
            const start = (paginaActualInspeccion - 1) * itemsPorPaginaInspeccion;
            const end = start + itemsPorPaginaInspeccion;
            if (idx >= start && idx < end) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        let nav = document.getElementById('paginacionInspecciones');
        if (!nav) {
            nav = document.createElement('div');
            nav.id = 'paginacionInspecciones';
            nav.className = 'pt-5 mt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3';
            const cont = document.getElementById('contenedorInspecciones');
            if (cont && cont.parentNode) cont.parentNode.appendChild(nav);
        }

        if (total <= itemsPorPaginaInspeccion) {
            nav.style.display = 'none';
            return;
        }

        nav.style.display = 'flex';
        const startNum = (paginaActualInspeccion - 1) * itemsPorPaginaInspeccion + 1;
        const endNum = Math.min(paginaActualInspeccion * itemsPorPaginaInspeccion, total);

        let btnsHtml = '';
        for (let i = 1; i <= totalPaginas; i++) {
            if (i === paginaActualInspeccion) {
                btnsHtml += `<button type="button" class="w-8 h-8 rounded-xl bg-[#39A900] text-white font-bold text-xs shadow-xs">${i}</button>`;
            } else {
                btnsHtml += `<button type="button" onclick="irPaginaInspeccion(${i})" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer">${i}</button>`;
            }
        }

        nav.innerHTML = `
            <span class="text-xs font-semibold text-slate-500">Mostrando <strong class="text-slate-800">${startNum}-${endNum}</strong> de <strong class="text-slate-800">${total}</strong> inspecciones en seguimiento</span>
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="irPaginaInspeccion(${paginaActualInspeccion - 1})" ${paginaActualInspeccion === 1 ? 'disabled class="px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold opacity-60 cursor-not-allowed"' : 'class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer"'}>
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>
                ${btnsHtml}
                <button type="button" onclick="irPaginaInspeccion(${paginaActualInspeccion + 1})" ${paginaActualInspeccion === totalPaginas ? 'disabled class="px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold opacity-60 cursor-not-allowed"' : 'class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer"'}>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>
            </div>
        `;
    }

    function irPaginaInspeccion(p) {
        paginaActualInspeccion = p;
        filtrarInspecciones();
        const cont = document.getElementById('contenedorInspecciones');
        if (cont) window.scrollTo({ top: cont.offsetTop - 100, behavior: 'smooth' });
    }

    function filtrarInspecciones() {
        const input = document.getElementById('inputBuscarInspeccion');
        const query = (input ? input.value : '').toLowerCase().trim();
        const cards = Array.from(document.querySelectorAll('#contenedorInspecciones .item-card'));

        cards.forEach(card => card.style.display = 'none');

        const matching = cards.filter(card => {
            const text = card.innerText.toLowerCase();
            return !query || text.includes(query);
        });

        renderPaginacionInspecciones(matching);

        const conteoEl = document.getElementById('conteoInspecciones');
        if (conteoEl) {
            conteoEl.textContent = matching.length;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        filtrarInspecciones();
    });
    function confirmDeleteInspeccion(btn) {
        const form = btn.closest('form');
        sstConfirmDelete({
            title: '¿Eliminar Inspección?',
            text: '¿Está seguro de eliminar esta inspección de la base de datos?'
        }).then(res => {
            if (res.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    }
</script>
@endsection
