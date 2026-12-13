<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguridad y Salud en el Trabajo (SST) • SENA Empresa ERP</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sena: {
                            dark: '#00131E',
                            navy: '#001A29',
                            navyLight: '#002D44',
                            green: '#39A900',
                            greenHover: '#2d8500',
                            neon: '#62E31D',
                        },
                        sst: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#39A900',
                            600: '#39A900', /* Verde Institucional SENA */
                            700: '#2d8500',
                            neon: '#62E31D',
                        },
                        slate: {
                            850: '#151f32',
                            900: '#001A29',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    boxShadow: {
                        'sena-glow': '0 10px 25px -5px rgba(57, 169, 0, 0.35)',
                        'neon-glow': '0 0 20px rgba(98, 227, 29, 0.4)',
                        'card-clean': '0 4px 20px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(0, 0, 0, 0.02)',
                        'card-hover': '0 16px 32px -4px rgba(0, 26, 41, 0.12), 0 0 0 1px rgba(57, 169, 0, 0.35)',
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scroll-padding-top: 9rem;
            background-color: #00131E;
        }
        html, body {
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
            overscroll-behavior-x: none;
        }
        #sstHeader nav {
            justify-content: safe center;
            scrollbar-width: thin;
            scrollbar-color: #39A900 #001A29;
        }
    </style>
</head>
<body class="font-sans bg-[#f8faf9] text-slate-800 flex flex-col min-h-screen min-w-0 antialiased selection:bg-[#39A900] selection:text-white">
    <!-- Top Navigation Bar (Estilo Dirección: Fondo Azul Noche / Dark con Línea Verde SENA) -->
    <header id="sstHeader" class="sticky top-0 z-50 bg-gradient-to-r from-[#00131E] via-[#001A29] to-[#00131E] border-b-[3px] border-[#39A900] shadow-lg">

        <div class="max-w-[1600px] mx-auto px-4">
            <div class="flex flex-wrap xl:flex-nowrap items-center justify-between min-h-20 gap-x-2 gap-y-3 py-3">

                <!-- Logo & Marca -->
                <a href="#inicio" class="order-1 flex items-center gap-3 group select-none shrink-0" aria-label="Inicio SST">
                    <div class="w-11 h-11 rounded-xl bg-white p-1 flex items-center justify-center shadow-md group-hover:scale-105 transition-all duration-300 overflow-hidden ring-2 ring-[#39A900]/30">
                        <img src="{{ asset('img/logodesst.jpeg') }}" alt="Logo SST" class="max-w-full max-h-full object-contain rounded-lg">
                    </div>

                    <!-- Textos Marca -->
                    <div class="hidden sm:flex flex-col whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            <span class="text-white font-display font-extrabold text-base lg:text-lg tracking-tight leading-none">
                                SENA <span class="text-[#62E31D]">EMPRESA</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-white/10 text-white uppercase tracking-wider leading-none border border-white/20">
                                ERP
                            </span>
                        </div>
                        <p class="text-[11px] text-white/70 font-medium tracking-normal mt-1 leading-none flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#62E31D] animate-pulse"></span>
                            Gestión Integral • <span class="text-[#62E31D] font-bold">SG-SST</span>
                        </p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav aria-label="Secciones de SST" class="order-2 hidden xl:flex flex-1 min-w-0 flex-nowrap overflow-x-auto items-center gap-1 [&>a]:shrink-0 [&>a]:px-1 [&>a]:text-[13px] [&>a]:leading-5">
                    <a href="#inicio" class="px-3 py-2 rounded-xl text-xs lg:text-[13px] font-semibold text-white/85 hover:text-[#62E31D] hover:bg-white/10 transition whitespace-nowrap">
                        <i class="fas fa-home me-1 text-[#62E31D]"></i> Inicio
                    </a>
                    <a href="#pilares" class="px-3 py-2 rounded-xl text-xs lg:text-[13px] font-semibold text-white/85 hover:text-[#62E31D] hover:bg-white/10 transition whitespace-nowrap">
                        <i class="fas fa-shield-heart me-1 text-[#62E31D]"></i> Ejes SST
                    </a>
                    <a href="#matrices" class="px-3 py-2 rounded-xl text-xs lg:text-[13px] font-semibold text-white/85 hover:text-[#62E31D] hover:bg-white/10 transition whitespace-nowrap">
                        <i class="fas fa-clipboard-list me-1 text-[#62E31D]"></i> Matrices & Protocolos
                    </a>
                    <a href="#definiciones" class="px-3 py-2 rounded-xl text-xs lg:text-[13px] font-semibold text-white/85 hover:text-[#62E31D] hover:bg-white/10 transition whitespace-nowrap">
                        <i class="fas fa-book-medical me-1 text-[#62E31D]"></i> Glosario & Prevención
                    </a>
                    <a href="#brigadas" class="px-3 py-2 rounded-xl text-xs lg:text-[13px] font-semibold text-white/85 hover:text-[#62E31D] hover:bg-white/10 transition whitespace-nowrap">
                        <i class="fas fa-fire-extinguisher me-1 text-[#62E31D]"></i> Brigadas & Emergencias
                    </a>
                </nav>

                <!-- Action Area -->
                <div class="order-3 ml-auto flex min-w-0 shrink-0 items-center gap-2">
                    
                    <!-- Botón Volver al ERP General -->
                    <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-2 px-3 py-2 rounded-full text-[13px] font-bold text-white/90 hover:text-white bg-white/10 hover:bg-white/15 border border-white/20 shadow-xs transition-all duration-200 whitespace-nowrap" title="Volver al Portal ERP Principal">
                        <i class="fas fa-arrow-left text-white/60 text-xs"></i>
                        <span>Portal ERP</span>
                    </a>

                    @guest
                        <!-- Si el usuario NO ha iniciado sesión -->
                        <a href="{{ route('login', ['redirect' => route('SST.dashboard')]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-[#39A900] hover:bg-[#2d8500] shadow-md shadow-[#39A900]/30 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 cursor-pointer whitespace-nowrap">
                            <i class="fas fa-right-to-bracket"></i>
                            <span>Iniciar Sesión</span>
                        </a>
                    @else
                        <!-- Si el usuario YA inició sesión: Cápsula de Usuario Estilizada -->
                        <div class="relative">
                            <button id="sstUserMenuBtn" type="button" aria-label="Menú de usuario SST" aria-controls="sstUserDropdown" aria-expanded="false" class="flex items-center justify-center p-1.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/20 shadow-xs transition-all duration-200 focus:outline-none cursor-pointer">
                                <!-- Avatar con iniciales -->
                                <div class="w-8 h-8 rounded-full bg-[#39A900] text-white flex items-center justify-center text-xs font-black shadow-xs shrink-0 ring-2 ring-[#62E31D]/40">
                                    {{ Auth::user()->initials ?? 'US' }}
                                </div>
                            </button>

                            <!-- Dropdown flotante -->
                            <div id="sstUserDropdown" class="hidden absolute right-0 mt-2 w-64 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
                                <!-- Header -->
                                <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/70 rounded-t-2xl">
                                    <p class="text-xs font-bold text-[#001A29] truncate">{{ Auth::user()->full_name }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 text-[#064e3b] border border-emerald-200 mt-1.5">
                                        <i class="fas fa-id-badge text-[8px]"></i> {{ Auth::user()->primary_role }}
                                    </span>
                                </div>

                                <!-- Links -->
                                <div class="py-1">
                                    <a href="{{ route('SST.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-[#39A900] transition">
                                        <i class="fas fa-gauge-high text-[#39A900] w-4 text-center"></i>
                                        <span>Mi Dashboard SST</span>
                                    </a>

                                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-[#39A900] transition">
                                        <i class="fas fa-grid-horizontal text-slate-400 w-4 text-center"></i>
                                        <span>Portal General ERP</span>
                                    </a>
                                </div>

                                <!-- Cerrar Sesión -->
                                <div class="pt-1 border-t border-slate-100">
                                    <a href="{{ route('logout', ['redirect' => route('SST.welcome')]) }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-power-off text-red-500 w-4 text-center"></i>
                                        <span>Cerrar Sesión</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Botón Panel de Gestión -->
                        <a href="{{ route('SST.dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-[#39A900] hover:bg-[#2d8500] shadow-md shadow-[#39A900]/30 transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 cursor-pointer whitespace-nowrap">
                            <i class="fas fa-sliders text-xs"></i>
                            <span>Panel de Gestión</span>
                        </a>
                    @endguest

                    <!-- Mobile Menu Trigger -->
                    <button id="mobileMenuBtn" type="button" aria-label="Abrir menú de SST" aria-controls="mobileMenu" aria-expanded="false" class="xl:hidden p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/10 transition cursor-pointer">
                        <i class="fas fa-bars text-lg"></i>
                    </button>

                </div>

            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobileMenu" class="hidden xl:hidden px-4 pt-2 pb-6 bg-[#001A29] border-t border-white/10 space-y-2">
            @auth
                <a href="{{ route('SST.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-[#62E31D] hover:bg-white/10">
                    <i class="fas fa-sliders me-2"></i> Panel de Gestión
                </a>
            @endauth
            <a href="#inicio" class="block px-3 py-2 rounded-lg text-sm font-medium text-white/80 hover:bg-white/10 hover:text-[#62E31D]">
                <i class="fas fa-home me-2 text-[#62E31D]"></i> Inicio
            </a>
            <a href="#pilares" class="block px-3 py-2 rounded-lg text-sm font-medium text-white/80 hover:bg-white/10 hover:text-[#62E31D]">
                <i class="fas fa-shield-heart me-2 text-[#62E31D]"></i> Ejes SST
            </a>
            <a href="#matrices" class="block px-3 py-2 rounded-lg text-sm font-medium text-white/80 hover:bg-white/10 hover:text-[#62E31D]">
                <i class="fas fa-clipboard-list me-2 text-[#62E31D]"></i> Matrices & Protocolos
            </a>
            <a href="#definiciones" class="block px-3 py-2 rounded-lg text-sm font-medium text-white/80 hover:bg-white/10 hover:text-[#62E31D]">
                <i class="fas fa-book-medical me-2 text-[#62E31D]"></i> Glosario & Prevención
            </a>
            <a href="#brigadas" class="block px-3 py-2 rounded-lg text-sm font-medium text-white/80 hover:bg-white/10 hover:text-[#62E31D]">
                <i class="fas fa-fire-extinguisher me-2 text-[#62E31D]"></i> Brigadas & Emergencias
            </a>
            <div class="pt-2 border-t border-white/10">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-white/70 hover:bg-white/10 hover:text-white">
                    <i class="fas fa-arrow-left me-2 text-white/50"></i> Volver al Portal ERP
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow min-w-0" id="inicio">

        <!-- Hero Section (Ejecutivo SENA SST con Profundidad, Textura, Indicadores, Tarjetas Flotantes y Doble Onda SVG) -->
        <section class="bg-gradient-to-br from-[#00101A] via-[#001B2C] to-[#002E45] pt-10 pb-20 lg:pt-12 lg:pb-24 relative overflow-hidden text-white">
            <!-- Fondo decorativo: cuadrícula sutil + resplandores ambientales -->
            <div class="absolute inset-0 pointer-events-none opacity-[0.07]" style="background-image: linear-gradient(to right, #62E31D 1px, transparent 1px), linear-gradient(to bottom, #62E31D 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="absolute -top-28 -left-24 w-96 h-96 rounded-full bg-[#39A900]/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 right-0 w-[28rem] h-[28rem] rounded-full bg-[#62E31D]/15 blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[40rem] h-[24rem] rounded-full bg-cyan-500/5 blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    
                    <!-- Left Hero Text & CTA -->
                    <div class="lg:col-span-7 text-left space-y-4">
                        
                        <!-- Badge Institucional -->
                        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/[0.08] border border-[#62E31D]/30 text-white backdrop-blur-md shadow-lg shadow-black/20">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#62E31D] opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#62E31D]"></span>
                            </span>
                            <i class="fas fa-shield-halved text-[#62E31D] text-xs"></i>
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-100">Sistema de Gestión SG-SST • SENA CEFA</span>
                        </div>

                        <!-- Main Title -->
                        <h1 class="font-display text-3xl sm:text-4xl lg:text-[2.85rem] font-extrabold text-white tracking-tight leading-[1.08]">
                            Seguridad y <br>
                            <span class="bg-gradient-to-r from-[#62E31D] via-[#84f542] to-[#39A900] bg-clip-text text-transparent">Salud en el Trabajo</span>
                        </h1>

                        <!-- Description -->
                        <p class="text-slate-200/85 text-sm sm:text-base leading-relaxed max-w-xl font-normal">
                            Administración integral de riesgos laborales, inspecciones preventivas, seguimiento de eventos, actividades de bienestar y cumplimiento normativo (<strong class="text-white font-semibold">Decreto 1072</strong> &amp; <strong class="text-white font-semibold">Resolución 0312</strong>).
                        </p>

                        <!-- Action Buttons -->
                        <div class="pt-1 flex flex-wrap gap-3 items-center">
                            <a href="#matrices" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-[#39A900] to-[#2e8b00] hover:from-[#43be05] hover:to-[#2d8500] shadow-lg shadow-[#39A900]/40 transition-all duration-200 hover:-translate-y-0.5 ring-1 ring-white/15">
                                <i class="fas fa-chart-pie text-xs"></i>
                                <span>Explorar Módulo SST</span>
                                <i class="fas fa-arrow-right text-[11px] opacity-80"></i>
                            </a>
                            <a href="#pilares" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold text-white bg-white/[0.06] hover:bg-[#39A900] border border-[#62E31D]/50 hover:border-[#39A900] transition-all duration-200 shadow-sm backdrop-blur-md hover:-translate-y-0.5">
                                <i class="fas fa-shield-heart text-[#62E31D]"></i>
                                <span>Ejes y Protocolos</span>
                            </a>
                        </div>

                        <!-- Barra de Pilares Rápidos / Valor Institucional -->
                        <div class="pt-2 grid grid-cols-1 sm:grid-cols-3 gap-2.5 max-w-xl">
                            <div class="flex items-center gap-2.5 p-2.5 rounded-2xl bg-white/[0.06] border border-white/10 backdrop-blur-md hover:border-[#62E31D]/40 transition">
                                <div class="w-9 h-9 rounded-xl bg-[#39A900]/20 border border-[#62E31D]/30 text-[#62E31D] flex items-center justify-center shrink-0">
                                    <i class="fas fa-clipboard-check text-sm"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-white leading-tight">Trazabilidad Total</p>
                                    <p class="text-[11px] text-slate-300/80 leading-tight mt-0.5">Eventos e inspecciones</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 p-2.5 rounded-2xl bg-white/[0.06] border border-white/10 backdrop-blur-md hover:border-[#62E31D]/40 transition">
                                <div class="w-8 h-8 rounded-xl bg-sky-500/20 border border-sky-400/30 text-sky-300 flex items-center justify-center shrink-0">
                                    <i class="fas fa-calendar-check text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11.5px] font-extrabold text-white leading-tight">Cultura Preventiva</p>
                                    <p class="text-[10.5px] text-slate-300/80 leading-tight mt-0.5">Pausas, charlas y SICA</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5 p-2.5 rounded-2xl bg-white/[0.06] border border-white/10 backdrop-blur-md hover:border-[#62E31D]/40 transition">
                                <div class="w-8 h-8 rounded-xl bg-amber-500/20 border border-amber-400/30 text-amber-300 flex items-center justify-center shrink-0">
                                    <i class="fas fa-scale-balanced text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11.5px] font-extrabold text-white leading-tight">Normativa Vigente</p>
                                    <p class="text-[10.5px] text-slate-300/80 leading-tight mt-0.5">Dec. 1072 • Res. 0312</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Hero: SST Image Showcase con Tarjetas Glass Flotantes -->
                    <div class="lg:col-span-5 relative group pt-2 pb-6 sm:pb-4">
                        <!-- Resplandor neón institucional detrás de la imagen -->
                        <div class="absolute -inset-4 bg-gradient-to-tr from-[#39A900]/35 via-[#62E31D]/20 to-cyan-400/10 rounded-[2.5rem] blur-2xl opacity-80 group-hover:opacity-100 transition duration-500 pointer-events-none"></div>

                        <!-- Tarjeta flotante superior -->
                        <div class="hidden sm:flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-[#001A29]/90 border border-[#62E31D]/40 backdrop-blur-md shadow-xl absolute -top-2 -left-4 z-20">
                            <span class="w-2 h-2 rounded-full bg-[#62E31D] animate-pulse"></span>
                            <span class="text-[11px] font-bold text-white tracking-wide">CEFA La Angostura</span>
                            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-[#39A900]/25 text-[#62E31D] border border-[#62E31D]/30">SG-SST</span>
                        </div>

                        <!-- Contenedor con borde glass y verde institucional -->
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-[#62E31D]/45 bg-gradient-to-b from-white/15 to-white/5 backdrop-blur-md p-2.5 shadow-[#39A900]/25">
                            <div class="relative rounded-2xl overflow-hidden">
                                <img src="{{ asset('img/mg de sst.jpg') }}" alt="Seguridad y Salud en el Trabajo" class="w-full h-auto max-h-[300px] object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#00131E]/55 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                        </div>

                        <!-- Tarjeta flotante inferior -->
                        <div class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-[#001A29]/95 border border-white/15 backdrop-blur-md shadow-2xl absolute -bottom-2 right-3 sm:-right-3 z-20 max-w-[270px]">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#39A900] to-[#62E31D] text-white flex items-center justify-center shadow-md shadow-[#39A900]/40 shrink-0">
                                <i class="fas fa-user-shield text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-white leading-tight">Prevención en Tiempo Real</p>
                                <p class="text-[10.5px] text-emerald-200/85 leading-snug mt-0.5">Ambientes seguros para aprendices e instructores</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Transición orgánica con doble onda SVG (elimina el corte recto) -->
            <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-none pointer-events-none select-none z-10">
                <svg viewBox="0 0 1440 110" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="relative block w-full h-[44px] sm:h-[56px] lg:h-[68px]">
                    <path d="M0,42 C240,104 480,4 720,56 C960,108 1200,26 1440,62 L1440,110 L0,110 Z" fill="#39A900" fill-opacity="0.30"></path>
                    <path d="M0,66 C280,114 560,24 880,70 C1120,104 1300,52 1440,72 L1440,110 L0,110 Z" fill="#f8faf9"></path>
                </svg>
            </div>
        </section>

        <!-- Ejes Estratégicos de SST (Pilares) -->
        <section class="py-20 bg-[#f8faf9]" id="pilares">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-white text-[#001A29] border border-slate-200/90 shadow-xs uppercase tracking-wider mb-3">
                        <i class="fas fa-layer-group text-[#39A900]"></i> Ejes Fundamentales
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#001A29] tracking-tight">
                        Pilares de la Gestión en SG-SST
                    </h2>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base">
                        Estructura integral para garantizar la prevención de riesgos laborales y la protección de la salud en todos los ambientes de formación y trabajo.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    <!-- Pilar 1: Identificación de Peligros -->
                    <div class="group bg-white rounded-3xl p-8 border border-slate-200 hover:border-[#39A900] shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                        <div class="w-14 h-14 rounded-2xl bg-[#39A900]/10 text-[#39A900] flex items-center justify-center text-2xl mb-6 group-hover:bg-[#39A900] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i class="fas fa-magnifying-glass-chart"></i>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#001A29] mb-2">Identificación de Peligros</h3>
                        <p class="text-slate-600 text-sm leading-relaxed flex-grow">
                            Diagnóstico y evaluación sistemática de riesgos bajo metodología GTC 45 para controlar factores físicos, químicos, biológicos y biomecánicos.
                        </p>
                    </div>

                    <!-- Pilar 2: Medicina Preventiva -->
                    <div class="group bg-white rounded-3xl p-8 border border-slate-200 hover:border-[#39A900] shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                        <div class="w-14 h-14 rounded-2xl bg-[#39A900]/10 text-[#39A900] flex items-center justify-center text-2xl mb-6 group-hover:bg-[#39A900] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i class="fas fa-heart-pulse"></i>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#001A29] mb-2">Medicina Preventiva</h3>
                        <p class="text-slate-600 text-sm leading-relaxed flex-grow">
                            Promoción del autocuidado, exámenes ocupacionales, vigilancia epidemiológica y programas de pausas activas para aprendices y personal.
                        </p>
                    </div>

                    <!-- Pilar 3: Higiene y Seguridad -->
                    <div class="group bg-white rounded-3xl p-8 border border-slate-200 hover:border-[#39A900] shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                        <div class="w-14 h-14 rounded-2xl bg-[#39A900]/10 text-[#39A900] flex items-center justify-center text-2xl mb-6 group-hover:bg-[#39A900] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#001A29] mb-2">Seguridad e Higiene</h3>
                        <p class="text-slate-600 text-sm leading-relaxed flex-grow">
                            Control de uso de EPP, inspecciones locativas periódicas, señalización preventiva y cumplimiento de normas de seguridad industrial.
                        </p>
                    </div>

                    <!-- Pilar 4: Emergencias y Brigadas -->
                    <div class="group bg-white rounded-3xl p-8 border border-slate-200 hover:border-[#39A900] shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                        <div class="w-14 h-14 rounded-2xl bg-[#39A900]/10 text-[#39A900] flex items-center justify-center text-2xl mb-6 group-hover:bg-[#39A900] group-hover:text-white transition-all duration-300 shadow-xs">
                            <i class="fas fa-fire-extinguisher"></i>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#001A29] mb-2">Plan de Emergencias</h3>
                        <p class="text-slate-600 text-sm leading-relaxed flex-grow">
                            Brigadas entrenadas en primeros auxilios y conatos, rutas de evacuación señalizadas y cronograma anual de simulacros.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Matrices y Protocolos Destacados -->
        <section class="py-20 bg-white border-t border-slate-200/80" id="matrices">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-[#001A29] border border-slate-200 uppercase tracking-wider mb-2 shadow-xs">
                            <i class="fas fa-file-shield text-[#39A900]"></i> Protocolos Registrados
                        </span>
                        <h2 class="font-display text-3xl font-extrabold text-[#001A29] tracking-tight">
                            Matrices y Lineamientos de Seguridad
                        </h2>
                    </div>
                    <div>
                        @auth
                            <a href="{{ route('SST.dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold text-white bg-[#39A900] hover:bg-[#2d8500] shadow-md shadow-[#39A900]/30 transition cursor-pointer">
                                <i class="fas fa-arrow-right"></i> Ver Todas las Matrices
                            </a>
                        @else
                            <a href="{{ route('login', ['redirect' => route('SST.dashboard')]) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold text-white bg-[#39A900] hover:bg-[#2d8500] shadow-md shadow-[#39A900]/30 transition cursor-pointer">
                                <i class="fas fa-arrow-right"></i> Ver Todas las Matrices
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Tarjeta 1: Matriz de Riesgos -->
                    <div class="bg-white rounded-2xl p-6 border-l-4 border-l-[#39A900] border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-lg bg-[#001A29] text-white font-mono text-xs font-bold">
                                    SST-MAT-01
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#39A900]"></span>
                                    Activa
                                </span>
                            </div>
                            <h4 class="font-display text-base font-bold text-[#001A29] mb-2">
                                Matriz Integral de Identificación de Peligros y Riesgos (GTC 45)
                            </h4>
                            <p class="text-slate-600 text-xs leading-relaxed mb-4">
                                Evaluación sistemática de riesgos físicos, químicos, biológicos y biomecánicos, con jerarquización de controles de ingeniería.
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 font-medium">
                            <span class="flex items-center gap-1"><i class="fas fa-tag text-[#39A900]"></i> Matriz GTC 45</span>
                            <span class="flex items-center gap-1"><i class="fas fa-user-check text-[#001A29]"></i> Coordinación SST</span>
                            <span class="flex items-center gap-1"><i class="fas fa-calendar-alt text-amber-600"></i> Vigencia: 2026</span>
                        </div>
                    </div>

                    <!-- Tarjeta 2: Protocolo EPP -->
                    <div class="bg-white rounded-2xl p-6 border-l-4 border-l-[#39A900] border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-lg bg-[#001A29] text-white font-mono text-xs font-bold">
                                    SST-EPP-02
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#39A900]"></span>
                                    Activa
                                </span>
                            </div>
                            <h4 class="font-display text-base font-bold text-[#001A29] mb-2">
                                Estándar Técnico de Dotación y Uso Obligatorio de EPP
                            </h4>
                            <p class="text-slate-600 text-xs leading-relaxed mb-4">
                                Lineamiento de entrega, verificación de fichas técnicas, uso correcto y reposición de Elementos de Protección Personal.
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 font-medium">
                            <span class="flex items-center gap-1"><i class="fas fa-tag text-[#39A900]"></i> Estándar EPP</span>
                            <span class="flex items-center gap-1"><i class="fas fa-user-check text-[#001A29]"></i> Instructor Líder SST</span>
                            <span class="flex items-center gap-1"><i class="fas fa-calendar-alt text-amber-600"></i> Vigencia: 2026</span>
                        </div>
                    </div>

                    <!-- Tarjeta 3: Investigación de Accidentes -->
                    <div class="bg-white rounded-2xl p-6 border-l-4 border-l-amber-500 border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-lg bg-[#001A29] text-white font-mono text-xs font-bold">
                                    SST-INV-03
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    En Revisión
                                </span>
                            </div>
                            <h4 class="font-display text-base font-bold text-[#001A29] mb-2">
                                Protocolo de Investigación de Accidentes e Incidentes Laborales
                            </h4>
                            <p class="text-slate-600 text-xs leading-relaxed mb-4">
                                Procedimiento para la determinación de causas básicas e inmediatas (árbol de causas) y reporte normativo ante ARL.
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 font-medium">
                            <span class="flex items-center gap-1"><i class="fas fa-tag text-[#39A900]"></i> Investigación AT/IT</span>
                            <span class="flex items-center gap-1"><i class="fas fa-user-check text-[#001A29]"></i> Comité COPASST</span>
                            <span class="flex items-center gap-1"><i class="fas fa-calendar-alt text-amber-600"></i> Vigencia: 2026</span>
                        </div>
                    </div>

                    <!-- Tarjeta 4: Plan de Emergencias -->
                    <div class="bg-white rounded-2xl p-6 border-l-4 border-l-[#39A900] border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-1 rounded-lg bg-[#001A29] text-white font-mono text-xs font-bold">
                                    SST-EMERG-04
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#39A900]"></span>
                                    Activa
                                </span>
                            </div>
                            <h4 class="font-display text-base font-bold text-[#001A29] mb-2">
                                Plan de Prevención, Preparación y Respuesta ante Emergencias
                            </h4>
                            <p class="text-slate-600 text-xs leading-relaxed mb-4">
                                Procedimientos de evacuación, inspección técnica de extintores, botiquines y organización de brigadas integrales.
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 font-medium">
                            <span class="flex items-center gap-1"><i class="fas fa-tag text-[#39A900]"></i> Plan Emergencias</span>
                            <span class="flex items-center gap-1"><i class="fas fa-user-check text-[#001A29]"></i> Brigada General</span>
                            <span class="flex items-center gap-1"><i class="fas fa-calendar-alt text-amber-600"></i> Vigencia: 2026</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECCIÓN: GLOSARIO & GUÍA PREVENTIVA DE SEGURIDAD (SG-SST) - ESTILO SENA   -->
        <!-- ========================================================================= -->
        <section class="py-20 bg-[#f8faf9] border-t border-slate-200/80" id="definiciones">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Encabezado de la Sección -->
                <div class="mb-10 text-left">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#39A900]/10 text-[#39A900] border border-[#39A900]/20 uppercase tracking-wider mb-3">
                        <i class="fas fa-book-medical"></i> Glosario Normativo SG-SST
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-[#001A29] tracking-tight">
                        SENA-<span class="text-[#39A900]">Empresa</span> • Conceptos & Prevención
                    </h2>
                    <p class="mt-2 text-slate-500 text-sm sm:text-base leading-relaxed">
                        Conoce las definiciones técnicas bajo el Decreto 1072 de 2015 y la metodología GTC 45, junto a las medidas preventivas obligatorias para garantizar un ambiente formativo seguro.
                    </p>
                </div>

                <!-- Cuadrícula de Acordeones en 2 Columnas Independientes (Sin huecos en blanco) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5 items-start">

                    <!-- Columna Izquierda (Impares: 01, 03, 05, 07) -->
                    <div class="space-y-4 lg:space-y-5">

                        <!-- 01. ACCIDENTES DE TRABAJO -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(1)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">01</span>
                                    <span id="title-def-1" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Accidentes de Trabajo
                                    </span>
                                </div>
                                <i id="icon-def-1" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-1" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Es todo suceso repentino que sobrevenga por causa o con ocasión del trabajo o formación, produciendo en el trabajador o aprendiz una lesión orgánica, una perturbación funcional o psiquiátrica, una invalidez o la muerte (Ley 1562 de 2012 / Decreto 1072 de 2015).
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Uso obligatorio y permanente de los Elementos de Protección Personal (EPP) certificados según la labor.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Inspección pre-operacional rigurosa de maquinarias, equipos y herramientas manuales de taller antes de su uso.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Respetar los bloqueos de seguridad y nunca operar maquinaria sin la debida autorización e inducción del instructor.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 03. RIESGOS LABORALES -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(3)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">03</span>
                                    <span id="title-def-3" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Riesgos Laborales
                                    </span>
                                </div>
                                <i id="icon-def-3" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-3" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Combinación de la probabilidad de que ocurra una o más exposiciones a eventos peligrosos y la severidad del daño o deterioro de la salud que puede causar (físico, químico, biológico, biomecánico, psicosocial o de condiciones de seguridad).
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Consultar y respetar la Matriz Integral de Peligros y Riesgos GTC 45 de cada ambiente formativo.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Aplicar la jerarquía de controles: eliminación, sustitución, controles de ingeniería, señalización y EPP.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Realizar pausas activas diarias para prevenir fatiga muscular y desórdenes musculoesqueléticos.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 05. CONDICIONES INSEGURAS -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(5)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">05</span>
                                    <span id="title-def-5" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Condiciones Inseguras / Ambientales
                                    </span>
                                </div>
                                <i id="icon-def-5" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-5" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Defectos o desperfectos en las instalaciones locativas, maquinaria, pisos, iluminación, ventilación o herramientas que representan un peligro intrínseco para las personas en el entorno laboral.
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Realizar inspecciones periódicas de seguridad locativa y registrar novedades de inmediato en el módulo SST.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Delimitar y señalizar inmediatamente zonas con derrames, escaleras averiadas o desniveles estructurales.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Mantener y sostener la metodología de orden y aseo 5S en talleres, depósitos y laboratorios.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 07. CONDICIONES DE EMERGENCIAS -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(7)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">07</span>
                                    <span id="title-def-7" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Condiciones de Emergencias
                                    </span>
                                </div>
                                <i id="icon-def-7" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-7" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Situaciones extraordinarias e imprevistas provocadas por desastres naturales (sismos, inundaciones), tecnológicas (incendios, explosiones, fugas) o de orden social que amenazan la vida y las instalaciones de SENA Empresa.
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Conocer y memorizar las rutas de evacuación señalizadas y los Puntos de Encuentro seguros del centro.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Mantener despejadas en todo momento las puertas de salida de emergencia y los accesos a extintores y gabinetes.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Participar activamente con seriedad en los simulacros de evacuación y acatar las indicaciones de la brigada.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Columna Derecha (Pares: 02, 04, 06) -->
                    <div class="space-y-4 lg:space-y-5">

                        <!-- 02. INCIDENTES LABORALES -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(2)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">02</span>
                                    <span id="title-def-2" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Incidentes Laborales (Casi-Accidentes)
                                    </span>
                                </div>
                                <i id="icon-def-2" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-2" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Suceso acontecido durante la jornada en el que hubo personas involucradas sin que sufrieran lesiones corporales, o donde solo se registraron daños materiales leves o pérdidas menores (Resolución 1401 de 2007).
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Reportar oportunamente todo casi-accidente en el módulo SST para corregir la falla antes de que ocasione una lesión grave.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Canalizar cables sueltos en el suelo y señalizar áreas con piso resbaladizo o desniveles de manera inmediata.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Participar en las investigaciones de incidentes lideradas por el COPASST mediante la metodología de árbol de causas.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 04. ACTOS INSEGUROS -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(4)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">04</span>
                                    <span id="title-def-4" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Actos Inseguros / Subestándar
                                    </span>
                                </div>
                                <i id="icon-def-4" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-4" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Acciones, comportamientos u omisiones cometidas por las personas que violan las normas de seguridad establecidas por la institución, posibilitando la ocurrencia de accidentes.
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Prohibido el uso de teléfonos celulares o elementos de distracción mientras se operan maquinarias o herramientas.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>No anular ni retirar nunca las protecciones o guardas de seguridad instaladas en las máquinas.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Fomentar la cultura de autocuidado y participar con compromiso en las charlas de seguridad de 5 minutos.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 06. LESIONES LABORALES -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200">
                            <button type="button" onclick="toggleDefItem(6)" class="w-full flex items-center justify-between p-5 sm:p-6 text-left select-none cursor-pointer group hover:bg-slate-50/60 transition">
                                <div class="flex items-center gap-4 sm:gap-5">
                                    <span class="font-display font-extrabold text-xl sm:text-2xl text-orange-500 shrink-0">06</span>
                                    <span id="title-def-6" class="font-display font-extrabold text-base sm:text-lg text-slate-800 group-hover:text-[#39A900] transition-colors">
                                        Lesiones Laborales
                                    </span>
                                </div>
                                <i id="icon-def-6" class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-300"></i>
                            </button>
                            <div id="body-def-6" class="hidden px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4">
                                <p>
                                    <strong class="text-[#001A29]">¿Qué es?</strong> Daño corporal, anatómico o funcional, tales como heridas, contusiones, fracturas, quemaduras o afecciones a la salud causadas por accidentes o exposición prolongada a factores de riesgo sin control.
                                </p>
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fas fa-shield-halved text-[#39A900]"></i> ¿Cómo prevenirlo?
                                    </span>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 font-medium">
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Adoptar técnicas ergonómicas de levantamiento manual de cargas (máximo 25 kg en hombres y 12.5 kg en mujeres).</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Utilizar siempre calzado de seguridad con puntera certificada y guantes adecuados según el material a manipular.</span>
                                        </li>
                                        <li class="flex items-start gap-2">
                                            <i class="fas fa-circle-check text-[#39A900] text-xs mt-1 shrink-0"></i>
                                            <span>Acudir inmediatamente al punto de primeros auxilios ante cualquier raspadura, cortadura o golpe.</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        <!-- CTA Call to Action Banner (Fondo Dark / Navy con Botón Verde SENA y Acento Institucional) -->
        <section class="py-16 bg-[#f8faf9]" id="brigadas">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#00131E] via-[#001A29] to-[#002D44] p-8 sm:p-12 lg:p-14 text-white shadow-2xl border-l-4 border-l-[#39A900]">
                    
                    <!-- Decorative subtle warm circle -->
                    <div class="absolute -right-16 -bottom-16 w-72 h-72 bg-[#39A900]/20 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-8 space-y-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-white border border-white/20 backdrop-blur-sm">
                                <i class="fas fa-shield-halved text-[#62E31D]"></i> Control de Acceso y Gestión Operativa
                            </span>
                            <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                                Portal de Seguridad y Salud en el Trabajo
                            </h3>
                            <p class="text-white/80 text-sm sm:text-base leading-relaxed max-w-2xl font-normal">
                                Los administradores, instructores técnicos, brigadistas y miembros del COPASST pueden gestionar inspecciones, reportar actos inseguros y actualizar las matrices normativas.
                            </p>
                        </div>
                        
                        <div class="lg:col-span-4 lg:text-right">
                            @auth
                                <a href="{{ route('SST.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full text-sm font-bold text-white bg-[#39A900] hover:bg-[#2d8500] shadow-lg shadow-[#39A900]/40 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">
                                    <i class="fas fa-gauge-high"></i> Entrar al Dashboard
                                </a>
                            @else
                                <a href="{{ route('login', ['redirect' => route('SST.dashboard')]) }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full text-sm font-bold text-white bg-[#39A900] hover:bg-[#2d8500] shadow-lg shadow-[#39A900]/40 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">
                                    <i class="fas fa-right-to-bracket"></i> Iniciar Sesión / Dashboard
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer (Estilo Dirección: Fondo Dark #00131E) -->
    <footer class="bg-[#00131E] text-slate-400 text-xs py-8 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-center sm:text-left">
                    <p class="text-slate-400 font-medium">
                        SENA Empresa &copy; 2026 • Centro de Formación Agroindustrial <strong class="text-white">"La Angostura"</strong> (Campoalegre - Huila)
                    </p>
                </div>
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] text-white/80 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#62E31D] animate-pulse"></span>
                        Módulo de SG-SST • Procesos de Apoyo ERP
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts de Interacción -->
    <script>
        // Acordeón interactivo exclusivo estilo FAQ SENA-Empresa (solo 1 abierto a la vez)
        function toggleDefItem(id) {
            const totalItems = 7;
            const currentBody = document.getElementById('body-def-' + id);
            if (!currentBody) return;

            const isCurrentlyHidden = currentBody.classList.contains('hidden');

            // 1. Cerrar todos los demás acordeones
            for (let i = 1; i <= totalItems; i++) {
                const body = document.getElementById('body-def-' + i);
                const icon = document.getElementById('icon-def-' + i);
                const title = document.getElementById('title-def-' + i);

                if (body) body.classList.add('hidden');
                if (icon) {
                    icon.classList.remove('fa-chevron-up', 'text-[#39A900]');
                    icon.classList.add('fa-chevron-down', 'text-slate-400');
                }
                if (title) {
                    title.classList.remove('text-[#39A900]');
                    title.classList.add('text-slate-800');
                }
            }

            // 2. Si el seleccionado estaba cerrado, abrirlo
            if (isCurrentlyHidden) {
                currentBody.classList.remove('hidden');
                const currentIcon = document.getElementById('icon-def-' + id);
                const currentTitle = document.getElementById('title-def-' + id);

                if (currentIcon) {
                    currentIcon.classList.remove('fa-chevron-down', 'text-slate-400');
                    currentIcon.classList.add('fa-chevron-up', 'text-[#39A900]');
                }
                if (currentTitle) {
                    currentTitle.classList.remove('text-slate-800');
                    currentTitle.classList.add('text-[#39A900]');
                }
            }
        }

        // Drawer móvil
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            const isHidden = menu.classList.toggle('hidden');
            this.setAttribute('aria-expanded', String(!isHidden));
            this.setAttribute('aria-label', isHidden ? 'Abrir menú de SST' : 'Cerrar menú de SST');
        });

        document.querySelectorAll('#mobileMenu a').forEach(function(link) {
            link.addEventListener('click', function() {
                document.getElementById('mobileMenu').classList.add('hidden');
                const button = document.getElementById('mobileMenuBtn');
                button.setAttribute('aria-expanded', 'false');
                button.setAttribute('aria-label', 'Abrir menú de SST');
            });
        });

        // Dropdown de Usuario en Navbar
        const sstUserBtn = document.getElementById('sstUserMenuBtn');
        const sstUserDropdown = document.getElementById('sstUserDropdown');
        const sstUserChevron = document.getElementById('sstUserChevron');

        if (sstUserBtn && sstUserDropdown) {
            sstUserBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = sstUserDropdown.classList.toggle('hidden');
                sstUserBtn.setAttribute('aria-expanded', String(!isHidden));
                if (sstUserChevron) {
                    sstUserChevron.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            });

            document.addEventListener('click', function(e) {
                if (!sstUserBtn.contains(e.target) && !sstUserDropdown.contains(e.target)) {
                    sstUserDropdown.classList.add('hidden');
                    sstUserBtn.setAttribute('aria-expanded', 'false');
                    if (sstUserChevron) sstUserChevron.style.transform = 'rotate(0deg)';
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !sstUserDropdown.classList.contains('hidden')) {
                    sstUserDropdown.classList.add('hidden');
                    sstUserBtn.setAttribute('aria-expanded', 'false');
                    if (sstUserChevron) sstUserChevron.style.transform = 'rotate(0deg)';
                    sstUserBtn.focus();
                }
            });
        }
    </script>
</body>
</html>
