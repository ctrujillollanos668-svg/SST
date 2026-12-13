<!DOCTYPE html>
<html lang="es" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Aprendiz SST • SENA Empresa')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Chart.js CDN (Para Gráficas de Gestión SST) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @include('sst::components.partials.datepicker_styles')
    
    <!-- Script de Precarga Inmediata del Modo Sidebar (Zero-Flicker) -->
    <script>
        (function() {
            try {
                if (localStorage.getItem('sst_sidebar_mode') === 'mini' && window.innerWidth >= 1024) {
                    document.documentElement.classList.add('sst-mini-sidebar');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        :root,
        html,
        input[type="date"],
        input[type="datetime-local"],
        input[type="time"],
        select {
            color-scheme: light;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Estilos personalizados para SweetAlert2 en SST */
        .swal2-popup.sst-swal-popup {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            border-radius: 28px !important;
            padding: 1.75rem !important;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25) !important;
            border: 1px solid #f1f5f9 !important;
            max-width: 420px !important;
            width: 100% !important;
        }
        .swal2-title.sst-swal-title {
            font-size: 1.2rem !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            letter-spacing: -0.025em !important;
            padding: 0.25rem 0 0 0 !important;
        }
        .swal2-html-container.sst-swal-text {
            font-size: 0.825rem !important;
            color: #64748b !important;
            font-weight: 500 !important;
            line-height: 1.55 !important;
            margin: 0.5rem 0 0 0 !important;
        }
        .sst-swal-actions {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.75rem !important;
            padding-top: 1.25rem !important;
            width: 100% !important;
        }
        .sst-swal-confirm-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.5rem !important;
            padding: 0.65rem 1.25rem !important;
            border-radius: 1rem !important;
            background-color: #e11d48 !important;
            color: #ffffff !important;
            font-size: 0.8125rem !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.25) !important;
            transition: all 0.15s ease !important;
            cursor: pointer !important;
            border: none !important;
        }
        .sst-swal-confirm-btn:hover {
            background-color: #be123c !important;
            transform: translateY(-1px) !important;
        }
        .sst-swal-confirm-btn:active {
            transform: scale(0.96) !important;
        }
        .sst-swal-cancel-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.5rem !important;
            padding: 0.65rem 1.25rem !important;
            border-radius: 1rem !important;
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            font-size: 0.8125rem !important;
            font-weight: 700 !important;
            transition: all 0.15s ease !important;
            cursor: pointer !important;
            border: 1px solid #e2e8f0 !important;
        }
        .sst-swal-cancel-btn:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
        .sst-swal-cancel-btn:active {
            transform: scale(0.96) !important;
        }

        /* Ocultar flecha nativa negra ÚNICAMENTE de inputs con datalist para mantener diseño limpio */
        input[list]:not([type="date"]):not([type="datetime-local"])::-webkit-calendar-picker-indicator {
            display: none !important;
            -webkit-appearance: none !important;
            opacity: 0 !important;
            width: 0 !important;
            height: 0 !important;
        }

        /* Selector de fecha y hora interactivo estilizado */
        input[type="date"]::-webkit-calendar-picker-indicator,
        input[type="datetime-local"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.8;
            padding: 2px;
            border-radius: 6px;
            transition: all 0.2s ease;
            filter: invert(42%) sepia(85%) saturate(1450%) hue-rotate(360deg) brightness(97%) contrast(98%);
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover,
        input[type="datetime-local"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
            transform: scale(1.15);
            background-color: rgba(254, 243, 199, 0.5);
        }
        
        #mainContentWrapper {
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        #mainContentWrapper.mini-content {
            margin-left: 76px !important;
        }
        #mainContentWrapper.full-width {
            margin-left: 0 !important;
        }

        /* Soporte Zero-Flicker para Modo Mini en Precarga */
        html.sst-mini-sidebar #sidebarMenu {
            width: 76px !important;
            overflow: visible !important;
            transition: none !important;
        }
        html.sst-mini-sidebar #mainContentWrapper {
            margin-left: 76px !important;
            transition: none !important;
        }
        html.sst-mini-sidebar #sidebarMenu .sidebar-text-full,
        html.sst-mini-sidebar #sidebarMenu .arrow-icon,
        html.sst-mini-sidebar #sidebarMenu .submenu-transition,
        html.sst-mini-sidebar #sidebarMenu .logo-full {
            display: none !important;
        }
        html.sst-mini-sidebar #sidebarMenu .logo-mini {
            display: flex !important;
        }
        html.sst-mini-sidebar #sidebarMenu .menu-btn-item {
            justify-content: center !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        html.sst-mini-sidebar #sidebarMenu .sidebar-flyout {
            display: block;
        }

        /* Animación suave para el menú desplegable */
        .dropdown-menu {
            transform-origin: top right;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .dropdown-menu.hidden-dropdown {
            opacity: 0;
            transform: scale(0.95) translateY(-8px);
            pointer-events: none;
        }
        .dropdown-menu.show-dropdown {
            opacity: 1;
            transform: scale(1) translateY(0);
            pointer-events: auto;
        }

        .vista { display: none; }
        .vista.active { display: block; }
        .modal { display: none !important; }
        .modal.active { display: flex !important; }

        /* Ajuste seguro para descripciones largas en tarjetas, tablas y modales */
        .item-card,
        .item-card .flex-1,
        .line-clamp-1,
        .line-clamp-2,
        .whitespace-pre-line {
            min-width: 0;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Estilos globales de impresión para reportes y planillas limpias */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            html, body {
                background: #ffffff !important;
                display: block !important;
                overflow: visible !important;
                height: auto !important;
                min-height: 0 !important;
            }
            #sidebarMenu,
            #sidebarBackdrop,
            #mainContentWrapper > header,
            .no-print {
                display: none !important;
            }
            #mainContentWrapper {
                margin-left: 0 !important;
                width: 100% !important;
                min-height: 0 !important;
                display: block !important;
            }
            #mainContentWrapper > main {
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-[#f4f7f6] text-slate-800 antialiased min-h-screen flex relative overflow-x-hidden">

    <!-- Backdrop oscuro para móviles cuando el sidebar esté abierto -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden backdrop-blur-xs transition-opacity"></div>

    <!-- 1. Sidebar Aprendiz -->
    @include('sst::components.layouts.aprendizsidebar')

    <!-- 2. Contenedor Principal -->
    <div id="mainContentWrapper" class="flex-1 ml-[270px] min-h-screen flex flex-col w-full">
    <script>
        (function() {
            try {
                if (localStorage.getItem('sst_sidebar_mode') === 'mini' && window.innerWidth >= 1024) {
                    var sb = document.getElementById('sidebarMenu');
                    var mc = document.getElementById('mainContentWrapper');
                    if (sb) sb.classList.add('sidebar-mini');
                    if (mc) mc.classList.add('mini-content');
                }
            } catch(e) {}
        })();
    </script>
        
        <!-- Top Navbar del Aprendiz (Estilo Ejecutivo Dirección) -->
        <header class="h-16 bg-gradient-to-r from-[#0A2333] via-[#0F3247] to-[#0A2333] border-b-[3px] border-[#39A900] sticky top-0 z-20 px-4 sm:px-6 flex items-center justify-between shadow-lg text-white">
            
            <!-- Botón Hamburguesa, Acceso a Gráficas y Título (Idéntico a Admin) -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <button id="toggleSidebarBtn" class="w-10 h-10 rounded-xl bg-white/10 text-white hover:text-[#62E31D] hover:bg-white/20 flex items-center justify-center transition focus:outline-none border border-white/15 cursor-pointer shadow-xs" title="Contraer / Expandir Menú">
                    <i class="fa-solid fa-bars text-base"></i>
                </button>

                <a href="{{ route('SST.aprendiz.dashboard') }}" class="w-10 h-10 rounded-xl bg-white/10 text-white hover:text-[#62E31D] hover:bg-white/20 flex items-center justify-center transition border border-white/15 cursor-pointer shadow-xs group" title="Ver Gráficas y Métricas">
                    <i class="fa-solid fa-chart-pie text-sm group-hover:scale-110 transition-transform"></i>
                </a>

                <h2 class="font-extrabold text-white text-sm sm:text-base tracking-tight flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#62E31D] animate-pulse"></span>
                    @yield('title', 'Portal Aprendiz • SST')
                </h2>
            </div>
            
            <div class="flex items-center gap-4">
                @include('sst::components.partials.notification_bell', ['role' => 'aprendiz'])

                <span class="h-6 w-px bg-white/20"></span>

                <!-- Menú de Usuario con Dropdown Desplegable -->
                <div class="relative">
                    <!-- Botón de Perfil interactivo -->
                    <button id="userMenuBtn" class="flex items-center gap-3 p-1.5 sm:px-3 sm:py-2 rounded-2xl hover:bg-white/10 text-white transition focus:outline-none cursor-pointer border border-transparent hover:border-white/15">
                        
                        <!-- Avatar con Iniciales -->
                        <div class="w-9 h-9 rounded-full bg-[#39A900] text-white flex items-center justify-center text-xs font-black shadow-md ring-2 ring-[#62E31D]/40">
                            {{ Auth::user()->initials ?? 'AP' }}
                        </div>

                        <!-- Datos del Usuario -->
                        <div class="text-left hidden sm:block leading-tight">
                            <div class="text-xs font-bold text-white flex items-center gap-1.5 uppercase">
                                {{ Auth::user()->full_name ?? Auth::user()->name ?? 'Aprendiz SST' }}
                                <i class="fa-solid fa-chevron-down text-[9px] text-slate-300 transition-transform duration-200" id="userMenuChevron"></i>
                            </div>
                            <span class="inline-block text-[10px] text-[#62E31D] font-bold">Aprendiz SST</span>
                        </div>
                    </button>

                    <!-- Menú Desplegable (Dropdown) -->
                    <div id="userDropdown" class="dropdown-menu hidden-dropdown absolute right-0 mt-2 w-64 bg-[#0F3247] rounded-2xl shadow-2xl border border-[#1A4B69] py-2 z-50 text-slate-200 divide-y divide-[#1A4B69]">
                        
                        <!-- Encabezado del Dropdown -->
                        <div class="px-4 py-3 bg-[#0A2333] rounded-t-2xl">
                            <p class="text-xs font-bold text-white truncate">{{ Auth::user()->full_name ?? 'Aprendiz SST' }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? 'aprendiz.sst@sena.edu.co' }}</p>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-[#1A4B69] text-[#62E31D] border border-[#39A900]/40 mt-1.5">
                                <i class="fa-solid fa-user-check text-[8px]"></i> Aprendiz SST
                            </span>
                        </div>

                        <!-- Opciones de Navegación -->
                        <div class="py-1">
                            <a href="{{ route('SST.aprendiz.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-white/10 hover:text-[#62E31D] transition">
                                <i class="fa-solid fa-chart-pie text-[#39A900]"></i>
                                <span>Ver Gráficas y Métricas</span>
                            </a>

                            <a href="{{ route('SST.welcome') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-white/10 hover:text-[#62E31D] transition">
                                <i class="fa-solid fa-house text-[#39A900]"></i>
                                <span>Inicio SST</span>
                            </a>

                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-white/10 hover:text-[#62E31D] transition">
                                <i class="fa-solid fa-grid-horizontal text-[#39A900]"></i>
                                <span>Portal General ERP</span>
                            </a>
                        </div>

                        <!-- Botón Cerrar Sesión -->
                        <div class="pt-1">
                            <a href="{{ route('logout', ['redirect' => route('SST.welcome')]) }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-rose-400 hover:bg-rose-950/40 hover:text-rose-300 transition">
                                <i class="fa-solid fa-power-off text-rose-500"></i>
                                <span>Cerrar Sesión</span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </header>

        <!-- 3. Contenido inyectado desde cada vista -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <!-- Errores globales (los mensajes de éxito se muestran dentro de cada vista para evitar duplicados) -->
            @if(session('error') || $errors->any())
                <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-800 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-circle-exclamation text-sm"></i>
                        </span>
                        <div class="text-xs sm:text-sm font-semibold">
                            {{ session('error') ?? 'Ocurrieron errores al procesar la solicitud:' }}
                            @if($errors->any())
                                <ul class="list-disc list-inside text-xs mt-1 text-rose-700 font-medium">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Barra de progreso para carga dinámica SPA -->
    <div id="spaProgressBar" class="fixed top-0 left-0 h-1 bg-gradient-to-r from-[#0A2333] via-[#39A900] to-[#62E31D] z-50 transition-all duration-300 w-0 opacity-0 pointer-events-none"></div>

    <!-- Scripts de Interacción -->
    @include('sst::components.partials.datepicker_scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // --- 1. Toggle Sidebar (Abrir / Mini / Cerrar) ---
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const sidebar = document.getElementById('sidebarMenu');
            const mainContent = document.getElementById('mainContentWrapper');
            const backdrop = document.getElementById('sidebarBackdrop');

            // Restaurar estado guardado
            const savedMode = localStorage.getItem('sst_sidebar_mode');
            if (savedMode === 'mini' && window.innerWidth >= 1024 && sidebar && mainContent) {
                sidebar.classList.add('sidebar-mini');
                mainContent.classList.add('mini-content');
            }

            if (toggleBtn && sidebar && mainContent) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth >= 1024) {
                        document.documentElement.classList.remove('sst-mini-sidebar');
                        const isMini = sidebar.classList.toggle('sidebar-mini');
                        mainContent.classList.toggle('mini-content', isMini);
                        localStorage.setItem('sst_sidebar_mode', isMini ? 'mini' : 'expanded');
                    } else {
                        const isHidden = sidebar.classList.toggle('sidebar-hidden');
                        mainContent.classList.toggle('full-width', isHidden);
                        if (backdrop) {
                            backdrop.classList.toggle('hidden', isHidden);
                        }
                    }
                });

                if (backdrop) {
                    backdrop.addEventListener('click', function () {
                        sidebar.classList.add('sidebar-hidden');
                        mainContent.classList.add('full-width');
                        backdrop.classList.add('hidden');
                    });
                }
            }

            // --- 2. Dropdown de Usuario ---
            const userMenuBtn = document.getElementById('userMenuBtn');
            const userDropdown = document.getElementById('userDropdown');
            const userChevron = document.getElementById('userMenuChevron');

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && userDropdown) {
                    userDropdown.classList.remove('show-dropdown');
                    userDropdown.classList.add('hidden-dropdown');
                    if (userChevron) userChevron.style.transform = 'rotate(0deg)';
                }
            });

            if (userMenuBtn && userDropdown) {
                userMenuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isShown = userDropdown.classList.contains('show-dropdown');
                    const notifDropdown = document.getElementById('notifDropdown');

                    if (notifDropdown && notifDropdown.classList.contains('show-dropdown')) {
                        notifDropdown.classList.remove('show-dropdown');
                        notifDropdown.classList.add('hidden-dropdown');
                    }
                    
                    if (isShown) {
                        userDropdown.classList.remove('show-dropdown');
                        userDropdown.classList.add('hidden-dropdown');
                        if (userChevron) userChevron.style.transform = 'rotate(0deg)';
                    } else {
                        userDropdown.classList.remove('hidden-dropdown');
                        userDropdown.classList.add('show-dropdown');
                        if (userChevron) userChevron.style.transform = 'rotate(180deg)';
                    }
                });

                document.addEventListener('click', function (e) {
                    if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.remove('show-dropdown');
                        userDropdown.classList.add('hidden-dropdown');
                        if (userChevron) userChevron.style.transform = 'rotate(0deg)';
                    }
                });
            }

            // --- 3. NAVEGACIÓN DINÁMICA SPA APRENDIZ (SIN RECARGAR NI PANTALLAZO BLANCO) ---
            const progressBar = document.getElementById('spaProgressBar');
            const mainEl = document.querySelector('main');
            const headerTitle = document.querySelector('header h2');
            const pageScriptsEl = document.getElementById('sstPageScripts');

            function startProgress() {
                if (!progressBar) return;
                progressBar.style.width = '0%';
                progressBar.style.opacity = '1';
                setTimeout(() => { progressBar.style.width = '45%'; }, 50);
                setTimeout(() => { progressBar.style.width = '75%'; }, 180);
            }

            function finishProgress() {
                if (!progressBar) return;
                progressBar.style.width = '100%';
                setTimeout(() => {
                    progressBar.style.opacity = '0';
                    setTimeout(() => { progressBar.style.width = '0%'; }, 300);
                }, 150);
            }

            function executeScripts(container) {
                if (!container) return;
                const scripts = container.querySelectorAll('script');
                const origAddListener = document.addEventListener.bind(document);
                const domReadyCbs = [];
                document.addEventListener = function(type, fn, opts) {
                    if (type === 'DOMContentLoaded' && typeof fn === 'function') {
                        domReadyCbs.push(fn);
                        return;
                    }
                    return origAddListener(type, fn, opts);
                };
                try {
                    scripts.forEach(oldScript => {
                        const newScript = document.createElement('script');
                        Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
                        newScript.appendChild(document.createTextNode(oldScript.innerHTML));
                        oldScript.parentNode.replaceChild(newScript, oldScript);
                    });
                } finally {
                    document.addEventListener = origAddListener;
                }
                domReadyCbs.forEach(fn => {
                    try { fn(); } catch (err) { console.error(err); }
                });
            }

            function updateSidebarActive(targetUrl) {
                const urlPath = new URL(targetUrl, window.location.origin).pathname.toLowerCase().replace(/\/+$/, '');
                document.querySelectorAll('.menu-wrapper').forEach(w => w.classList.remove('flyout-open'));

                document.querySelectorAll('.logo-full, .logo-mini').forEach(logo => {
                    logo.classList.remove('bg-white', 'text-[#39A900]', 'shadow-xs', 'font-bold');
                });

                document.querySelectorAll('#sidebarMenu a').forEach(a => {
                    if (a.classList.contains('logo-full') || a.classList.contains('logo-mini') || a.closest('.logo-full') || a.closest('.logo-mini')) {
                        a.classList.remove('bg-white', 'text-[#39A900]', 'shadow-xs', 'font-bold');
                        return;
                    }

                    const href = a.getAttribute('href');
                    if (!href || href === '#' || href.startsWith('javascript:')) return;

                    const linkPath = new URL(href, window.location.origin).pathname.toLowerCase().replace(/\/+$/, '');
                    const isMatch = (urlPath === linkPath) || (urlPath.startsWith(linkPath) && linkPath !== '/sst' && linkPath !== '/sst/aprendiz/dashboard');

                    if (a.closest('.sidebar-flyout')) {
                        if (isMatch) {
                            a.classList.add('bg-white/15', 'text-white', 'font-bold');
                        } else {
                            a.classList.remove('bg-white/15', 'text-white', 'font-bold');
                        }
                    } else if (a.classList.contains('submenu-item')) {
                        if (isMatch) {
                            a.classList.add('active-sub');
                        } else {
                            a.classList.remove('active-sub');
                        }
                    } else if (a.classList.contains('menu-btn-item')) {
                        const iconBox = a.querySelector('span.w-8');
                        if (isMatch) {
                            a.classList.add('bg-white/10', 'font-bold', 'border', 'border-white/10', 'shadow-xs');
                            if (iconBox) {
                                iconBox.classList.remove('bg-white/10');
                                iconBox.classList.add('bg-[#39A900]', 'shadow-md', 'shadow-[#39A900]/30');
                            }
                        } else {
                            a.classList.remove('bg-white/10', 'font-bold', 'border', 'border-white/10', 'shadow-xs');
                            if (iconBox) {
                                iconBox.classList.remove('bg-[#39A900]', 'shadow-md', 'shadow-[#39A900]/30');
                                iconBox.classList.add('bg-white/10');
                            }
                        }
                    }
                });
            }

            function applySpaDocument(doc, finalUrl, push = true, scrollToTop = true, replaceInstead = false) {
                if (doc.title) {
                    document.title = doc.title;
                }

                const newHeaderTitle = doc.querySelector('header h2');
                if (headerTitle && newHeaderTitle) {
                    headerTitle.innerHTML = newHeaderTitle.innerHTML;
                }

                const newMain = doc.querySelector('main');
                if (!mainEl || !newMain) {
                    return false;
                }

                mainEl.style.opacity = '1';
                mainEl.innerHTML = newMain.innerHTML;
                executeScripts(mainEl);

                const newPageScripts = doc.getElementById('sstPageScripts');
                if (pageScriptsEl) {
                    pageScriptsEl.innerHTML = newPageScripts ? newPageScripts.innerHTML : '';
                    executeScripts(pageScriptsEl);
                }

                setupSSTSearchableSelects(mainEl);
                if (typeof window.setupSSTDateTimePickers === 'function') {
                    window.setupSSTDateTimePickers(mainEl);
                }
                initSSTAutoDismissAlerts(mainEl);
                if (typeof window.initSSTCharts === 'function') {
                    setTimeout(window.initSSTCharts, 20);
                }

                if (scrollToTop || mainEl.querySelector('.bg-rose-50')) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }

                updateSidebarActive(finalUrl);

                if (push) {
                    window.history.pushState({ spa: true, url: finalUrl }, '', finalUrl);
                } else if (replaceInstead) {
                    window.history.replaceState({ spa: true, url: finalUrl }, '', finalUrl);
                }

                if (typeof window.refreshSSTNotifications === 'function') {
                    window.refreshSSTNotifications(true);
                }

                return true;
            }

            async function loadSpaPage(url, push = true) {
                try {
                    startProgress();
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        window.location.href = url;
                        return;
                    }

                    const finalUrl = response.url || url;
                    const resolved = new URL(finalUrl, window.location.origin);
                    if (resolved.origin !== window.location.origin || !resolved.pathname.toLowerCase().includes('/sst/aprendiz')) {
                        window.location.href = finalUrl;
                        return;
                    }

                    const htmlText = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(htmlText, 'text/html');

                    if (!applySpaDocument(doc, finalUrl, push, true)) {
                        window.location.href = finalUrl;
                        return;
                    }

                    finishProgress();
                } catch (error) {
                    window.location.href = url;
                }
            }

            function isSpaEligibleForm(form) {
                if (!form || !(form instanceof HTMLFormElement)) return false;
                if (!mainEl || !mainEl.contains(form)) return false;
                if (form.hasAttribute('data-no-spa') || form.dataset.nativeSubmit === 'true') return false;
                if (form.target && form.target !== '_self') return false;
                const onsubmitAttr = form.getAttribute('onsubmit') || '';
                if (onsubmitAttr.includes('handle')) return false;

                try {
                    const action = form.getAttribute('action') || window.location.href;
                    const resolved = new URL(action, window.location.href);
                    return resolved.origin === window.location.origin &&
                        resolved.pathname.toLowerCase().includes('/sst/aprendiz');
                } catch (err) {
                    return false;
                }
            }

            async function submitSpaForm(form, submitter = null) {
                const action = form.getAttribute('action') || window.location.href;
                const method = (form.getAttribute('method') || 'GET').toUpperCase();

                if (method === 'GET') {
                    const targetUrl = new URL(action, window.location.href);
                    const params = new URLSearchParams(new FormData(form));
                    targetUrl.search = params.toString();
                    loadSpaPage(targetUrl.toString(), true);
                    return;
                }

                if (form.dataset.spaSubmitting === 'true') return;
                form.dataset.spaSubmitting = 'true';

                const activeBtn = submitter || form.querySelector('button[type="submit"], input[type="submit"]');
                if (activeBtn) {
                    activeBtn.disabled = true;
                    activeBtn.classList.add('opacity-70', 'cursor-wait');
                }

                try {
                    startProgress();
                    const formData = new FormData(form);
                    if (submitter && submitter.name) {
                        formData.append(submitter.name, submitter.value);
                    }

                    const response = await fetch(action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'text/html,application/xhtml+xml'
                        },
                        credentials: 'same-origin'
                    });

                    const finalUrl = response.url || action;
                    const resolved = new URL(finalUrl, window.location.origin);
                    const actionUrl = new URL(action, window.location.origin);
                    const isSameAsPostAction = !response.redirected && resolved.pathname === actionUrl.pathname;

                    if (response.status >= 500 || resolved.origin !== window.location.origin || !resolved.pathname.toLowerCase().includes('/sst/aprendiz')) {
                        if (isSameAsPostAction) {
                            window.location.reload();
                        } else {
                            window.location.href = finalUrl;
                        }
                        return;
                    }

                    const htmlText = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(htmlText, 'text/html');

                    const samePath = finalUrl === window.location.href;
                    if (!applySpaDocument(doc, finalUrl, !samePath, false, samePath)) {
                        if (isSameAsPostAction) {
                            window.location.reload();
                        } else {
                            window.location.href = finalUrl;
                        }
                        return;
                    }

                    finishProgress();
                } catch (error) {
                    form.dataset.nativeSubmit = 'true';
                    HTMLFormElement.prototype.submit.call(form);
                } finally {
                    form.dataset.spaSubmitting = 'false';
                    if (activeBtn && document.body.contains(activeBtn)) {
                        activeBtn.disabled = false;
                        activeBtn.classList.remove('opacity-70', 'cursor-wait');
                    }
                }
            }

            window.submitAprendizSpaForm = submitSpaForm;
            window.isAprendizSpaEligibleForm = isSpaEligibleForm;

            const nativeFormSubmit = HTMLFormElement.prototype.submit;
            HTMLFormElement.prototype.submit = function() {
                if (isSpaEligibleForm(this)) {
                    submitSpaForm(this);
                    return;
                }
                return nativeFormSubmit.call(this);
            };

            // Interceptar clics en sidebar, header y enlaces internos de main
            document.addEventListener('click', function(e) {
                if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                const link = e.target.closest('#sidebarMenu a, header a, main a');
                if (!link) return;

                if (link.hasAttribute('download') || link.hasAttribute('data-no-spa') || link.closest('[data-no-spa]')) {
                    return;
                }

                const href = link.getAttribute('href');
                if (!href || href === '#' || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('tel:') || href.startsWith('mailto:') || link.target === '_blank') {
                    return;
                }

                try {
                    const resolved = new URL(href, window.location.href);
                    if (resolved.origin === window.location.origin && resolved.pathname.toLowerCase().includes('/sst/aprendiz')) {
                        e.preventDefault();
                        loadSpaPage(resolved.toString(), true);
                    }
                } catch (err) {}
            });

            // Interceptar formularios dentro de Aprendiz SST sin recargar la página
            document.addEventListener('submit', function(e) {
                if (e.defaultPrevented) return;
                const form = e.target;
                if (isSpaEligibleForm(form)) {
                    e.preventDefault();
                    submitSpaForm(form, e.submitter || null);
                }
            });

            window.addEventListener('popstate', function() {
                if (window.location.pathname.toLowerCase().includes('/sst/aprendiz')) {
                    loadSpaPage(window.location.href, false);
                }
            });

            // Abrir calendario automáticamente al hacer clic en inputs de fecha/hora
            document.addEventListener('click', function (e) {
                const target = e.target;
                if (target && (target.type === 'date' || target.type === 'datetime-local')) {
                    if (typeof target.showPicker === 'function') {
                        try {
                            target.showPicker();
                        } catch (err) {}
                    }
                }
            });

            // Inicializar autodismiss de alertas flash (3 segundos)
            initSSTAutoDismissAlerts(document);

            // Inicializar Selects Buscables con filtro por inicial
            setupSSTSearchableSelects(document);

            // Inicializar selectores blancos unificados de Fecha y Hora
            if (typeof window.setupSSTDateTimePickers === 'function') {
                window.setupSSTDateTimePickers(document);
            }
        });

        // =========================================================================
        // SST • SELECTS BUSCABLES CON FILTRADO POR INICIAL
        // =========================================================================
        function setupSSTSearchableSelects(container) {
            const root = container || document;
            const selects = root.querySelectorAll ? root.querySelectorAll('select.sst-searchable') : [];

            selects.forEach(select => {
                if (select.dataset.searchableInit === 'true') return;
                select.dataset.searchableInit = 'true';

                const isRequired = select.hasAttribute('required');
                if (isRequired) {
                    select.removeAttribute('required');
                }

                select.style.position = 'absolute';
                select.style.opacity = '0';
                select.style.pointerEvents = 'none';
                select.style.height = '0';
                select.style.width = '0';
                select.tabIndex = -1;

                const wrapper = document.createElement('div');
                wrapper.className = 'relative sst-searchable-wrapper w-full';
                select.parentNode.insertBefore(wrapper, select);
                wrapper.appendChild(select);

                const inputContainer = document.createElement('div');
                inputContainer.className = 'relative w-full';

                const visibleInput = document.createElement('input');
                visibleInput.type = 'text';
                visibleInput.autocomplete = 'off';
                if (isRequired) visibleInput.required = true;
                visibleInput.placeholder = select.options[0] ? select.options[0].text : 'Seleccione o escriba...';
                visibleInput.className = 'w-full pl-3.5 pr-8 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition shadow-2xs cursor-pointer';

                const chevron = document.createElement('div');
                chevron.className = 'absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400 text-xs transition-transform duration-200';
                chevron.innerHTML = '<i class="fa-solid fa-chevron-down text-[10px]"></i>';

                inputContainer.appendChild(visibleInput);
                inputContainer.appendChild(chevron);
                wrapper.appendChild(inputContainer);

                const list = document.createElement('div');
                list.className = 'sst-dropdown-list hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 max-h-52 overflow-y-auto p-1.5 space-y-0.5 animate-in fade-in zoom-in-95 duration-150';
                wrapper.appendChild(list);

                function buildList(filterQuery = '') {
                    list.innerHTML = '';
                    const q = (filterQuery || '').trim().toLowerCase();
                    let matchCount = 0;

                    Array.from(select.options).forEach((opt, idx) => {
                        if (idx === 0 && !opt.value) return;
                        const text = opt.text.trim();
                        const lowerText = text.toLowerCase();
                        const words = lowerText.split(/\s+/);

                        // Filtro por primera letra o inicio de palabra
                        const matches = !q || lowerText.startsWith(q) || words.some(w => w.startsWith(q));

                        if (matches) {
                            matchCount++;
                            const item = document.createElement('div');
                            const isSelected = select.value === opt.value;
                            item.className = 'px-3 py-2 text-xs font-semibold rounded-xl cursor-pointer transition flex items-center justify-between ' + 
                                            (isSelected ? 'bg-emerald-50 text-[#39A900] font-bold' : 'text-slate-700 hover:bg-slate-50 hover:text-[#39A900]');
                            item.textContent = text;
                            if (isSelected) {
                                item.innerHTML += '<i class="fa-solid fa-check text-[#39A900] text-xs"></i>';
                            }
                            item.addEventListener('mousedown', (e) => {
                                e.preventDefault();
                                select.value = opt.value;
                                visibleInput.value = text;
                                visibleInput.setCustomValidity('');
                                select.dispatchEvent(new Event('change', { bubbles: true }));
                                closeList();
                            });
                            list.appendChild(item);
                        }
                    });

                    if (matchCount === 0) {
                        const emptyMsg = document.createElement('div');
                        emptyMsg.className = 'px-3 py-3 text-center text-xs text-slate-400 font-medium';
                        emptyMsg.textContent = 'No hay opciones que inicien con "' + filterQuery + '"';
                        list.appendChild(emptyMsg);
                    }
                }

                function openList() {
                    closeAllSearchableLists();
                    buildList('');
                    list.classList.remove('hidden');
                    chevron.querySelector('i').classList.add('rotate-180');
                }

                function closeList() {
                    list.classList.add('hidden');
                    chevron.querySelector('i').classList.remove('rotate-180');
                    const currentText = visibleInput.value.trim().toLowerCase();
                    const matchedOpt = Array.from(select.options).find(o => o.text.trim().toLowerCase() === currentText && o.value);
                    if (matchedOpt) {
                        select.value = matchedOpt.value;
                        visibleInput.value = matchedOpt.text.trim();
                        visibleInput.setCustomValidity('');
                    } else if (!select.value) {
                        visibleInput.value = '';
                    } else {
                        const selectedOpt = select.options[select.selectedIndex];
                        visibleInput.value = (selectedOpt && selectedOpt.value) ? selectedOpt.text.trim() : '';
                        visibleInput.setCustomValidity('');
                    }
                }

                visibleInput.addEventListener('focus', () => {
                    openList();
                    visibleInput.select();
                });

                visibleInput.addEventListener('click', () => {
                    if (list.classList.contains('hidden')) {
                        openList();
                    }
                });

                visibleInput.addEventListener('input', () => {
                    if (list.classList.contains('hidden')) {
                        list.classList.remove('hidden');
                        chevron.querySelector('i').classList.add('rotate-180');
                    }
                    buildList(visibleInput.value);
                    if (!visibleInput.value.trim()) {
                        select.value = '';
                    }
                });

                visibleInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        closeList();
                        visibleInput.blur();
                    } else if (e.key === 'Enter') {
                        const firstMatch = list.querySelector('.dropdown-item, [class*="cursor-pointer"]');
                        if (firstMatch && !list.classList.contains('hidden')) {
                            e.preventDefault();
                            firstMatch.click();
                        }
                    }
                });

                select.addEventListener('change', () => {
                    const selectedOpt = select.options[select.selectedIndex];
                    visibleInput.value = (selectedOpt && selectedOpt.value) ? selectedOpt.text.trim() : '';
                    if (visibleInput.value) visibleInput.setCustomValidity('');
                });

                // Si se resetea el formulario padre, limpiar visibleInput
                const parentForm = select.closest('form');
                if (parentForm) {
                    parentForm.addEventListener('reset', () => {
                        setTimeout(() => {
                            select.value = '';
                            visibleInput.value = '';
                            visibleInput.setCustomValidity('');
                        }, 10);
                    });
                }

                // Sincronizar valor inicial si ya viene seleccionado
                if (select.value) {
                    const selectedOpt = select.options[select.selectedIndex];
                    visibleInput.value = (selectedOpt && selectedOpt.value) ? selectedOpt.text.trim() : '';
                }
            });
        }

        function closeAllSearchableLists() {
            document.querySelectorAll('.sst-dropdown-list').forEach(l => l.classList.add('hidden'));
            document.querySelectorAll('.sst-searchable-wrapper i.fa-chevron-down').forEach(i => i.classList.remove('rotate-180'));
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.sst-searchable-wrapper')) {
                closeAllSearchableLists();
            }
        });

        window.setupSSTSearchableSelects = setupSSTSearchableSelects;
        window.closeAllSearchableLists = closeAllSearchableLists;

        // =========================================================================
        // SST • AUTO-DESAPARECER ALERTAS FLASH TRAS 3 SEGUNDOS
        // =========================================================================
        function dismissAlertWithAnimation(alertEl) {
            if (!alertEl || alertEl.dataset.dismissing === 'true') return;
            alertEl.dataset.dismissing = 'true';

            alertEl.style.transition = 'opacity 0.4s ease, transform 0.4s ease, max-height 0.4s ease, margin 0.4s ease, padding 0.4s ease';
            alertEl.style.opacity = '0';
            alertEl.style.transform = 'translateY(-8px)';

            setTimeout(function () {
                alertEl.style.maxHeight = '0';
                alertEl.style.marginTop = '0';
                alertEl.style.marginBottom = '0';
                alertEl.style.paddingTop = '0';
                alertEl.style.paddingBottom = '0';
                setTimeout(function () {
                    if (alertEl.parentElement) {
                        alertEl.remove();
                    }
                }, 400);
            }, 200);
        }

        function initSSTAutoDismissAlerts(container) {
            const root = container || document;
            const elements = root.querySelectorAll ? root.querySelectorAll('.sst-flash-alert, .sst-auto-dismiss, .bg-emerald-50, .bg-rose-50, .bg-amber-50, .bg-sky-50') : [];

            elements.forEach(function (el) {
                const closeBtn = el.querySelector('button[onclick*="remove"]') || el.querySelector('button.close-alert');
                const isAlertBanner = el.classList.contains('sst-flash-alert') || 
                                     el.classList.contains('sst-auto-dismiss') || 
                                     closeBtn !== null ||
                                     (el.classList.contains('p-4') && el.classList.contains('rounded-2xl') && (el.classList.contains('bg-emerald-50') || el.classList.contains('bg-rose-50')));

                if (isAlertBanner && !el.dataset.dismissTimerSet) {
                    el.dataset.dismissTimerSet = 'true';

                    // Desaparecer después de 1 segundo exacto
                    const timer = setTimeout(function () {
                        dismissAlertWithAnimation(el);
                    }, 1000);

                    if (closeBtn) {
                        closeBtn.onclick = function (e) {
                            e.preventDefault();
                            clearTimeout(timer);
                            dismissAlertWithAnimation(el);
                        };
                    }
                }
            });
        }

        // Observer para capturar alertas inyectadas dinámicamente en el DOM
        try {
            const alertObserver = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1) {
                            initSSTAutoDismissAlerts(node);
                        }
                    });
                });
            });
            alertObserver.observe(document.body, { childList: true, subtree: true });
        } catch (e) {}

        // =========================================================================
        // SST • MODAL ELEGANTE DE CONFIRMACIÓN DE ELIMINACIÓN (SWEETALERT2)
        // =========================================================================
        window.sstConfirmDelete = function(options = {}) {
            const title = options.title || '¿Eliminar registro?';
            const text = options.text || 'Esta acción no se puede deshacer y el registro será eliminado permanentemente.';
            const confirmButtonText = options.confirmButtonText || '<i class="fa-solid fa-trash-can text-xs"></i><span>Sí, eliminar</span>';
            const cancelButtonText = options.cancelButtonText || '<span>Cancelar</span>';

            return Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                iconColor: '#e11d48',
                showCancelButton: true,
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText,
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                backdrop: 'rgba(15, 23, 42, 0.6)',
                customClass: {
                    popup: 'sst-swal-popup',
                    title: 'sst-swal-title',
                    htmlContainer: 'sst-swal-text',
                    actions: 'sst-swal-actions',
                    confirmButton: 'sst-swal-confirm-btn',
                    cancelButton: 'sst-swal-cancel-btn'
                }
            });
        };

        // Interceptor Global de Formularios de Eliminación en SST Aprendiz
        document.addEventListener('submit', function(e) {
            const form = e.target;
            // Si ya fue confirmado o si el formulario está dentro de un modal propio de confirmación, permitir envío directo
            if (form.dataset.confirmed === 'true' || form.closest('#modalDelete, #deleteModal, #modalEliminarOverlay, [id*="modalDelete"], [id*="deleteModal"], [id*="modalEliminar"]')) {
                return;
            }

            const onsubmitAttr = form.getAttribute('onsubmit') || '';
            const hasDeleteMethod = form.querySelector('input[name="_method"][value="DELETE"]') !== null;
            const isDeleteRoute = (form.action || '').toLowerCase().includes('destroy') || (form.action || '').toLowerCase().includes('delete');
            const isDeleteForm = onsubmitAttr.includes('confirm(') || hasDeleteMethod || isDeleteRoute || form.classList.contains('form-eliminar');

            if (isDeleteForm) {
                e.preventDefault();
                e.stopImmediatePropagation();

                let msg = '¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.';
                let title = '¿Eliminar registro?';

                const match = onsubmitAttr.match(/confirm\s*\(\s*['"`](.*?)['"`]\s*\)/);
                if (match && match[1]) {
                    msg = match[1];
                }

                if (msg.toLowerCase().includes('inspección') || (form.action || '').includes('inspecciones')) {
                    title = '¿Eliminar Inspección?';
                } else if (msg.toLowerCase().includes('reporte') || (form.action || '').includes('eventos')) {
                    title = '¿Eliminar Reporte?';
                }

                sstConfirmDelete({
                    title: title,
                    text: msg
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        if (typeof window.submitAprendizSpaForm === 'function' && typeof window.isAprendizSpaEligibleForm === 'function' && window.isAprendizSpaEligibleForm(form)) {
                            window.submitAprendizSpaForm(form, e.submitter || null);
                        } else {
                            form.submit();
                        }
                    }
                });
            }
        }, true);

        // =========================================================================
        // VALIDACIÓN EN LÍNEA DE EVIDENCIAS FOTOGRÁFICAS (Solo imágenes JPG/PNG/WEBP)
        // =========================================================================
        window.sstFiltrarImagenesEvidencia = function(fileList, dropZoneId) {
            const allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            const maxBytes = 10 * 1024 * 1024; // 10 MB

            const validos = [];
            const invalidosFormato = [];
            const invalidosTamano = [];

            Array.from(fileList || []).forEach(function(file) {
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                const mime = (file.type || '').toLowerCase();
                const formatoValido = allowedExts.includes(ext) && (mime === '' || allowedMimes.includes(mime));

                if (!formatoValido) {
                    invalidosFormato.push(file.name);
                } else if (file.size > maxBytes) {
                    invalidosTamano.push(file.name);
                } else {
                    validos.push(file);
                }
            });

            const dropZone = dropZoneId ? document.getElementById(dropZoneId) : null;
            if (dropZone && dropZone.parentElement) {
                let errorBox = dropZone.parentElement.querySelector('[data-evidencia-error]');
                const mensajes = [];

                if (invalidosFormato.length > 0) {
                    mensajes.push('Formato no permitido (' + invalidosFormato.join(', ') + '). Solo se permiten imágenes JPG, JPEG, PNG o WEBP.');
                }
                if (invalidosTamano.length > 0) {
                    mensajes.push('Archivo demasiado grande (' + invalidosTamano.join(', ') + '). El tamaño máximo permitido es 10 MB.');
                }

                if (mensajes.length > 0) {
                    if (!errorBox) {
                        errorBox = document.createElement('div');
                        errorBox.setAttribute('data-evidencia-error', 'true');
                        errorBox.className = 'mt-2 px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold flex items-start justify-between gap-2';
                        dropZone.insertAdjacentElement('afterend', errorBox);
                    }
                    errorBox.innerHTML =
                        '<div class="flex items-start gap-2">' +
                            '<i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5 shrink-0"></i>' +
                            '<span>' + mensajes.join(' ') + '</span>' +
                        '</div>' +
                        '<button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-600 cursor-pointer shrink-0"><i class="fa-solid fa-xmark"></i></button>';

                    dropZone.classList.add('border-rose-400', 'bg-rose-50/30');
                    setTimeout(function() {
                        dropZone.classList.remove('border-rose-400', 'bg-rose-50/30');
                    }, 2200);
                } else if (errorBox) {
                    errorBox.remove();
                }
            }

            return validos;
        };

        // Guardia global en fase de captura para TODOS los inputs de imagen (evita subir documentos y evita cerrar modales)
        (function() {
            if (window.__sstGlobalImageGuardInit) return;
            window.__sstGlobalImageGuardInit = true;

            const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
            const allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            const maxBytes = 10 * 1024 * 1024;

            function isValidImageFile(file) {
                const ext = ((file.name || '').split('.').pop() || '').toLowerCase();
                const mime = (file.type || '').toLowerCase();
                return allowedExts.includes(ext) && (mime === '' || allowedMimes.includes(mime));
            }

            function showInlineFileError(targetEl, mensaje) {
                const box = targetEl.closest('label, [id*="dropZone"], [id*="Upload"], [id*="drop"]') || targetEl;
                const parent = box.parentElement;
                if (!parent) return;

                let err = parent.querySelector(':scope > [data-evidencia-error]');
                if (!err) {
                    err = document.createElement('div');
                    err.setAttribute('data-evidencia-error', 'true');
                    err.className = 'mt-2 px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold flex items-start justify-between gap-2';
                    box.insertAdjacentElement('afterend', err);
                }
                err.innerHTML =
                    '<div class="flex items-start gap-2">' +
                        '<i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5 shrink-0"></i>' +
                        '<span>' + mensaje + '</span>' +
                    '</div>' +
                    '<button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-600 cursor-pointer shrink-0"><i class="fa-solid fa-xmark"></i></button>';
            }

            function clearInlineFileError(targetEl) {
                const box = targetEl.closest('label, [id*="dropZone"], [id*="Upload"], [id*="drop"]') || targetEl;
                const err = box.parentElement && box.parentElement.querySelector(':scope > [data-evidencia-error]');
                if (err) err.remove();
            }

            document.addEventListener('change', function(e) {
                const input = e.target;
                if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
                const files = Array.from(input.files || []);
                if (files.length === 0) return;

                const validos = [];
                const invalidos = [];
                const muyGrandes = [];

                files.forEach(function(f) {
                    if (!isValidImageFile(f)) invalidos.push(f.name);
                    else if (f.size > maxBytes) muyGrandes.push(f.name);
                    else validos.push(f);
                });

                if (invalidos.length > 0 || muyGrandes.length > 0) {
                    const dt = new DataTransfer();
                    validos.forEach(f => dt.items.add(f));
                    input.files = dt.files;

                    const msgs = [];
                    if (invalidos.length > 0) {
                        msgs.push('No se permiten documentos ni archivos de este tipo (' + invalidos.join(', ') + '). Solo se permiten imágenes JPG, JPEG, PNG o WEBP.');
                    }
                    if (muyGrandes.length > 0) {
                        msgs.push('La imagen (' + muyGrandes.join(', ') + ') supera el máximo permitido de 10 MB.');
                    }
                    showInlineFileError(input, msgs.join(' '));

                    if (validos.length === 0) {
                        e.stopImmediatePropagation();
                    }
                } else {
                    clearInlineFileError(input);
                }
            }, true);

            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!form || form.tagName !== 'FORM') return;
                const fileInputs = form.querySelectorAll('input[type="file"]');
                for (const inp of fileInputs) {
                    const invalidos = Array.from(inp.files || []).filter(f => !isValidImageFile(f));
                    if (invalidos.length > 0) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        inp.value = '';
                        showInlineFileError(inp, 'No se permiten documentos (' + invalidos.map(f => f.name).join(', ') + '). Solo se permiten imágenes JPG, JPEG, PNG o WEBP.');
                        return;
                    }
                }
            }, true);
        })();

        // =========================================================================
        // AVISO VISUAL EN LÍNEA PARA CAMPOS CON RESTRICCIÓN (Solo letras / números)
        // =========================================================================
        (function() {
            if (window.__sstInputRestrictionHintInit) return;
            window.__sstInputRestrictionHintInit = true;

            function getRestriction(el) {
                if (!el || (el.tagName !== 'INPUT' && el.tagName !== 'TEXTAREA')) return null;
                const oninput = el.getAttribute('oninput') || '';
                const pattern = el.getAttribute('pattern') || '';

                const mOninput = oninput.match(/replace\s*\(\s*\/\[\^([^\]]+)\]\//);
                if (mOninput) {
                    const allowed = mOninput[1];
                    const hasLetters = /a-z/i.test(allowed);
                    const hasDigits = allowed.includes('0-9');
                    const hasSpace = allowed.includes('\\s') || allowed.includes(' ');
                    const hasComma = allowed.includes(',');
                    const hasDot = allowed.includes('.');
                    const hasSlash = allowed.includes('\\/') || allowed.includes('/');

                    if (hasDigits && !hasLetters) {
                        return {
                            invalidRe: new RegExp('[^' + allowed + ']'),
                            msg: 'No se permiten letras ni caracteres especiales (solo números).'
                        };
                    }

                    if (hasLetters && !hasDigits) {
                        const extras = [];
                        if (hasSpace) extras.push('espacios');
                        if (hasComma) extras.push('comas');
                        if (hasDot) extras.push('puntos');
                        if (hasSlash) extras.push('barras');

                        let permitidos = 'solo letras';
                        if (extras.length === 1) {
                            permitidos = 'solo letras y ' + extras[0];
                        } else if (extras.length > 1) {
                            permitidos = 'solo letras, ' + extras.slice(0, -1).join(', ') + ' y ' + extras[extras.length - 1];
                        }
                        return {
                            invalidRe: new RegExp('[^' + allowed + ']'),
                            msg: 'No se permiten números ni caracteres especiales (' + permitidos + ').'
                        };
                    }
                }

                if (oninput.includes('\\D') || /^\^?\[0-9\]/.test(pattern)) {
                    return {
                        invalidRe: /[^0-9]/,
                        msg: 'No se permiten letras ni caracteres especiales (solo números).'
                    };
                }

                const mPattern = pattern.match(/^\^?\[([^\]]+)\]/);
                if (mPattern && /a-z/i.test(mPattern[1]) && !mPattern[1].includes('0-9')) {
                    const allowed = mPattern[1];
                    const hasComma = allowed.includes(',');
                    return {
                        invalidRe: new RegExp('[^' + allowed + ']'),
                        msg: hasComma
                            ? 'No se permiten números ni caracteres especiales (solo letras, espacios y comas).'
                            : 'No se permiten números ni caracteres especiales (solo letras y espacios).'
                    };
                }

                return null;
            }

            function showRestrictionHint(el, msg) {
                const anchor = (el.parentElement && el.parentElement.classList.contains('relative')) ? el.parentElement : el;
                const parent = anchor.parentElement;
                if (!parent) return;

                let hint = parent.querySelector(':scope > [data-sst-input-hint]');
                if (!hint) {
                    hint = document.createElement('p');
                    hint.setAttribute('data-sst-input-hint', 'true');
                    hint.className = 'mt-1 text-[11px] font-semibold text-rose-600 flex items-center gap-1';
                    anchor.insertAdjacentElement('afterend', hint);
                }
                hint.innerHTML = '<i class="fa-solid fa-circle-exclamation text-[10px] shrink-0"></i><span>' + msg + '</span>';

                el.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');
                clearTimeout(el.__sstHintTimer);
                el.__sstHintTimer = setTimeout(function() {
                    el.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
                    if (hint && hint.parentElement) hint.remove();
                }, 3200);
            }

            document.addEventListener('beforeinput', function(e) {
                if (!e.data) return;
                const rule = getRestriction(e.target);
                if (rule && rule.invalidRe.test(e.data)) {
                    showRestrictionHint(e.target, rule.msg);
                }
            }, true);

            document.addEventListener('paste', function(e) {
                const rule = getRestriction(e.target);
                if (!rule) return;
                const pasted = (e.clipboardData || window.clipboardData)?.getData('text') || '';
                if (pasted && rule.invalidRe.test(pasted)) {
                    showRestrictionHint(e.target, rule.msg);
                }
            }, true);
        })();
    </script>

    <div id="sstPageScripts">
        @stack('scripts')
    </div>
</body>
</html>
