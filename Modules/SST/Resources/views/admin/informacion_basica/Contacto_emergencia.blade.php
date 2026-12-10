@extends('sst::components.layouts.admin')

@section('title', 'Información Básica - Contactos de Emergencia • SST')

@section('content')
<style>
    @keyframes modalPopIn {
        0% { opacity: 0; transform: scale(0.9) translateY(10px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    .animate-modal-pop {
        animation: modalPopIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>

<div class="space-y-6 max-w-7xl mx-auto">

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

    <!-- Mensaje Flash de Errores de Validación -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 flex items-start justify-between shadow-xs animate-in fade-in duration-200">
            <div class="flex items-start gap-3">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold shrink-0 mt-0.5">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                </span>
                <div class="space-y-1">
                    <span class="text-xs sm:text-sm font-bold block">Por favor verifique los siguientes campos:</span>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700 font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
    @endif

    <!-- 1. Encabezado de la Sección y Breadcrumbs -->
    <div class="flex flex-col gap-2">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
            <span class="text-slate-500">Información Básica</span>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-[#39A900] font-bold">Contacto de Emergencia</span>
        </div>

        <div class="bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#002D44] p-6 sm:p-7 rounded-2xl border-l-4 border-l-[#39A900] text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/10 text-[#62E31D] flex items-center justify-center border border-white/20 shadow-inner shrink-0">
                    <i class="fa-solid fa-phone-volume text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-white tracking-tight">Contactos de <span class="text-[#62E31D]">Emergencia</span></h1>
                    <p class="text-xs sm:text-sm text-white/80 font-normal mt-0.5">Configuración y administración de catálogos en base de datos.</p>
                </div>
            </div>

            <button onclick="openRegisterModal()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-sm font-bold shadow-lg shadow-[#39A900]/30 transition-all duration-200 cursor-pointer group border border-[#62E31D]/40 shrink-0">
                <i class="fa-solid fa-plus text-xs group-hover:rotate-90 transition-transform duration-300"></i>
                <span>Registrar Contacto de Emergencia</span>
            </button>
        </div>
    </div>

    <!-- 2. Filtros y Búsqueda -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <form id="formBuscarContacto" action="{{ route('SST.admin.informacion_basica.contacto_emergencia.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="buscarContactoInput" name="buscar" value="{{ request('buscar') }}" autocomplete="off" placeholder="Escribe para filtrar por inicial de entidad o teléfono..." class="w-full pl-9 pr-9 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-[#39A900] focus:bg-white transition font-medium">
                <button type="button" id="btnLimpiarBusqueda" class="{{ request('buscar') ? '' : 'hidden' }} absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 text-xs transition cursor-pointer" title="Limpiar búsqueda">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#39A900] hover:bg-[#2d8500] text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                <i class="fa-solid fa-magnifying-glass text-[11px]"></i>
                <span>Buscar</span>
            </button>
        </form>
    </div>

    <!-- 3. Tabla Principal de Contactos de Emergencia -->
    <div id="contactsTableWrapper" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="contactsTable">
                <thead>
                    <tr class="bg-[#001A29] text-white text-[11px] font-extrabold uppercase tracking-wider border-b-2 border-[#39A900]">
                        <th class="py-4 px-6 w-1/3">NOMBRE / ENTIDAD</th>
                        <th class="py-4 px-6 w-1/4">TELÉFONO</th>
                        <th class="py-4 px-6 w-1/4">DESCRIPCIÓN</th>
                        <th class="py-4 px-6 text-center w-28">ESTADO</th>
                        <th class="py-4 px-6 text-center w-36">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm font-medium">
                    @forelse($contactos as $contacto)
                        <tr class="contact-row hover:bg-slate-50/60 transition-colors" data-nombre="{{ $contacto->nombre }}" data-telefono="{{ $contacto->telefono }}">
                            <td class="py-4 px-6 font-bold text-slate-900 break-words">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#39A900] flex items-center justify-center font-bold shrink-0 border border-emerald-100">
                                        <i class="fa-solid fa-phone text-xs"></i>
                                    </div>
                                    <span class="font-bold text-slate-900">{{ $contacto->nombre }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-700 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-800">{{ $contacto->telefono }}</span>
                                    <button onclick="copyNumber({{ json_encode($contacto->telefono) }})" class="text-slate-400 hover:text-[#2d8500] transition" title="Copiar número">
                                        <i class="fa-regular fa-copy text-xs"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 text-xs">
                                {{ $contacto->descripcion ?: 'Sin descripción' }}
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap">
                                @if($contacto->estado === 'activo')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Activo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="openEditModal({{ $contacto->id_contacto }}, {{ json_encode($contacto->nombre) }}, {{ json_encode($contacto->telefono) }}, {{ json_encode($contacto->descripcion ?? '') }}, {{ json_encode($contacto->estado) }})" class="w-8 h-8 rounded-xl flex items-center justify-center text-[#39A900] bg-emerald-50 hover:bg-emerald-500 hover:text-white border border-emerald-200/80 shadow-2xs transition-all cursor-pointer" title="Editar">
                                        <i class="fa-regular fa-pen-to-square text-xs"></i>
                                    </button>
                                    <button onclick="openDeleteModal({{ $contacto->id_contacto }}, {{ json_encode($contacto->nombre) }})" class="w-8 h-8 rounded-xl flex items-center justify-center text-rose-600 bg-rose-50 hover:bg-rose-500 hover:text-white border border-rose-200/80 shadow-2xs transition-all cursor-pointer" title="Eliminar">
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400 space-y-2">
                                    <i class="fa-solid fa-folder-open text-3xl text-slate-300"></i>
                                    @if(request('buscar'))
                                        <p class="text-sm font-semibold text-slate-600">No se encontraron contactos para "{{ request('buscar') }}".</p>
                                        <a href="{{ route('SST.admin.informacion_basica.contacto_emergencia.index') }}" class="text-xs text-[#39A900] hover:underline font-bold">Ver todos los contactos</a>
                                    @else
                                        <p class="text-sm font-semibold text-slate-600">No hay contactos de emergencia registrados aún.</p>
                                        <p class="text-xs text-slate-400">Haz clic en "Registrar Contacto de Emergencia" para agregar el primero a la base de datos.</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($contactos) && method_exists($contactos, 'hasPages') && $contactos->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $contactos->links('sst::components.pagination') }}
            </div>
        @endif
    </div>

</div>

<!-- ========================================== -->
<!-- MODALES INTERACTIVOS (CONEXIÓN BD)          -->
<!-- ========================================== -->

<!-- Modal: Registrar Contacto de Emergencia -->
<div id="registerModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-5 animate-modal-pop">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#39A900] flex items-center justify-center font-bold border border-emerald-200/80 shadow-xs">
                    <i class="fa-solid fa-phone-volume text-lg"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Registrar Contacto de Emergencia</h3>
                    <p class="text-xs text-slate-400">Complete los datos de la entidad o contacto.</p>
                </div>
            </div>
            <button onclick="closeRegisterModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="{{ route('SST.admin.informacion_basica.contacto_emergencia.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nombre Entidad / Persona *</label>
                <input type="text" name="nombre" required maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\-\,\/]+$" title="Solo texto: letras, espacios, puntos, comas y guiones (no se permiten números)" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\-\,\/]/g, '')" placeholder="Ej: Bomberos Voluntarios / Cruz Roja" class="w-full px-3.5 py-2.5 text-xs font-semibold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition bg-slate-50/30" value="{{ old('nombre') }}">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Teléfono *</label>
                    <input type="text" name="telefono" required inputmode="numeric" minlength="3" maxlength="10" pattern="^[0-9]{3,10}$" title="Solo números entre 3 y 10 dígitos (ej. 119 o 3158901234)" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" placeholder="Ej: 119 / 3158901234" class="w-full px-3.5 py-2.5 text-xs font-semibold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition bg-slate-50/30" value="{{ old('telefono') }}">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Estado</label>
                    <select name="estado" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] bg-white cursor-pointer">
                        <option value="activo" selected>Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Descripción</label>
                <textarea name="descripcion" rows="2" maxlength="500" placeholder="Observaciones o indicaciones adicionales..." class="w-full px-3.5 py-2.5 text-xs font-semibold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition bg-slate-50/30">{{ old('descripcion') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeRegisterModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 transition cursor-pointer">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#064e3b] border border-emerald-200/90 hover:border-emerald-300 font-bold text-xs shadow-xs transition cursor-pointer">Guardar Registro</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Editar Contacto de Emergencia -->
<div id="editModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-5 animate-modal-pop">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#39A900] flex items-center justify-center font-bold border border-emerald-200/80 shadow-xs">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Editar Contacto de Emergencia</h3>
                    <p class="text-xs text-slate-400">Modifique los datos del directorio.</p>
                </div>
            </div>
            <button onclick="closeEditModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="editContactoForm" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nombre Entidad / Persona *</label>
                <input type="text" id="editNombre" name="nombre" required maxlength="100" pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\-\,\/]+$" title="Solo texto: letras, espacios, puntos, comas y guiones (no se permiten números)" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s\.\-\,\/]/g, '')" class="w-full px-3.5 py-2.5 text-xs font-semibold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition bg-slate-50/30">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Teléfono *</label>
                    <input type="text" id="editTelefono" name="telefono" required inputmode="numeric" minlength="3" maxlength="10" pattern="^[0-9]{3,10}$" title="Solo números entre 3 y 10 dígitos (ej. 119 o 3158901234)" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" class="w-full px-3.5 py-2.5 text-xs font-semibold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition bg-slate-50/30">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Estado</label>
                    <select id="editEstado" name="estado" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] bg-white cursor-pointer">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Descripción</label>
                <textarea id="editDescripcion" name="descripcion" rows="2" maxlength="500" class="w-full px-3.5 py-2.5 text-xs font-semibold rounded-xl border border-slate-200 focus:outline-none focus:border-[#39A900] focus:ring-2 focus:ring-emerald-100 transition bg-slate-50/30"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 transition cursor-pointer">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 active:bg-emerald-200/70 text-[#064e3b] border border-emerald-200/90 hover:border-emerald-300 font-bold text-xs shadow-xs transition cursor-pointer">Actualizar Registro</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Confirmar Eliminación -->
<div id="deleteModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 text-center space-y-4 animate-modal-pop">
        <div class="w-14 h-14 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto text-2xl border border-rose-100">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <h3 class="text-lg font-extrabold text-slate-900">¿Eliminar Contacto de Emergencia?</h3>
            <p class="text-xs text-slate-500 mt-1">Está a punto de borrar el contacto <strong id="deleteTargetName" class="text-slate-800"></strong>.</p>
        </div>
        <form id="deleteContactoForm" action="" method="POST" class="flex items-center justify-center gap-3 pt-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">Cancelar</button>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-md transition cursor-pointer">Sí, Eliminar</button>
        </form>
    </div>
</div>

<script>
    function openRegisterModal() { 
        document.getElementById('registerModal').classList.remove('hidden'); 
    }
    function closeRegisterModal() { 
        document.getElementById('registerModal').classList.add('hidden'); 
    }

    function openEditModal(id, nombre, telefono, descripcion, estado) {
        const form = document.getElementById('editContactoForm');
        form.action = "{{ url('Sst/admin/informacion-basica/contacto-emergencia') }}/" + id;
        document.getElementById('editNombre').value = nombre;
        document.getElementById('editTelefono').value = telefono;
        document.getElementById('editDescripcion').value = descripcion;
        document.getElementById('editEstado').value = estado || 'activo';
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() { 
        document.getElementById('editModal').classList.add('hidden'); 
    }

    function openDeleteModal(id, nombre) {
        const form = document.getElementById('deleteContactoForm');
        form.action = "{{ url('Sst/admin/informacion-basica/contacto-emergencia') }}/" + id;
        document.getElementById('deleteTargetName').innerText = `"${nombre}"`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }
    function closeDeleteModal() { 
        document.getElementById('deleteModal').classList.add('hidden'); 
    }

    function copyNumber(num) {
        navigator.clipboard.writeText(num);
        alert(`Número ${num} copiado al portapapeles`);
    }

    (function initContactoLiveSearch() {
        const input = document.getElementById('buscarContactoInput');
        const btnClear = document.getElementById('btnLimpiarBusqueda');
        const form = document.getElementById('formBuscarContacto');
        if (!input || !form) return;

        const baseUrl = form.getAttribute('action');
        let debounceTimer = null;
        let activeController = null;

        function normalizeText(str) {
            return (str || '')
                .toString()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();
        }

        function filterVisibleRowsInstant(rawTerm) {
            const term = normalizeText(rawTerm);
            const rows = document.querySelectorAll('#contactsTable tbody tr.contact-row');
            rows.forEach(row => {
                if (!term) {
                    row.style.display = '';
                    return;
                }
                const nombre = normalizeText(row.getAttribute('data-nombre'));
                const telefono = normalizeText(row.getAttribute('data-telefono'));
                row.style.display = (nombre.startsWith(term) || telefono.startsWith(term)) ? '' : 'none';
            });
        }

        async function fetchFilteredTable(rawTerm) {
            const term = (rawTerm || '').trim();
            const targetUrl = term ? `${baseUrl}?buscar=${encodeURIComponent(term)}` : baseUrl;

            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            try {
                const response = await fetch(targetUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: activeController.signal
                });
                if (!response.ok) return;

                const htmlText = await response.text();
                const doc = new DOMParser().parseFromString(htmlText, 'text/html');
                const newWrapper = doc.getElementById('contactsTableWrapper');
                const currentWrapper = document.getElementById('contactsTableWrapper');

                if (newWrapper && currentWrapper) {
                    currentWrapper.innerHTML = newWrapper.innerHTML;
                    window.history.replaceState({ spa: true, url: targetUrl }, '', targetUrl);
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

        input.addEventListener('input', function () {
            const val = this.value;
            if (btnClear) {
                btnClear.classList.toggle('hidden', val.trim() === '');
            }
            filterVisibleRowsInstant(val);
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchFilteredTable(val);
            }, 140);
        });

        if (btnClear) {
            btnClear.addEventListener('click', function () {
                input.value = '';
                btnClear.classList.add('hidden');
                clearTimeout(debounceTimer);
                fetchFilteredTable('');
                input.focus();
            });
        }
    })();
</script>
@endsection
