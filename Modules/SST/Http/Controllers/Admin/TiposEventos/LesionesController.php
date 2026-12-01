<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class LesionesController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'lesion';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Lesiones';
    }

    protected function viewVar(): string
    {
        return 'lesiones';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.lesiones.index';
    }

    protected function labelSingular(): string
    {
        return 'Tipo de Lesión';
    }
}
