<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Entities\RespuestaEvento;
use Modules\SST\Entities\TipoEvento;
use Modules\SST\Services\FiltroReportesEventos;
use Modules\SST\Services\ReporteEventoService;
use Modules\SST\Services\SSTNotificationMailService;

abstract class BaseAprendizEventoController extends Controller
{
    abstract protected function categoria(): string;

    abstract protected function viewName(): string;

    abstract protected function indexRoute(): string;

    abstract protected function listViewVar(): string;

    abstract protected function catalogoViewVar(): string;

    abstract protected function tipoField(): string;

    abstract protected function defaultTipoLabel(): string;

    abstract protected function nombrePrefix(): string;

    abstract protected function successLabel(): string;

    protected function isPriorityBased(): bool
    {
        return false;
    }

    protected function hasLugarEspecifico(): bool
    {
        return false;
    }

    protected function defaultPersonaLabel(): string
    {
        return 'Aprendiz';
    }

    /**
     * @return array<int|string, mixed>
     */
    protected function tipoFieldRules(): array
    {
        return ['required', 'string', 'max:150'];
    }

    protected function filterRespuestaQuery()
    {
        $kw = match ($this->categoria()) {
            'accidente' => 'accidente',
            'incidente' => 'incidente',
            'riesgo' => 'riesgo',
            'acto_inseguro' => 'acto',
            'condicion_insegura' => 'condici',
            'lesion' => 'lesi',
            'tipo_emergencia' => 'emergencia',
            default => $this->categoria(),
        };

        $query = RespuestaEvento::where(function ($q) use ($kw) {
            $q->where('nombre', 'LIKE', "%{$kw}%");
        });

        if ($this->categoria() === 'acto_inseguro') {
            $query->where('nombre', 'NOT LIKE', '%Condici%')
                ->where('nombre', 'NOT LIKE', '%condici%');
        }

        return $query;
    }

    protected function matchesCategory(RespuestaEvento $evento): bool
    {
        $nombre = mb_strtolower((string) $evento->nombre);

        return match ($this->categoria()) {
            'accidente' => str_contains($nombre, 'accidente'),
            'incidente' => str_contains($nombre, 'incidente'),
            'riesgo' => str_contains($nombre, 'riesgo'),
            'acto_inseguro' => str_contains($nombre, 'acto') && ! str_contains($nombre, 'condici'),
            'condicion_insegura' => str_contains($nombre, 'condici'),
            'lesion' => str_contains($nombre, 'lesi'),
            'tipo_emergencia' => str_contains($nombre, 'emergencia'),
            default => true,
        };
    }

    public function index()
    {
        if (! Auth::check()) {
            return redirect()->route('login', ['redirect' => route($this->indexRoute())]);
        }

        /** @var User $user */
        $user = Auth::user();

        $hasAccess = $user->hasSuperAdmin() || ($user->roles && (
            $user->roles->contains('slug', 'sst.aprendiz') ||
            $user->roles->contains('slug', 'sst.admin')
        ));

        if (! $hasAccess) {
            abort(403, 'Acceso denegado: No tienes permisos para consultar este recurso en el módulo SST.');
        }

        $reportes = $this->filterRespuestaQuery()
            ->orderBy('id_respuesta', 'desc')
            ->get();

        $reportes = ReporteEventoService::filtrarPorPermisoUsuario($reportes, $user);

        $hoyFiltro = now('America/Bogota')->format('Y-m-d');
        $reportes = FiltroReportesEventos::preparar($reportes, $hoyFiltro);

        $lugares = LugarFormacion::where('estado', 'activo')
            ->orderBy('nombre', 'asc')
            ->get();

        $cat = $this->categoria();
        $catalogo = TipoEvento::whereRaw('LOWER(tipo_categoria) = ?', [strtolower($cat)])
            ->where('estado', 'activo')
            ->orderBy('nombre', 'asc')
            ->get();

        return view($this->viewName(), [
            $this->listViewVar() => $reportes,
            'lugares' => $lugares,
            $this->catalogoViewVar() => $catalogo,
            'hoyFiltro' => $hoyFiltro,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateReport($request);
        $reportData = $this->buildReportData($validated);

        $evidenciasUrls = ReporteEventoService::procesarEvidencias($request, [], false);
        $reportData['evidencia'] = $evidenciasUrls[0] ?? null;
        $reportData['evidencias'] = $evidenciasUrls;

        $user = Auth::user();
        $nombreAutor = $user ? trim(($user->person->first_name ?? '').' '.($user->person->first_last_name ?? '')) : '';
        if ($nombreAutor === '') {
            $nombreAutor = $user ? ($user->full_name ?? $user->nickname ?? $user->name ?? 'Usuario SST') : 'Usuario SST';
        }
        $esAdminAutor = $user && ($user->hasSuperAdmin() || ($user->roles && $user->roles->contains('slug', 'sst.admin')));

        $reportData['reportado_por_id'] = $user?->id;
        $reportData['reportado_por_email'] = $user ? ($user->email ?? ($user->person->email ?? null)) : null;
        $reportData['reportado_por_nombre'] = $nombreAutor;
        $reportData['reportado_por_rol'] = $esAdminAutor ? 'Administrador SST' : 'Aprendiz SST';

        $tipo = $reportData[$this->tipoField()];
        $persona = $reportData['persona_afectada'];
        $lugar = $reportData['lugar_formacion'];

        $nombreRegistro = $this->categoria() === 'tipo_emergencia'
            ? "{$this->nombrePrefix()}: {$tipo} - {$lugar} ({$persona})"
            : "{$this->nombrePrefix()}: {$tipo} ({$persona})";

        $idTipoEvento = TipoEvento::whereRaw('LOWER(tipo_categoria) = ?', [strtolower($this->categoria())])
            ->where('nombre', $tipo)
            ->value('id_tipo_evento');
        $lugarId = ! empty($lugar)
            ? LugarFormacion::where('name', $lugar)->value('id')
            : null;

        RespuestaEvento::create([
            'user_id' => $user?->id,
            'id_tipo_evento' => $idTipoEvento,
            'lugar_id' => $lugarId,
            'nombre' => $nombreRegistro,
            'descripcion' => json_encode($reportData, JSON_UNESCAPED_UNICODE),
            'estado' => 'activo',
        ]);

        SSTNotificationMailService::enviarNotificacionAdmin([
            'tipo_evento' => "{$this->nombrePrefix()}: {$tipo}",
            'categoria' => $this->categoria(),
            'afectado' => $persona,
            'lugar' => $lugar,
            'fecha' => $reportData['fecha_hora'],
            'gravedad' => $reportData['gravedad'],
            'descripcion' => $reportData['descripcion'],
        ]);

        if ($esAdminAutor && $request->input('redirect_to') === 'admin_respuesta_eventos') {
            $tabSlug = $request->input('tab_slug');

            return redirect()->route('SST.admin.informacion_basica.respuesta_eventos.index', $tabSlug ? ['tab' => $tabSlug] : [])
                ->with('success', "¡Reporte de {$this->successLabel()} registrado con éxito! Se guardaron ".count($evidenciasUrls).' imagen(es) de evidencia.');
        }

        return redirect()->route($this->indexRoute())
            ->with('success', "¡Reporte de {$this->successLabel()} registrado con éxito! Se guardaron ".count($evidenciasUrls).' imagen(es) de evidencia.');
    }

    public function update(Request $request, $id)
    {
        $evento = RespuestaEvento::findOrFail($id);
        if (! $this->matchesCategory($evento)) {
            abort(404);
        }
        Gate::authorize('update', $evento);

        $validated = $this->validateReport($request);

        $existingData = json_decode($evento->descripcion, true);
        $existingEvidencias = [];
        if (is_array($existingData)) {
            if (! empty($existingData['evidencias']) && is_array($existingData['evidencias'])) {
                $existingEvidencias = $existingData['evidencias'];
            } elseif (! empty($existingData['evidencia'])) {
                $existingEvidencias = [$existingData['evidencia']];
            }
        }

        $evidenciasUrls = ReporteEventoService::procesarEvidencias($request, $existingEvidencias, true);

        $reportData = $this->buildReportData($validated);
        $reportData['evidencia'] = $evidenciasUrls[0] ?? null;
        $reportData['evidencias'] = $evidenciasUrls;
        $reportData = ReporteEventoService::mergeWithExistingMetadata($reportData, is_array($existingData) ? $existingData : null);

        $tipo = $reportData[$this->tipoField()];
        $persona = $reportData['persona_afectada'];
        $lugar = $reportData['lugar_formacion'];

        $nombreRegistro = $this->categoria() === 'tipo_emergencia'
            ? "{$this->nombrePrefix()}: {$tipo} - {$lugar} ({$persona})"
            : "{$this->nombrePrefix()}: {$tipo} ({$persona})";

        $idTipoEvento = TipoEvento::whereRaw('LOWER(tipo_categoria) = ?', [strtolower($this->categoria())])
            ->where('nombre', $tipo)
            ->value('id_tipo_evento');
        $lugarId = ! empty($lugar)
            ? LugarFormacion::where('name', $lugar)->value('id')
            : null;

        $evento->update([
            'id_tipo_evento' => $idTipoEvento ?? $evento->id_tipo_evento,
            'lugar_id' => $lugarId ?? $evento->lugar_id,
            'nombre' => $nombreRegistro,
            'descripcion' => json_encode($reportData, JSON_UNESCAPED_UNICODE),
        ]);

        ReporteEventoService::eliminarArchivosEvidencias(array_diff($existingEvidencias, $evidenciasUrls));

        return redirect()->route($this->indexRoute())
            ->with('success', "¡Reporte de {$this->successLabel()} actualizado correctamente!");
    }

    public function destroy($id)
    {
        $evento = RespuestaEvento::findOrFail($id);
        if (! $this->matchesCategory($evento)) {
            abort(404);
        }
        Gate::authorize('delete', $evento);

        ReporteEventoService::eliminarEvidenciasFisicas($evento);
        $evento->delete();

        return redirect()->route($this->indexRoute())
            ->with('success', "¡Reporte de {$this->successLabel()} eliminado correctamente!");
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateReport(Request $request): array
    {
        $rules = [
            $this->tipoField() => $this->tipoFieldRules(),
            'fecha_hora' => 'nullable|string|max:40',
            'lugar_formacion' => 'nullable|string|max:150',
            'persona_afectada' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'personas_involucradas' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s,]+$/u'],
            'instructor_responsable' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'descripcion' => 'nullable|string|max:1000',
            'evidencias' => 'nullable|array|max:3',
            'evidencias.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
            'evidencia' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:10240',
        ];

        if ($this->isPriorityBased()) {
            $rules['prioridad'] = 'nullable|string|max:50';
        } else {
            $rules['gravedad'] = 'nullable|string|max:50';
        }

        if ($this->hasLugarEspecifico()) {
            $rules['lugar_especifico'] = 'nullable|string|max:255';
        }

        return $request->validate($rules, [
            $this->tipoField().'.required' => 'Debe seleccionar el tipo de evento.',
            'persona_afectada.regex' => 'El nombre de la persona afectada solo debe contener letras y espacios.',
            'personas_involucradas.regex' => 'Las personas involucradas solo deben contener letras, espacios y comas.',
            'instructor_responsable.regex' => 'El nombre del instructor responsable solo debe contener letras y espacios.',
            'evidencias.array' => 'Las evidencias deben enviarse como una lista de archivos.',
            'evidencias.max' => 'Solo puedes subir un máximo de 3 archivos de evidencia.',
            'evidencias.*.file' => 'Cada evidencia debe ser un archivo válido.',
            'evidencias.*.mimes' => 'Formato no permitido. Solo se permiten imágenes (JPG, JPEG, PNG, WEBP) o archivos PDF.',
            'evidencias.*.max' => 'Cada archivo de evidencia no debe superar los 10 MB.',
            'evidencia.file' => 'La evidencia debe ser un archivo válido.',
            'evidencia.mimes' => 'Formato no permitido. Solo se permiten imágenes (JPG, JPEG, PNG, WEBP) o archivos PDF.',
            'evidencia.max' => 'El archivo de evidencia no debe superar los 10 MB.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function buildReportData(array $validated): array
    {
        $tipoField = $this->tipoField();
        $tipo = ! empty($validated[$tipoField]) ? $validated[$tipoField] : $this->defaultTipoLabel();
        $personas = ! empty($validated['personas_involucradas']) ? $validated['personas_involucradas'] : '';
        $personaAfectada = ! empty($validated['persona_afectada'])
            ? $validated['persona_afectada']
            : ($personas !== '' ? $personas : $this->defaultPersonaLabel());
        $lugar = ! empty($validated['lugar_formacion']) ? $validated['lugar_formacion'] : 'Instalaciones del Centro';
        $fecha = ! empty($validated['fecha_hora']) ? $validated['fecha_hora'] : now('America/Bogota')->format('Y-m-d H:i');
        $desc = ! empty($validated['descripcion']) ? $validated['descripcion'] : 'Sin observaciones adicionales.';

        $data = [
            $tipoField => $tipo,
            'fecha_hora' => $fecha,
            'lugar_formacion' => $lugar,
            'persona_afectada' => $personaAfectada,
            'personas_involucradas' => $personas,
            'instructor_responsable' => $validated['instructor_responsable'] ?? '',
            'descripcion' => $desc,
        ];

        if (in_array($this->categoria(), ['acto_inseguro', 'condicion_insegura', 'tipo_emergencia'], true)) {
            $data['tipo_suceso'] = $this->nombrePrefix();
        }

        if ($this->hasLugarEspecifico()) {
            $data['lugar_especifico'] = $validated['lugar_especifico'] ?? '';
        }

        if ($this->isPriorityBased()) {
            $prioridad = ! empty($validated['prioridad']) ? $validated['prioridad'] : 'Media';
            $data['prioridad'] = $prioridad;
            $data['gravedad'] = $prioridad;
        } else {
            $data['gravedad'] = ! empty($validated['gravedad']) ? $validated['gravedad'] : 'Leve';
        }

        return $data;
    }
}
