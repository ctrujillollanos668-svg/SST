<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

class LesionesController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'lesion';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Lesiones';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.lesiones.index';
    }

    protected function listViewVar(): string
    {
        return 'lesiones';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoLesiones';
    }

    protected function tipoField(): string
    {
        return 'tipo_lesion';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Lesión Física';
    }

    protected function nombrePrefix(): string
    {
        return 'Lesión';
    }

    protected function successLabel(): string
    {
        return 'lesión';
    }
}
