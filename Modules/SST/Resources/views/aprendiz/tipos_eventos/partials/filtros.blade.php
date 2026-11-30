                    <!-- Barra de Búsqueda -->
                    <div class="mb-5 flex min-w-0 flex-col gap-3">
                        <div class="flex w-full min-w-0 flex-nowrap items-center gap-2.5 overflow-x-auto pb-1">
                            <div class="relative min-w-[180px] flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </div>
                                <input type="search" id="inputBuscarEvento" list="sugerenciasBuscarAccidente" aria-label="Buscar por tipo, iniciales, lugar, persona o descripción" placeholder="Tipo, iniciales, lugar o persona..." autocomplete="off"
                                    class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition">
                                <datalist id="sugerenciasBuscarAccidente"></datalist>
                            </div>

                            <div class="relative w-40 shrink-0">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 text-xs">
                                    <i class="fa-regular fa-calendar"></i>
                                </div>
                                <select id="selectFiltroPeriodo" aria-label="Filtrar por período" class="w-full pl-8 pr-7 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition cursor-pointer appearance-none">
                                    <option value="todos">Todo hasta hoy</option>
                                    <option value="dia">Día</option>
                                    <option value="semana">Semana</option>
                                    <option value="mes">Mes</option>
                                    <option value="anio">Año</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400 text-[10px]">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                            </div>

                            <div class="relative w-40 shrink-0">
                                <input type="date" id="inputFiltroFecha" max="{{ $hoyFiltro }}" value="{{ $hoyFiltro }}" aria-label="Fecha de referencia del período" title="Seleccione hoy o una fecha anterior; la semana va de lunes a domingo"
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition cursor-pointer">
                            </div>

                            <div class="relative w-44 shrink-0">
                                <select id="selectFiltroGravedad" aria-label="{{ $filtroEventos['etiquetaGravedad'] }}" class="w-full px-3 pr-7 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#39A900]/20 focus:border-[#39A900] transition cursor-pointer appearance-none">
                                    <option value="">{{ $filtroEventos['todasGravedades'] }}</option>
                                    @foreach($filtroEventos['gravedades'] as $valor => $etiqueta)
                                        <option value="{{ $valor }}">{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400 text-[10px]">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </div>
                            </div>

                            <button type="button" onclick="limpiarFiltrosEventos()" title="Limpiar todos los filtros"
                                class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-800 transition cursor-pointer text-xs font-semibold gap-1.5 shrink-0">
                                <i class="fa-solid fa-rotate-left text-[11px]"></i>
                                <span>Limpiar</span>
                            </button>
                        </div>
                        <span class="self-end text-xs font-bold text-slate-400">
                            <span id="conteoEventos" class="text-slate-700">{{ $eventos->count() }}</span> <span id="etiquetaConteoEventos">{{ $eventos->count() == 1 ? $filtroEventos['singular'] : $filtroEventos['plural'] }}</span>
                        </span>
                    </div>
                    <p id="resumenFiltroEventos" aria-live="polite" class="mb-4 text-xs text-slate-500">Todos los reportes hasta hoy. Seleccione una fecha para consultar su día, semana, mes o año.</p>

