<?php

namespace Modules\SST\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Modules\SST\Services\DashboardStatsService;

class AdminController extends Controller
{
    public function __construct(private readonly DashboardStatsService $statsService) {}

    /**
     * Dashboard / Panel Principal del Administrador SST con Indicadores y Gráficas
     */
    public function dashboard()
    {
        if (! Auth::check()) {
            return redirect()->route('login', ['redirect' => route('SST.admin.dashboard')]);
        }

        /** @var User $user */
        $user = Auth::user();

        if ((! $user->roles || ! $user->roles->contains('slug', 'sst.admin')) && ! $user->hasSuperAdmin()) {
            abort(403, 'Acceso denegado: No tienes permisos de Administrador en el módulo SST.');
        }

        return view('sst::admin.dashboard', $this->statsService->getDashboardStats());
    }
}
