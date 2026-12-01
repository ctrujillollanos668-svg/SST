<?php

namespace Modules\SST\Http\Controllers\Admin\TiposEventos;

class ActosInsegurosController extends BaseTipoEventoController
{
    protected function categoria(): string
    {
        return 'acto_inseguro';
    }

    protected function viewName(): string
    {
        return 'sst::admin.tipos_eventos.Actos_inseguros';
    }

    protected function viewVar(): string
    {
        return 'actos';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.tipos_eventos.actos_inseguros.index';
    }

    protected function labelSingular(): string
    {
        return 'Acto Inseguro';
    }
}
