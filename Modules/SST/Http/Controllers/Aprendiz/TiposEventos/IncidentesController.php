<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

class IncidentesController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'incidente';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Incidentes';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.incidentes.index';
    }

    protected function listViewVar(): string
    {
        return 'incidentes';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoIncidentes';
    }

    protected function tipoField(): string
    {
        return 'tipo_incidente';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Incidente Laboral';
    }

    protected function nombrePrefix(): string
    {
        return 'Incidente';
    }

    protected function successLabel(): string
    {
        return 'incidente';
    }
}
