<?php

namespace Modules\SST\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\RespuestaEvento;

class SSTNotificationBellService
{
    /**
     * Obtiene las notificaciones de tareas pendientes para el Administrador SST.
     * Solo incluye tareas activas sin completar (se eliminan automáticamente al resolverse).
     */
    public static function getAdminNotifications(): array
    {
        $items = [];
        $ok = true;

        try {
            foreach (self::getPendingInspections(['pendiente', 'en_proceso']) as $insp) {
                $obs = self::decodeJson($insp->observaciones);
                $lugar = $insp->lugar
                    ? ($insp->lugar->nombre ?? $insp->lugar->name ?? 'Instalaciones SST')
                    : ($obs['lugar_nombre'] ?? 'Instalaciones SST');
                $estado = strtolower($insp->estado ?? 'pendiente');

                $items[] = [
                    'key' => 'admin_insp_' . $insp->id_inspeccion . '_' . $estado . '_' . (optional($insp->updated_at)->timestamp ?? 0),
                    'category' => 'inspeccion',
                    'title' => $insp->tipo_inspeccion ?: 'Inspección SST',
                    'subtitle' => 'Lugar: ' . $lugar,
                    'meta' => self::formatDate($insp->fecha_inspeccion) . ' • Requiere revisión',
                    'badge' => $estado === 'en_proceso' ? 'En proceso' : 'Pendiente',
                    'tone' => $estado === 'en_proceso' ? 'cyan' : 'amber',
                    'icon' => 'fa-solid fa-clipboard-check',
                    'url' => route('SST.admin.inspecciones.historial', ['estado' => $estado]),
                    'sort_at' => optional($insp->created_at)->timestamp ?? 0,
                ];
            }
        } catch (\Throwable $e) {
            $ok = false;
        }

        try {
            foreach (self::getPendingEvents() as $ev) {
                $data = self::decodeJson($ev->descripcion);
                $tieneSeguimientos = !empty($data['seguimientos']) && is_array($data['seguimientos']);
                $estadoCaso = $data['estado_caso'] ?? ($data['respuesta_admin']['estado'] ?? ($tieneSeguimientos ? 'en_proceso' : 'pendiente'));
                $lugar = $data['lugar_formacion'] ?? 'Instalaciones del Centro';
                $afectado = $data['persona_afectada'] ?? ($data['personas_involucradas'] ?? 'Aprendiz');
                $slug = self::resolveEventCategorySlug($ev->nombre ?? '', $data['tipo_suceso'] ?? '');

                $items[] = [
                    'key' => 'admin_ev_' . $ev->id_respuesta . '_' . $estadoCaso . '_' . (optional($ev->updated_at)->timestamp ?? 0),
                    'category' => 'evento',
                    'title' => $ev->nombre ?: 'Reporte de Evento SST',
                    'subtitle' => 'Lugar: ' . $lugar . ' • ' . $afectado,
                    'meta' => self::formatDate($ev->created_at) . ' • ' . ($estadoCaso === 'en_proceso' ? 'Seguimiento activo' : 'Sin atender'),
                    'badge' => $estadoCaso === 'en_proceso' ? 'En proceso' : 'Nuevo reporte',
                    'tone' => $estadoCaso === 'en_proceso' ? 'cyan' : 'rose',
                    'icon' => 'fa-solid fa-triangle-exclamation',
                    'url' => route('SST.admin.informacion_basica.respuesta_eventos.index', ['tab' => $slug]),
                    'sort_at' => optional($ev->created_at)->timestamp ?? 0,
                ];
            }
        } catch (\Throwable $e) {
            $ok = false;
        }

        try {
            foreach (self::getPendingActivities() as $act) {
                $titulo = $act->titulo ?: ($act->actividad_a_realizar ?: ($act->tipo_actividad ?: 'Actividad SST'));
                $items[] = [
                    'key' => 'admin_act_' . $act->id_actividad . '_' . ($act->estado ?? 'Programada') . '_' . (int) ($act->numero_asistentes ?? 0),
                    'category' => 'actividad',
                    'title' => $titulo,
                    'subtitle' => ($act->tipo_actividad ?? 'Actividad') . (!empty($act->lugar) ? ' • ' . $act->lugar : ''),
                    'meta' => 'Fecha: ' . self::formatDate($act->fecha) . (!empty($act->hora_inicio) ? ' (' . substr((string) $act->hora_inicio, 0, 5) . ')' : ''),
                    'badge' => 'Programada',
                    'tone' => 'emerald',
                    'icon' => 'fa-regular fa-calendar-check',
                    'url' => route('SST.admin.cronograma.calendario'),
                    'sort_at' => $act->fecha ? strtotime((string) $act->fecha) : 0,
                ];
            }
        } catch (\Throwable $e) {
            $ok = false;
        }

        return [
            'ok' => $ok,
            'role' => 'admin',
            'count' => count($items),
            'items' => array_values($items),
            'footer_label' => 'Ver Historial de Inspecciones',
            'footer_url' => route('SST.admin.inspecciones.historial'),
        ];
    }

    /**
     * Obtiene las notificaciones de tareas pendientes para el Aprendiz SST.
     * Solo incluye actividades sin asistencia y seguimientos aún abiertos (nunca tareas ya completadas).
     */
    public static function getAprendizNotifications(): array
    {
        $items = [];
        $ok = true;

        try {
            foreach (self::getPendingActivities() as $act) {
                $titulo = $act->titulo ?: ($act->actividad_a_realizar ?: ($act->tipo_actividad ?: 'Actividad SST'));
                $items[] = [
                    'key' => 'ap_act_' . $act->id_actividad . '_' . ($act->estado ?? 'Programada') . '_' . (int) ($act->numero_asistentes ?? 0),
                    'category' => 'actividad',
                    'title' => $titulo,
                    'subtitle' => ($act->tipo_actividad ?? 'Actividad SST') . ' • Pendiente de asistencia',
                    'meta' => 'Fecha: ' . self::formatDate($act->fecha) . (!empty($act->hora_inicio) ? ' (' . substr((string) $act->hora_inicio, 0, 5) . ')' : ''),
                    'badge' => 'Asistencia pendiente',
                    'tone' => 'cyan',
                    'icon' => 'fa-solid fa-bullhorn',
                    'url' => route('SST.aprendiz.actividades_sst.index'),
                ];
            }
        } catch (\Throwable $e) {
            $ok = false;
        }

        try {
            foreach (self::getPendingInspections(['pendiente', 'en_proceso', 'con_hallazgos']) as $insp) {
                $obs = self::decodeJson($insp->observaciones);
                $lugar = $insp->lugar
                    ? ($insp->lugar->nombre ?? $insp->lugar->name ?? 'Instalaciones SST')
                    : ($obs['lugar_nombre'] ?? 'Instalaciones SST');
                $estado = strtolower($insp->estado ?? 'pendiente');

                $badge = match ($estado) {
                    'con_hallazgos' => 'Con hallazgos',
                    'en_proceso' => 'En proceso',
                    default => 'Seguimiento pendiente',
                };
                $tone = $estado === 'con_hallazgos' ? 'rose' : ($estado === 'en_proceso' ? 'cyan' : 'amber');

                $items[] = [
                    'key' => 'ap_insp_' . $insp->id_inspeccion . '_' . $estado . '_' . (optional($insp->updated_at)->timestamp ?? 0),
                    'category' => 'inspeccion',
                    'title' => $insp->tipo_inspeccion ?: 'Inspección SST',
                    'subtitle' => 'Lugar: ' . $lugar,
                    'meta' => self::formatDate($insp->fecha_inspeccion) . ' • Requiere cierre / seguimiento',
                    'badge' => $badge,
                    'tone' => $tone,
                    'icon' => 'fa-regular fa-clock',
                    'url' => route('SST.aprendiz.inspecciones.seguimiento'),
                ];
            }
        } catch (\Throwable $e) {
            $ok = false;
        }

        return [
            'ok' => $ok,
            'role' => 'aprendiz',
            'count' => count($items),
            'items' => array_values($items),
            'footer_label' => 'Ver Seguimiento de Inspecciones',
            'footer_url' => route('SST.aprendiz.inspecciones.seguimiento'),
        ];
    }

    /**
     * Consulta inspecciones pendientes según los estados indicados.
     */
    private static function getPendingInspections(array $states): Collection
    {
        return InspeccionSST::with('lugar')
            ->whereIn('estado', $states)
            ->orderBy('id_inspeccion', 'desc')
            ->take(10)
            ->get();
    }

    /**
     * Consulta actividades SST programadas que aún no tienen asistencia registrada.
     */
    private static function getPendingActivities(): Collection
    {
        return ActividadSST::where('estado', 'Programada')
            ->where(function ($q) {
                $q->whereNull('numero_asistentes')
                    ->orWhere('numero_asistentes', '<=', 0);
            })
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->take(10)
            ->get();
    }

    /**
     * Consulta reportes de eventos aún activos y sin finalizar por el Administrador.
     */
    private static function getPendingEvents(): Collection
    {
        return RespuestaEvento::where('estado', 'activo')
            ->orderBy('id_respuesta', 'desc')
            ->take(30)
            ->get()
            ->filter(function ($ev) {
                $data = self::decodeJson($ev->descripcion);
                $estadoCaso = $data['estado_caso'] ?? ($data['respuesta_admin']['estado'] ?? 'pendiente');
                return $estadoCaso !== 'atendido';
            })
            ->take(10)
            ->values();
    }

    /**
     * Determina la pestaña correspondiente en Respuesta a Eventos.
     */
    private static function resolveEventCategorySlug(string $nombre, string $tipoSuceso): string
    {
        $map = [
            'accidentes' => ['accidente'],
            'incidentes' => ['incidente'],
            'riesgos' => ['riesgo'],
            'condiciones_inseguras' => ['condición insegura', 'condicion insegura'],
            'actos_inseguros' => ['acto'],
            'lesiones' => ['lesi'],
            'emergencias' => ['emergencia'],
        ];

        foreach ($map as $slug => $needles) {
            foreach ($needles as $needle) {
                if (stripos($nombre, $needle) !== false || stripos($tipoSuceso, $needle) !== false) {
                    return $slug;
                }
            }
        }

        return 'accidentes';
    }

    private static function decodeJson(?string $raw): array
    {
        if (empty($raw)) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function formatDate($value): string
    {
        if (empty($value)) {
            return 'Reciente';
        }
        try {
            return Carbon::parse($value)->format('d/m/Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }
}
