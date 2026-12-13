<?php

namespace Modules\SST\Http\Controllers\Aprendiz\ActividadesSST;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SICA\Entities\Course;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Entities\TipoActividad;
use Modules\SST\Http\Requests\StoreAsistenciaActividadRequest;
use Modules\SST\Services\SicaFichaService;
use Modules\SST\Services\SSTNotificationMailService;

class ActividadesSSTController extends Controller
{
    /**
     * Muestra el Cronograma SST (Calendario y Actividades Programadas) para el Aprendiz.
     */
    public function index(Request $request)
    {
        ActividadSST::cancelarVencidas();

        // 1. Obtener solo las actividades pendientes de asistencia para el Aprendiz.
        // Apenas el aprendiz registre la asistencia (estado 'Realizada' o con asistentes registrados),
        // la actividad desaparece automáticamente de este módulo y queda archivada en Control de Asistencias.
        $actividadesSst = ActividadSST::where(function ($q) {
            $q->whereNull('estado')
                ->orWhere(function ($sub) {
                    $sub->where('estado', '!=', 'Realizada')
                        ->where('estado', '!=', 'Cancelada');
                });
        })
            ->where(function ($q) {
                $q->whereNull('numero_asistentes')
                    ->orWhere('numero_asistentes', '<=', 0);
            })
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->get();

        // 2. Mapear a una estructura uniforme para el Calendario interactivo
        $actividades = $actividadesSst->map(function ($act) {
            return (object) [
                'id_actividad' => $act->id_actividad,
                'source' => 'actividad_sst',
                'nombre' => $act->titulo ?? $act->actividad_a_realizar ?? 'Actividad SST',
                'fecha' => $act->fecha,
                'hora' => $act->hora_inicio ? substr($act->hora_inicio, 0, 5) : '08:00',
                'hora_fin' => $act->hora_fin ? substr($act->hora_fin, 0, 5) : null,
                'tipo_actividad' => $act->tipo_actividad ?? 'Pausa Activa',
                'id_lugar' => null,
                'lugar_nombre' => $act->lugar ?? 'No especificado',
                'responsable' => $act->responsable ?? $act->instructor ?? 'No asignado',
                'instructor' => $act->instructor ?? null,
                'estado' => $act->estado ?? 'Programada',
                'descripcion' => $act->descripcion ?? $act->observaciones ?? '',
                'ficha_programa' => $act->ficha_programa ?? null,
                'participantes' => $act->participantes ?? null,
                'numero_asistentes' => $act->numero_asistentes ?? 0,
                'observaciones' => $act->observaciones ?? null,
            ];
        });

        // Ordenar actividades por fecha y hora
        $actividades = $actividades->sortBy([
            ['fecha', 'asc'],
            ['hora', 'asc'],
        ])->values();

        $lugares = LugarFormacion::where('estado', 'activo')->orderBy('nombre', 'asc')->get();
        $tiposActividades = TipoActividad::where('estado', 'activo')->orderBy('nombre', 'asc')->get();
        $cursos = Course::with('program')->where('status', 'Activo')->orderBy('code', 'asc')->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $actividades,
                'lugares' => $lugares,
                'tiposActividades' => $tiposActividades,
            ]);
        }

        return view('sst::aprendiz.actividades_sst.Actividades_sst', compact('actividades', 'lugares', 'tiposActividades', 'cursos'));
    }

    /**
     * Registra o actualiza la asistencia de cualquier Actividad SST.
     */
    public function asistencia(StoreAsistenciaActividadRequest $request, $id)
    {
        $actividad = ActividadSST::findOrFail($id);

        $validated = $request->validated();
        $participantesRaw = trim((string) ($validated['participantes'] ?? ''));
        $participantesLista = $participantesRaw !== ''
            ? array_values(array_filter(array_map('trim', preg_split('/\r?\n|,/', $participantesRaw) ?: [])))
            : [];

        $numeroAsistentes = ! empty($validated['numero_asistentes']) ? (int) $validated['numero_asistentes'] : 0;
        if ($numeroAsistentes <= 0 && count($participantesLista) > 0) {
            $numeroAsistentes = count($participantesLista);
        }

        $validated['numero_asistentes'] = $numeroAsistentes;

        if ($numeroAsistentes > 0) {
            $validated['estado'] = 'Realizada';
        } elseif ($actividad->estaVencida()) {
            $validated['estado'] = 'Cancelada';
        } else {
            $validated['estado'] = 'Programada';
        }

        // No permitir editar ficha_programa, instructor ni responsable desde la toma de asistencia
        $actividad->update([
            'participantes' => $participantesRaw !== '' ? $participantesRaw : null,
            'numero_asistentes' => $numeroAsistentes,
            'observaciones' => $validated['observaciones'] ?? $actividad->observaciones,
            'estado' => $validated['estado'],
        ]);

        if ($validated['estado'] === 'Realizada') {
            // Notificar por correo real al Administrador SST
            SSTNotificationMailService::enviarNotificacionAdmin([
                'tipo_evento' => 'Asistencia Registrada: '.($actividad->titulo ?? $actividad->tipo_actividad),
                'categoria' => 'actividad',
                'afectado' => 'Ficha: '.($actividad->ficha_programa ?: 'General')." ({$numeroAsistentes} asistentes)",
                'lugar' => $actividad->lugar ?? 'Ambiente SENA',
                'fecha' => now()->format('d/m/Y - h:i A'),
                'gravedad' => 'Informativa',
                'descripcion' => "Se registró la planilla de asistencia con {$numeroAsistentes} participantes. Responsable: ".($actividad->responsable ?? ($actividad->instructor ?? 'Aprendiz')),
            ]);

            return redirect()->route('SST.aprendiz.actividades_sst.index')
                ->with('success', '¡Asistencia registrada exitosamente para la actividad: '.($actividad->titulo ?? $actividad->tipo_actividad).'! Ha sido completada y trasladada al módulo de Asistencia.');
        }

        if ($validated['estado'] === 'Cancelada') {
            return redirect()->route('SST.aprendiz.actividades_sst.index')
                ->with('warning', 'La actividad "'.($actividad->titulo ?? $actividad->tipo_actividad).'" superó su horario asignado sin asistentes registrados y pasó a estado Cancelada.');
        }

        return redirect()->route('SST.aprendiz.actividades_sst.index')
            ->with('success', 'Cambios guardados. La actividad "'.($actividad->titulo ?? $actividad->tipo_actividad).'" continúa en estado Programada hasta registrar asistentes.');
    }

    /**
     * Retorna el listado de aprendices matriculados en una ficha/curso específico para control de asistencia.
     */
    public function getAprendicesPorFicha(Request $request)
    {
        $fichaParam = trim((string) $request->get('ficha', ''));
        if ($fichaParam === '') {
            return response()->json([
                'success' => false,
                'message' => 'Ficha no especificada',
                'aprendices' => [],
            ]);
        }

        $result = SicaFichaService::getAprendicesPorFicha($fichaParam);
        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró la ficha en el sistema SICA',
                'aprendices' => [],
            ]);
        }

        return response()->json(array_merge(['success' => true], $result));
    }
}
