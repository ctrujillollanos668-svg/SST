<?php

namespace Modules\SST\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\SST\Services\SSTNotificationBellService;

class SSTNotificationController extends Controller
{
    /**
     * Retorna en JSON el resumen actualizado de notificaciones pendientes para el Administrador SST.
     */
    public function adminSummary(): JsonResponse
    {
        return response()->json(SSTNotificationBellService::getAdminNotifications());
    }

    /**
     * Retorna en JSON el resumen actualizado de notificaciones pendientes para el Aprendiz SST.
     */
    public function aprendizSummary(): JsonResponse
    {
        return response()->json(SSTNotificationBellService::getAprendizNotifications());
    }
}
