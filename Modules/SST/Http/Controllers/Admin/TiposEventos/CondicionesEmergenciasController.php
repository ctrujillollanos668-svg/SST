<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class CondicionesEmergenciasController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'tipo_emergencia';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Condiciones_emergencias';
    }

    protected function viewVar(): string
    {
        return 'emergencias';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.tipos_emergencias.index';
    }

    protected function labelSingular(): string
    {
        return 'Condición de Emergencia';
    }
}
