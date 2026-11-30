<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Modules\SST\Entities\TipoEvento;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Entities\RespuestaEvento;
use Modules\SST\Services\FiltroReportesEventos;

class ActosInsegurosController extends Controller
{
    /**
     * Muestra el catálogo y reportes de Actos Inseguros para el Aprendiz SST
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login', ['redirect' => route('SST.aprendiz.tipos_eventos.actos_inseguros.index')]);
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->roles->contains('slug', 'sst.aprendiz') || $user->roles->contains('slug', 'sst.funcionario') || $user->roles->contains('slug', 'sst.admin') || $user->hasSuperAdmin()) {
            
            // Consultar reportes de actos inseguros registrados
            $actosInseguros = RespuestaEvento::where(function($q) {
                    $q->where('nombre', 'LIKE', '%Acto%')
                      ->orWhere('nombre', 'LIKE', '%acto%');
                })
                ->where('nombre', 'NOT LIKE', '%Condici%')
                ->where('nombre', 'NOT LIKE', '%condici%')
                ->orderBy('id_respuesta', 'desc')
                ->get();

            $lugares = LugarFormacion::where('estado', 'activo')
                ->orderBy('nombre', 'asc')
                ->get();

            $catalogoActos = TipoEvento::where(function($q) {
                    $q->where('tipo_categoria', 'acto_inseguro')
                      ->orWhere('tipo_categoria', 'Acto Inseguro')
                      ->orWhereRaw('LOWER(tipo_categoria) = ?', ['acto_inseguro']);
                })
                ->where('estado', 'activo')
                ->orderBy('nombre', 'asc')
                ->get();

            $hoyFiltro = now('America/Bogota')->format('Y-m-d');
            $actosInseguros = FiltroReportesEventos::preparar($actosInseguros, $hoyFiltro);

            return view('sst::aprendiz.tipos_eventos.Actos_inseguros', compact('actosInseguros', 'lugares', 'catalogoActos', 'hoyFiltro'));
        }

        abort(403, 'Acceso denegado: No tienes permisos para consultar este recurso en el módulo SST.');
    }

    /**
     * Registra un nuevo reporte de acto inseguro y guarda hasta 3 evidencias fotográficas
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_acto' => 'nullable|string|max:150',
            'fecha_hora' => 'nullable',
            'lugar_formacion' => 'nullable|string|max:150',
            'lugar_especifico' => 'nullable|string|max:255',
            'gravedad' => 'nullable|string|max:50',
            'persona_afectada' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'personas_involucradas' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s,]+$/u'],
            'instructor_responsable' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'descripcion' => 'nullable|string|max:1000',
            'evidencias' => 'nullable|array|max:3',
            'evidencias.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
            'evidencia' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
        ], [
            'persona_afectada.regex' => 'El nombre de la persona afectada solo debe contener letras y espacios.',
            'personas_involucradas.regex' => 'Las personas involucradas solo deben contener letras, espacios y comas.',
            'instructor_responsable.regex' => 'El nombre del instructor responsable solo debe contener letras y espacios.',
        ]);

        $tipoActo = !empty($validated['tipo_acto']) ? $validated['tipo_acto'] : 'Acto Inseguro General';
        $personaAfectada = !empty($validated['persona_afectada']) ? $validated['persona_afectada'] : (!empty($validated['personas_involucradas']) ? $validated['personas_involucradas'] : 'Persona Afectada');
        $personas = !empty($validated['personas_involucradas']) ? $validated['personas_involucradas'] : '';
        $lugar = !empty($validated['lugar_formacion']) ? $validated['lugar_formacion'] : 'Instalaciones del Centro';
        $lugarEspecifico = !empty($validated['lugar_especifico']) ? $validated['lugar_especifico'] : '';
        $gravedad = !empty($validated['gravedad']) ? $validated['gravedad'] : 'Leve';
        $fecha = !empty($validated['fecha_hora']) ? $validated['fecha_hora'] : now()->format('Y-m-d H:i');
        $desc = !empty($validated['descripcion']) ? $validated['descripcion'] : 'Sin observaciones adicionales.';

        // Manejo de hasta 3 Evidencias Fotográficas
        $evidenciasUrls = [];
        $destination = public_path('uploads/evidencias_sst');
        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }

        if ($request->hasFile('evidencias')) {
            $files = array_slice($request->file('evidencias'), 0, 3);
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'])) $ext = 'jpg';
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $file->move($destination, $filename);
                    $evidenciasUrls[] = asset('uploads/evidencias_sst/' . $filename);
                }
            }
        } elseif ($request->hasFile('evidencia')) {
            $file = $request->file('evidencia');
            if ($file && $file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'])) $ext = 'jpg';
                $filename = time() . '_' . uniqid() . '.' . $ext;
                $file->move($destination, $filename);
                $evidenciasUrls[] = asset('uploads/evidencias_sst/' . $filename);
            }
        }

        $evidenciaPrincipal = !empty($evidenciasUrls) ? $evidenciasUrls[0] : null;

        $userEmail = auth()->check() ? (auth()->user()->email ?? (auth()->user()->person->email ?? null)) : null;
        $userName = auth()->check() ? (auth()->user()->full_name ?? auth()->user()->name ?? (auth()->user()->nombres ?? 'Aprendiz')) : 'Aprendiz';

        $reportData = [
            'tipo_acto' => $tipoActo,
            'tipo_suceso' => 'Acto Inseguro',
            'fecha_hora' => $fecha,
            'lugar_formacion' => $lugar,
            'lugar_especifico' => $lugarEspecifico,
            'gravedad' => $gravedad,
            'persona_afectada' => $personaAfectada,
            'personas_involucradas' => $personas,
            'instructor_responsable' => $validated['instructor_responsable'] ?? '',
            'descripcion' => $desc,
            'evidencia' => $evidenciaPrincipal,
            'evidencias' => $evidenciasUrls,
            'reportado_por_email' => $userEmail,
            'reportado_por_nombre' => $userName,
        ];

        $nombreRegistro = "Acto Inseguro: {$tipoActo} ({$personaAfectada})";

        RespuestaEvento::create([
            'nombre' => $nombreRegistro,
            'descripcion' => json_encode($reportData, JSON_UNESCAPED_UNICODE),
            'estado' => 'activo'
        ]);

        // Notificar por correo real al Administrador SST respetando el atributo de notificaciones
        \Modules\SST\Services\SSTNotificationMailService::enviarNotificacionAdmin([
            'tipo_evento' => "Acto Inseguro: {$tipoActo}",
            'categoria' => 'acto_inseguro',
            'afectado' => $personaAfectada,
            'lugar' => $lugar,
            'fecha' => $fecha,
            'gravedad' => $gravedad,
            'descripcion' => $desc,
        ]);

        return redirect()->route('SST.aprendiz.tipos_eventos.actos_inseguros.index')
            ->with('success', '¡Reporte de acto inseguro registrado con éxito! Se guardaron ' . count($evidenciasUrls) . ' imagen(es) de evidencia.');
    }

    /**
     * Actualiza un reporte de acto inseguro existente (admite hasta 3 imágenes)
     */
    public function update(Request $request, $id)
    {
        $evento = RespuestaEvento::findOrFail($id);

        $validated = $request->validate([
            'tipo_acto' => 'nullable|string|max:150',
            'fecha_hora' => 'nullable',
            'lugar_formacion' => 'nullable|string|max:150',
            'lugar_especifico' => 'nullable|string|max:255',
            'gravedad' => 'nullable|string|max:50',
            'persona_afectada' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'personas_involucradas' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s,]+$/u'],
            'instructor_responsable' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'descripcion' => 'nullable|string|max:1000',
            'evidencias' => 'nullable|array|max:3',
            'evidencias.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
            'evidencia' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
        ], [
            'persona_afectada.regex' => 'El nombre de la persona afectada solo debe contener letras y espacios.',
            'personas_involucradas.regex' => 'Las personas involucradas solo deben contener letras, espacios y comas.',
            'instructor_responsable.regex' => 'El nombre del instructor responsable solo debe contener letras y espacios.',
        ]);

        $existingData = json_decode($evento->descripcion, true);
        $existingEvidencias = [];
        if (is_array($existingData)) {
            if (!empty($existingData['evidencias']) && is_array($existingData['evidencias'])) {
                $existingEvidencias = $existingData['evidencias'];
            } elseif (!empty($existingData['evidencia'])) {
                $existingEvidencias = [$existingData['evidencia']];
            }
        }

        $fotosConservadas = $request->input('fotos_conservadas', null);
        
        if ($fotosConservadas !== null) {
            $evidenciasUrls = is_array($fotosConservadas) ? $fotosConservadas : [];
        } else {
            $evidenciasUrls = $existingEvidencias;
        }

        $destination = public_path('uploads/evidencias_sst');
        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }

        if ($request->hasFile('evidencias')) {
            $newFiles = $request->file('evidencias');
            $cuposDisponibles = max(0, 3 - count($evidenciasUrls));
            $filesToAdd = array_slice($newFiles, 0, $cuposDisponibles);

            foreach ($filesToAdd as $file) {
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'])) $ext = 'jpg';
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $file->move($destination, $filename);
                    $evidenciasUrls[] = asset('uploads/evidencias_sst/' . $filename);
                }
            }
        } elseif ($request->hasFile('evidencia')) {
            $file = $request->file('evidencia');
            if ($file && $file->isValid() && count($evidenciasUrls) < 3) {
                $ext = strtolower($file->getClientOriginalExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'])) $ext = 'jpg';
                $filename = time() . '_' . uniqid() . '.' . $ext;
                $file->move($destination, $filename);
                $evidenciasUrls[] = asset('uploads/evidencias_sst/' . $filename);
            }
        }

        $evidenciasUrls = array_slice($evidenciasUrls, 0, 3);

        $tipoActo = !empty($validated['tipo_acto']) ? $validated['tipo_acto'] : (!empty($existingData['tipo_acto']) ? $existingData['tipo_acto'] : 'Acto Inseguro General');
        $personaAfectada = !empty($validated['persona_afectada']) ? $validated['persona_afectada'] : (!empty($validated['personas_involucradas']) ? $validated['personas_involucradas'] : 'Persona Afectada');
        $personas = !empty($validated['personas_involucradas']) ? $validated['personas_involucradas'] : '';
        $lugar = !empty($validated['lugar_formacion']) ? $validated['lugar_formacion'] : 'Instalaciones del Centro';
        $lugarEspecifico = !empty($validated['lugar_especifico']) ? $validated['lugar_especifico'] : '';
        $gravedad = !empty($validated['gravedad']) ? $validated['gravedad'] : 'Leve';
        $fecha = !empty($validated['fecha_hora']) ? $validated['fecha_hora'] : now()->format('Y-m-d H:i');
        $desc = !empty($validated['descripcion']) ? $validated['descripcion'] : 'Sin observaciones adicionales.';

        $evidenciaPrincipal = !empty($evidenciasUrls) ? $evidenciasUrls[0] : null;

        $userEmail = auth()->check() ? (auth()->user()->email ?? (auth()->user()->person->email ?? null)) : null;
        $userName = auth()->check() ? (auth()->user()->full_name ?? auth()->user()->name ?? (auth()->user()->nombres ?? 'Aprendiz')) : 'Aprendiz';

        $reportData = [
            'tipo_acto' => $tipoActo,
            'tipo_suceso' => 'Acto Inseguro',
            'fecha_hora' => $fecha,
            'lugar_formacion' => $lugar,
            'lugar_especifico' => $lugarEspecifico,
            'gravedad' => $gravedad,
            'persona_afectada' => $personaAfectada,
            'personas_involucradas' => $personas,
            'instructor_responsable' => $validated['instructor_responsable'] ?? '',
            'descripcion' => $desc,
            'evidencia' => $evidenciaPrincipal,
            'evidencias' => $evidenciasUrls,
            'reportado_por_email' => $userEmail,
            'reportado_por_nombre' => $userName,
        ];

        $nombreRegistro = "Acto Inseguro: {$tipoActo} ({$personaAfectada})";

        $evento->update([
            'nombre' => $nombreRegistro,
            'descripcion' => json_encode($reportData, JSON_UNESCAPED_UNICODE),
        ]);

        return redirect()->route('SST.aprendiz.tipos_eventos.actos_inseguros.index')
            ->with('success', '¡Reporte de acto inseguro actualizado correctamente!');
    }

    /**
     * Elimina un reporte de acto inseguro y sus evidencias fotográficas
     */
    public function destroy($id)
    {
        $evento = RespuestaEvento::findOrFail($id);

        $data = json_decode($evento->descripcion, true);
        if (is_array($data)) {
            $filesToDelete = [];
            if (!empty($data['evidencias']) && is_array($data['evidencias'])) {
                $filesToDelete = $data['evidencias'];
            } elseif (!empty($data['evidencia'])) {
                $filesToDelete = [$data['evidencia']];
            }

            foreach ($filesToDelete as $url) {
                $path = str_replace(asset(''), public_path(''), $url);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
        }

        $evento->delete();

        return redirect()->route('SST.aprendiz.tipos_eventos.actos_inseguros.index')
            ->with('success', '¡Reporte de acto inseguro eliminado correctamente!');
    }
}
