<?php

namespace Modules\SST\Services;

use Illuminate\Support\Facades\DB;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\HallazgoInspeccion;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\TipoEvento;

class DashboardStatsService
{
    /**
     * Calcula las estadísticas agregadas para los paneles Admin y Aprendiz mediante consultas SQL directas.
     *
     * @return array{actividadesStats: array<string, mixed>, eventosStats: array<string, mixed>, inspeccionesStats: array<string, mixed>}
     */
    public function getDashboardStats(): array
    {
        // 1. Actividades SST
        $actRows = ActividadSST::query()
            ->select('estado', 'tipo_actividad', DB::raw('COUNT(*) as total'))
            ->groupBy('estado', 'tipo_actividad')
            ->get();

        $totalActividades = 0;
        $actividadesRealizadas = 0;
        $actividadesProgramadas = 0;
        $actividadesCanceladas = 0;
        $actividadesPorTipo = [];

        foreach ($actRows as $row) {
            $count = (int) $row->total;
            $totalActividades += $count;

            if (in_array($row->estado, ['Realizada', 'Completada'], true)) {
                $actividadesRealizadas += $count;
            } elseif ($row->estado === 'Programada') {
                $actividadesProgramadas += $count;
            } elseif ($row->estado === 'Cancelada') {
                $actividadesCanceladas += $count;
            }

            $tipo = $row->tipo_actividad ?: 'Otras';
            $actividadesPorTipo[$tipo] = ($actividadesPorTipo[$tipo] ?? 0) + $count;
        }

        $actividadesStats = [
            'total' => $totalActividades,
            'realizadas' => $actividadesRealizadas,
            'programadas' => $actividadesProgramadas,
            'canceladas' => $actividadesCanceladas,
            'cumplimiento_pct' => $totalActividades > 0 ? round(($actividadesRealizadas / $totalActividades) * 100, 1) : 0,
            'por_tipo' => $actividadesPorTipo,
        ];

        // 2. Tipos de Eventos
        $evRows = TipoEvento::query()
            ->select('tipo_categoria', 'estado', DB::raw('COUNT(*) as total'))
            ->groupBy('tipo_categoria', 'estado')
            ->get();

        $mapNombresCategorias = [
            'accidente' => 'Accidentes de Trabajo',
            'incidente' => 'Incidentes Laborales',
            'tipo_emergencia' => 'Emergencias / Simulacros',
            'acto_inseguro' => 'Actos Inseguros',
            'condicion_insegura' => 'Condiciones Inseguras',
            'lesion' => 'Lesiones',
            'riesgo' => 'Factores de Riesgo',
        ];

        $totalEventos = 0;
        $eventosActivos = 0;
        $eventosInactivos = 0;
        $eventosPorCategoria = [];

        foreach ($evRows as $row) {
            $count = (int) $row->total;
            $totalEventos += $count;

            if ($row->estado === 'activo') {
                $eventosActivos += $count;
            } elseif ($row->estado === 'inactivo') {
                $eventosInactivos += $count;
            }

            $catKey = $row->tipo_categoria ?: 'otros';
            $catNombre = $mapNombresCategorias[$catKey] ?? ucfirst(str_replace('_', ' ', $catKey));
            $eventosPorCategoria[$catNombre] = ($eventosPorCategoria[$catNombre] ?? 0) + $count;
        }

        $eventosStats = [
            'total' => $totalEventos,
            'por_categoria' => $eventosPorCategoria,
            'activos' => $eventosActivos,
            'inactivos' => $eventosInactivos,
        ];

        // 3. Inspecciones y Hallazgos SST
        $inspRows = InspeccionSST::query()
            ->select('estado', 'tipo_inspeccion', DB::raw('COUNT(*) as total'))
            ->groupBy('estado', 'tipo_inspeccion')
            ->get();

        $totalInspecciones = 0;
        $inspeccionesRealizadas = 0;
        $inspeccionesPendientes = 0;
        $inspeccionesPorTipo = [];

        foreach ($inspRows as $row) {
            $count = (int) $row->total;
            $totalInspecciones += $count;

            if (in_array(strtolower((string) $row->estado), ['realizada', 'atendida', 'completada'], true)) {
                $inspeccionesRealizadas += $count;
            } elseif (in_array(strtolower((string) $row->estado), ['pendiente', 'en_proceso'], true)) {
                $inspeccionesPendientes += $count;
            }

            $tipoInsp = $row->tipo_inspeccion ?: 'General';
            $inspeccionesPorTipo[$tipoInsp] = ($inspeccionesPorTipo[$tipoInsp] ?? 0) + $count;
        }

        $hallazgoRows = HallazgoInspeccion::query()
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get();

        $totalHallazgos = 0;
        $hallazgosCerrados = 0;
        $hallazgosAbiertos = 0;

        foreach ($hallazgoRows as $row) {
            $count = (int) $row->total;
            $totalHallazgos += $count;

            if ($row->estado === 'cerrado') {
                $hallazgosCerrados += $count;
            } elseif (in_array($row->estado, ['abierto', 'en_proceso'], true)) {
                $hallazgosAbiertos += $count;
            }
        }

        $inspeccionesStats = [
            'total' => $totalInspecciones,
            'realizadas' => $inspeccionesRealizadas,
            'pendientes' => $inspeccionesPendientes,
            'efectividad_pct' => $totalInspecciones > 0 ? round(($inspeccionesRealizadas / $totalInspecciones) * 100, 1) : 0,
            'por_tipo' => $inspeccionesPorTipo,
            'total_hallazgos' => $totalHallazgos,
            'hallazgos_cerrados' => $hallazgosCerrados,
            'hallazgos_abiertos' => $hallazgosAbiertos,
            'eficacia_hallazgos_pct' => $totalHallazgos > 0 ? round(($hallazgosCerrados / $totalHallazgos) * 100, 1) : 100,
        ];

        return compact('actividadesStats', 'eventosStats', 'inspeccionesStats');
    }
}
