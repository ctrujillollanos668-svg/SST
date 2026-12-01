<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class RiesgosController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'riesgo';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Riesgos';
    }

    protected function viewVar(): string
    {
        return 'riesgos';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.riesgos.index';
    }

    protected function labelSingular(): string
    {
        return 'Factor de Riesgo';
    }
}
