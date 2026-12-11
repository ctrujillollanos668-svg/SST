<?php

namespace Modules\SST\Http\Controllers\Admin\ActividadesSST;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SICA\Entities\Course;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Entities\TipoActividad;
use Modules\SST\Http\Requests\StoreAsistenciaActividadRequest;
use Modules\SST\Services\SicaFichaService;

class CalendarioController extends Controller
{
    /**
     * Display the calendar and activities schedule.
     */
    public function index(Request $request)
    {
        // 1. Obtener todas las actividades registradas en Actividades SST (Pausas Activas, Charlas, Sensibilización, etc.)
        $actividadesSst = ActividadSST::orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->get();

        // 2. Mapear a una estructura uniforme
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

        return view('sst::admin.actividades_sst.Calendario', compact('actividades', 'lugares', 'tiposActividades', 'cursos'));
    }

    /**
     * Store a newly created quick Activity Type.
     */
    public function storeTipoActividad(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:tipos_actividades_sst,nombre', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'icono' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
        ], [
            'nombre.required' => 'El nombre del tipo es obligatorio.',
            'nombre.regex' => 'El nombre del tipo solo debe contener letras y espacios.',
        ]);

        $tipo = TipoActividad::create([
            'nombre' => trim($validated['nombre']),
            'icono' => $validated['icono'] ?? 'fa-calendar-check',
            'color' => $validated['color'] ?? 'blue',
            'estado' => 'activo',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tipo de actividad agregado con éxito.',
            'data' => $tipo,
        ]);
    }

    /**
     * Delete an Activity Type.
     */
    public function destroyTipoActividad(Request $request, $id)
    {
        $tipo = TipoActividad::findOrFail($id);
        $nombre = $tipo->nombre;
        $tipo->delete();

        return response()->json([
            'success' => true,
            'message' => "Tipo de actividad '{$nombre}' eliminado con éxito.",
            'data' => [
                'id_tipo_actividad' => $id,
                'nombre' => $nombre,
            ],
        ]);
    }

    /**
     * Store a newly created calendar activity (crea en ActividadSST).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'fecha' => 'required|date',
            'hora' => 'nullable|string',
            'responsable' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'tipo_actividad' => 'nullable|string|max:100',
            'id_lugar' => 'nullable|integer',
            'lugar' => 'nullable|string|max:150',
            'estado' => 'nullable|in:Programada,Realizada,Completada,Cancelada,En Ejecución',
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre de la actividad es obligatorio.',
            'nombre.regex' => 'El nombre de la actividad solo debe contener letras y espacios.',
            'responsable.required' => 'El responsable es obligatorio.',
            'responsable.regex' => 'El responsable solo debe contener letras y espacios.',
        ]);

        $horaInicio = ! empty($validated['hora']) ? date('H:i:s', strtotime($validated['hora'])) : '09:00:00';
        $lugarNombre = $validated['lugar'] ?? null;
        if (! $lugarNombre && ! empty($validated['id_lugar'])) {
            $lug = LugarFormacion::find($validated['id_lugar']);
            if ($lug) {
                $lugarNombre = $lug->nombre;
            }
        }

        $estado = $validated['estado'] ?? 'Programada';
        if ($estado === 'Completada') {
            $estado = 'Realizada';
        } elseif ($estado === 'En Ejecución') {
            $estado = 'Programada';
        }

        $tipoActividad = $validated['tipo_actividad'] ?? 'Pausa Activa';
        $allowedTipos = ['Pausa Activa', 'Charla', 'Sensibilización'];
        if (! in_array($tipoActividad, $allowedTipos)) {
            if (stripos($tipoActividad, 'charla') !== false) {
                $tipoActividad = 'Charla';
            } elseif (stripos($tipoActividad, 'sensibil') !== false) {
                $tipoActividad = 'Sensibilización';
            } else {
                $tipoActividad = 'Pausa Activa';
            }
        }

        $actividad = ActividadSST::create([
            'tipo_actividad' => $tipoActividad,
            'titulo' => $validated['nombre'],
            'actividad_a_realizar' => $validated['nombre'],
            'fecha' => $validated['fecha'],
            'hora_inicio' => $horaInicio,
            'responsable' => $validated['responsable'],
            'lugar' => $lugarNombre ?? 'No especificado',
            'estado' => $estado,
            'descripcion' => $validated['descripcion'] ?? null,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Actividad guardada con éxito.',
                'data' => [
                    'id_actividad' => $actividad->id_actividad,
                    'nombre' => $actividad->titulo,
                    'fecha' => $actividad->fecha,
                    'hora' => substr($actividad->hora_inicio, 0, 5),
                    'tipo_actividad' => $actividad->tipo_actividad,
                    'lugar_nombre' => $actividad->lugar,
                    'responsable' => $actividad->responsable,
                    'estado' => $actividad->estado,
                    'descripcion' => $actividad->descripcion,
                ],
            ]);
        }

        return redirect()->route('SST.admin.cronograma.calendario')
            ->with('success', 'Actividad agendada con éxito.');
    }

    /**
     * Update the specified calendar activity.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nombre' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'fecha' => 'nullable|date',
            'hora' => 'nullable|string',
            'responsable' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'tipo_actividad' => 'nullable|string|max:100',
            'id_lugar' => 'nullable',
            'lugar' => 'nullable|string|max:150',
            'estado' => 'nullable|in:Programada,Realizada,Completada,Cancelada,En Ejecución',
            'descripcion' => 'nullable|string|max:500',
            'source' => 'nullable|string',
        ], [
            'nombre.regex' => 'El nombre de la actividad solo debe contener letras y espacios.',
            'responsable.regex' => 'El responsable solo debe contener letras y espacios.',
        ]);

        $actSST = ActividadSST::find($id);
        if (! $actSST) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Actividad no encontrada'], 404);
            }

            return redirect()->route('SST.admin.cronograma.calendario')
                ->with('error', 'La actividad solicitada no existe.');
        }

        if ($request->get('source') !== 'cronograma') {
            $hoy = now('America/Bogota')->format('Y-m-d');
            $nuevaFecha = ! empty($validated['fecha']) ? $validated['fecha'] : $actSST->fecha;

            // Bloqueo de edición cuando faltan 2 horas o menos para el inicio (excepto cambio solo de estado)
            $esEdicionContenido = $request->filled('nombre') || $request->filled('fecha') || $request->filled('hora') || $request->filled('responsable');
            if ($esEdicionContenido && $actSST->estaBloqueadaPorTiempo()) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No se puede editar esta actividad porque faltan 2 horas o menos para su inicio.',
                    ], 422);
                }

                return redirect()->route('SST.admin.cronograma.calendario')
                    ->with('error', 'No se puede editar esta actividad porque faltan 2 horas o menos para su inicio.');
            }

            // Si la actividad pertenecía a una fecha pasada y no se está reprogramando a hoy o al futuro:
            if ($actSST->fecha < $hoy && $nuevaFecha < $hoy) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Esta actividad pertenece a una fecha pasada y está protegida contra modificaciones.',
                    ], 422);
                }

                return redirect()->route('SST.admin.cronograma.calendario')
                    ->with('error', 'Esta actividad pertenece a una fecha pasada y está protegida contra modificaciones.');
            }

            // Si la actividad es actual o futura, pero intentan cambiarla a una fecha pasada:
            if ($actSST->fecha >= $hoy && $nuevaFecha < $hoy) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No se puede reprogramar una actividad hacia una fecha pasada.',
                    ], 422);
                }

                return redirect()->route('SST.admin.cronograma.calendario')
                    ->with('error', 'No se puede reprogramar una actividad hacia una fecha pasada.');
            }

            if (! empty($validated['nombre'])) {
                $actSST->titulo = $validated['nombre'];
                $actSST->actividad_a_realizar = $validated['nombre'];
            }
            if (! empty($validated['fecha'])) {
                $actSST->fecha = $validated['fecha'];
            }
            if (! empty($validated['hora'])) {
                $actSST->hora_inicio = date('H:i:s', strtotime($validated['hora']));
            }
            if (! empty($validated['responsable'])) {
                $actSST->responsable = $validated['responsable'];
            }
            if (! empty($validated['tipo_actividad'])) {
                $tipoAct = $validated['tipo_actividad'];
                if (stripos($tipoAct, 'charla') !== false) {
                    $tipoAct = 'Charla';
                } elseif (stripos($tipoAct, 'sensibil') !== false) {
                    $tipoAct = 'Sensibilización';
                } else {
                    $tipoAct = 'Pausa Activa';
                }
                $actSST->tipo_actividad = $tipoAct;
            }
            if (! empty($validated['estado'])) {
                $st = $validated['estado'];
                if ($st === 'Completada') {
                    $st = 'Realizada';
                } elseif ($st === 'En Ejecución') {
                    $st = 'Programada';
                }
                $actSST->estado = $st;
            }
            if (isset($validated['descripcion'])) {
                $actSST->descripcion = $validated['descripcion'];
            }
            if (! empty($validated['lugar'])) {
                $actSST->lugar = $validated['lugar'];
            } elseif (! empty($validated['id_lugar'])) {
                $lugarObj = LugarFormacion::find($validated['id_lugar']);
                if ($lugarObj) {
                    $actSST->lugar = $lugarObj->nombre;
                }
            }

            $actSST->save();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Actividad de SST actualizada con éxito.',
                    'data' => [
                        'id_actividad' => $actSST->id_actividad,
                        'nombre' => $actSST->titulo,
                        'fecha' => $actSST->fecha,
                        'hora' => substr($actSST->hora_inicio, 0, 5),
                        'tipo_actividad' => $actSST->tipo_actividad,
                        'lugar_nombre' => $actSST->lugar,
                        'responsable' => $actSST->responsable,
                        'estado' => $actSST->estado,
                        'descripcion' => $actSST->descripcion,
                    ],
                ]);
            }

            return redirect()->route('SST.admin.cronograma.calendario')
                ->with('success', 'Actividad actualizada con éxito.');
        }

        return response()->json(['success' => false, 'message' => 'Actividad no encontrada'], 404);
    }

    /**
     * Remove the specified activity from storage.
     */
    public function destroy(Request $request, $id)
    {
        $actSST = ActividadSST::find($id);
        if (! $actSST) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Actividad no encontrada'], 404);
            }

            return redirect()->route('SST.admin.cronograma.calendario')
                ->with('error', 'La actividad solicitada no existe.');
        }

        $hoy = now('America/Bogota')->format('Y-m-d');
        if ($actSST->fecha < $hoy || $actSST->estaBloqueadaPorTiempo()) {
            $msg = $actSST->fecha < $hoy
                ? 'No se pueden eliminar actividades pertenecientes a fechas pasadas.'
                : 'No se puede eliminar esta actividad porque faltan 2 horas o menos para su inicio.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                ], 422);
            }

            return redirect()->route('SST.admin.cronograma.calendario')
                ->with('error', $msg);
        }

        $actSST->delete();
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Actividad de SST eliminada con éxito.',
            ]);
        }

        return redirect()->route('SST.admin.cronograma.calendario')
            ->with('success', 'Actividad eliminada con éxito.');
    }

    /**
     * Registra o actualiza la asistencia de una Actividad SST desde el calendario administrativo.
     */
    public function asistencia(StoreAsistenciaActividadRequest $request, $id)
    {
        $actividad = ActividadSST::findOrFail($id);

        $validated = $request->validated();
        $validated['numero_asistentes'] = ! empty($validated['numero_asistentes']) ? (int) $validated['numero_asistentes'] : 0;
        $validated['estado'] = $validated['estado'] ?? 'Realizada';

        $actividad->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '¡Asistencia registrada exitosamente para la actividad: '.($actividad->titulo ?? $actividad->tipo_actividad).'!',
            ]);
        }

        return redirect()->route('SST.admin.cronograma.calendario')
            ->with('success', '¡Asistencia registrada exitosamente para la actividad: '.($actividad->titulo ?? $actividad->tipo_actividad).'!');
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
