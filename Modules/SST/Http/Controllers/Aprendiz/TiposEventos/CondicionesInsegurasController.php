<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

class CondicionesInsegurasController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'condicion_insegura';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Condiciones_inseguras';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.condiciones_inseguras.index';
    }

    protected function listViewVar(): string
    {
        return 'condicionesInseguras';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoCondiciones';
    }

    protected function tipoField(): string
    {
        return 'tipo_condicion';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Condición Insegura General';
    }

    protected function nombrePrefix(): string
    {
        return 'Condición Insegura';
    }

    protected function successLabel(): string
    {
        return 'condición insegura';
    }

    protected function hasLugarEspecifico(): bool
    {
        return true;
    }

    protected function defaultPersonaLabel(): string
    {
        return 'Personal Expuesto';
    }
}
