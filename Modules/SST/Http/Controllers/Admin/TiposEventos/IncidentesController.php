<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class IncidentesController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'incidente';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Incidentes';
    }

    protected function viewVar(): string
    {
        return 'incidentes';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.incidentes.index';
    }

    protected function labelSingular(): string
    {
        return 'Tipo de Incidente';
    }
}
