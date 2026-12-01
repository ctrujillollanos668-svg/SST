<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class CondicionesInsegurasController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'condicion_insegura';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Condiciones_inseguras';
    }

    protected function viewVar(): string
    {
        return 'condiciones';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.condiciones_inseguras.index';
    }

    protected function labelSingular(): string
    {
        return 'Condición Insegura';
    }
}
