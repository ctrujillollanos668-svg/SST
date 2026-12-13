@extends('sst::components.layouts.admin')

@section('title', 'Pausas Activas Programadas • SST')

@section('content')
<style>
    @keyframes modalPopIn {
        0% { opacity: 0; transform: scale(0.95) translateY(8px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    .animate-modal-pop {
        animation: modalPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    input[list]:not([type="date"]):not([type="datetime-local"])::-webkit-calendar-picker-indicator {
        display: none !important;
        -webkit-appearance: none !important;
        opacity: 0 !important;
        width: 0 !important;
        height: 0 !important;
    }
</style>

<div class="space-y-6 max-w-7xl mx-auto">

    <!-- Mensaje Flash de éxito -->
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

    <!-- Mensajes Flash de error / validación -->
    @if($errors->any() || session('error'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200/80 text-amber-900 flex items-center justify-between shadow-xs animate-in fade-in duration-200">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                </span>
                <div class="space-y-0.5">
                    @if(session('error'))
                        <p class="text-xs sm:text-sm font-semibold">{{ session('error') }}</p>
                    @endif
                    @foreach($errors->all() as $error)
                        <p class="text-xs sm:text-sm font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700 p-1 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    @endif

    <!-- 1. Encabezado de la Sección (Estilo Dirección Ejecutivo) -->
    <div class="bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-6 sm:p-7 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner">
                    <i class="fa-solid fa-person-running text-xl"></i>
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-white/10 border border-white/15 text-[10px] font-bold text-[#62E31D] mb-1">
                        <i class="fa-solid fa-heart-pulse"></i> Prevención de Fatiga Laboral
                    </div>
                    <h1 class="text-2xl font-extrabold text-white tracking-tight">Pausas Activas <span class="text-[#62E31D]">Programadas</span></h1>
                    <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Programación, registro y control de pausas ergonómicas, visuales y osteomusculares.</p>
                </div>
            </div>
        </div>

        <button onclick="openRegisterModal()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-sm font-bold shadow-md shadow-[#39A900]/30 transition-all duration-200 cursor-pointer group border border-[#62E31D]/40 hover:-translate-y-0.5">
            <i class="fa-solid fa-plus text-xs group-hover:rotate-90 transition-transform duration-300"></i>
            <span>Programar Nueva Pausa</span>
        </button>
    </div>

    <!-- 2. Resumen de Estado -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5 border-l-4 border-l-[#001A29]">
            <div class="w-11 h-11 rounded-xl bg-[#001A29]/10 text-[#001A29] flex items-center justify-center font-bold text-lg shrink-0">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Programadas</p>
                <h4 class="text-xl font-black text-slate-900">{{ $stats['total'] }}</h4>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5 border-l-4 border-l-amber-500">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center font-bold text-lg shrink-0">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pendientes / En Espera</p>
                <h4 class="text-xl font-black text-slate-900">{{ $stats['programadas'] }}</h4>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5 border-l-4 border-l-[#39A900]">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#39A900] flex items-center justify-center font-bold text-lg shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sesiones Realizadas</p>
                <h4 class="text-xl font-black text-slate-900">{{ $stats['realizadas'] }}</h4>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5 border-l-4 border-l-rose-500">
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center font-bold text-lg shrink-0">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Canceladas</p>
                <h4 class="text-xl font-black text-slate-900">{{ $stats['canceladas'] }}</h4>
            </div>
        </div>
    </div>

    <!-- 3. Barra de Filtros -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <form method="GET" action="{{ route('SST.admin.pausas_activas.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="relative sm:col-span-2">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título, lugar, instructor o ficha..." class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium">
            </div>

            <div class="flex items-center gap-2">
                <select name="estado" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs font-bold rounded-xl bg-slate-50 border border-slate-200 text-slate-600 focus:outline-none focus:border-[#39A900] cursor-pointer">
                    <option value="todos">Todos los estados</option>
                    <option value="Programada" {{ request('estado') == 'Programada' ? 'selected' : '' }}>Programadas</option>
                    <option value="Realizada" {{ request('estado') == 'Realizada' ? 'selected' : '' }}>Realizadas</option>
                    <option value="Cancelada" {{ request('estado') == 'Cancelada' ? 'selected' : '' }}>Canceladas</option>
                </select>

                <button type="submit" class="px-4 py-2 text-xs font-bold bg-[#39A900] hover:bg-[#2d8500] text-white rounded-xl shadow-xs transition cursor-pointer">
                    <i class="fa-solid fa-filter"></i>
                </button>
                @if(request()->hasAny(['search', 'estado']))
                    <a href="{{ route('SST.admin.pausas_activas.index') }}" class="px-3 py-2 text-xs font-bold text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition" title="Limpiar filtros">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4. Tabla Principal de Pausas -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#001A29] text-white text-[11px] font-extrabold uppercase tracking-wider border-b-2 border-[#39A900]">
                        <th class="py-3.5 px-4">TÍTULO / ACTIVIDAD</th>
                        <th class="py-3.5 px-4">INSTRUCTOR / RESPONSABLE</th>
                        <th class="py-3.5 px-4">FICHA O PROGRAMA</th>
                        <th class="py-3.5 px-4">FECHA Y HORARIO</th>
                        <th class="py-3.5 px-4">AMBIENTE / UNIDAD</th>
                        <th class="py-3.5 px-4 text-center">ESTADO</th>
                        <th class="py-3.5 px-4 text-right">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-xs font-medium">
                    @forelse($actividades as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-[#39A900] flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-spa"></i>
                                    </span>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $item->titulo }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800">{{ $item->instructor ?? 'Sin asignar' }}</div>
                                @if($item->responsable)
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $item->responsable }}</div>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    <i class="fa-solid fa-id-card text-[9px] text-slate-400"></i>
                                    {{ $item->ficha_programa ?? 'General' }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">
                                    <i class="fa-regular fa-calendar text-slate-400 mr-1"></i>
                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    <i class="fa-regular fa-clock text-slate-400 mr-1"></i>
                                    {{ substr($item->hora_inicio, 0, 5) }} 
                                    @if($item->hora_fin) - {{ substr($item->hora_fin, 0, 5) }} @endif
                                </div>
                            </td>

                            <td class="py-3.5 px-4 text-slate-700">
                                <i class="fa-solid fa-location-dot text-[#39A900] mr-1 text-[11px]"></i>
                                {{ $item->lugar }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                @if($item->estado === 'Realizada')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Realizada
                                    </span>
                                @elseif($item->estado === 'Programada')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Programada
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Cancelada
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" onclick='openDetailModal(@json($item))' class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition cursor-pointer" title="Ver Detalle">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </button>
                                    @if($item->estaBloqueadaPorTiempo())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-slate-100 text-slate-500 text-[11px] font-bold border border-slate-200 select-none" title="No se puede editar ni eliminar cuando faltan 2 horas o menos para su inicio">
                                            <i class="fa-solid fa-lock text-[10px]"></i>
                                            <span>Bloqueada</span>
                                        </span>
                                    @else
                                        <button type="button" onclick='openEditModal(@json($item))' class="w-8 h-8 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-[#39A900] flex items-center justify-center transition cursor-pointer" title="Editar">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </button>
                                        <form action="{{ route('SST.admin.pausas_activas.destroy', $item->id_actividad) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDeletePausaActiva(this)" class="w-8 h-8 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition cursor-pointer" title="Eliminar">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                    <i class="fa-solid fa-spa text-lg"></i>
                                </div>
                                <p class="text-sm font-semibold">No se encontraron pausas activas programadas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($actividades->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $actividades->links('sst::components.pagination') }}
            </div>
        @endif
    </div>

</div>

<!-- Modal 1: Programar Nueva Pausa Activa (Formulario Idéntico a la imagen + Nuevos Campos) -->
<div id="modalRegister" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 animate-modal-pop max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-spa text-[#39A900]"></i>
                <span>Programar Nueva Pausa Activa</span>
            </h3>
            <button onclick="closeRegisterModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <form action="{{ route('SST.admin.pausas_activas.store') }}" method="POST" class="space-y-4" onsubmit="return validarFormularioPausa('register')">
            @csrf

            <!-- Actividad en Realizar / Dinámica -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Actividad en Realizar / Dinámica *</label>
                <input type="text" name="titulo" required 
                       placeholder="Ej: Rutina de estiramiento articular y parpadeo guiado" 
                       pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$"
                       title="Solo se permiten letras y espacios (sin números ni caracteres especiales)"
                       oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')"
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold" value="{{ old('titulo') }}">
            </div>

            <!-- Descripción de la Actividad -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Descripción de la Actividad</label>
                <textarea name="descripcion" rows="2" maxlength="500" placeholder="Ej: Ejercicios de cuello, hombros y muñecas para prevenir fatiga laboral..." class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium">{{ old('descripcion') }}</textarea>
            </div>

            <!-- Fecha, Hora Inicio, Hora Fin (En 3 Columnas) -->
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fecha *</label>
                    <input type="date" name="fecha" id="register_fecha" min="{{ \Carbon\Carbon::now('America/Bogota')->format('Y-m-d') }}" value="{{ \Carbon\Carbon::now('America/Bogota')->format('Y-m-d') }}" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hora Inicio *</label>
                    <input type="time" name="hora_inicio" id="register_hora_inicio" min="08:00" max="15:00" value="08:00" required oninput="actualizarHoraFinPausa(this, 'register_hora_fin', 'register')" onchange="actualizarHoraFinPausa(this, 'register_hora_fin', 'register')" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hora Fin (máx 30m)</label>
                    <input type="time" name="hora_fin" id="register_hora_fin" min="08:01" max="15:30" value="08:30" oninput="validarHoraFinPausa('register', true)" onchange="validarHoraFinPausa('register', true)" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
                </div>
            </div>
            <p id="error_register_hora" class="hidden text-[11px] font-bold text-rose-600 -mt-2 flex items-center gap-1.5">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span></span>
            </p>

            <!-- Ambiente / Unidad -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ambiente / Unidad *</label>
                <select name="lugar" required class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold cursor-pointer">
                    <option value="" disabled selected>Selecciona un ambiente o unidad...</option>
                    @foreach($lugares as $lug)
                        <option value="{{ $lug->nombre }}">{{ $lug->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Instructor o Instructora / Responsable -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Instructor o Instructora</label>
                    <input type="text" name="instructor" placeholder="Ej: Carlos Pérez" 
                           pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$"
                           title="Solo se permiten letras y espacios"
                           oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')"
                           class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium" value="{{ old('instructor') }}">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Responsable SST</label>
                    <input type="text" name="responsable" placeholder="Ej: Líder Brigada SST" 
                           pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$"
                           title="Solo se permiten letras y espacios"
                           oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')"
                           class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium" value="{{ old('responsable') }}">
                </div>
            </div>

            <!-- Ficha o Programa (Estado automático: Programada) -->
            <input type="hidden" name="estado" value="Programada">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ficha o Programa</label>
                <div class="relative" id="create_ficha_combo_container">
                        <input type="text" 
                               name="ficha_programa" 
                               id="create_ficha_programa"
                               placeholder="Ej: 2847386" 
                               autocomplete="off" 
                               inputmode="numeric"
                               pattern="^[0-9]+$"
                               title="Solo se permiten números"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="w-full pl-3.5 pr-10 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium" value="{{ old('ficha_programa') }}">
                        <button type="button" 
                                onclick="toggleAdminFichasDropdown(event, 'create_ficha_combo_container')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-[#2d8500] transition cursor-pointer"
                                title="Desplegar fichas activas">
                            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200 icon-arrow-ficha"></i>
                        </button>

                        <!-- Menú Desplegable con todas las fichas de SICA -->
                        <div class="fichas-dropdown-menu absolute z-50 left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-white rounded-xl border border-slate-200 shadow-xl divide-y divide-slate-100 hidden">
                            @if(isset($cursos) && count($cursos) > 0)
                                @foreach($cursos as $c)
                                    @php
                                        $fichaTexto = $c->code . ' - ' . ($c->program->name ?? 'Programa de Formación');
                                    @endphp
                                    <div class="ficha-option px-3.5 py-2.5 hover:bg-emerald-50 cursor-pointer flex items-center justify-between text-xs transition group"
                                         data-text="{{ strtolower($fichaTexto) }}"
                                         data-value="{{ $c->code }}"
                                         onclick="selectAdminFicha('create_ficha_programa', this.getAttribute('data-value'), 'create_ficha_combo_container')">
                                        <div class="truncate">
                                             <strong class="font-extrabold text-slate-800 group-hover:text-[#2d8500]">{{ $c->code }}</strong>
                                            <span class="text-slate-500 text-[11px] ml-1.5">{{ $c->program->name ?? '' }}</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-[#39A900] opacity-0 group-hover:opacity-100 transition shrink-0 ml-2">Seleccionar</span>
                                    </div>
                                @endforeach
                                <div class="no-fichas-match px-4 py-3 text-xs text-slate-400 text-center hidden">No se encontraron fichas coincidentes</div>
                            @else
                                <div class="px-4 py-3 text-xs text-slate-400 text-center">No hay fichas activas registradas</div>
                            @endif
                        </div>
                    </div>
                </div>

            <!-- Observación -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Observación</label>
                <textarea name="observaciones" rows="2" maxlength="500" placeholder="Notas adicionales o conclusiones de la actividad..." class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium">{{ old('observaciones') }}</textarea>
            </div>

            <!-- Botones idénticos a la imagen -->
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeRegisterModal()" class="px-4 py-2.5 text-xs font-bold text-slate-600 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                    Cancelar
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#064e3b] border border-emerald-200/90 hover:border-emerald-300 rounded-xl shadow-xs transition cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Programar Sesión</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Editar Pausa Activa -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 animate-modal-pop max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-pen text-[#39A900]"></i>
                <span>Editar Pausa Activa</span>
            </h3>
            <button onclick="closeEditModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <form id="formEdit" method="POST" class="space-y-4" onsubmit="return validarFormularioPausa('edit')">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Actividad en Realizar / Dinámica *</label>
                <input type="text" name="titulo" id="edit_titulo" required 
                       pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$"
                       title="Solo se permiten letras y espacios (sin números ni caracteres especiales)"
                       oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')"
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Descripción de la Actividad</label>
                <textarea name="descripcion" id="edit_descripcion" rows="2" maxlength="500" class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium"></textarea>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fecha *</label>
                    <input type="date" name="fecha" id="edit_fecha" min="{{ \Carbon\Carbon::now('America/Bogota')->format('Y-m-d') }}" required class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hora Inicio *</label>
                    <input type="time" name="hora_inicio" id="edit_hora_inicio" min="08:00" max="15:00" required oninput="actualizarHoraFinPausa(this, 'edit_hora_fin', 'edit')" onchange="actualizarHoraFinPausa(this, 'edit_hora_fin', 'edit')" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hora Fin (máx 30m)</label>
                    <input type="time" name="hora_fin" id="edit_hora_fin" min="08:01" max="15:30" oninput="validarHoraFinPausa('edit', true)" onchange="validarHoraFinPausa('edit', true)" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold">
                </div>
            </div>
            <p id="error_edit_hora" class="hidden text-[11px] font-bold text-rose-600 -mt-2 flex items-center gap-1.5">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span></span>
            </p>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ambiente / Unidad *</label>
                <select name="lugar" id="edit_lugar" required class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold cursor-pointer">
                    <option value="" disabled>Selecciona un ambiente o unidad...</option>
                    @foreach($lugares as $lug)
                        <option value="{{ $lug->nombre }}">{{ $lug->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Instructor o Instructora</label>
                    <input type="text" name="instructor" id="edit_instructor" 
                           pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$"
                           title="Solo se permiten letras y espacios"
                           oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')"
                           class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Responsable SST</label>
                    <input type="text" name="responsable" id="edit_responsable" 
                           pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$"
                           title="Solo se permiten letras y espacios"
                           oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '')"
                           class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ficha o Programa</label>
                    <div class="relative" id="edit_ficha_combo_container">
                        <input type="text" 
                               name="ficha_programa" 
                               id="edit_ficha_programa" 
                               placeholder="Ej: 2847386" 
                               autocomplete="off" 
                               inputmode="numeric"
                               pattern="^[0-9]+$"
                               title="Solo se permiten números"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               class="w-full pl-3.5 pr-10 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium">
                        <button type="button" 
                                onclick="toggleAdminFichasDropdown(event, 'edit_ficha_combo_container')"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-[#2d8500] transition cursor-pointer"
                                title="Desplegar fichas activas">
                            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200 icon-arrow-ficha"></i>
                        </button>

                        <!-- Menú Desplegable con todas las fichas de SICA -->
                        <div class="fichas-dropdown-menu absolute z-50 left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-white rounded-xl border border-slate-200 shadow-xl divide-y divide-slate-100 hidden">
                            @if(isset($cursos) && count($cursos) > 0)
                                @foreach($cursos as $c)
                                    @php
                                        $fichaTexto = $c->code . ' - ' . ($c->program->name ?? 'Programa de Formación');
                                    @endphp
                                    <div class="ficha-option px-3.5 py-2.5 hover:bg-emerald-50 cursor-pointer flex items-center justify-between text-xs transition group"
                                         data-text="{{ strtolower($fichaTexto) }}"
                                         data-value="{{ $c->code }}"
                                         onclick="selectAdminFicha('edit_ficha_programa', this.getAttribute('data-value'), 'edit_ficha_combo_container')">
                                        <div class="truncate">
                                            <strong class="font-extrabold text-slate-800 group-hover:text-[#2d8500]">{{ $c->code }}</strong>
                                            <span class="text-slate-500 text-[11px] ml-1.5">{{ $c->program->name ?? '' }}</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-[#39A900] opacity-0 group-hover:opacity-100 transition shrink-0 ml-2">Seleccionar</span>
                                    </div>
                                @endforeach
                                <div class="no-fichas-match px-4 py-3 text-xs text-slate-400 text-center hidden">No se encontraron fichas coincidentes</div>
                            @else
                                <div class="px-4 py-3 text-xs text-slate-400 text-center">No hay fichas activas registradas</div>
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Estado *</label>
                    <select name="estado" id="edit_estado" required class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-semibold cursor-pointer">
                        <option value="Programada">Programada</option>
                        <option value="Realizada">Realizada</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Observación</label>
                <textarea name="observaciones" id="edit_observaciones" rows="2" maxlength="500" class="w-full px-3.5 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] font-medium"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-xs font-bold text-slate-600 rounded-xl hover:bg-slate-100 transition cursor-pointer">
                    Cancelar
                </button>
                <button type="submit" class="px-5 py-2 text-xs font-bold bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#064e3b] border border-emerald-200/90 hover:border-emerald-300 rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Guardar Cambios</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Ver Detalle Completo -->
<div id="modalDetail" onclick="closeDetailModal()" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
    <div onclick="event.stopPropagation()" class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-200/80 overflow-hidden animate-modal-pop">
        <!-- Encabezado Institucional SENA SST -->
        <div class="bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] px-6 py-4 border-b-2 border-[#39A900] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-white/10 text-[#62E31D] border border-white/15 flex items-center justify-center text-base shadow-inner shrink-0">
                    <i class="fa-solid fa-person-running"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-white text-base leading-tight">Detalle de la Pausa Activa</h3>
                    <p class="text-[11px] text-white/70 font-medium">Información completa de la jornada programada</p>
                </div>
            </div>
            <button type="button" onclick="closeDetailModal()" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white/80 hover:text-white flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Contenido -->
        <div class="p-6 space-y-4 text-xs max-h-[75vh] overflow-y-auto">
            <!-- Tarjeta Título + Estado -->
            <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-50/90 to-white border border-emerald-200/80 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="inline-flex items-center gap-1 text-[#2d8500] font-extrabold uppercase tracking-wider text-[10px]">
                        <i class="fa-solid fa-sparkles text-[9px]"></i> Actividad a Realizar / Dinámica
                    </span>
                    <p id="detail_titulo" class="text-base font-black text-slate-900 mt-1 break-words"></p>
                </div>
                <div class="shrink-0 text-right">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Estado</span>
                    <span id="detail_estado" class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-white border border-slate-200 shadow-2xs"></span>
                </div>
            </div>

            <!-- Descripción -->
            <div class="p-3.5 bg-slate-50/80 rounded-2xl border border-slate-200/70 border-l-4 border-l-[#39A900]">
                <span class="text-slate-500 font-extrabold uppercase tracking-wider text-[10px] flex items-center gap-1.5 mb-1">
                    <i class="fa-regular fa-file-lines text-[#39A900]"></i> Descripción
                </span>
                <p id="detail_descripcion" class="text-slate-700 font-medium leading-relaxed"></p>
            </div>

            <!-- Grid de Metadatos con Íconos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex items-start gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-calendar-clock text-xs"></i>
                    </span>
                    <div class="min-w-0">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px] block">Fecha y Horario</span>
                        <p id="detail_fecha_hora" class="font-extrabold text-slate-800 mt-0.5 text-xs"></p>
                    </div>
                </div>

                <div class="p-3 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex items-start gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-[#39A900] border border-emerald-100 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-location-dot text-xs"></i>
                    </span>
                    <div class="min-w-0">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px] block">Ambiente / Unidad</span>
                        <p id="detail_lugar" class="font-extrabold text-slate-800 mt-0.5 text-xs truncate"></p>
                    </div>
                </div>

                <div class="p-3 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex items-start gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-chalkboard-user text-xs"></i>
                    </span>
                    <div class="min-w-0">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px] block">Instructor(a)</span>
                        <p id="detail_instructor" class="font-extrabold text-slate-800 mt-0.5 text-xs truncate"></p>
                    </div>
                </div>

                <div class="p-3 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex items-start gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-user-shield text-xs"></i>
                    </span>
                    <div class="min-w-0">
                        <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px] block">Responsable SST</span>
                        <p id="detail_responsable" class="font-extrabold text-slate-800 mt-0.5 text-xs truncate"></p>
                    </div>
                </div>
            </div>

            <!-- Ficha o Programa -->
            <div class="p-3 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-graduation-cap text-xs"></i>
                </span>
                <div class="min-w-0">
                    <span class="text-slate-400 font-bold uppercase tracking-wider text-[9px] block">Ficha o Programa</span>
                    <p id="detail_ficha_programa" class="font-extrabold text-slate-800 mt-0.5 text-xs"></p>
                </div>
            </div>

            <!-- Observación -->
            <div id="detail_observaciones_box" class="p-3.5 bg-amber-50/50 rounded-2xl border border-amber-200/70 hidden">
                <span class="text-amber-700 font-extrabold uppercase tracking-wider text-[10px] flex items-center gap-1.5 mb-1">
                    <i class="fa-regular fa-comment-dots"></i> Observación
                </span>
                <p id="detail_observaciones" class="text-slate-700 font-medium leading-relaxed"></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 bg-slate-50/80 border-t border-slate-100 flex justify-end">
            <button type="button" onclick="closeDetailModal()" class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl shadow-2xs transition cursor-pointer">
                <i class="fa-solid fa-xmark text-[11px]"></i>
                <span>Cerrar</span>
            </button>
        </div>
    </div>
</div>

<script>
    function toggleAdminFichasDropdown(event, containerId, forceOpen = false) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        const container = document.getElementById(containerId);
        if (!container) return;
        const menu = container.querySelector('.fichas-dropdown-menu');
        const icon = container.querySelector('.icon-arrow-ficha');
        if (!menu) return;

        const isHidden = menu.classList.contains('hidden');
        if (isHidden || forceOpen) {
            document.querySelectorAll('.fichas-dropdown-menu').forEach(m => m.classList.add('hidden'));
            document.querySelectorAll('.icon-arrow-ficha').forEach(i => i.classList.remove('rotate-180'));

            // Mostramos todas las opciones sin filtro para permitir cambiar de ficha libremente
            const options = menu.querySelectorAll('.ficha-option');
            options.forEach(opt => opt.classList.remove('hidden'));
            const noMatch = menu.querySelector('.no-fichas-match');
            if (noMatch) noMatch.classList.add('hidden');

            menu.classList.remove('hidden');
            if (icon) icon.classList.add('rotate-180');

            // Resaltar la ficha que esté actualmente seleccionada
            const input = container.querySelector('input[name="ficha_programa"]');
            if (input && input.value) {
                const currentVal = input.value.toLowerCase().trim();
                let selectedElem = null;
                options.forEach(opt => {
                    const text = (opt.getAttribute('data-value') || '').toLowerCase().trim();
                    if (text === currentVal || text.startsWith(currentVal) || (currentVal.length > 5 && text.includes(currentVal.substring(0, 7)))) {
                        opt.classList.add('bg-blue-100/70', 'font-bold');
                        if (!selectedElem) selectedElem = opt;
                    } else {
                        opt.classList.remove('bg-blue-100/70', 'font-bold');
                    }
                });
                if (selectedElem) {
                    selectedElem.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                }
            }
        } else {
            menu.classList.add('hidden');
            if (icon) icon.classList.remove('rotate-180');
        }
    }

    function selectAdminFicha(inputId, value, containerId) {
        const input = document.getElementById(inputId);
        if (input) {
            input.value = value;
            input.dispatchEvent(new Event('change'));
        }
        const container = document.getElementById(containerId);
        if (container) {
            const menu = container.querySelector('.fichas-dropdown-menu');
            const icon = container.querySelector('.icon-arrow-ficha');
            if (menu) menu.classList.add('hidden');
            if (icon) icon.classList.remove('rotate-180');
        }
    }

    function setupAdminFichaFilter(containerId, inputId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        const input = document.getElementById(inputId);
        const menu = container.querySelector('.fichas-dropdown-menu');
        const icon = container.querySelector('.icon-arrow-ficha');
        if (!input || !menu) return;

        // Al hacer clic o foco en el input, desplegar las fichas y seleccionar el texto para cambiarlo rápido
        input.addEventListener('click', function(e) {
            e.stopPropagation();
            if (menu.classList.contains('hidden')) {
                toggleAdminFichasDropdown(null, containerId, true);
            }
            this.select();
        });

        input.addEventListener('focus', function() {
            toggleAdminFichasDropdown(null, containerId, true);
            this.select();
        });

        input.addEventListener('input', function() {
            const val = this.value.toLowerCase().trim();
            menu.classList.remove('hidden');
            if (icon) icon.classList.add('rotate-180');

            const options = menu.querySelectorAll('.ficha-option');
            const noMatch = menu.querySelector('.no-fichas-match');
            let count = 0;
            options.forEach(opt => {
                const text = opt.getAttribute('data-text') || '';
                if (!val || text.includes(val)) {
                    opt.classList.remove('hidden');
                    count++;
                } else {
                    opt.classList.add('hidden');
                }
            });
            if (noMatch) {
                noMatch.classList.toggle('hidden', count > 0 || options.length === 0);
            }
        });
    }

    function mostrarErrorHoraPausa(prefix, msg, showNative) {
        const errEl = document.getElementById(`error_${prefix}_hora`);
        const finEl = document.getElementById(`${prefix}_hora_fin`);
        const inicioEl = document.getElementById(`${prefix}_hora_inicio`);
        const visibleFin = finEl?._flatpickr?.altInput || finEl;

        if (errEl) {
            if (msg) {
                errEl.querySelector('span').textContent = msg;
                errEl.classList.remove('hidden');
            } else {
                errEl.classList.add('hidden');
            }
        }

        [finEl, inicioEl].forEach(el => {
            const vis = el?._flatpickr?.altInput || el;
            if (!vis) return;
            if (msg) {
                vis.classList.add('border-rose-500', 'ring-2', 'ring-rose-200');
            } else {
                vis.classList.remove('border-rose-500', 'ring-2', 'ring-rose-200');
            }
        });

        if (visibleFin && typeof visibleFin.setCustomValidity === 'function') {
            visibleFin.setCustomValidity(msg || '');
            if (msg && showNative) {
                visibleFin.reportValidity();
            }
        }
    }

    function minutosAHora(totalMin) {
        const clamped = Math.max(0, Math.min(23 * 60 + 59, totalMin));
        const hh = String(Math.floor(clamped / 60)).padStart(2, '0');
        const mm = String(clamped % 60).padStart(2, '0');
        return `${hh}:${mm}`;
    }

    function horaAMinutos(hhmm) {
        const partes = String(hhmm || '').substring(0, 5).split(':');
        if (partes.length !== 2) return null;
        const h = parseInt(partes[0], 10);
        const m = parseInt(partes[1], 10);
        if (isNaN(h) || isNaN(m)) return null;
        return h * 60 + m;
    }

    function actualizarRangoHoraFinPausa(prefix, setDefault30) {
        const inicioEl = document.getElementById(`${prefix}_hora_inicio`);
        const finEl = document.getElementById(`${prefix}_hora_fin`);
        if (!inicioEl || !finEl) return;

        const minInicio = horaAMinutos(inicioEl.value);
        if (minInicio === null) return;

        const minAllowed = minInicio + 5;
        const maxAllowed = Math.min(minInicio + 30, 15 * 60 + 30);
        const minStr = minutosAHora(minAllowed);
        const maxStr = minutosAHora(maxAllowed);

        finEl.setAttribute('min', minStr);
        finEl.setAttribute('max', maxStr);

        if (setDefault30) {
            finEl.value = maxStr;
        }
    }

    function actualizarHoraFinPausa(inputInicio, idFin, prefix) {
        if (!inputInicio) return;
        const val = (inputInicio.value || '').substring(0, 5);
        if (!val) {
            mostrarErrorHoraPausa(prefix, '', false);
            return;
        }
        if (val < '08:00') {
            inputInicio.value = '08:00';
        } else if (val > '15:00') {
            inputInicio.value = '15:00';
        }

        actualizarRangoHoraFinPausa(prefix, true);
        validarHoraFinPausa(prefix, false);
    }

    function esHoraPasadaHoy(fechaStr, horaStr) {
        if (!fechaStr || !horaStr) return false;
        const ahora = new Date();
        const hoyStr = ahora.getFullYear() + '-' + String(ahora.getMonth() + 1).padStart(2, '0') + '-' + String(ahora.getDate()).padStart(2, '0');
        if (fechaStr !== hoyStr) return false;
        const horaActual = String(ahora.getHours()).padStart(2, '0') + ':' + String(ahora.getMinutes()).padStart(2, '0');
        return horaStr < horaActual;
    }

    function validarHoraFinPausa(prefix, showNative) {
        const fechaEl = document.getElementById(`${prefix}_fecha`);
        const inicioEl = document.getElementById(`${prefix}_hora_inicio`);
        const finEl = document.getElementById(`${prefix}_hora_fin`);
        if (!inicioEl || !finEl) return true;

        const fechaVal = (fechaEl ? fechaEl.value : '').trim();
        const inicio = (inicioEl.value || '').substring(0, 5);
        let fin = (finEl.value || '').substring(0, 5);

        if (inicio && esHoraPasadaHoy(fechaVal, inicio)) {
            mostrarErrorHoraPausa(prefix, 'No puedes programar una pausa activa en una hora que ya pasó para el día de hoy.', showNative);
            return false;
        }

        if (inicio && (inicio < '08:00' || inicio > '15:00')) {
            mostrarErrorHoraPausa(prefix, 'La hora de inicio debe estar entre 8:00 AM y 3:00 PM.', showNative);
            return false;
        }

        const minInicio = horaAMinutos(inicio);
        const minFin = horaAMinutos(fin);

        if (minInicio !== null && minFin !== null) {
            const minAllowed = minInicio + 5;
            const maxAllowed = Math.min(minInicio + 30, 15 * 60 + 30);

            if (minFin < minAllowed) {
                const minStr = minutosAHora(minAllowed);
                finEl.value = minStr;
                mostrarErrorHoraPausa(prefix, 'La pausa activa debe durar mínimo 5 minutos.', showNative);
                return false;
            }
            if (minFin > maxAllowed) {
                const maxStr = minutosAHora(maxAllowed);
                finEl.value = maxStr;
                mostrarErrorHoraPausa(prefix, 'La duración máxima de una pausa activa es de 30 minutos (máx. 3:30 PM).', showNative);
                return false;
            }
        }
        mostrarErrorHoraPausa(prefix, '', false);
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        actualizarRangoHoraFinPausa('register', true);
        const regFecha = document.getElementById('register_fecha');
        const editFecha = document.getElementById('edit_fecha');
        if (regFecha) regFecha.addEventListener('change', () => validarHoraFinPausa('register', false));
        if (editFecha) editFecha.addEventListener('change', () => validarHoraFinPausa('edit', false));
    });

    function validarFormularioPausa(prefix) {
        return validarHoraFinPausa(prefix, true);
    }

    function openRegisterModal() {
        document.getElementById('modalRegister').classList.remove('hidden');
    }

    function closeRegisterModal() {
        document.getElementById('modalRegister').classList.add('hidden');
        document.querySelectorAll('.fichas-dropdown-menu').forEach(m => m.classList.add('hidden'));
        document.querySelectorAll('.icon-arrow-ficha').forEach(i => i.classList.remove('rotate-180'));
    }

    function openEditModal(item) {
        const form = document.getElementById('formEdit');
        form.action = "{{ url('Sst/admin/pausas-activas') }}/" + item.id_actividad;

        document.getElementById('edit_titulo').value = item.titulo || '';
        document.getElementById('edit_descripcion').value = item.descripcion || '';
        document.getElementById('edit_fecha').value = item.fecha || '';
        document.getElementById('edit_hora_inicio').value = item.hora_inicio ? item.hora_inicio.substring(0, 5) : '';
        actualizarRangoHoraFinPausa('edit', false);
        document.getElementById('edit_hora_fin').value = item.hora_fin ? item.hora_fin.substring(0, 5) : '';
        const editLugar = document.getElementById('edit_lugar');
        if (editLugar) {
            editLugar.value = item.lugar || '';
            if (item.lugar && editLugar.value !== item.lugar) {
                const opt = document.createElement('option');
                opt.value = item.lugar;
                opt.textContent = item.lugar;
                opt.selected = true;
                editLugar.appendChild(opt);
            }
        }
        document.getElementById('edit_instructor').value = item.instructor || '';
        document.getElementById('edit_responsable').value = item.responsable || '';
        document.getElementById('edit_ficha_programa').value = item.ficha_programa || '';
        document.getElementById('edit_estado').value = item.estado || 'Programada';
        document.getElementById('edit_observaciones').value = item.observaciones || '';

        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modalEdit').classList.add('hidden');
        document.querySelectorAll('.fichas-dropdown-menu').forEach(m => m.classList.add('hidden'));
        document.querySelectorAll('.icon-arrow-ficha').forEach(i => i.classList.remove('rotate-180'));
    }

    function openDetailModal(item) {
        document.getElementById('detail_titulo').textContent = item.titulo || 'Sin título';
        document.getElementById('detail_descripcion').textContent = item.descripcion || 'Sin descripción registrada.';
        document.getElementById('detail_instructor').textContent = item.instructor || 'No especificado';
        document.getElementById('detail_responsable').textContent = item.responsable || 'No especificado';
        document.getElementById('detail_ficha_programa').textContent = item.ficha_programa || 'General';
        document.getElementById('detail_fecha_hora').textContent = `${item.fecha} (${(item.hora_inicio || '').substring(0, 5)} - ${(item.hora_fin || '').substring(0, 5)})`;
        document.getElementById('detail_lugar').textContent = item.lugar || 'No especificado';

        const estadoElem = document.getElementById('detail_estado');
        estadoElem.textContent = item.estado;
        if (item.estado === 'Realizada') {
            estadoElem.className = 'font-bold mt-0.5 text-emerald-600';
        } else if (item.estado === 'Programada') {
            estadoElem.className = 'font-bold mt-0.5 text-amber-600';
        } else {
            estadoElem.className = 'font-bold mt-0.5 text-rose-600';
        }

        const obsBox = document.getElementById('detail_observaciones_box');
        if (item.observaciones) {
            document.getElementById('detail_observaciones').textContent = item.observaciones;
            obsBox.classList.remove('hidden');
        } else {
            obsBox.classList.add('hidden');
        }

        document.getElementById('modalDetail').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').classList.add('hidden');
    }

    function validateActivityDate(inputElem) {
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const formEdit = document.getElementById('formEdit');
        const editFecha = document.getElementById('edit_fecha');
        if (formEdit) {
            formEdit.addEventListener('submit', function(e) {
                if (editFecha && !validateActivityDate(editFecha)) {
                    e.preventDefault();
                }
            });
        }

        // Inicializar filtros para combobox de fichas
        setupAdminFichaFilter('create_ficha_combo_container', 'create_ficha_programa');
        setupAdminFichaFilter('edit_ficha_combo_container', 'edit_ficha_programa');
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('#create_ficha_combo_container') && !e.target.closest('#edit_ficha_combo_container')) {
            document.querySelectorAll('.fichas-dropdown-menu').forEach(m => m.classList.add('hidden'));
            document.querySelectorAll('.icon-arrow-ficha').forEach(i => i.classList.remove('rotate-180'));
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRegisterModal();
            closeEditModal();
            closeDetailModal();
            document.querySelectorAll('.fichas-dropdown-menu').forEach(m => m.classList.add('hidden'));
            document.querySelectorAll('.icon-arrow-ficha').forEach(i => i.classList.remove('rotate-180'));
        }
    });
    function confirmDeletePausaActiva(btn) {
        const form = btn.closest('form');
        sstConfirmDelete({
            title: '¿Eliminar Pausa Activa?',
            text: '¿Deseas eliminar esta pausa activa programada de la base de datos?'
        }).then(res => {
            if (res.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    }

    // Exponer funciones globales para interacción inline y navegación dinámica
    window.openEditModal = openEditModal;
    window.closeEditModal = closeEditModal;
    window.openDetailModal = openDetailModal;
    window.closeDetailModal = closeDetailModal;
    window.openRegisterModal = openRegisterModal;
    window.closeRegisterModal = closeRegisterModal;
    window.confirmDeletePausaActiva = confirmDeletePausaActiva;
</script>
@endsection
