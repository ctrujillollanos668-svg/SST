<?php

namespace Modules\SST\Services;

use Illuminate\Support\Facades\Storage;

class Base64ImageHelper
{
    private const MAX_BYTES = 5 * 1024 * 1024; // 5 MB

    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Decodifica de forma segura una lista de imágenes en base64 o URLs ya almacenadas.
     * Valida MIME real con getimagesizefromstring() y tamaño máximo.
     *
     * @param  array<int, string>  $items
     * @return array<int, string>
     */
    public static function storeSafeList(array $items, string $directory = 'inspecciones', int $limit = 3): array
    {
        $stored = [];

        foreach (array_slice($items, 0, $limit) as $item) {
            if (! is_string($item)) {
                continue;
            }

            if (str_starts_with($item, 'data:image/')) {
                $parts = explode(',', $item, 2);
                if (count($parts) !== 2 || empty($parts[1])) {
                    continue;
                }

                $decoded = base64_decode($parts[1], true);
                if ($decoded === false || strlen($decoded) > self::MAX_BYTES) {
                    continue;
                }

                $imageInfo = @getimagesizefromstring($decoded);
                if ($imageInfo === false || empty($imageInfo['mime']) || ! isset(self::ALLOWED_MIMES[$imageInfo['mime']])) {
                    continue;
                }

                $ext = self::ALLOWED_MIMES[$imageInfo['mime']];
                $filename = $directory.'/insp_'.uniqid('', true).'.'.$ext;
                Storage::disk('public')->put($filename, $decoded);
                $stored[] = asset('storage/'.$filename);
            } elseif (filter_var($item, FILTER_VALIDATE_URL)) {
                // Solo conservar URLs locales válidas de evidencias ya guardadas en el dominio/storage
                if (str_contains($item, '/storage/'.$directory.'/')) {
                    $stored[] = $item;
                }
            }
        }

        return $stored;
    }
}
