<?php

namespace Modules\SST\Http\Controllers\Admin\Inspecciones;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\SST\Entities\HallazgoInspeccion;
use Modules\SST\Entities\InspeccionSST;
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
        $query = InspeccionSST::with(['lugar', 'user.person', 'hallazgos'])->orderBy('id_inspeccion', 'desc');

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

        return view('sst::admin.inspecciones.Historial', compact('inspecciones'));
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
}
