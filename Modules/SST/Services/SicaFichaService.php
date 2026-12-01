<?php

namespace Modules\SST\Services;

use Modules\SICA\Entities\Course;

class SicaFichaService
{
    /**
     * Obtiene la ficha y la lista de aprendices matriculados en formato listo para JSON.
     *
     * @return array<string, mixed>|null
     */
    public static function getAprendicesPorFicha(string $fichaParam): ?array
    {
        $fichaParam = trim($fichaParam);
        if ($fichaParam === '') {
            return null;
        }

        $codigo = $fichaParam;
        if (preg_match('/^(\d+)/', $fichaParam, $matches)) {
            $codigo = $matches[1];
        }

        $course = Course::with(['apprentices.person', 'program'])
            ->where('code', $codigo)
            ->orWhere('id', $codigo)
            ->first();

        if (! $course) {
            return null;
        }

        $aprendices = $course->apprentices->map(function ($a) {
            $p = $a->person;

            return [
                'id' => $a->id,
                'document_number' => $p->document_number ?? 'S/N',
                'full_name' => trim(($p->first_name ?? '').' '.($p->first_last_name ?? '').' '.($p->second_last_name ?? '')),
                'status' => $a->apprentice_status ?? 'En formación',
            ];
        })->filter(fn ($a) => ! empty($a['full_name']))->sortBy('full_name')->values();

        return [
            'course' => [
                'id' => $course->id,
                'code' => $course->code,
                'program' => $course->program->name ?? '',
            ],
            'total' => $aprendices->count(),
            'aprendices' => $aprendices,
        ];
    }
}
