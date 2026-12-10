<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SST\Entities\TipoEvento;
use Modules\SST\Http\Requests\StoreUpdateTipoEventoRequest;

class TiposEventosController extends Controller
{
    public const CATEGORIAS = [
        'accidente' => 'Accidente',
        'incidente' => 'Incidente',
        'riesgo' => 'Riesgo',
        'acto_inseguro' => 'Acto Inseguro',
        'condicion_insegura' => 'Condición Insegura',
        'lesion' => 'Lesión',
        'tipo_emergencia' => 'Condición de Emergencia',
    ];

    public function index(Request $request)
    {
        $itemsPorCategoria = [];
        foreach (array_keys(self::CATEGORIAS) as $slug) {
            $itemsPorCategoria[$slug] = TipoEvento::where('tipo_categoria', $slug)
                ->orderBy('id_tipo_evento', 'desc')
                ->paginate(10, ['*'], "page_{$slug}")
                ->appends(['categoria' => $slug]);
        }

        $categoriaSolicitada = (string) $request->query('categoria', session('categoria_activa', 'accidente'));
        $categoriaActiva = array_key_exists($categoriaSolicitada, self::CATEGORIAS)
            ? $categoriaSolicitada
            : 'accidente';

        return view('sst::admin.tipos_eventos.Index', [
            'itemsPorCategoria' => $itemsPorCategoria,
            'categoriaActiva' => $categoriaActiva,
        ]);
    }

    public function store(StoreUpdateTipoEventoRequest $request)
    {
        $validated = $request->validated();
        $validated['estado'] = $validated['estado'] ?? 'activo';
        $validated['notificaciones'] = $request->boolean('notificaciones');

        TipoEvento::create($validated);

        $etiqueta = self::CATEGORIAS[$validated['tipo_categoria']] ?? 'Tipo de Evento';

        return redirect()
            ->route('SST.admin.tipos_eventos.index', ['categoria' => $validated['tipo_categoria']])
            ->with('categoria_activa', $validated['tipo_categoria'])
            ->with('success', "Tipo de {$etiqueta} registrado correctamente.");
    }

    public function update(StoreUpdateTipoEventoRequest $request, $id)
    {
        $item = TipoEvento::findOrFail($id);

        $validated = $request->validated();
        $validated['estado'] = $validated['estado'] ?? $item->estado;
        $validated['notificaciones'] = $request->boolean('notificaciones');

        $item->update($validated);

        $etiqueta = self::CATEGORIAS[$validated['tipo_categoria']] ?? 'Tipo de Evento';

        return redirect()
            ->route('SST.admin.tipos_eventos.index', ['categoria' => $validated['tipo_categoria']])
            ->with('categoria_activa', $validated['tipo_categoria'])
            ->with('success', "Tipo de {$etiqueta} actualizado correctamente.");
    }

    public function destroy($id)
    {
        $item = TipoEvento::findOrFail($id);
        $categoria = $item->tipo_categoria;
        $etiqueta = self::CATEGORIAS[$categoria] ?? 'Tipo de Evento';

        $item->delete();

        return redirect()
            ->route('SST.admin.tipos_eventos.index', ['categoria' => $categoria])
            ->with('categoria_activa', $categoria)
            ->with('success', "Tipo de {$etiqueta} eliminado correctamente.");
    }
}
