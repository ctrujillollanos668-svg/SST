<?php

namespace Modules\SST\Http\Controllers\Aprendiz\ActividadesSST;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SICA\Entities\Course;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Http\Requests\StoreAsistenciaActividadRequest;
use Modules\SST\Services\SicaFichaService;

class CharlasController extends Controller
{
    public function index(Request $request)
    {
        $query = ActividadSST::where('tipo_actividad', 'Charla');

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

        $actividades = $query->orderBy('fecha', 'desc')->orderBy('hora_inicio', 'asc')->paginate(10)->withQueryString();

        $statsRows = ActividadSST::where('tipo_actividad', 'Charla')
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $stats = [
            'total' => (int) $statsRows->sum(),
            'programadas' => (int) ($statsRows['Programada'] ?? 0),
            'realizadas' => (int) ($statsRows['Realizada'] ?? 0),
        ];

        $cursos = Course::with('program')->where('status', 'Activo')->orderBy('code', 'asc')->get();

        return view('sst::aprendiz.actividades_sst.Charlas', compact('actividades', 'stats', 'cursos'));
    }

    public function asistencia(StoreAsistenciaActividadRequest $request, $id)
    {
        $actividad = ActividadSST::where('tipo_actividad', 'Charla')->findOrFail($id);

        $validated = $request->validated();
        $validated['numero_asistentes'] = ! empty($validated['numero_asistentes']) ? (int) $validated['numero_asistentes'] : 0;

        $actividad->update($validated);

        return redirect()->route('SST.aprendiz.actividades_sst.charlas.index')
            ->with('success', '¡Asistencia registrada exitosamente para la charla preventiva!');
    }

    public function getAprendicesPorFicha(Request $request)
    {
        $fichaParam = trim((string) $request->get('ficha', ''));
        if ($fichaParam === '') {
            return response()->json(['success' => false, 'message' => 'Ficha no especificada', 'aprendices' => []]);
        }

        $result = SicaFichaService::getAprendicesPorFicha($fichaParam);
        if (! $result) {
            return response()->json(['success' => false, 'message' => 'No se encontró la ficha en el sistema SICA', 'aprendices' => []]);
        }

        return response()->json(array_merge(['success' => true], $result));
    }
}
