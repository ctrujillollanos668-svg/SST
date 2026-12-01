<?php

namespace Modules\SST\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class FiltroReportesEventos
{
    public static function preparar(Collection $reportes, string $hoy): Collection
    {
        return $reportes->filter(function ($reporte) use ($hoy) {
            $data = json_decode($reporte->descripcion, true);
            $fecha = null;
            if (is_array($data) && ! empty($data['fecha_hora']) && is_string($data['fecha_hora'])) {
                try {
                    $fecha = CarbonImmutable::parse(str_replace('/', '-', $data['fecha_hora']), 'America/Bogota')
                        ->setTimezone('America/Bogota');
                } catch (\Exception $exception) {
                    // Usar la fecha de registro para reportes antiguos sin fecha válida.
                }
            }
            $fecha ??= $reporte->created_at?->toImmutable()->setTimezone('America/Bogota');
            if (! $fecha || $fecha->format('Y-m-d') > $hoy) {
                return false;
            }

            $reporte->setAttribute('fecha_evento_filtro', $fecha->format('Y-m-d'));
            $reporte->setAttribute('fecha_evento_formateada', $fecha->format('d/m/Y - h:i A'));

            return true;
        })->sortByDesc('fecha_evento_filtro')->values();
    }
}
