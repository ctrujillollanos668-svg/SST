<?php

namespace Modules\SST\Http\Controllers\Aprendiz\Inspecciones;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\SST\Entities\HallazgoInspeccion;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Services\Base64ImageHelper;
use Modules\SST\Services\SSTNotificationMailService;

class RegistrarInspeccionController extends Controller
{
    /**
     * Muestra el formulario y el listado de inspecciones SST del aprendiz.
     */
    public function registrar(Request $request)
    {
        // Consultar las unidades productivas / lugares de formación registrados en el ERP
        $lugares = LugarFormacion::orderBy('name', 'asc')->get();

        $filtro = $request->get('filtro');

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

        $totalSeguimiento = $todasInspecciones->filter(function ($item) {
            $meta = json_decode($item->observaciones, true) ?? [];

            return $item->estado !== 'completada'
                && (in_array($item->estado, ['pendiente', 'en_proceso', 'con_hallazgos']) || ! empty($meta['seguimiento']));
        })->count();

        $totalFinalizadas = $todasInspecciones->count() - $totalSeguimiento;

        if ($filtro === 'seguimiento') {
            return redirect()->route('SST.aprendiz.inspecciones.seguimiento');
        } elseif ($filtro === 'finalizadas') {
            $inspecciones = $todasInspecciones->filter(function ($item) {
                $meta = json_decode($item->observaciones, true) ?? [];

                return $item->estado === 'completada'
                    || (! in_array($item->estado, ['pendiente', 'en_proceso', 'con_hallazgos']) && empty($meta['seguimiento']));
            });
        } else {
            $inspecciones = $todasInspecciones;
        }

        return view('sst::aprendiz.inspecciones.Registrar_inspeccion', compact('lugares', 'inspecciones', 'filtro', 'totalSeguimiento', 'totalFinalizadas', 'todasInspecciones'));
    }

    /**
     * Alias de compatibilidad hacia registrar
     */
    public function realizar(Request $request)
    {
        return redirect()->route('SST.aprendiz.inspecciones.registrar');
    }

    /**
     * Guarda la inspección en la base de datos (tabla inspecciones_sst de Admin).
     */
    public function store(Request $request)
    {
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

        // 2. Determinar tipo de inspección / reporte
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

        // 3. Procesar fotografías de evidencia
        $rutasFotos = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('inspecciones', 'public');
                $rutasFotos[] = asset('storage/'.$path);
            }
        }

        // Si se enviaron imágenes como base64 válidas
        if ($request->has('fotos_base64')) {
            $base64List = json_decode($request->input('fotos_base64'), true);
            if (is_array($base64List)) {
                $rutasFotos = array_merge($rutasFotos, Base64ImageHelper::storeSafeList($base64List, 'inspecciones', 3));
            }
        }
        $rutasFotos = array_slice($rutasFotos, 0, 3);

        // 4. Estado y fecha de seguimiento
        $isSeguimiento = $request->has('seguimiento') || $request->input('estado') === 'seguimiento' || $request->input('estado') === 'pendiente';
        $estado = $isSeguimiento ? 'pendiente' : 'completada';
        $fechaSeguimiento = $isSeguimiento ? $request->input('fecha_seguimiento') : null;

        // 5. Empaquetar observaciones y metadatos estructurados
        $metadata = [
            'responsable' => $request->input('responsable'),
            'lugar_nombre' => $lugarObj ? $lugarObj->nombre : 'Ambiente SENA',
            'lider_unidad' => $request->input('lider_unidad') ?? 'Coordinación SST',
            'fecha_seguimiento' => $fechaSeguimiento,
            'descripcion' => $request->input('descripcion') ?? '',
            'seguimiento' => $isSeguimiento,
            'evidencias' => $rutasFotos,
        ];

        // 6. Crear en la tabla real de la base de datos (inspecciones_sst)
        $inspeccion = InspeccionSST::create([
            'lugar_id' => $lugarId,
            'user_id' => Auth::id() ?? (User::first()?->id ?? null),
            'tipo_inspeccion' => $tipoInspeccion,
            'fecha_inspeccion' => $request->input('fecha_inspeccion') ?? now()->format('Y-m-d'),
            'hora_inspeccion' => now()->format('H:i:s'),
            'estado' => $estado,
            'observaciones' => json_encode($metadata, JSON_UNESCAPED_UNICODE),
        ]);

        // 7. Conectar y registrar en la tabla relacional hallazgos_inspecciones (Buenas prácticas de ERP)
        HallazgoInspeccion::create([
            'id_inspeccion' => $inspeccion->id_inspeccion,
            'descripcion_hallazgo' => $request->input('descripcion') ?: 'Inspección de seguridad realizada.',
            'nivel_riesgo' => $isSeguimiento ? 'alto' : 'medio',
            'accion_correctiva' => ! empty($request->input('lider_unidad')) ? ('Gestionar con: '.$request->input('lider_unidad')) : 'Verificación y cierre de condiciones.',
            'responsable' => $request->input('responsable') ?: 'Aprendiz SST',
            'fecha_compromiso' => $fechaSeguimiento,
            'estado' => $isSeguimiento ? 'abierto' : 'cerrado',
        ]);

        // Notificar por correo real al Administrador SST sobre la nueva inspección
        SSTNotificationMailService::enviarNotificacionAdmin([
            'tipo_evento' => "Inspección de Seguridad: {$tipoInspeccion}",
            'categoria' => 'inspeccion',
            'afectado' => $request->input('responsable') ?: 'Aprendiz SST',
            'lugar' => $lugarObj ? $lugarObj->nombre : 'Ambiente SENA',
            'fecha' => now()->format('d/m/Y - h:i A'),
            'gravedad' => $isSeguimiento ? 'Requiere Seguimiento' : 'Normal',
            'descripcion' => $request->input('descripcion') ?: 'Inspección de seguridad realizada.',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Inspección registrada exitosamente en la base de datos.',
                'data' => $inspeccion,
                'metadata' => $metadata,
            ]);
        }

        return redirect()->route('SST.aprendiz.inspecciones.registrar')
            ->with('success', 'Inspección guardada exitosamente en el sistema.');
    }
}
