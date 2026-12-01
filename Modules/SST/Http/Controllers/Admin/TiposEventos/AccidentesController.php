<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class AccidentesController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'accidente';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Accidentes';
    }

    protected function viewVar(): string
    {
        return 'accidentes';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.accidentes.index';
    }

    protected function labelSingular(): string
    {
        return 'Tipo de Accidente';
    }
}
