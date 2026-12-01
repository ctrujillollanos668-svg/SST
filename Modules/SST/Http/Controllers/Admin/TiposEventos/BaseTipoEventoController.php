<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

use App\Http\Controllers\Controller;
use Modules\SST\Entities\TipoEvento;
use Modules\SST\Http\Requests\StoreUpdateTipoEventoRequest;

abstract class BaseTipoEventoController extends Controller
{
    abstract protected function categoria(): string;

    abstract protected function viewName(): string;

    abstract protected function viewVar(): string;

    abstract protected function indexRoute(): string;

    abstract protected function labelSingular(): string;

    public function index()
    {
        $items = TipoEvento::where('tipo_categoria', $this->categoria())
            ->orderBy('id_tipo_evento', 'desc')
            ->paginate(10);

        return view($this->viewName(), [$this->viewVar() => $items]);
    }

    public function store(StoreUpdateTipoEventoRequest $request)
    {
        $validated = $request->validated();
        $validated['tipo_categoria'] = $this->categoria();
        $validated['estado'] = $validated['estado'] ?? 'activo';
        $validated['notificaciones'] = $request->boolean('notificaciones');

        TipoEvento::create($validated);

        return redirect()->route($this->indexRoute())
            ->with('success', $this->labelSingular().' registrado correctamente.');
    }

    public function update(StoreUpdateTipoEventoRequest $request, $id)
    {
        $item = TipoEvento::where('tipo_categoria', $this->categoria())->findOrFail($id);

        $validated = $request->validated();
        $validated['notificaciones'] = $request->boolean('notificaciones');

        $item->update($validated);

        return redirect()->route($this->indexRoute())
            ->with('success', $this->labelSingular().' actualizado correctamente.');
    }

    public function destroy($id)
    {
        $item = TipoEvento::where('tipo_categoria', $this->categoria())->findOrFail($id);
        $item->delete();

        return redirect()->route($this->indexRoute())
            ->with('success', $this->labelSingular().' eliminado correctamente.');
    }
}
