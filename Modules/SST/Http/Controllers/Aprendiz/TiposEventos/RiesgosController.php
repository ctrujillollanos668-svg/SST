<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

class RiesgosController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'riesgo';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Riesgos';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.riesgos.index';
    }

    protected function listViewVar(): string
    {
        return 'riesgos';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoRiesgos';
    }

    protected function tipoField(): string
    {
        return 'tipo_riesgo';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Factor de Riesgo';
    }

    protected function nombrePrefix(): string
    {
        return 'Riesgo';
    }

    protected function successLabel(): string
    {
        return 'riesgo';
    }
}
