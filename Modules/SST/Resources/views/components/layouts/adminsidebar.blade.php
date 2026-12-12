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
        left: -270px;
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
    #sidebarMenu.sidebar-mini .mode-switcher-full {
        display: none !important;
    }
    #sidebarMenu.sidebar-mini .mode-switcher-mini {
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

@php
    $isOperativoMode = request()->routeIs('SST.aprendiz.*');
@endphp

<!-- SIDEBAR ADMIN SG-SST (Estilo Ejecutivo Dirección: Azul Petróleo #0A2333 / #0F3247, Verde SENA #39A900 y Neón #62E31D) -->
<aside id="sidebarMenu" class="w-[270px] bg-gradient-to-b from-[#0A2333] via-[#0F3247] to-[#0A2333] text-slate-200 flex flex-col h-screen fixed left-0 top-0 z-40 shadow-2xl border-r border-[#1A4B69] select-none">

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

    <!-- Selector de Modo (Admin | Operativo) -->
    <div class="px-2.5 pt-3 pb-1 shrink-0">
        <!-- Versión Expandida -->
        <div class="mode-switcher-full grid grid-cols-2 gap-1 p-1 rounded-xl bg-[#071D2B] border border-[#1A4B69]" role="tablist" aria-label="Modo de navegación">
            <button type="button" id="btnModeAdmin"
                class="flex items-center justify-center gap-1.5 py-2 px-2 rounded-lg text-[11px] font-extrabold tracking-wide transition cursor-pointer {{ ! $isOperativoMode ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'text-slate-300 hover:text-white hover:bg-white/5 border border-transparent' }}"
                aria-selected="{{ ! $isOperativoMode ? 'true' : 'false' }}">
                <i class="fa-solid fa-shield-halved text-[11px]"></i>
                <span>Admin</span>
            </button>
            <button type="button" id="btnModeOperativo"
                class="flex items-center justify-center gap-1.5 py-2 px-2 rounded-lg text-[11px] font-extrabold tracking-wide transition cursor-pointer {{ $isOperativoMode ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'text-slate-300 hover:text-white hover:bg-white/5 border border-transparent' }}"
                aria-selected="{{ $isOperativoMode ? 'true' : 'false' }}">
                <i class="fa-solid fa-clipboard-list text-[11px]"></i>
                <span>Operativo</span>
            </button>
        </div>

        <!-- Versión Mini (Modo Compacto) -->
        <div class="mode-switcher-mini hidden flex-col items-center gap-1 p-1 rounded-xl bg-[#071D2B] border border-[#1A4B69]">
            <button type="button" id="btnModeAdminMini" title="Modo Administración"
                class="w-9 h-8 rounded-lg flex items-center justify-center text-xs transition cursor-pointer {{ ! $isOperativoMode ? 'bg-[#39A900] text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <i class="fa-solid fa-shield-halved"></i>
            </button>
            <button type="button" id="btnModeOperativoMini" title="Modo Operativo (Registro)"
                class="w-9 h-8 rounded-lg flex items-center justify-center text-xs transition cursor-pointer {{ $isOperativoMode ? 'bg-[#39A900] text-white shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <i class="fa-solid fa-clipboard-list"></i>
            </button>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav id="adminSidebarNav" class="py-2.5 flex-grow overflow-y-auto px-2.5 text-xs font-semibold">

        <!-- ========================================================= -->
        <!-- PANEL 1: MODO ADMINISTRACIÓN (100% ORIGINAL E INTACTO)     -->
        <!-- ========================================================= -->
        <div id="panelModoAdmin" class="space-y-1.5 {{ $isOperativoMode ? 'hidden' : '' }}">

            <!-- 1. TIPOS DE EVENTOS (Enlace Directo) -->
            @php
                $isTiposEventos = request()->routeIs('SST.admin.tipos_eventos.*');
            @endphp
            <div class="flex flex-col menu-wrapper relative">
                <a href="{{ route('SST.admin.tipos_eventos.index') }}" class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isTiposEventos ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" title="Tipos de Eventos">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl {{ $isTiposEventos ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-list-check text-xs"></i>
                        </span>
                        <span class="font-bold text-[13px] sidebar-text-full">Tipos de Eventos</span>
                    </div>
                </a>
                <!-- Tarjeta Flotante (Flyout Mini) -->
                <div class="sidebar-flyout">
                    <div class="px-3 py-2 border-b border-[#1A4B69]">
                        <a href="{{ route('SST.admin.tipos_eventos.index') }}" class="font-extrabold text-xs text-white hover:text-[#62E31D] flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                            <span>Tipos de Eventos</span>
                        </a>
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

            <!-- 3. INSPECCIONES (Acceso Directo) -->
            @php
                $isInspecciones = request()->routeIs('SST.admin.inspecciones.*');
            @endphp
            <div class="relative menu-wrapper">
                <a href="{{ route('SST.admin.inspecciones.historial') }}"
                   class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isInspecciones ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition group cursor-pointer"
                   title="Inspecciones">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl {{ $isInspecciones ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-magnifying-glass-chart text-xs"></i>
                        </span>
                        <span class="font-bold text-[13px] sidebar-text-full">Inspecciones</span>
                    </div>
                </a>
                <!-- Tarjeta Flotante (Flyout Mini) -->
                <div class="sidebar-flyout">
                    <div class="px-3 py-2 border-b border-[#1A4B69]">
                        <a href="{{ route('SST.admin.inspecciones.historial') }}" class="font-extrabold text-xs text-white hover:text-[#62E31D] flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                            <span>Inspecciones</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4. ACTIVIDADES SST -->
            @php
                $isPausas = request()->routeIs('SST.admin.actividades_sst.*') || request()->routeIs('SST.admin.pausas_activas.*') || request()->routeIs('SST.admin.charlas.*') || request()->routeIs('SST.admin.sensibilizacion.*') || request()->routeIs('SST.admin.cronograma.*');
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
                    @php $actPausas = request()->routeIs('SST.admin.pausas_activas.*'); @endphp
                    <li><a href="{{ route('SST.admin.pausas_activas.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actPausas ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Pausas Activas</a></li>
                    @php $actCharlas = request()->routeIs('SST.admin.charlas.*'); @endphp
                    <li><a href="{{ route('SST.admin.charlas.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actCharlas ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Charlas</a></li>
                    @php $actSens = request()->routeIs('SST.admin.sensibilizacion.*'); @endphp
                    <li><a href="{{ route('SST.admin.sensibilizacion.index') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actSens ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Sensibilización</a></li>
                    @php $actCron = request()->routeIs('SST.admin.cronograma.*'); @endphp
                    <li><a href="{{ route('SST.admin.cronograma.calendario') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $actCron ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Calendario</a></li>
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

        </div>

        <!-- ========================================================= -->
        <!-- PANEL 2: MODO OPERATIVO (FUNCIONES DE REGISTRO / APRENDIZ) -->
        <!-- ========================================================= -->
        <div id="panelModoOperativo" class="space-y-1.5 {{ ! $isOperativoMode ? 'hidden' : '' }}">

            <!-- 1. REPORTAR EVENTOS (7 Categorías) -->
            @php
                $isOpEventos = request()->routeIs('SST.aprendiz.tipos_eventos.*');
                $actAcc = request()->routeIs('SST.aprendiz.tipos_eventos.accidentes.*');
                $actInc = request()->routeIs('SST.aprendiz.tipos_eventos.incidentes.*');
                $actRiesg = request()->routeIs('SST.aprendiz.tipos_eventos.riesgos.*');
                $actActos = request()->routeIs('SST.aprendiz.tipos_eventos.actos_inseguros.*');
                $actCond = request()->routeIs('SST.aprendiz.tipos_eventos.condiciones_inseguras.*');
                $actLes = request()->routeIs('SST.aprendiz.tipos_eventos.lesiones.*');
                $actEmerg = request()->routeIs('SST.aprendiz.tipos_eventos.tipos_emergencias.*');
            @endphp
            <div class="flex flex-col menu-wrapper relative {{ $isOpEventos ? 'open' : '' }}" id="opEventosWrapper">
                <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isOpEventos ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnToggleOpEventos">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl {{ $isOpEventos ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        </span>
                        <span class="font-bold text-[13px] sidebar-text-full">Reportar Eventos</span>
                    </div>
                    <span class="text-[10px] {{ $isOpEventos ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon">
                        <i class="fa-solid fa-chevron-down"></i>
                    </span>
                </div>
                <!-- Acordeón Normal -->
                <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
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
                    <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center justify-between">
                        <span class="font-extrabold text-xs text-white flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                            <span>Reportar Eventos</span>
                        </span>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-[#1A4B69] text-[#62E31D] border border-[#39A900]/40">7</span>
                    </div>
                    <div class="py-1 space-y-0.5">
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

            <!-- 2. INSPECCIONES (Registrar + Seguimiento) -->
            @php
                $isOpInsp = request()->routeIs('SST.aprendiz.inspecciones.*');
                $opInspReg = request()->routeIs('SST.aprendiz.inspecciones.registrar') || request()->routeIs('SST.aprendiz.inspecciones.realizar');
                $opInspSeg = request()->routeIs('SST.aprendiz.inspecciones.seguimiento') || request()->routeIs('SST.aprendiz.inspecciones.historial');
            @endphp
            <div class="flex flex-col menu-wrapper relative {{ $isOpInsp ? 'open' : '' }}" id="opInspeccionesWrapper">
                <div class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isOpInsp ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition cursor-pointer group" id="btnToggleOpInspecciones">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl {{ $isOpInsp ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-clipboard-check text-xs"></i>
                        </span>
                        <span class="font-bold text-[13px] sidebar-text-full">Inspecciones</span>
                    </div>
                    <span class="text-[10px] {{ $isOpInsp ? 'text-[#62E31D]' : 'text-white/70 group-hover:text-white' }} arrow-icon">
                        <i class="fa-solid fa-chevron-down"></i>
                    </span>
                </div>
                <!-- Acordeón Normal -->
                <ul class="submenu-transition bg-[#071D2B]/95 rounded-xl mt-1 mx-1 p-1.5 border border-[#1A4B69] space-y-0.5">
                    <li><a href="{{ route('SST.aprendiz.inspecciones.registrar') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $opInspReg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Nueva Inspección</a></li>
                    <li><a href="{{ route('SST.aprendiz.inspecciones.seguimiento') }}" class="submenu-item flex items-center pl-7 pr-3 py-1.5 rounded-lg text-xs {{ $opInspSeg ? 'active-sub' : '' }}"><span class="sub-dot text-[6px] mr-2.5"><i class="fa-solid fa-circle"></i></span> Seguimiento</a></li>
                </ul>
                <!-- Tarjeta Flotante (Flyout Mini) -->
                <div class="sidebar-flyout">
                    <div class="px-3 py-2 border-b border-[#1A4B69] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                        <span class="font-extrabold text-xs text-white">Inspecciones</span>
                    </div>
                    <div class="py-1 space-y-0.5">
                        <a href="{{ route('SST.aprendiz.inspecciones.registrar') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $opInspReg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10' }}"><span>Nueva Inspección</span> @if($opInspReg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                        <a href="{{ route('SST.aprendiz.inspecciones.seguimiento') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $opInspSeg ? 'bg-white/15 text-white font-bold border border-white/20' : 'text-white hover:bg-white/10' }}"><span>Seguimiento</span> @if($opInspSeg)<span class="w-1.5 h-1.5 rounded-full bg-[#62E31D]"></span>@endif</a>
                    </div>
                </div>
            </div>

            <!-- 3. TOMAR ASISTENCIA -->
            @php $isOpCal = request()->routeIs('SST.aprendiz.actividades_sst.*'); @endphp
            <div class="flex flex-col menu-wrapper relative">
                <a href="{{ route('SST.aprendiz.actividades_sst.index') }}" class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isOpCal ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition group" title="Tomar Asistencia">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl {{ $isOpCal ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-calendar-check text-xs"></i>
                        </span>
                        <span class="font-bold text-[13px] sidebar-text-full">Tomar Asistencia</span>
                    </div>
                </a>
                <div class="sidebar-flyout">
                    <div class="px-3 py-2 border-b border-[#1A4B69]">
                        <a href="{{ route('SST.aprendiz.actividades_sst.index') }}" class="font-extrabold text-xs text-white hover:text-[#62E31D] flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                            <span>Tomar Asistencia</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4. CONTROL DE ASISTENCIAS -->
            @php $isOpAsist = request()->routeIs('SST.aprendiz.asistencia.*'); @endphp
            <div class="flex flex-col menu-wrapper relative">
                <a href="{{ route('SST.aprendiz.asistencia.index') }}" class="menu-btn-item flex items-center justify-between px-3 py-2.5 rounded-xl {{ $isOpAsist ? 'bg-white/10 text-white font-bold border border-white/10 shadow-xs' : 'text-white hover:text-white hover:bg-white/10' }} transition group" title="Control de Asistencias">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl {{ $isOpAsist ? 'bg-[#39A900] text-white shadow-md shadow-[#39A900]/30 border border-[#62E31D]/40' : 'bg-white/10 text-white group-hover:bg-[#39A900] group-hover:text-white border border-white/5' }} flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-clipboard-user text-xs"></i>
                        </span>
                        <span class="font-bold text-[13px] sidebar-text-full">Control de Asistencias</span>
                    </div>
                </a>
                <div class="sidebar-flyout">
                    <div class="px-3 py-2 border-b border-[#1A4B69]">
                        <a href="{{ route('SST.aprendiz.asistencia.index') }}" class="font-extrabold text-xs text-white hover:text-[#62E31D] flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#62E31D]"></span>
                            <span>Control de Asistencias</span>
                        </a>
                    </div>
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
        const nav = document.getElementById('adminSidebarNav');

        // Switcher de Modo (Admin | Operativo)
        const panelAdmin = document.getElementById('panelModoAdmin');
        const panelOperativo = document.getElementById('panelModoOperativo');
        const btnAdmin = document.getElementById('btnModeAdmin');
        const btnOperativo = document.getElementById('btnModeOperativo');
        const btnAdminMini = document.getElementById('btnModeAdminMini');
        const btnOperativoMini = document.getElementById('btnModeOperativoMini');

        const activeTabClasses = ['bg-[#39A900]', 'text-white', 'shadow-md', 'shadow-[#39A900]/30', 'border-[#62E31D]/40'];
        const inactiveTabClasses = ['text-slate-300', 'hover:text-white', 'hover:bg-white/5', 'border-transparent'];
        const activeMiniClasses = ['bg-[#39A900]', 'text-white', 'shadow-sm'];
        const inactiveMiniClasses = ['text-slate-300', 'hover:text-white', 'hover:bg-white/10'];

        const setSidebarMode = (mode) => {
            const isOp = mode === 'operativo';
            if (panelAdmin && panelOperativo) {
                panelAdmin.classList.toggle('hidden', isOp);
                panelOperativo.classList.toggle('hidden', !isOp);
            }
            if (btnAdmin && btnOperativo) {
                activeTabClasses.forEach(c => {
                    btnAdmin.classList.toggle(c, !isOp);
                    btnOperativo.classList.toggle(c, isOp);
                });
                inactiveTabClasses.forEach(c => {
                    btnAdmin.classList.toggle(c, isOp);
                    btnOperativo.classList.toggle(c, !isOp);
                });
                btnAdmin.setAttribute('aria-selected', String(!isOp));
                btnOperativo.setAttribute('aria-selected', String(isOp));
            }
            if (btnAdminMini && btnOperativoMini) {
                activeMiniClasses.forEach(c => {
                    btnAdminMini.classList.toggle(c, !isOp);
                    btnOperativoMini.classList.toggle(c, isOp);
                });
                inactiveMiniClasses.forEach(c => {
                    btnAdminMini.classList.toggle(c, isOp);
                    btnOperativoMini.classList.toggle(c, !isOp);
                });
            }
            if (nav) nav.scrollTop = 0;
        };

        if (btnAdmin) btnAdmin.addEventListener('click', () => setSidebarMode('admin'));
        if (btnOperativo) btnOperativo.addEventListener('click', () => setSidebarMode('operativo'));
        if (btnAdminMini) btnAdminMini.addEventListener('click', () => setSidebarMode('admin'));
        if (btnOperativoMini) btnOperativoMini.addEventListener('click', () => setSidebarMode('operativo'));

        const toggleMenu = (btnId, wrapperId) => {
            const btn = document.getElementById(btnId);
            const wrapper = document.getElementById(wrapperId);
            if (btn && wrapper) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (sidebar && sidebar.classList.contains('sidebar-mini')) {
                        const isOpen = wrapper.classList.contains('flyout-open');
                        document.querySelectorAll('.menu-wrapper').forEach(w => w.classList.remove('flyout-open'));
                        if (!isOpen) {
                            wrapper.classList.add('flyout-open');
                        }
                    } else {
                        wrapper.classList.toggle('open');
                    }
                });
            }
        };

        toggleMenu('btnToggleInformacionBasica', 'informacionBasicaWrapper');
        toggleMenu('btnTogglePausas', 'pausasWrapper');
        toggleMenu('btnToggleUsuarios', 'usuariosWrapper');
        toggleMenu('btnToggleOpEventos', 'opEventosWrapper');
        toggleMenu('btnToggleOpInspecciones', 'opInspeccionesWrapper');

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
