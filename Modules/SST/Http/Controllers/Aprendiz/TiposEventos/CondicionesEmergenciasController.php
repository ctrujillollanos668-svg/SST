<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

class CondicionesEmergenciasController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'tipo_emergencia';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Condiciones_emergencias';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.tipos_emergencias.index';
    }

    protected function listViewVar(): string
    {
        return 'emergencias';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoEmergencias';
    }

    protected function tipoField(): string
    {
        return 'tipo_emergencia';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Emergencia General';
    }

    protected function nombrePrefix(): string
    {
        return 'Condición de Emergencia';
    }

    protected function successLabel(): string
    {
        return 'condición de emergencia';
    }

    protected function isPriorityBased(): bool
    {
        return true;
    }

    protected function defaultPersonaLabel(): string
    {
        return 'Personal Afectado';
    }
}
