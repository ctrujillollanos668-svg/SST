<?php

namespace Modules\SST\Http\Controllers\Aprendiz;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\SST\Services\DashboardStatsService;

class AprendizController extends Controller
{
    public function __construct(private readonly DashboardStatsService $statsService) {}

    /**
     * Dashboard / Panel del Aprendiz SST con Indicadores y Gráficas de Gestión
     */
    public function dashboard(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login', ['redirect' => route('SST.aprendiz.dashboard')]);
        }

        /** @var User $user */
        $user = Auth::user();

        $hasAccess = $user->hasSuperAdmin() || ($user->roles && (
            $user->roles->contains('slug', 'sst.aprendiz') ||
            $user->roles->contains('slug', 'sst.funcionario') ||
            $user->roles->contains('slug', 'sst.admin')
        ));

        if (! $hasAccess) {
            abort(403, 'Acceso denegado: No tienes permisos de Aprendiz en el módulo SST.');
        }

        $periodo = (string) $request->query('periodo', 'todo');
        if (! in_array($periodo, ['todo', 'dia', 'semana', 'mes', 'anio'], true)) {
            $periodo = 'todo';
        }

        $stats = $this->statsService->getDashboardStats($periodo);

        if ($request->wantsJson() || $request->query('ajax') === '1') {
            return response()->json(array_merge($stats, ['periodoActivo' => $periodo]));
        }

        return view('sst::aprendiz.dashboard', array_merge($stats, ['periodoActivo' => $periodo]));
    }
}
