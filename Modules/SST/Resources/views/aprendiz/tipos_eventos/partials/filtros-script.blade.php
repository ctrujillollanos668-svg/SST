<script>
    function normalizarTextoEvento(valor) {
        return String(valor).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('es');
    }

    let paginaActualEvento = 1;
    const itemsPorPaginaEvento = 10;
    const hoyFiltroEventos = @json($hoyFiltro);
    const etiquetasFiltroEventos = @json($filtroEventos);

    function fechaLocalEvento(fecha) {
        return `${fecha.getFullYear()}-${String(fecha.getMonth() + 1).padStart(2, '0')}-${String(fecha.getDate()).padStart(2, '0')}`;
    }

    function rangoFechaEventos(periodo, referencia, hoy) {
        if (periodo === 'todos') return { desde: '', hasta: hoy };
        const fecha = new Date(`${referencia}T12:00:00`);
        if (Number.isNaN(fecha.getTime()) || fechaLocalEvento(fecha) !== referencia || referencia > hoy) {
            return { desde: hoy, hasta: hoy };
        }
        const desde = new Date(fecha);
        const hasta = new Date(fecha);
        if (periodo === 'semana') {
            desde.setDate(fecha.getDate() - (fecha.getDay() + 6) % 7);
            hasta.setTime(desde.getTime());
            hasta.setDate(desde.getDate() + 6);
        } else if (periodo === 'mes') {
            desde.setDate(1);
            hasta.setMonth(fecha.getMonth() + 1, 0);
        } else if (periodo === 'anio') {
            desde.setMonth(0, 1);
            hasta.setMonth(11, 31);
        }
        return { desde: fechaLocalEvento(desde), hasta: [fechaLocalEvento(hasta), hoy].sort()[0] };
    }

    function coincideTextoEvento(card, consulta) {
        const terminos = normalizarTextoEvento(consulta).match(/[a-z0-9]+/g) || [];
        const texto = normalizarTextoEvento([
            card.dataset.tipo, card.dataset.title, card.dataset.modulo, card.dataset.desc,
            card.dataset.afectado, card.dataset.instructor, card.dataset.gravedad
        ].filter(Boolean).join(' '));
        const palabras = texto.match(/[a-z0-9]+/g) || [];
        return terminos.every(termino => palabras.some(palabra => palabra.startsWith(termino)));
    }

    function actualizarSugerenciasBusqueda() {
        const lista = document.getElementById('sugerenciasBuscarAccidente');
        const buscador = document.getElementById('inputBuscarEvento');
        if (!lista || !buscador) return;
        const consulta = normalizarTextoEvento(buscador.value.trim());
        const tipos = [...new Set(Array.from(document.querySelectorAll('#contenedorEventos .item-card'))
            .map(card => card.dataset.tipo || card.dataset.title).filter(Boolean))];
        lista.replaceChildren(...tipos.filter(tipo => normalizarTextoEvento(tipo).startsWith(consulta)).map(tipo => {
            const opcion = document.createElement('option');
            opcion.value = tipo;
            return opcion;
        }));
    }

    function renderPaginacionEventos(matchingCards) {
        const total = matchingCards.length;
        const totalPaginas = Math.ceil(total / itemsPorPaginaEvento) || 1;
        if (paginaActualEvento > totalPaginas) paginaActualEvento = totalPaginas;
        if (paginaActualEvento < 1) paginaActualEvento = 1;

        matchingCards.forEach((card, idx) => {
            const start = (paginaActualEvento - 1) * itemsPorPaginaEvento;
            const end = start + itemsPorPaginaEvento;
            if (idx >= start && idx < end) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        let nav = document.getElementById('paginacionEventos');
        if (!nav) {
            nav = document.createElement('div');
            nav.id = 'paginacionEventos';
            nav.className = 'pt-5 mt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3';
            const cont = document.getElementById('contenedorEventos');
            if (cont && cont.parentNode) cont.parentNode.appendChild(nav);
        }

        if (total <= itemsPorPaginaEvento) {
            nav.style.display = 'none';
            return;
        }

        nav.style.display = 'flex';
        const startNum = (paginaActualEvento - 1) * itemsPorPaginaEvento + 1;
        const endNum = Math.min(paginaActualEvento * itemsPorPaginaEvento, total);

        let btnsHtml = '';
        for (let i = 1; i <= totalPaginas; i++) {
            if (i === paginaActualEvento) {
                btnsHtml += `<button type="button" class="w-8 h-8 rounded-xl bg-[#39A900] text-white font-bold text-xs shadow-xs">${i}</button>`;
            } else {
                btnsHtml += `<button type="button" onclick="irPaginaEvento(${i})" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer">${i}</button>`;
            }
        }

        nav.innerHTML = `
            <span class="text-xs font-semibold text-slate-500">Mostrando <strong class="text-slate-800">${startNum}-${endNum}</strong> de <strong class="text-slate-800">${total}</strong> registros</span>
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="irPaginaEvento(${paginaActualEvento - 1})" ${paginaActualEvento === 1 ? 'disabled class="px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold opacity-60 cursor-not-allowed"' : 'class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer"'}>
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>
                ${btnsHtml}
                <button type="button" onclick="irPaginaEvento(${paginaActualEvento + 1})" ${paginaActualEvento === totalPaginas ? 'disabled class="px-2.5 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold opacity-60 cursor-not-allowed"' : 'class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer"'}>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>
            </div>
        `;
    }

    function irPaginaEvento(p) {
        paginaActualEvento = p;
        filtrarEventos();
        const cont = document.getElementById('contenedorEventos');
        if (cont) window.scrollTo({ top: cont.offsetTop - 100, behavior: 'smooth' });
    }

    function filtrarEventos() {
        const input = document.getElementById('inputBuscarEvento');
        const q = (input ? input.value : '').trim();
        const selectPeriodo = document.getElementById('selectFiltroPeriodo');
        const periodo = selectPeriodo ? selectPeriodo.value : 'todos';
        const selectGravedad = document.getElementById('selectFiltroGravedad');
        const gravedadFiltro = selectGravedad ? selectGravedad.value : '';
        const inputFecha = document.getElementById('inputFiltroFecha');
        if (inputFecha && (!inputFecha.value || !inputFecha.validity.valid || inputFecha.value > hoyFiltroEventos)) {
            inputFecha.value = hoyFiltroEventos;
        }
        const referencia = inputFecha ? inputFecha.value : hoyFiltroEventos;
        const rango = rangoFechaEventos(periodo, referencia, hoyFiltroEventos);

        const cards = Array.from(document.querySelectorAll('#contenedorEventos .item-card'));
        const noResults = document.getElementById('noResultsMsg');

        cards.forEach(card => card.style.display = 'none');

        const matching = cards.filter(card => {
            const fecha = card.dataset.fecha || '';
            const gravedad = normalizarTextoEvento(card.dataset.gravedad || 'Leve').trim();
            const matchGravedad = !gravedadFiltro || gravedad === gravedadFiltro
                || (gravedadFiltro === 'fatal' && (gravedad.includes('fatal') || gravedad.includes('critico')));
            return matchGravedad && coincideTextoEvento(card, q) && fecha && fecha <= rango.hasta && (!rango.desde || fecha >= rango.desde);
        });

        renderPaginacionEventos(matching);

        const conteo = document.getElementById('conteoEventos');
        if (conteo) conteo.textContent = matching.length;
        const etiqueta = document.getElementById('etiquetaConteoEventos');
        if (etiqueta) etiqueta.textContent = matching.length === 1 ? etiquetasFiltroEventos.singular : etiquetasFiltroEventos.plural;
        const resumen = document.getElementById('resumenFiltroEventos');
        const mostrarFecha = valor => valor.split('-').reverse().join('/');
        if (resumen) resumen.textContent = periodo === 'todos'
            ? `Todos los reportes hasta el ${mostrarFecha(hoyFiltroEventos)}. Seleccione una fecha para consultar su día, semana, mes o año.`
            : `Período consultado: ${mostrarFecha(rango.desde)} al ${mostrarFecha(rango.hasta)}. ${periodo === 'semana' ? 'Semanas de lunes a domingo. ' : ''}Sin fechas futuras.`;
        if (noResults) noResults.classList.toggle('hidden', matching.length > 0);
    }

    function limpiarFiltrosEventos() {
        const input = document.getElementById('inputBuscarEvento');
        const selectPeriodo = document.getElementById('selectFiltroPeriodo');
        const inputFecha = document.getElementById('inputFiltroFecha');
        const selectGravedad = document.getElementById('selectFiltroGravedad');
        if (input) input.value = '';
        if (selectPeriodo) selectPeriodo.value = 'todos';
        if (inputFecha) inputFecha.value = hoyFiltroEventos;
        if (selectGravedad) selectGravedad.value = '';
        if (typeof paginaActualEvento !== 'undefined') paginaActualEvento = 1;
        actualizarSugerenciasBusqueda();
        filtrarEventos();
    }

    // Buscador en Tiempo Real con Paginación de 10
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('inputBuscarEvento');
        if (input) {
            input.addEventListener('input', () => {
                paginaActualEvento = 1;
                actualizarSugerenciasBusqueda();
                filtrarEventos();
            });
        }
        const selectPeriodo = document.getElementById('selectFiltroPeriodo');
        if (selectPeriodo) {
            selectPeriodo.addEventListener('change', () => {
                paginaActualEvento = 1;
                filtrarEventos();
            });
        }
        const inputFecha = document.getElementById('inputFiltroFecha');
        if (inputFecha) {
            inputFecha.addEventListener('change', () => {
                if (selectPeriodo && selectPeriodo.value === 'todos') selectPeriodo.value = 'dia';
                paginaActualEvento = 1;
                filtrarEventos();
            });
        }
        const selectGravedad = document.getElementById('selectFiltroGravedad');
        if (selectGravedad) {
            selectGravedad.addEventListener('change', () => {
                paginaActualEvento = 1;
                filtrarEventos();
            });
        }
        actualizarSugerenciasBusqueda();
        filtrarEventos();
    });
</script>
