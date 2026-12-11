<?php

namespace Modules\SST\Http\Controllers\Admin\Inspecciones;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\SST\Entities\HallazgoInspeccion;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Services\Base64ImageHelper;
use Modules\SST\Services\SSTNotificationMailService;

class HistorialController extends Controller
{
    /**
     * Muestra el formulario para realizar una nueva inspección SST (redirige a historial para el admin).
     */
    public function realizar()
    {
        return redirect()->route('SST.admin.inspecciones.historial');
    }

    /**
     * Muestra el historial y listado de inspecciones de seguridad registradas por aprendices.
     */
    public function historial(Request $request)
    {
        $query = InspeccionSST::with(['lugar', 'user', 'hallazgos'])->orderBy('id_inspeccion', 'desc');

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_inspeccion', $request->fecha);
        }

        if ($request->filled('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('tipo_inspeccion', 'like', "%{$s}%")
                    ->orWhere('observaciones', 'like', "%{$s}%")
                    ->orWhereHas('lugar', function ($ql) use ($s) {
                        $ql->where('nombre', 'like', "%{$s}%");
                    })
                    ->orWhereHas('user', function ($qu) use ($s) {
                        $qu->where('nickname', 'like', "%{$s}%")
                            ->orWhere('email', 'like', "%{$s}%");
                    })
                    ->orWhereHas('hallazgos', function ($qh) use ($s) {
                        $qh->where('descripcion_hallazgo', 'like', "%{$s}%")
                            ->orWhere('responsable', 'like', "%{$s}%");
                    });
            });
        }

        $inspecciones = $query->paginate(10)->withQueryString();
        $lugares = LugarFormacion::orderBy('name', 'asc')->get();

        return view('sst::admin.inspecciones.Historial', compact('inspecciones', 'lugares'));
    }

    /**
     * Permite al Administrador SST atender o gestionar una inspección reportada.
     */
    public function atender(Request $request, $id)
    {
        $inspeccion = InspeccionSST::with('user')->findOrFail($id);

        $validated = $request->validate([
            'estado' => 'required|in:pendiente,en_proceso,completada,con_hallazgos',
            'observacion_admin' => 'nullable|string|max:1000',
        ]);

        $meta = json_decode($inspeccion->observaciones, true);
        if (! is_array($meta)) {
            $meta = ['descripcion' => $inspeccion->observaciones];
        }

        $adminName = 'Administrador SST';
        if (Auth::check()) {
            $adminName = Auth::user()->full_name ?? Auth::user()->name ?? 'Administrador SST';
        }

        $meta['revision_admin'] = [
            'revisado_por' => $adminName,
            'fecha_revision' => now()->format('d/m/Y - h:i A'),
            'observacion' => $validated['observacion_admin'] ?? '',
        ];
        if ($validated['estado'] === 'completada') {
            $meta['seguimiento'] = false;
        } elseif ($validated['estado'] === 'con_hallazgos') {
            $meta['seguimiento'] = true;
        }

        $inspeccion->estado = $validated['estado'];
        $inspeccion->observaciones = json_encode($meta, JSON_UNESCAPED_UNICODE);
        $inspeccion->save();

        // Sincronizar estado en hallazgos_inspecciones asegurando campos NOT NULL
        $estadoHallazgo = $validated['estado'] === 'completada'
            ? 'cerrado'
            : ($validated['estado'] === 'con_hallazgos' ? 'abierto' : 'en_proceso');
        $hallazgo = HallazgoInspeccion::firstOrNew(['id_inspeccion' => $inspeccion->id_inspeccion]);
        if (! $hallazgo->exists || empty($hallazgo->descripcion_hallazgo)) {
            $hallazgo->descripcion_hallazgo = ! empty($meta['descripcion'])
                ? (string) $meta['descripcion']
                : "Inspección registrada: {$inspeccion->tipo_inspeccion}";
        }
        if (empty($hallazgo->responsable)) {
            $hallazgo->responsable = ! empty($meta['responsable']) ? (string) $meta['responsable'] : 'Aprendiz SST';
        }
        $hallazgo->estado = $estadoHallazgo;
        if (! empty($validated['observacion_admin'])) {
            $hallazgo->accion_correctiva = $validated['observacion_admin'];
        }
        $hallazgo->save();

        // Notificar al aprendiz dueño del reporte (si tiene correo válido)
        $esFinalizado = $validated['estado'] === 'completada';
        $aprendizEmail = $inspeccion->user?->email ?? ($inspeccion->user?->person?->email ?? null);
        $aprendizNombre = $meta['responsable'] ?? ($inspeccion->user?->full_name ?? 'Aprendiz SST');

        SSTNotificationMailService::enviarNotificacionAprendiz(
            $aprendizEmail,
            $aprendizNombre,
            [
                'caso_nombre' => "Inspección: {$inspeccion->tipo_inspeccion}",
                'estado' => $esFinalizado ? 'atendido' : 'en_proceso',
                'es_finalizado' => $esFinalizado,
                'atendido_por' => $adminName,
                'fecha' => now()->format('d/m/Y - h:i A'),
                'medidas_tomadas' => $validated['observacion_admin'] ?? "Inspección actualizada al estado: {$validated['estado']}.",
            ]
        );

        return redirect()->route('SST.admin.inspecciones.historial')
            ->with('success', '¡Inspección gestionada exitosamente! Se actualizó el estado y el seguimiento.');
    }

    /**
     * Registra una nueva inspección SST directamente desde el panel administrativo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lugar_id' => 'required|exists:environments,id',
            'responsable' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'lider_unidad' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'fecha_inspeccion' => 'nullable|date',
            'fecha_seguimiento' => 'nullable|date',
            'descripcion' => 'nullable|string|max:1000',
            'fotos.*' => 'nullable|image|max:5120',
        ], [
            'lugar_id.required' => 'Debe seleccionar un lugar de formación registrado.',
            'lugar_id.exists' => 'El lugar de formación seleccionado no es válido.',
            'responsable.required' => 'El nombre del responsable es obligatorio.',
            'responsable.regex' => 'El nombre del responsable solo debe contener letras y espacios.',
            'lider_unidad.regex' => 'El nombre del líder de unidad solo debe contener letras y espacios.',
        ]);

        $lugarId = $request->input('lugar_id');
        $lugarObj = LugarFormacion::find($lugarId);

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

        $rutasFotos = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('inspecciones', 'public');
                $rutasFotos[] = asset('storage/'.$path);
            }
        }
        if ($request->has('fotos_base64')) {
            $base64List = json_decode($request->input('fotos_base64'), true);
            if (is_array($base64List)) {
                $rutasFotos = array_merge($rutasFotos, Base64ImageHelper::storeSafeList($base64List, 'inspecciones', 3));
            }
        }
        $rutasFotos = array_slice($rutasFotos, 0, 3);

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
            'evidencias' => $rutasFotos,
        ];

        $inspeccion = InspeccionSST::create([
            'lugar_id' => $lugarId,
            'user_id' => Auth::id() ?? (User::first()?->id ?? null),
            'fecha_inspeccion' => $request->input('fecha_inspeccion') ?: now()->format('Y-m-d'),
            'tipo_inspeccion' => $tipoInspeccion,
            'estado' => $estado,
            'observaciones' => json_encode($metadata, JSON_UNESCAPED_UNICODE),
        ]);

        if ($isSeguimiento) {
            HallazgoInspeccion::create([
                'id_inspeccion' => $inspeccion->id_inspeccion,
                'descripcion_hallazgo' => ! empty($metadata['descripcion']) ? $metadata['descripcion'] : "Hallazgo detectado en {$tipoInspeccion}",
                'responsable' => $metadata['responsable'],
                'estado' => 'abierto',
                'accion_correctiva' => null,
            ]);
        }

        return redirect()->route('SST.admin.inspecciones.historial')
            ->with('success', '¡Inspección registrada exitosamente!');
    }

    /**
     * Elimina una inspección SST y sus hallazgos asociados desde el panel administrativo.
     */
    public function destroy($id)
    {
        $inspeccion = InspeccionSST::findOrFail($id);
        HallazgoInspeccion::where('id_inspeccion', $inspeccion->id_inspeccion)->delete();
        $inspeccion->delete();

        return redirect()->route('SST.admin.inspecciones.historial')
            ->with('success', 'Inspección eliminada correctamente.');
    }
}
