@extends('sst::components.layouts.admin')

@section('title', 'Categoría de Tipos de Eventos • SST')

@section('content')
@php
    $categories = [
        'accidente' => [
            'title' => 'Accidentes',
            'singular' => 'Accidente',
            'subtitle' => 'Catálogo de tipos de accidentes de trabajo',
            'icon' => 'fa-burst',
            'border_color' => 'border-l-rose-500',
            'icon_bg' => 'bg-rose-50 text-rose-600',
            'badge_bg' => 'bg-rose-100 text-rose-800',
            'empty_text' => 'No hay tipos de accidentes registrados aún.',
        ],
        'incidente' => [
            'title' => 'Incidentes',
            'singular' => 'Incidente',
            'subtitle' => 'Catálogo de tipos de incidentes y casi-accidentes',
            'icon' => 'fa-triangle-exclamation',
            'border_color' => 'border-l-amber-500',
            'icon_bg' => 'bg-amber-50 text-amber-600',
            'badge_bg' => 'bg-amber-100 text-amber-800',
            'empty_text' => 'No hay tipos de incidentes registrados aún.',
        ],
        'riesgo' => [
            'title' => 'Riesgos',
            'singular' => 'Riesgo',
            'subtitle' => 'Catálogo de tipos de riesgos laborales',
            'icon' => 'fa-bolt',
            'border_color' => 'border-l-purple-500',
            'icon_bg' => 'bg-purple-50 text-purple-600',
            'badge_bg' => 'bg-purple-100 text-purple-800',
            'empty_text' => 'No hay tipos de riesgos registrados aún.',
        ],
        'acto_inseguro' => [
            'title' => 'Actos Inseguros',
            'singular' => 'Acto Inseguro',
            'subtitle' => 'Catálogo de comportamientos o actos subestándar',
            'icon' => 'fa-person-falling-burst',
            'border_color' => 'border-l-[#39A900]',
            'icon_bg' => 'bg-emerald-50 text-[#39A900]',
            'badge_bg' => 'bg-emerald-100 text-[#064e3b]',
            'empty_text' => 'No hay actos inseguros registrados aún.',
        ],
        'condicion_insegura' => [
            'title' => 'Condiciones Inseguras',
            'singular' => 'Condición Insegura',
            'subtitle' => 'Catálogo de condiciones físicas o ambientales peligrosas',
            'icon' => 'fa-triangle-exclamation',
            'border_color' => 'border-l-sky-500',
            'icon_bg' => 'bg-sky-50 text-sky-600',
            'badge_bg' => 'bg-sky-100 text-sky-800',
            'empty_text' => 'No hay condiciones inseguras registradas aún.',
        ],
        'lesion' => [
            'title' => 'Lesiones',
            'singular' => 'Lesión',
            'subtitle' => 'Catálogo de tipos de lesiones laborales',
            'icon' => 'fa-heart-pulse',
            'border_color' => 'border-l-red-500',
            'icon_bg' => 'bg-red-50 text-red-600',
            'badge_bg' => 'bg-red-100 text-red-800',
            'empty_text' => 'No hay tipos de lesiones registradas aún.',
        ],
        'tipo_emergencia' => [
            'title' => 'Condiciones de Emergencias',
            'singular' => 'Condición de Emergencia',
            'subtitle' => 'Catálogo de tipos de emergencias o contingencias',
            'icon' => 'fa-fire-extinguisher',
            'border_color' => 'border-l-emerald-500',
            'icon_bg' => 'bg-emerald-50 text-emerald-600',
            'badge_bg' => 'bg-emerald-100 text-emerald-800',
            'empty_text' => 'No hay condiciones de emergencia registradas aún.',
        ],
    ];

    $activeTab = array_key_exists($categoriaActiva ?? '', $categories) ? $categoriaActiva : 'accidente';
    $totalGeneral = collect($itemsPorCategoria ?? [])->flatten(1)->count();
@endphp

<div class="space-y-4 w-full max-w-7xl mx-auto">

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

    <!-- 1. Encabezado Ejecutivo -->
    <div class="bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-5 sm:p-6 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner shrink-0">
                <i class="fa-solid fa-list-check text-lg"></i>
            </div>
            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">Categoría de <span class="text-[#62E31D]">Tipos de Eventos</span></h1>
                <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Administra los 7 catálogos de tipos de eventos desde un solo lugar.</p>
            </div>
        </div>

        <div class="flex items-center shrink-0">
            <button type="button" onclick="openRegisterModal()" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs sm:text-sm font-bold shadow-lg shadow-[#39A900]/30 transition-all duration-200 cursor-pointer group border border-[#62E31D]/40 shrink-0">
                <i class="fa-solid fa-plus text-xs group-hover:rotate-90 transition-transform duration-300"></i>
                <span>Registrar Tipo de Evento</span>
            </button>
        </div>
    </div>

    <!-- 2. Pestañas de Navegación entre las 7 Categorías (Estilo Respuesta a Eventos) -->
    <div class="bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/80 overflow-x-auto lg:overflow-x-visible flex items-center lg:justify-between gap-1 scrollbar-none">
        @foreach($categories as $slug => $cat)
            @php
                $isActive = $slug === $activeTab;
                $items = $itemsPorCategoria[$slug] ?? collect();
                $count = method_exists($items, 'total') ? $items->total() : $items->count();
            @endphp
            <button type="button"
                    onclick="switchTipoEventoTab('{{ $slug }}')"
                    data-tab="{{ $slug }}"
                    class="tipo-tab-btn inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 rounded-xl text-[11px] whitespace-nowrap transition cursor-pointer shrink-0 {{ $isActive ? 'bg-white shadow-xs border border-slate-300 text-slate-900 font-black' : 'bg-transparent hover:bg-white/60 text-slate-500 font-bold border border-transparent' }}">
                <i class="fa-solid {{ $cat['icon'] }} text-[11px]"></i>
                <span>{{ $cat['title'] }}</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black {{ $count > 0 ? $cat['badge_bg'] : 'bg-slate-200/70 text-slate-600' }}">
                    {{ $count }}
                </span>
            </button>
        @endforeach
    </div>

    <!-- 3. Paneles de Tablas para cada Categoría -->
    @foreach($categories as $slug => $cat)
        @php
            $isActive = $slug === $activeTab;
            $items = $itemsPorCategoria[$slug] ?? collect();
        @endphp
        <div id="panel_tipo_{{ $slug }}" class="tipo-tab-panel space-y-4 {{ $isActive ? '' : 'hidden' }}">
            <div class="bg-white rounded-2xl border border-slate-200/80 border-l-[6px] {{ $cat['border_color'] }} shadow-xs overflow-hidden">

                <!-- Encabezado de Categoría + Buscador -->
                <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl {{ $cat['icon_bg'] }} flex items-center justify-center font-bold text-base shrink-0 border border-slate-100 shadow-2xs">
                            <i class="fa-solid {{ $cat['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">{{ $cat['title'] }}</h2>
                            <p class="text-xs text-slate-400 font-semibold truncate">{{ $cat['subtitle'] }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <div class="relative w-full sm:w-56">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>
                            <input type="text"
                                   id="buscar_tipo_{{ $slug }}"
                                   onkeyup="filterTipoEventoRows('buscar_tipo_{{ $slug }}', 'tabla_tipo_{{ $slug }}', 'count_tipo_{{ $slug }}')"
                                   placeholder="Buscar en {{ strtolower($cat['title']) }}..."
                                   class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition">
                        </div>

                        <span class="text-[11px] font-black tracking-wider text-slate-400 uppercase text-right sm:text-left self-center">
                            <span class="text-sm font-black text-slate-800" id="count_tipo_{{ $slug }}">{{ method_exists($items, 'total') ? $items->total() : $items->count() }}</span> REGISTROS
                        </span>
                    </div>
                </div>

                <!-- Tabla -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse table-fixed" id="tabla_tipo_{{ $slug }}">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-slate-500 text-[11px] font-extrabold uppercase tracking-wider">
                                <th class="py-3 px-4 sm:px-5 w-[26%]">NOMBRE</th>
                                <th class="py-3 px-4 sm:px-5 w-[44%]">DESCRIPCIÓN</th>
                                <th class="py-3 px-4 sm:px-5 text-center w-[14%]">ESTADO</th>
                                <th class="py-3 px-4 sm:px-5 text-center w-[16%]">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 text-xs sm:text-sm font-medium">
                            @forelse($items as $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3 px-4 sm:px-5 font-bold text-slate-900 break-words">
                                        {{ $item->nombre }}
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 text-slate-600">
                                        @if($item->descripcion)
                                            <p class="line-clamp-2 cursor-pointer hover:text-[#2d8500] transition-colors"
                                               onclick="showFullDesc(event, {{ json_encode($item->descripcion) }})"
                                               title="Haz clic para ver la descripción completa">
                                                {{ $item->descripcion }}
                                            </p>
                                        @else
                                            <span class="text-slate-400 italic text-xs">Sin descripción</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 text-center whitespace-nowrap">
                                        @if($item->estado === 'activo')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 sm:px-5 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button"
                                                    onclick="openEditModal({{ $item->id_tipo_evento }}, {{ json_encode($item->tipo_categoria) }}, {{ json_encode($item->nombre) }}, {{ json_encode($item->descripcion ?? '') }}, {{ json_encode($item->estado) }})"
                                                    class="w-8 h-8 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200/80 flex items-center justify-center transition-all duration-150 cursor-pointer shadow-xs hover:scale-105"
                                                    title="Editar">
                                                <i class="fa-regular fa-pen-to-square text-xs"></i>
                                            </button>
                                            <button type="button"
                                                    onclick="openDeleteModal({{ $item->id_tipo_evento }}, {{ json_encode($item->nombre) }}, {{ json_encode($cat['singular']) }})"
                                                    class="w-8 h-8 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 flex items-center justify-center transition-all duration-150 cursor-pointer shadow-xs hover:scale-105"
                                                    title="Eliminar">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="4" class="py-12 px-6 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400 space-y-2">
                                            <i class="fa-solid fa-folder-open text-3xl text-slate-300"></i>
                                            <p class="text-sm font-semibold text-slate-600">{{ $cat['empty_text'] }}</p>
                                            <p class="text-xs text-slate-400">Haz clic en "Registrar Tipo de Evento" para agregar el primero.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($items, 'hasPages') && $items->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30">
                        {{ $items->links() }}
                    </div>
                @endif

            </div>
        </div>
    @endforeach

</div>

<!-- Popover Flotante para Descripción Completa -->
<div id="descPopover" class="fixed z-[60] bg-white rounded-2xl shadow-2xl border border-slate-200 p-4 max-w-sm hidden pointer-events-auto animate-in fade-in zoom-in-95 duration-150">
    <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-2">
        <span class="text-xs font-bold text-[#00324D] uppercase tracking-wider flex items-center gap-1.5">
            <i class="fa-regular fa-file-lines text-[#39A900]"></i> Descripción Completa
        </span>
        <button type="button" onclick="closeDescPopover()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>
    <p id="descPopoverText" class="text-slate-600 text-xs leading-relaxed whitespace-pre-line max-h-60 overflow-y-auto"></p>
</div>

<!-- ========================================== -->
<!-- MODALES INTERACTIVOS (CONEXIÓN BD)          -->
<!-- ========================================== -->

<!-- Modal: Registrar Tipo de Evento -->
<div id="modalRegister" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 w-full max-w-lg max-h-[90vh] overflow-y-auto animate-in fade-in zoom-in duration-200">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-plus text-[#39A900]"></i>
                <span>Registrar Tipo de Evento</span>
            </h3>
            <button type="button" onclick="closeRegisterModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('SST.admin.tipos_eventos.store') }}" method="POST">
            @csrf
            <div class="p-6 space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Tipo de Evento *</label>
                    <select name="tipo_categoria" id="registerCategoriaSelect" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm bg-white cursor-pointer">
                        <option value="" disabled {{ old('tipo_categoria') ? '' : 'selected' }}>Seleccione un tipo de evento...</option>
                        @foreach($categories as $slug => $cat)
                            <option value="{{ $slug }}" {{ old('tipo_categoria') === $slug ? 'selected' : '' }}>{{ $cat['singular'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nombre del Tipo de Evento *</label>
                    <input type="text" name="nombre" required maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$" title="Solo letras y espacios" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')" placeholder="Ej. Caída de diferente nivel / Riesgo biológico" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm" value="{{ old('nombre') }}">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Descripción</label>
                    <textarea name="descripcion" rows="3" maxlength="500" placeholder="Describa el alcance o protocolo asociado..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm">{{ old('descripcion') }}</textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Estado</label>
                    <select name="estado" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm bg-white cursor-pointer">
                        <option value="activo" {{ old('estado', 'activo') === 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ old('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                <button type="button" onclick="closeRegisterModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200/70 transition cursor-pointer">Cancelar</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#064e3b] border border-emerald-200/90 hover:border-emerald-300 shadow-xs transition cursor-pointer">Guardar Registro</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Editar Tipo de Evento -->
<div id="modalEdit" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 w-full max-w-lg max-h-[90vh] overflow-y-auto animate-in fade-in zoom-in duration-200">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-regular fa-pen-to-square text-[#39A900]"></i>
                <span>Editar Tipo de Evento</span>
            </h3>
            <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="editTipoEventoForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Tipo de Evento *</label>
                    <select id="editCategoriaSelect" name="tipo_categoria" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm bg-white cursor-pointer">
                        <option value="" disabled>Seleccione un tipo de evento...</option>
                        @foreach($categories as $slug => $cat)
                            <option value="{{ $slug }}">{{ $cat['singular'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nombre del Tipo de Evento *</label>
                    <input type="text" id="editNombreInput" name="nombre" required maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$" title="Solo letras y espacios" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Descripción</label>
                    <textarea id="editDescInput" name="descripcion" rows="3" maxlength="500" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Estado</label>
                    <select id="editEstadoSelect" name="estado" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition text-sm bg-white cursor-pointer">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200/70 transition cursor-pointer">Cancelar</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#064e3b] border border-emerald-200/90 hover:border-emerald-300 shadow-xs transition cursor-pointer">Actualizar Registro</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Eliminar Tipo de Evento -->
<div id="modalDelete" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-6 text-center">
            <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-4 border border-rose-100">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">¿Eliminar Tipo de <span id="deleteItemCategory">Evento</span>?</h3>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                Estás a punto de eliminar el registro <span id="deleteItemName" class="font-bold text-slate-800"></span>. Esta acción no se puede deshacer.
            </p>
            <form id="deleteTipoEventoForm" action="" method="POST" class="mt-6 flex items-center justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    Cancelar
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-md shadow-rose-500/20 transition cursor-pointer">
                    Sí, Eliminar
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    window.baseTipoEventoUrl = "{{ url('Sst/admin/tipos-eventos') }}";

    function switchTipoEventoTab(slug) {
        document.querySelectorAll('.tipo-tab-panel').forEach(p => p.classList.add('hidden'));
        const panel = document.getElementById('panel_tipo_' + slug);
        if (panel) panel.classList.remove('hidden');

        document.querySelectorAll('.tipo-tab-btn').forEach(btn => {
            const isTarget = btn.getAttribute('data-tab') === slug;
            if (isTarget) {
                btn.classList.add('bg-white', 'shadow-xs', 'border-slate-300', 'text-slate-900', 'font-black');
                btn.classList.remove('bg-transparent', 'hover:bg-white/60', 'text-slate-500', 'font-bold', 'border-transparent');
            } else {
                btn.classList.remove('bg-white', 'shadow-xs', 'border-slate-300', 'text-slate-900', 'font-black');
                btn.classList.add('bg-transparent', 'hover:bg-white/60', 'text-slate-500', 'font-bold', 'border-transparent');
            }
        });

        const url = new URL(window.location.href);
        url.searchParams.set('categoria', slug);
        window.history.replaceState({}, '', url.toString());
    }

    function filterTipoEventoRows(inputId, tableId, countId) {
        const input = document.getElementById(inputId);
        const table = document.getElementById(tableId);
        const countEl = document.getElementById(countId);
        if (!input || !table) return;

        const filter = input.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr:not(.empty-row)');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const visible = !filter || text.includes(filter);
            row.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });

        if (countEl) {
            countEl.textContent = visibleCount;
        }
    }

    function openRegisterModal() {
        document.getElementById('modalRegister').classList.remove('hidden');
    }

    function closeRegisterModal() {
        document.getElementById('modalRegister').classList.add('hidden');
    }

    function openEditModal(id, categoria, nombre, descripcion, estado) {
        document.getElementById('editTipoEventoForm').action = `${window.baseTipoEventoUrl}/${id}`;
        document.getElementById('editCategoriaSelect').value = categoria;
        document.getElementById('editNombreInput').value = nombre;
        document.getElementById('editDescInput').value = descripcion;
        document.getElementById('editEstadoSelect').value = estado;
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function openDeleteModal(id, nombre, categoriaSingular) {
        document.getElementById('deleteTipoEventoForm').action = `${window.baseTipoEventoUrl}/${id}`;
        document.getElementById('deleteItemName').textContent = `"${nombre}"`;
        document.getElementById('deleteItemCategory').textContent = categoriaSingular || 'Evento';
        document.getElementById('modalDelete').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.add('hidden');
    }

    function showFullDesc(event, text) {
        event.stopPropagation();
        const popover = document.getElementById('descPopover');
        const textEl = document.getElementById('descPopoverText');
        textEl.textContent = text;
        popover.classList.remove('hidden');

        const rect = event.target.getBoundingClientRect();
        let top = rect.bottom + 8;
        let left = rect.left;

        if (top + popover.offsetHeight > window.innerHeight - 20) {
            top = rect.top - popover.offsetHeight - 8;
        }
        if (left + popover.offsetWidth > window.innerWidth - 20) {
            left = window.innerWidth - popover.offsetWidth - 20;
        }
        popover.style.top = `${Math.max(16, top)}px`;
        popover.style.left = `${Math.max(16, left)}px`;
    }

    function closeDescPopover() {
        document.getElementById('descPopover').classList.add('hidden');
    }

    document.addEventListener('click', function(e) {
        const popover = document.getElementById('descPopover');
        if (popover && !popover.classList.contains('hidden') && !popover.contains(e.target)) {
            closeDescPopover();
        }
    });

    window.addEventListener('click', function(e) {
        if (e.target.id === 'modalRegister') closeRegisterModal();
        if (e.target.id === 'modalEdit') closeEditModal();
        if (e.target.id === 'modalDelete') closeDeleteModal();
    });

    @if($errors->any())
        document.addEventListener('DOMContentLoaded', () => {
            openRegisterModal();
        });
    @endif
</script>
@endsection
