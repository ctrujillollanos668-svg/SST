<?php

namespace Modules\SST\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SSTController extends Controller
{
    /**
     * Página de Bienvenida / Landing SST
     */
    public function welcome()
    {
        return view('sst::welcome');
    }

    /**
     * Entrada inteligente: redirige al Dashboard según el Rol del usuario
     */
    public function dashboard()
    {
        if (! Auth::check()) {
            return redirect()->route('login', ['redirect' => route('SST.dashboard')]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (($user->roles && $user->roles->contains('slug', 'sst.admin')) || $user->hasSuperAdmin()) {
            return redirect()->route('SST.admin.dashboard');
        }

        if ($user->roles && ($user->roles->contains('slug', 'sst.aprendiz') || $user->roles->contains('slug', 'sst.funcionario'))) {
            return redirect()->route('SST.aprendiz.dashboard');
        }

        abort(403, 'Acceso denegado: Tu usuario no tiene roles asignados en el módulo SST.');
    }
}
