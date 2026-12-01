<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

class ActosInsegurosController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'acto_inseguro';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Actos_inseguros';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.actos_inseguros.index';
    }

    protected function listViewVar(): string
    {
        return 'actosInseguros';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoActos';
    }

    protected function tipoField(): string
    {
        return 'tipo_acto';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Acto Inseguro General';
    }

    protected function nombrePrefix(): string
    {
        return 'Acto Inseguro';
    }

    protected function successLabel(): string
    {
        return 'acto inseguro';
    }

    protected function hasLugarEspecifico(): bool
    {
        return true;
    }

    protected function defaultPersonaLabel(): string
    {
        return 'Persona Afectada';
    }
}
