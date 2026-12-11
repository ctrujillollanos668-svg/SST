<style>
    /* Transición para acordeón normal (Sidebar expandido) */
    .submenu-transition {
        max-height: 0;
        overflow: hidden;
        border: none !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        margin-top: 0 !important;
        opacity: 0;
        pointer-events: none;
        transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease;
    }
    .menu-wrapper.open .submenu-transition {
        max-height: 560px;
        border: 1px solid #1A4B69 !important;
        padding-top: 0.375rem !important;
        padding-bottom: 0.375rem !important;
        margin-top: 0.25rem !important;
        opacity: 1;
        pointer-events: auto;
    }
    .arrow-icon {
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .menu-wrapper.open .arrow-icon {
        transform: rotate(180deg);
    }

    /* Estilos del Sidebar */
    #sidebarMenu {
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .logo-full, .logo-mini {
        background-color: transparent !important;
        box-shadow: none !important;
        text-decoration: none !important;
        outline: none !important;
    }
    .logo-full:hover, .logo-full:active, .logo-full:focus,
    .logo-mini:hover, .logo-mini:active, .logo-mini:focus {
        background-color: transparent !important;
        box-shadow: none !important;
        outline: none !important;
    }
    /* Estilo de submódulos idéntico a la referencia con movimiento interactivo */
    .submenu-item {
        color: #ffffff !important;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border-left: 3px solid transparent;
        background-color: transparent;
    }
    .submenu-item:hover {
        background-color: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        transform: translateX(4px);
    }
    .submenu-item.active-sub {
        background-color: #1E4E70 !important;
        border-left: 3px solid #62E31D !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        transform: translateX(3px);
    }
    .submenu-item .sub-dot {
        color: rgba(255, 255, 255, 0.45);
        transition: color 0.15s ease;
    }
    .submenu-item.active-sub .sub-dot {
        color: #ffffff !important;
    }
    #sidebarMenu.sidebar-hidden {
        left: -240px;
    }
    #sidebarMenu nav::-webkit-scrollbar {
        width: 4px;
    }
    #sidebarMenu nav::-webkit-scrollbar-track {
        background: transparent;
    }
    #sidebarMenu nav::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 9999px;
    }
    #sidebarMenu nav::-webkit-scrollbar-thumb:hover {
        background: #39A900;
    }

    /* MODO MINI SIDEBAR (COMPACTO) */
    #sidebarMenu.sidebar-mini {
        width: 76px !important;
        overflow: visible !important;
    }
    #sidebarMenu.sidebar-mini nav {
        overflow-y: visible !important;
        overflow-x: visible !important;
    }
    #sidebarMenu.sidebar-mini .sidebar-text-full {
        display: none !important;
    }
    #sidebarMenu.sidebar-mini .arrow-icon {
        display: none !important;
    }
    #sidebarMenu.sidebar-mini .submenu-transition {
        display: none !important;
    }
    #sidebarMenu.sidebar-mini .menu-btn-item {
        justify-content: center !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    #sidebarMenu.sidebar-mini .logo-full {
        display: none !important;
    }
    #sidebarMenu.sidebar-mini .logo-mini {
        display: flex !important;
    }

    /* MENÚ FLOTANTE FLYOUT (EN MODO MINI) */
    .sidebar-flyout {
        display: none;
    }
    #sidebarMenu.sidebar-mini .sidebar-flyout {
        display: block;
        position: absolute;
        left: 70px;
        top: 0;
        width: 230px;
        background: #0F3247;
        border-radius: 1rem;
        border: 1px solid #1A4B69;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.4);
        padding: 0.5rem;
        z-index: 100;
        opacity: 0;
        visibility: hidden;
        transform: translateX(8px);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
    }
    #sidebarMenu.sidebar-mini .menu-wrapper:hover .sidebar-flyout,
    #sidebarMenu.sidebar-mini .menu-wrapper.flyout-open .sidebar-flyout {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateX(0) !important;
        pointer-events: auto !important;
    }
</style>

<!-- SIDEBAR ADMIN SG-SST (Estilo Ejecutivo Dirección más claro: Azul Petróleo #0A2333 / #0F3247, Verde SENA #39A900 y Neón #62E31D) -->
<aside id="sidebarMenu" class="w-[240px] bg-gradient-to-b from-[#0A2333] via-[#0F3247] to-[#0A2333] text-slate-200 flex flex-col h-screen fixed left-0 top-0 z-40 shadow-2xl border-r border-[#1A4B69] select-none">
    <!-- Logo & Header -->
    <div class="flex flex-col items-center pt-5 pb-4 px-3 border-b border-[#1A4B69] shrink-0">
        <!-- Logo Grande -->
        <a href="{{ route('SST.admin.dashboard') }}" class="logo-full flex flex-col items-center hover:opacity-95 transition group cursor-pointer" title="Ir al Panel de Gráficas y Métricas">
            <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl p-1.5 border border-white/20 flex items-center justify-center mb-2 shadow-lg overflow-hidden group-hover:scale-105 group-hover:border-[#62E31D]/50 transition-all duration-200">
                <img src="{{ asset('img/logodesst.jpeg') }}" alt="Logo SENA SST" class="max-w-full max-h-full object-contain rounded-xl">
            </div>
            <div class="text-[11px] text-center font-extrabold uppercase tracking-widest text-white leading-tight sidebar-text-full group-hover:text-[#62E31D] transition-colors">
                Sistema de Gestión <span class="text-[#62E31D]">SST</span>
            </div>
            <div class="inline-flex items-center gap-1.5 mt-1.5 px-2.5 py-0.5 rounded-full bg-[#1A4B69] border border-[#39A900]/40 text-[10px] font-bold text-[#62E31D] sidebar-text-full group-hover:border-[#62E31D] transition-colors">
                <span class="w-1.5 h-1.5 rounded-full bg-[#62E31D] animate-pulse"></span>
                La Angostura
            </div>
        </a>

        <!-- Logo Mini (Modo Compacto) -->
        <a href="{{ route('SST.admin.dashboard') }}" class="logo-mini hidden w-11 h-11 bg-white/10 backdrop-blur-sm rounded-xl p-1 border border-white/20 items-center justify-center shadow-md overflow-hidden cursor-pointer hover:scale-105 hover:border-[#62E31D]/50 transition-all duration-200" title="SG-SST • Ir a Gráficas">
            <img src="{{ asset('img/logodesst.jpeg') }}" alt="Logo SST" class="max-w-full max-h-full object-contain rounded-lg">
        </a>
    </div>

    <!-- Navigation Menu -->
    <nav id="adminSidebarNav" class="py-3 flex-grow overflow-y-auto space-y-1.5 px-2.5 text-xs font-semibold">

        <!-- 1. TIPOS DE EVENTOS (Catálogo + Reportes Operativos) -->
        @php
            $isTiposEventos = request()->routeIs('SST.admin.tipos_eventos.*') || request()->routeIs('SST.aprendiz.tipos_eventos.*');
            $actCatalogo = request()->routeIs('SST.admin.tipos_eventos.*');
            $actAcc = request()->routeIs('SST.aprendiz.tipos_eventos.accidentes.*');
            $actInc = request()->routeIs('SST.aprendiz.tipos_eventos.incidentes.*');
            $actRiesg = request()->routeIs('SST.aprendiz.tipos_eventos.riesgos.*');
            $actActos = request()->routeIs('SST.aprendiz.tipos_eventos.actos_inseguros.*');
            $actCond = request()->routeIs('SST.aprendiz.tipos_eventos.condiciones_inseguras.*');
            $actLes = request()->routeIs('SST.aprendiz.tipos_eventos.lesiones.*');
            $actEmerg = request()->routeIs('SST.aprendiz.tipos_eventos.tipos_emergencias.*');
        @endphp
        <div class="flex flex-col menu-wrapper relative {{ $isTiposEventos ? 'open' : '' }}" id="tiposEventosWrapper">
            <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isTiposEventos ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnToggleTiposEventos">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl {{ $isTiposEventos ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                        <i class="fa-solid fa-list-check text-xs"></i>
                    </span>
                    <span class="font-bold text-[13px] sidebar-text-full">Tipos de Eventos</span>
                </div>
                <span class="text-[10px] {{ $isTiposEventos ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon" id="arrowTiposEventos">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div>
            <!-- Acordeón Normal -->
            <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
                <li><a href="{{ route('SST.admin.tipos_eventos.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actCatalogo ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Catálogo de Eventos</a></li>
                <li class="pt-1.5 pb-0.5 px-3">
                    <div class="border-t border-[#1A4B69]/70 pt-1.5 text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Reportar Eventos</div>
                </li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.accidentes.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actAcc ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Accidentes</a></li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.incidentes.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actInc ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Incidentes</a></li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.riesgos.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actRiesg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Riesgos</a></li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.actos_inseguros.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actActos ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Actos Inseguros</a></li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.condiciones_inseguras.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actCond ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Condiciones Inseguras</a></li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.lesiones.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actLes ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Lesiones</a></li>
                <li><a href="{{ route('SST.aprendiz.tipos_eventos.tipos_emergencias.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actEmerg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Condiciones de Emergencias</a></li>
            </ul>
            <!-- Tarjeta Flotante (Flyout Mini) -->
            <div class="sidebar-flyout">
                <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                    <span class="font-extrabold text-xs text-white">Tipos de Eventos</span>
                </div>
                <div class="py-1 space-y-0.5">
                    <a href="{{ route('SST.admin.tipos_eventos.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actCatalogo ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Catálogo de Eventos</span> @if($actCatalogo)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <div class="border-t border-[#1A4B69]/70 my-1 pt-1 px-3 text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Reportar Eventos</div>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.accidentes.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actAcc ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Accidentes</span> @if($actAcc)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.incidentes.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actInc ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Incidentes</span> @if($actInc)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.riesgos.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actRiesg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Riesgos</span> @if($actRiesg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.actos_inseguros.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actActos ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Actos Inseguros</span> @if($actActos)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.condiciones_inseguras.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actCond ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Condiciones Inseguras</span> @if($actCond)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.lesiones.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actLes ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Lesiones</span> @if($actLes)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.tipos_eventos.tipos_emergencias.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actEmerg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Condiciones de Emergencias</span> @if($actEmerg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                </div>
            </div>
        </div>

        <!-- 2. INFORMACIÓN BÁSICA -->
        @php
            $isInfoBasica = request()->routeIs('SST.admin.informacion_basica.*');
        @endphp
        <div class="flex flex-col menu-wrapper relative {{ $isInfoBasica ? 'open' : '' }}" id="informacionBasicaWrapper">
            <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isInfoBasica ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnToggleInformacionBasica">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl {{ $isInfoBasica ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                        <i class="fa-solid fa-circle-info text-xs"></i>
                    </span>
                    <span class="font-bold text-[13px] sidebar-text-full">Información Básica</span>
                </div>
                <span class="text-[10px] {{ $isInfoBasica ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon" id="arrowInformacionBasica">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div>
            <!-- Acordeón Normal -->
            <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
                @php $actInfCont = request()->routeIs('SST.admin.informacion_basica.contacto_emergencia*'); @endphp
                <li><a href="{{ route('SST.admin.informacion_basica.contacto_emergencia.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actInfCont ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Contactos de Emergencia</a></li>
                @php $actInfResp = request()->routeIs('SST.admin.informacion_basica.respuesta_evento*'); @endphp
                <li><a href="{{ route('SST.admin.informacion_basica.respuesta_eventos.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actInfResp ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Respuesta a Eventos</a></li>
            </ul>
            <!-- Tarjeta Flotante (Flyout Mini) -->
            <div class="sidebar-flyout">
                <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                    <span class="font-extrabold text-xs text-white">Información Básica</span>
                </div>
                <div class="py-1 space-y-0.5">
                    <a href="{{ route('SST.admin.informacion_basica.contacto_emergencia.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actInfCont ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Contactos Emergencia</span> @if($actInfCont)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.admin.informacion_basica.respuesta_eventos.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actInfResp ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Respuesta a Eventos</span> @if($actInfResp)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                </div>
            </div>
        </div>

        <!-- 3. INSPECCIONES (Historial + Nueva Inspección + Seguimiento) -->
        @php
            $isInspecciones = request()->routeIs('SST.admin.inspecciones.*') || request()->is('Sst/admin/inspecciones*') || request()->routeIs('SST.aprendiz.inspecciones.*');
            $actInspHist = request()->routeIs('SST.admin.inspecciones.*') || request()->is('Sst/admin/inspecciones*');
            $actInspReg = request()->routeIs('SST.aprendiz.inspecciones.registrar') || request()->routeIs('SST.aprendiz.inspecciones.realizar');
            $actInspSeg = request()->routeIs('SST.aprendiz.inspecciones.seguimiento') || request()->routeIs('SST.aprendiz.inspecciones.historial');
        @endphp
        <div class="flex flex-col menu-wrapper relative {{ $isInspecciones ? 'open' : '' }}" id="inspeccionesWrapper">
            <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isInspecciones ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnToggleInspecciones">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl {{ $isInspecciones ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                        <i class="fa-solid fa-magnifying-glass-chart text-xs"></i>
                    </span>
                    <span class="font-bold text-[13px] sidebar-text-full">Inspecciones</span>
                </div>
                <span class="text-[10px] {{ $isInspecciones ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon" id="arrowInspecciones">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div>
            <!-- Acordeón Normal -->
            <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
                <li><a href="{{ route('SST.admin.inspecciones.historial') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actInspHist ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Historial</a></li>
                <li><a href="{{ route('SST.aprendiz.inspecciones.registrar') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actInspReg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Nueva Inspección</a></li>
                <li><a href="{{ route('SST.aprendiz.inspecciones.seguimiento') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actInspSeg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Seguimiento</a></li>
            </ul>
            <!-- Tarjeta Flotante (Flyout Mini) -->
            <div class="sidebar-flyout">
                <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                    <span class="font-extrabold text-xs text-white">Inspecciones</span>
                </div>
                <div class="py-1 space-y-0.5">
                    <a href="{{ route('SST.admin.inspecciones.historial') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actInspHist ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Historial</span> @if($actInspHist)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.inspecciones.registrar') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actInspReg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Nueva Inspección</span> @if($actInspReg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.inspecciones.seguimiento') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actInspSeg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Seguimiento</span> @if($actInspSeg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                </div>
            </div>
        </div>

        <!-- 4. ACTIVIDADES SST (Gestión + Asistencia) -->
        @php
            $isPausas = request()->routeIs('SST.admin.actividades_sst.*')
                || request()->routeIs('SST.admin.pausas_activas.*')
                || request()->routeIs('SST.admin.charlas.*')
                || request()->routeIs('SST.admin.sensibilizacion.*')
                || request()->routeIs('SST.admin.cronograma.*')
                || request()->routeIs('SST.aprendiz.actividades_sst.*')
                || request()->routeIs('SST.aprendiz.asistencia.*');
            $actPausas = request()->routeIs('SST.admin.pausas_activas.*');
            $actCharlas = request()->routeIs('SST.admin.charlas.*');
            $actSens = request()->routeIs('SST.admin.sensibilizacion.*');
            $actCron = request()->routeIs('SST.admin.cronograma.*');
            $actTomarAsist = request()->routeIs('SST.aprendiz.actividades_sst.*');
            $actControlAsist = request()->routeIs('SST.aprendiz.asistencia.*');
        @endphp
        <div class="flex flex-col menu-wrapper relative {{ $isPausas ? 'open' : '' }}" id="pausasWrapper">
            <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isPausas ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnTogglePausas">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl {{ $isPausas ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                        <i class="fa-solid fa-person-running text-xs"></i>
                    </span>
                    <span class="font-bold text-[13px] sidebar-text-full">Actividades SST</span>
                </div>
                <span class="text-[10px] {{ $isPausas ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon" id="arrowPausas">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div>
            <!-- Acordeón Normal -->
            <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
                <li><a href="{{ route('SST.admin.pausas_activas.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actPausas ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Pausas Activas</a></li>
                <li><a href="{{ route('SST.admin.charlas.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actCharlas ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Charlas</a></li>
                <li><a href="{{ route('SST.admin.sensibilizacion.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actSens ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Sensibilización</a></li>
                <li><a href="{{ route('SST.admin.cronograma.calendario') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actCron ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Calendario</a></li>
                <li class="pt-1.5 pb-0.5 px-3">
                    <div class="border-t border-[#1A4B69]/70 pt-1.5 text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Asistencias</div>
                </li>
                <li><a href="{{ route('SST.aprendiz.actividades_sst.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actTomarAsist ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Tomar Asistencia</a></li>
                <li><a href="{{ route('SST.aprendiz.asistencia.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actControlAsist ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Control de Asistencias</a></li>
            </ul>
            <!-- Tarjeta Flotante (Flyout Mini) -->
            <div class="sidebar-flyout">
                <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                    <span class="font-extrabold text-xs text-white">Actividades SST</span>
                </div>
                <div class="py-1 space-y-0.5">
                    <a href="{{ route('SST.admin.pausas_activas.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actPausas ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Pausas Activas</span> @if($actPausas)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.admin.charlas.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actCharlas ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Charlas</span> @if($actCharlas)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.admin.sensibilizacion.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actSens ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Sensibilización</span> @if($actSens)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.admin.cronograma.calendario') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actCron ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Calendario</span> @if($actCron)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <div class="border-t border-[#1A4B69]/70 my-1 pt-1 px-3 text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Asistencias</div>
                    <a href="{{ route('SST.aprendiz.actividades_sst.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actTomarAsist ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Tomar Asistencia</span> @if($actTomarAsist)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    <a href="{{ route('SST.aprendiz.asistencia.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actControlAsist ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Control de Asistencias</span> @if($actControlAsist)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                </div>
            </div>
        </div>

        <!-- 5. GESTIÓN USUARIOS -->
        @php
            $isUsuarios = request()->routeIs('SST.admin.usuarios.*');
        @endphp
        <div class="flex flex-col menu-wrapper relative {{ $isUsuarios ? 'open' : '' }}" id="usuariosWrapper">
            <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isUsuarios ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnToggleUsuarios">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl {{ $isUsuarios ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                        <i class="fa-solid fa-users-gear text-xs"></i>
                    </span>
                    <span class="font-bold text-[13px] sidebar-text-full">Usuarios</span>
                </div>
                <span class="text-[10px] {{ $isUsuarios ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon" id="arrowUsuarios">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div>
            <!-- Acordeón Normal -->
            <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
                @php $actUserReg = request()->routeIs('SST.admin.usuarios.index'); @endphp
                <li><a href="{{ route('SST.admin.usuarios.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actUserReg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Registrar Usuario</a></li>
            </ul>
            <!-- Tarjeta Flotante (Flyout Mini) -->
            <div class="sidebar-flyout">
                <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                    <span class="font-extrabold text-xs text-white">Usuarios</span>
                </div>
                <div class="py-1 space-y-0.5">
                    <a href="{{ route('SST.admin.usuarios.index') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $actUserReg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10 hover:text-white' }}"><span>Registrar Usuario</span> @if($actUserReg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                </div>
            </div>
        </div>

    </nav>
    <script>
        (function() {
            const nav = document.getElementById('adminSidebarNav');
            if (!nav) return;
            try {
                const savedScroll = sessionStorage.getItem('sst_admin_sidebar_scroll');
                if (savedScroll !== null) {
                    nav.scrollTop = parseInt(savedScroll, 10) || 0;
                } else {
                    const activeItem = nav.querySelector('.active-sub, .menu-wrapper.open');
                    if (activeItem) {
                        activeItem.scrollIntoView({ block: 'nearest' });
                    }
                }
                const saveScroll = () => sessionStorage.setItem('sst_admin_sidebar_scroll', String(nav.scrollTop));
                nav.addEventListener('scroll', saveScroll, { passive: true });
                nav.querySelectorAll('a').forEach(a => a.addEventListener('click', saveScroll));
            } catch (e) {}
        })();
    </script>

    <!-- Footer Sidebar -->
    <div class="p-3.5 border-t border-[#1A4B69] bg-[#0A2333] text-center sidebar-text-full shrink-0">
        <div class="text-[11px] font-bold text-slate-200">SG-SST <span class="text-[#62E31D]">v2.5</span></div>
        <div class="text-[10px] text-slate-400">Ambiente Administrativo Seguro</div>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebarMenu');

        const toggleMenu = (btnId, wrapperId) => {
            const btn = document.getElementById(btnId);
            const wrapper = document.getElementById(wrapperId);
            if (btn && wrapper) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (sidebar && sidebar.classList.contains('sidebar-mini')) {
                        // En modo mini: abrir/cerrar tarjeta flotante por clic
                        const isOpen = wrapper.classList.contains('flyout-open');
                        document.querySelectorAll('.menu-wrapper').forEach(w => w.classList.remove('flyout-open'));
                        if (!isOpen) {
                            wrapper.classList.add('flyout-open');
                        }
                    } else {
                        // En modo expandido: abrir/cerrar acordeón hacia abajo
                        wrapper.classList.toggle('open');
                    }
                });
            }
        };

        toggleMenu('btnToggleTiposEventos', 'tiposEventosWrapper');
        toggleMenu('btnToggleInformacionBasica', 'informacionBasicaWrapper');
        toggleMenu('btnToggleInspecciones', 'inspeccionesWrapper');
        toggleMenu('btnTogglePausas', 'pausasWrapper');
        toggleMenu('btnToggleUsuarios', 'usuariosWrapper');

        // Mover instantáneamente el efecto activo al hacer clic en cualquier submódulo
        document.querySelectorAll('.submenu-item').forEach(function(item) {
            item.addEventListener('click', function() {
                document.querySelectorAll('.submenu-item').forEach(function(el) {
                    el.classList.remove('active-sub');
                });
                this.classList.add('active-sub');
            });
        });

        // Cerrar menú flotante al hacer clic afuera
        document.addEventListener('click', function(e) {
            if (sidebar && sidebar.classList.contains('sidebar-mini')) {
                if (!sidebar.contains(e.target)) {
                    document.querySelectorAll('.menu-wrapper').forEach(w => w.classList.remove('flyout-open'));
                }
            }
        });
    });
</script>
