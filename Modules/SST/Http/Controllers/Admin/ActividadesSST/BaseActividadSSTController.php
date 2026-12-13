<?php

namespace Modules\SST\Http\Controllers\Admin\ActividadesSST;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SICA\Entities\Course;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\LugarFormacion;
use Modules\SST\Http\Requests\StoreUpdateActividadRequest;

abstract class BaseActividadSSTController extends Controller
{
    abstract protected function tipoActividad(): string;

    abstract protected function viewName(): string;

    abstract protected function indexRoute(): string;

    abstract protected function msgCreated(): string;

    abstract protected function msgUpdated(): string;

    abstract protected function msgDeleted(): string;

    public function index(Request $request)
    {
        ActividadSST::cancelarVencidas();

        $tipo = $this->tipoActividad();
        $query = ActividadSST::where('tipo_actividad', $tipo);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                    ->orWhere('lugar', 'like', "%{$search}%")
                    ->orWhere('instructor', 'like', "%{$search}%")
                    ->orWhere('ficha_programa', 'like', "%{$search}%");
            });
        }

        if ($request->filled('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        $actividades = $query->orderBy('fecha', 'desc')
            ->orderBy('hora_inicio', 'desc')
            ->paginate(10)
            ->withQueryString();

        $statsRows = ActividadSST::where('tipo_actividad', $tipo)
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $stats = [
            'total' => (int) $statsRows->sum(),
            'programadas' => (int) ($statsRows['Programada'] ?? 0),
            'realizadas' => (int) ($statsRows['Realizada'] ?? 0),
            'canceladas' => (int) ($statsRows['Cancelada'] ?? 0),
        ];

        $lugares = LugarFormacion::orderBy('nombre', 'asc')->get();
        $cursos = Course::with('program')->where('status', 'Activo')->orderBy('code', 'asc')->get();

        return view($this->viewName(), compact('actividades', 'stats', 'lugares', 'cursos'));
    }

    public function store(StoreUpdateActividadRequest $request)
    {
        $validated = $request->validated();
        $validated['tipo_actividad'] = $this->tipoActividad();
        $validated['estado'] = $validated['estado'] ?? 'Programada';
        $validated['numero_asistentes'] = $validated['numero_asistentes'] ?? 0;
        $validated['actividad_a_realizar'] = $validated['actividad_a_realizar'] ?? $validated['titulo'];

        ActividadSST::create($validated);

        return redirect()->route($this->indexRoute())
            ->with('success', $this->msgCreated());
    }

    public function update(StoreUpdateActividadRequest $request, $id)
    {
        $actividad = ActividadSST::where('tipo_actividad', $this->tipoActividad())->findOrFail($id);

        if ($actividad->estaBloqueadaPorTiempo()) {
            return redirect()->route($this->indexRoute())
                ->with('error', 'No se puede editar esta actividad porque faltan 2 horas o menos para su inicio (o ya pasó).');
        }

        $validated = $request->validated();
        if (empty($validated['actividad_a_realizar']) && ! empty($validated['titulo'])) {
            $validated['actividad_a_realizar'] = $validated['titulo'];
        }

        $actividad->update($validated);

        return redirect()->route($this->indexRoute())
            ->with('success', $this->msgUpdated());
    }

    public function destroy($id)
    {
        $actividad = ActividadSST::where('tipo_actividad', $this->tipoActividad())->findOrFail($id);

        if ($actividad->estaBloqueadaPorTiempo()) {
            return redirect()->route($this->indexRoute())
                ->with('error', 'No se puede eliminar esta actividad porque faltan 2 horas o menos para su inicio (o ya pasó).');
        }

        $actividad->delete();

        return redirect()->route($this->indexRoute())
            ->with('success', $this->msgDeleted());
    }
}
