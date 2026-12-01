@php
    $bellRole = $role ?? 'aprendiz';
    $bellData = $bellRole === 'admin'
        ? \Modules\SST\Services\SSTNotificationBellService::getAdminNotifications()
        : \Modules\SST\Services\SSTNotificationBellService::getAprendizNotifications();
    $bellItems = $bellData['items'] ?? [];
    $bellOk = (bool) ($bellData['ok'] ?? false);
    $bellFooterLabel = $bellData['footer_label'] ?? 'Ver Seguimiento';
    $bellFooterUrl = $bellData['footer_url'] ?? '#';
    $bellUserId = auth()->id() ?? 'guest';
    $bellEndpoint = $bellRole === 'admin'
        ? route('SST.admin.notificaciones.resumen')
        : route('SST.aprendiz.notificaciones.resumen');
    $bellHeaderTitle = $bellRole === 'admin' ? 'Notificaciones SST' : 'Mis Notificaciones SST';
@endphp

<!-- Centro de Notificaciones ({{ ucfirst($bellRole) }}) -->
<div class="relative" id="notifBellWrapper">
    <button id="notifMenuBtn"
            type="button"
            class="cursor-pointer text-slate-300 hover:text-[#62E31D] hover:bg-white/10 transition text-base relative p-2 rounded-xl focus:outline-none"
            title="Centro de Notificaciones SST">
        <i class="fa-regular fa-bell text-lg"></i>
        <span id="notifBadgePing" class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#62E31D] rounded-full animate-ping hidden"></span>
        <span id="notifBadgeDot" class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#62E31D] rounded-full hidden"></span>
        <span id="notifBadgeCount" class="hidden absolute -top-0.5 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#39A900] text-white text-[9px] font-black items-center justify-center border border-[#0A2333] shadow-sm leading-none"></span>
    </button>

    <!-- Dropdown de Notificaciones -->
    <div id="notifDropdown" class="dropdown-menu hidden-dropdown absolute right-0 mt-2 w-80 sm:w-96 bg-[#0F3247] rounded-2xl shadow-2xl border border-[#1A4B69] py-2 z-50 text-slate-200 divide-y divide-[#1A4B69]">
        <!-- Encabezado -->
        <div class="px-4 py-3 bg-[#0A2333] rounded-t-2xl flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                <span id="notifHeaderDot" class="w-2.5 h-2.5 rounded-full bg-[#62E31D] animate-pulse shrink-0"></span>
                <h3 class="text-xs font-black text-white uppercase tracking-wider truncate">{{ $bellHeaderTitle }}</h3>
                <span id="notifHeaderCountPill" class="hidden px-2 py-0.5 rounded-full text-[9px] font-black bg-[#1A4B69] text-[#62E31D] border border-[#39A900]/40 shrink-0"></span>
            </div>
            <button type="button"
                    id="notifClearAllBtn"
                    class="hidden text-[10px] text-[#62E31D] hover:text-white hover:underline font-bold cursor-pointer items-center gap-1 shrink-0 transition"
                    title="Limpiar todas las notificaciones visibles">
                <i class="fa-solid fa-broom text-[9px]"></i>
                <span>Limpiar todo</span>
            </button>
        </div>

        <!-- Lista de Notificaciones -->
        <div id="notifItemsContainer" class="max-h-80 overflow-y-auto divide-y divide-[#1A4B69]/50 text-xs"></div>

        <!-- Pie del Dropdown -->
        <div class="p-2 bg-[#0A2333] rounded-b-2xl text-center">
            <a id="notifFooterLink" href="{{ $bellFooterUrl }}" class="text-[11px] font-bold text-[#62E31D] hover:underline flex items-center justify-center gap-1.5 py-1">
                <span>{{ $bellFooterLabel }}</span>
                <i class="fa-solid fa-arrow-right text-[9px]"></i>
            </a>
        </div>
    </div>
</div>

<script>
    (function () {
        const bellRole = @json($bellRole);
        const bellEndpoint = @json($bellEndpoint);
        const storageKey = 'sst_notif_dismissed_' + bellRole + '_' + @json((string) $bellUserId);
        let serverItems = @json($bellItems);
        let serverOk = @json($bellOk);
        let lastSyncTs = 0;

        const TONE_MAP = {
            amber: {
                iconBox: 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                badge: 'text-amber-300 bg-amber-500/20 border-amber-500/30',
            },
            cyan: {
                iconBox: 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
                badge: 'text-cyan-300 bg-cyan-500/20 border-cyan-500/30',
            },
            emerald: {
                iconBox: 'bg-emerald-500/20 text-[#62E31D] border-emerald-500/30',
                badge: 'text-[#62E31D] bg-emerald-500/20 border-emerald-500/30',
            },
            rose: {
                iconBox: 'bg-rose-500/20 text-rose-400 border-rose-500/30',
                badge: 'text-rose-300 bg-rose-500/20 border-rose-500/30',
            },
        };

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function getDismissedSet() {
            try {
                const raw = localStorage.getItem(storageKey);
                const parsed = raw ? JSON.parse(raw) : [];
                return new Set(Array.isArray(parsed) ? parsed : []);
            } catch (e) {
                return new Set();
            }
        }

        function saveDismissedSet(setObj) {
            try {
                localStorage.setItem(storageKey, JSON.stringify(Array.from(setObj)));
            } catch (e) {}
        }

        function pruneDismissedKeys(items) {
            const activeKeys = new Set((items || []).map(it => it.key));
            const dismissed = getDismissedSet();
            let changed = false;
            dismissed.forEach(k => {
                if (!activeKeys.has(k)) {
                    dismissed.delete(k);
                    changed = true;
                }
            });
            if (changed) saveDismissedSet(dismissed);
        }

        function getVisibleItems() {
            const dismissed = getDismissedSet();
            return (serverItems || []).filter(item => !dismissed.has(item.key));
        }

        function updateBadges(visibleCount) {
            const ping = document.getElementById('notifBadgePing');
            const dot = document.getElementById('notifBadgeDot');
            const badgeCount = document.getElementById('notifBadgeCount');
            const headerPill = document.getElementById('notifHeaderCountPill');
            const headerDot = document.getElementById('notifHeaderDot');
            const clearBtn = document.getElementById('notifClearAllBtn');

            const hasItems = visibleCount > 0;
            if (ping) ping.classList.toggle('hidden', !hasItems);
            if (dot) dot.classList.toggle('hidden', !hasItems);

            if (badgeCount) {
                badgeCount.classList.toggle('hidden', !hasItems);
                badgeCount.classList.toggle('flex', hasItems);
                badgeCount.textContent = visibleCount > 9 ? '9+' : String(visibleCount);
            }
            if (headerPill) {
                headerPill.classList.toggle('hidden', !hasItems);
                headerPill.textContent = visibleCount + (visibleCount === 1 ? ' pendiente' : ' pendientes');
            }
            if (headerDot) {
                headerDot.classList.toggle('bg-[#62E31D]', hasItems);
                headerDot.classList.toggle('animate-pulse', hasItems);
                headerDot.classList.toggle('bg-slate-500', !hasItems);
            }
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', !hasItems);
                clearBtn.classList.toggle('inline-flex', hasItems);
            }
        }

        function renderEmptyState(container) {
            container.innerHTML = `
                <div class="p-6 text-center text-slate-400 space-y-2">
                    <i class="fa-regular fa-circle-check text-2xl text-[#62E31D]"></i>
                    <p class="text-xs font-bold text-slate-200">¡Todo al día!</p>
                    <p class="text-[10px] text-slate-400">No tienes tareas ni notificaciones pendientes por completar.</p>
                </div>
            `;
        }

        function renderNotifications() {
            const container = document.getElementById('notifItemsContainer');
            if (!container) return;

            const visible = getVisibleItems();
            updateBadges(visible.length);

            if (visible.length === 0) {
                renderEmptyState(container);
                return;
            }

            container.innerHTML = visible.map(item => {
                const tone = TONE_MAP[item.tone] || TONE_MAP.amber;
                return `
                    <div class="notif-item flex items-start gap-2.5 p-3.5 hover:bg-white/10 transition-all duration-200 group" data-notif-key="${escapeHtml(item.key)}">
                        <a href="${escapeHtml(item.url)}" class="flex items-start gap-3 flex-1 min-w-0">
                            <div class="w-8 h-8 rounded-xl ${tone.iconBox} flex items-center justify-center shrink-0 border">
                                <i class="${escapeHtml(item.icon)} text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="font-extrabold text-white text-[11px] truncate group-hover:text-[#62E31D] transition">
                                        ${escapeHtml(item.title)}
                                    </span>
                                    <span class="text-[9px] ${tone.badge} font-bold px-1.5 py-0.5 rounded-full border shrink-0">
                                        ${escapeHtml(item.badge)}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-300 truncate mt-0.5">
                                    ${escapeHtml(item.subtitle)}
                                </p>
                                <span class="text-[9px] text-slate-400 mt-1 block">
                                    ${escapeHtml(item.meta)}
                                </span>
                            </div>
                        </a>
                        <button type="button"
                                class="notif-dismiss-btn w-6 h-6 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-white/10 flex items-center justify-center transition shrink-0 cursor-pointer mt-0.5"
                                data-dismiss-key="${escapeHtml(item.key)}"
                                title="Quitar notificación">
                            <i class="fa-solid fa-xmark text-[11px]"></i>
                        </button>
                    </div>
                `;
            }).join('');
        }

        function dismissSingleNotification(key, cardEl) {
            if (!key) return;
            const dismissed = getDismissedSet();
            dismissed.add(key);
            saveDismissedSet(dismissed);

            if (cardEl) {
                cardEl.style.opacity = '0';
                cardEl.style.transform = 'translateX(12px)';
                setTimeout(() => {
                    renderNotifications();
                }, 160);
            } else {
                renderNotifications();
            }
        }

        function clearAllVisibleNotifications() {
            const dismissed = getDismissedSet();
            (serverItems || []).forEach(item => dismissed.add(item.key));
            saveDismissedSet(dismissed);
            renderNotifications();
        }

        window.refreshSSTNotifications = async function (force = false) {
            const now = Date.now();
            if (!force && now - lastSyncTs < 2000) return;
            lastSyncTs = now;

            try {
                const res = await fetch(bellEndpoint, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) return;
                const data = await res.json();
                if (Array.isArray(data.items)) {
                    serverItems = data.items;
                    if (data.ok) {
                        pruneDismissedKeys(serverItems);
                    }
                    renderNotifications();
                }
            } catch (e) {
                // Mantener estado actual si no hay red
            }
        };

        // Pintado inicial inmediato sin parpadeos
        if (serverOk) {
            pruneDismissedKeys(serverItems);
        }
        renderNotifications();

        document.addEventListener('DOMContentLoaded', function () {
            const notifMenuBtn = document.getElementById('notifMenuBtn');
            const notifDropdown = document.getElementById('notifDropdown');
            const itemsContainer = document.getElementById('notifItemsContainer');
            const clearAllBtn = document.getElementById('notifClearAllBtn');
            const userDropdown = document.getElementById('userDropdown');
            const userChevron = document.getElementById('userMenuChevron');

            if (notifMenuBtn && notifDropdown) {
                notifMenuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isShown = notifDropdown.classList.contains('show-dropdown');

                    if (userDropdown && userDropdown.classList.contains('show-dropdown')) {
                        userDropdown.classList.remove('show-dropdown');
                        userDropdown.classList.add('hidden-dropdown');
                        if (userChevron) userChevron.style.transform = 'rotate(0deg)';
                    }

                    if (isShown) {
                        notifDropdown.classList.remove('show-dropdown');
                        notifDropdown.classList.add('hidden-dropdown');
                    } else {
                        notifDropdown.classList.remove('hidden-dropdown');
                        notifDropdown.classList.add('show-dropdown');
                        window.refreshSSTNotifications(false);
                    }
                });

                document.addEventListener('click', function (e) {
                    if (!notifMenuBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                        notifDropdown.classList.remove('show-dropdown');
                        notifDropdown.classList.add('hidden-dropdown');
                    }
                });
            }

            if (itemsContainer) {
                itemsContainer.addEventListener('click', function (e) {
                    const dismissBtn = e.target.closest('.notif-dismiss-btn');
                    if (dismissBtn) {
                        e.preventDefault();
                        e.stopPropagation();
                        const key = dismissBtn.getAttribute('data-dismiss-key');
                        const card = dismissBtn.closest('.notif-item');
                        dismissSingleNotification(key, card);
                        return;
                    }
                    const link = e.target.closest('a');
                    if (link && notifDropdown) {
                        notifDropdown.classList.remove('show-dropdown');
                        notifDropdown.classList.add('hidden-dropdown');
                    }
                });
            }

            if (clearAllBtn) {
                clearAllBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    clearAllVisibleNotifications();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && notifDropdown) {
                    notifDropdown.classList.remove('show-dropdown');
                    notifDropdown.classList.add('hidden-dropdown');
                }
            });
        });
    })();
</script>
