<?php

namespace Modules\SST\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Modules\SST\Entities\RespuestaEvento;

class ReporteEventoService
{
    public const UPLOAD_DIR = 'uploads/evidencias_sst';

    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

    /**
     * Filtra la colección de reportes para mostrar al aprendiz solo los propios (los admins ven todos).
     */
    public static function filtrarPorPermisoUsuario(Collection $reportes, ?User $user): Collection
    {
        if (! $user) {
            return collect();
        }

        if ($user->hasSuperAdmin() || ($user->roles && $user->roles->contains('slug', 'sst.admin'))) {
            return $reportes;
        }

        $userEmails = array_filter([
            $user->email ?? null,
            $user->person->email ?? null,
        ]);

        return $reportes->filter(function ($reporte) use ($user, $userEmails) {
            $data = json_decode($reporte->descripcion, true);
            if (! is_array($data)) {
                return false;
            }

            if (isset($data['reportado_por_id']) && (int) $data['reportado_por_id'] === (int) $user->id) {
                return true;
            }

            if (($data['reportado_por_rol'] ?? null) === 'Administrador SST') {
                return true;
            }

            if (! empty($data['reportado_por_email'])) {
                foreach ($userEmails as $email) {
                    if (strcasecmp((string) $data['reportado_por_email'], (string) $email) === 0) {
                        return true;
                    }
                }
            }

            return false;
        })->values();
    }

    /**
     * Procesa la subida de hasta 3 evidencias nuevas manteniendo o limpiando las conservadas de forma segura.
     *
     * @param  array<int, string>  $existingEvidencias
     * @return array<int, string>
     */
    public static function procesarEvidencias(Request $request, array $existingEvidencias = [], bool $isUpdate = false): array
    {
        $evidenciasUrls = [];

        if ($isUpdate) {
            $fotosConservadas = $request->input('fotos_conservadas', null);
            if ($request->has('fotos_conservadas')) {
                $solicitadas = is_array($fotosConservadas) ? $fotosConservadas : [];
                // Solo aceptar URLs que ya pertenecían exactamente a este registro
                $evidenciasUrls = array_values(array_intersect($existingEvidencias, $solicitadas));
            } else {
                $evidenciasUrls = $existingEvidencias;
            }
        }

        $destination = public_path(self::UPLOAD_DIR);
        if (! file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        if ($request->hasFile('evidencias')) {
            $cuposDisponibles = max(0, 3 - count($evidenciasUrls));
            $filesToAdd = array_slice($request->file('evidencias'), 0, $cuposDisponibles);
            foreach ($filesToAdd as $file) {
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
                    if (! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                        $ext = 'jpg';
                    }
                    $filename = time().'_'.uniqid('', true).'.'.$ext;
                    $file->move($destination, $filename);
                    $evidenciasUrls[] = asset(self::UPLOAD_DIR.'/'.$filename);
                }
            }
        } elseif ($request->hasFile('evidencia') && count($evidenciasUrls) < 3) {
            $file = $request->file('evidencia');
            if ($file && $file->isValid()) {
                $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
                if (! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                    $ext = 'jpg';
                }
                $filename = time().'_'.uniqid('', true).'.'.$ext;
                $file->move($destination, $filename);
                $evidenciasUrls[] = asset(self::UPLOAD_DIR.'/'.$filename);
            }
        }

        return array_slice($evidenciasUrls, 0, 3);
    }

    /**
     * Conserva seguimientos y metadatos de autoría que no deben perderse al actualizar un evento.
     *
     * @param  array<string, mixed>  $newReportData
     * @param  array<string, mixed>|null  $existingData
     * @return array<string, mixed>
     */
    public static function mergeWithExistingMetadata(array $newReportData, ?array $existingData): array
    {
        $existingData = is_array($existingData) ? $existingData : [];

        foreach (['reportado_por_id', 'reportado_por_email', 'reportado_por_nombre', 'reportado_por_rol', 'seguimientos', 'respuesta_admin', 'estado_caso'] as $key) {
            if (array_key_exists($key, $existingData)) {
                $newReportData[$key] = $existingData[$key];
            }
        }

        if (empty($newReportData['reportado_por_id']) && Auth::check()) {
            $newReportData['reportado_por_id'] = Auth::id();
        }

        return $newReportData;
    }

    /**
     * Elimina físicamente solo archivos ubicados dentro de public/uploads/evidencias_sst (protección contra path traversal).
     */
    public static function eliminarEvidenciasFisicas(RespuestaEvento $evento): void
    {
        $data = json_decode($evento->descripcion, true);
        if (! is_array($data)) {
            return;
        }

        $filesToDelete = [];
        if (! empty($data['evidencias']) && is_array($data['evidencias'])) {
            $filesToDelete = $data['evidencias'];
        } elseif (! empty($data['evidencia'])) {
            $filesToDelete = [$data['evidencia']];
        }

        self::eliminarArchivosEvidencias($filesToDelete);
    }

    /**
     * Elimina las evidencias retiradas solo despues de guardar los cambios del reporte.
     *
     * @param  array<int, string>  $urls
     */
    public static function eliminarArchivosEvidencias(array $urls): void
    {
        $baseDir = realpath(public_path(self::UPLOAD_DIR));
        if (! $baseDir) {
            return;
        }

        foreach ($urls as $url) {
            if (! is_string($url) || ! str_contains($url, self::UPLOAD_DIR.'/')) {
                continue;
            }
            $filename = basename(parse_url($url, PHP_URL_PATH) ?: '');
            if ($filename === '' || $filename === '.' || $filename === '..') {
                continue;
            }
            $targetPath = realpath($baseDir.DIRECTORY_SEPARATOR.$filename);
            if ($targetPath && str_starts_with($targetPath, $baseDir.DIRECTORY_SEPARATOR) && is_file($targetPath)) {
                @unlink($targetPath);
            }
        }
    }
}
