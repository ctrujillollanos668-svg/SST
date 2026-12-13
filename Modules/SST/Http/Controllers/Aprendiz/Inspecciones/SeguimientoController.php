<?php

namespace Modules\SST\Http\Controllers\Aprendiz\Inspecciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Modules\SST\Entities\HallazgoInspeccion;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Services\Base64ImageHelper;

class SeguimientoController extends Controller
{
    /**
     * Muestra el seguimiento de inspecciones SST del aprendiz.
     */
    public function seguimiento(Request $request)
    {
        // Consultar las unidades productivas / lugares de formación registrados en el ERP
        $lugares = LugarFormacion::orderBy('name', 'asc')->get();

        $query = InspeccionSST::with(['lugar', 'user', 'hallazgos'])->orderBy('id_inspeccion', 'desc');

        $user = Auth::user();
        if ($user && ! $user->hasSuperAdmin() && ! ($user->roles && $user->roles->contains('slug', 'sst.admin'))) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereHas('user.roles', function ($rq) {
                        $rq->where('slug', 'sst.admin');
                    });
            });
        }

        $todasInspecciones = $query->get();

        $inspecciones = $todasInspecciones->filter(function ($item) {
            $meta = json_decode($item->observaciones, true) ?? [];

            return $item->estado !== 'completada'
                && (in_array($item->estado, ['pendiente', 'en_proceso', 'con_hallazgos']) || ! empty($meta['seguimiento']));
        });

        $totalSeguimiento = $inspecciones->count();
        $totalFinalizadas = $todasInspecciones->count() - $totalSeguimiento;

        return view('sst::aprendiz.inspecciones.Seguimiento', compact('lugares', 'inspecciones', 'totalSeguimiento', 'totalFinalizadas', 'todasInspecciones'));
    }

    /**
     * Muestra el seguimiento de inspecciones para el aprendiz (alias de compatibilidad).
     */
    public function historial()
    {
        return redirect()->route('SST.aprendiz.inspecciones.seguimiento');
    }

    /**
     * Actualiza una inspección en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $inspeccion = InspeccionSST::findOrFail($id);
        Gate::authorize('update', $inspeccion);

        $hoyColombia = now('America/Bogota')->format('Y-m-d');
        $validator = Validator::make($request->all(), [
            'lugar_id' => 'required|exists:environments,id',
            'responsable' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'lider_unidad' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'fecha_inspeccion' => 'nullable|date|after_or_equal:'.$hoyColombia,
            'fecha_seguimiento' => 'nullable|date|after_or_equal:'.$hoyColombia,
            'descripcion' => 'nullable|string|max:1000',
            'fotos.*' => 'nullable|image|max:5120',
        ], [
            'lugar_id.required' => 'Debe seleccionar un lugar de formación registrado.',
            'lugar_id.exists' => 'El lugar de formación seleccionado no es válido.',
            'responsable.required' => 'El nombre del responsable es obligatorio.',
            'responsable.regex' => 'El nombre del responsable solo debe contener letras y espacios.',
            'lider_unidad.regex' => 'El nombre del líder de unidad solo debe contener letras y espacios.',
            'fecha_inspeccion.after_or_equal' => 'La fecha de inspección debe ser hoy o una fecha futura.',
            'fecha_seguimiento.after_or_equal' => 'La fecha de seguimiento debe ser hoy o una fecha futura.',
            'fotos.*.image' => 'La evidencia debe ser una imagen válida (JPG, PNG o WEBP).',
            'fotos.*.max' => 'La imagen de evidencia no debe superar los 5 MB.',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput($request->except('fotos_base64'));
        }

        $lugarId = $request->input('lugar_id');
        $lugarObj = LugarFormacion::find($lugarId);

        // Determinar tipo de inspección
        $tipoInspeccion = $request->input('tipo_inspeccion');
        if (empty($tipoInspeccion)) {
            $checkActos = $request->has('check_actos') || $request->input('check_actos') == '1';
            $checkCond = $request->has('check_condiciones') || $request->input('check_condiciones') == '1';

            if ($checkActos && $checkCond) {
                $tipoInspeccion = 'Acto y Condición Insegura';
            } elseif ($checkActos) {
                $tipoInspeccion = 'Acto Inseguro';
            } else {
                $tipoInspeccion = 'Condición Insegura';
            }
        }

        // Obtener fotos previas
        $metaExistente = json_decode($inspeccion->observaciones, true) ?? [];
        $rutasFotos = $metaExistente['evidencias'] ?? [];

        // Si se subieron nuevas fotos vía archivo
        if ($request->hasFile('fotos')) {
            $rutasNuevas = [];
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('inspecciones', 'public');
                $rutasNuevas[] = asset('storage/'.$path);
            }
            if (! empty($rutasNuevas)) {
                $rutasFotos = $rutasNuevas;
            }
        }

        // Si se enviaron fotos vía base64 o URLs previamente guardadas
        if ($request->has('fotos_base64')) {
            $base64List = json_decode($request->input('fotos_base64'), true);
            if (is_array($base64List)) {
                $rutasFotos = Base64ImageHelper::storeSafeList($base64List, 'inspecciones', 3);
            }
        }

        $isSeguimiento = $request->has('seguimiento') || $request->input('estado') === 'seguimiento' || $request->input('estado') === 'pendiente';
        $estado = $isSeguimiento ? 'pendiente' : 'completada';
        $fechaSeguimiento = $isSeguimiento ? $request->input('fecha_seguimiento') : null;

        $metadata = [
            'responsable' => $request->input('responsable'),
            'lugar_nombre' => $lugarObj ? $lugarObj->nombre : 'Ambiente SENA',
            'lider_unidad' => $request->input('lider_unidad') ?? 'Coordinación SST',
            'fecha_seguimiento' => $fechaSeguimiento,
            'descripcion' => $request->input('descripcion') ?? '',
            'seguimiento' => $isSeguimiento,
            'evidencias' => array_slice($rutasFotos, 0, 3),
            'seguimientos' => $metaExistente['seguimientos'] ?? [],
        ];

        $inspeccion->update([
            'lugar_id' => $lugarId,
            'tipo_inspeccion' => $tipoInspeccion,
            'fecha_inspeccion' => $request->input('fecha_inspeccion') ?? $inspeccion->fecha_inspeccion,
            'estado' => $estado,
            'observaciones' => json_encode($metadata, JSON_UNESCAPED_UNICODE),
        ]);

        // Sincronizar con la tabla relacional hallazgos_inspecciones (Buenas prácticas de ERP)
        $hallazgo = HallazgoInspeccion::firstOrNew(['id_inspeccion' => $inspeccion->id_inspeccion]);
        $hallazgo->descripcion_hallazgo = $request->input('descripcion') ?: ($hallazgo->descripcion_hallazgo ?: 'Inspección de seguridad realizada.');
        $hallazgo->responsable = $request->input('responsable') ?: ($hallazgo->responsable ?: 'Aprendiz SST');
        $hallazgo->fecha_compromiso = $fechaSeguimiento;
        $hallazgo->estado = $isSeguimiento ? 'en_proceso' : 'cerrado';
        if (! empty($request->input('lider_unidad'))) {
            $hallazgo->accion_correctiva = 'Gestionar con: '.$request->input('lider_unidad');
        }
        $hallazgo->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Inspección actualizada exitosamente.',
                'data' => $inspeccion,
                'metadata' => $metadata,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Inspección actualizada exitosamente en el sistema.');
    }

    /**
     * Registra un nuevo avance de seguimiento (con observación y evidencias) o finaliza la inspección.
     */
    public function atender(Request $request, $id)
    {
        $inspeccion = InspeccionSST::findOrFail($id);
        Gate::authorize('update', $inspeccion);

        $input = $request->all();
        if (isset($input['observacion']) && is_string($input['observacion'])) {
            $input['observacion'] = str_replace(["\r\n", "\r"], "\n", $input['observacion']);
            $request->merge(['observacion' => $input['observacion']]);
        }

        $validator = Validator::make($input, [
            'observacion' => 'required|string|max:1000',
            'fecha_seguimiento' => 'nullable|date',
            'fotos.*' => 'nullable|image|max:5120',
        ], [
            'observacion.required' => 'Debe ingresar una observación o avance del seguimiento.',
            'observacion.max' => 'La observación no puede superar los 1000 caracteres.',
            'fotos.*.image' => 'La evidencia debe ser una imagen válida (JPG, PNG o WEBP).',
            'fotos.*.max' => 'La imagen de evidencia no debe superar los 5 MB.',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput($request->except('fotos_base64'));
        }

        $meta = json_decode($inspeccion->observaciones, true) ?? [];
        $seguimientos = is_array($meta['seguimientos'] ?? null) ? $meta['seguimientos'] : [];

        // Procesar evidencias de este paso de seguimiento
        $rutasFotosPaso = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('inspecciones', 'public');
                $rutasFotosPaso[] = asset('storage/'.$path);
            }
        }
        if ($request->has('fotos_base64')) {
            $base64List = json_decode($request->input('fotos_base64'), true);
            if (is_array($base64List)) {
                $rutasFotosPaso = array_merge($rutasFotosPaso, Base64ImageHelper::storeSafeList($base64List, 'inspecciones', 1));
            }
        }
        $rutasFotosPaso = array_slice($rutasFotosPaso, 0, 1);

        $mantenerSeguimiento = $request->boolean('mantener_seguimiento');
        $user = Auth::user();
        $nombreUsuario = $user
            ? (trim(($user->person->first_name ?? '').' '.($user->person->first_last_name ?? '')) ?: ($user->nickname ?? $user->name ?? 'Aprendiz SST'))
            : 'Aprendiz SST';

        $seguimientos[] = [
            'paso' => count($seguimientos) + 1,
            'fecha' => now('America/Bogota')->format('d/m/Y h:i A'),
            'usuario' => $nombreUsuario,
            'observacion' => $request->input('observacion'),
            'estado' => $mantenerSeguimiento ? 'en_proceso' : 'completada',
            'evidencias' => $rutasFotosPaso,
        ];

        $meta['seguimiento'] = $mantenerSeguimiento;
        if ($mantenerSeguimiento && $request->filled('fecha_seguimiento')) {
            $meta['fecha_seguimiento'] = $request->input('fecha_seguimiento');
        }
        $meta['seguimientos'] = $seguimientos;

        $nuevoEstado = $mantenerSeguimiento ? 'en_proceso' : 'completada';

        $inspeccion->update([
            'estado' => $nuevoEstado,
            'observaciones' => json_encode($meta, JSON_UNESCAPED_UNICODE),
        ]);

        $hallazgo = HallazgoInspeccion::firstOrNew(['id_inspeccion' => $inspeccion->id_inspeccion]);
        $hallazgo->descripcion_hallazgo = $meta['descripcion'] ?? ($hallazgo->descripcion_hallazgo ?: 'Inspección de seguridad.');
        $hallazgo->responsable = $meta['responsable'] ?? ($hallazgo->responsable ?: $nombreUsuario);
        $hallazgo->fecha_compromiso = $meta['fecha_seguimiento'] ?? null;
        $hallazgo->estado = $mantenerSeguimiento ? 'en_proceso' : 'cerrado';
        $hallazgo->accion_correctiva = $request->input('observacion');
        $hallazgo->save();

        $mensaje = $mantenerSeguimiento
            ? 'Avance de seguimiento (Paso '.count($seguimientos).') registrado correctamente.'
            : 'Seguimiento finalizado. La inspección pasó a estado Finalizada.';

        return redirect()->back()->with('success', $mensaje);
    }

    /**
     * Elimina una inspección de la base de datos.
     */
    public function destroy($id)
    {
        $inspeccion = InspeccionSST::findOrFail($id);
        Gate::authorize('delete', $inspeccion);

        HallazgoInspeccion::where('id_inspeccion', $id)->delete();
        $inspeccion->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Inspección eliminada exitosamente.']);
        }

        return redirect()->back()
            ->with('success', 'Inspección eliminada exitosamente.');
    }
}
