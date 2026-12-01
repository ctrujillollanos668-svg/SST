<?php

namespace Modules\SST\Http\Controllers\Aprendiz\TiposEventos;

use Illuminate\Validation\Rule;

class AccidentesController extends BaseAprendizEventoController
{
    protected function categoria(): string
    {
        return 'accidente';
    }

    protected function viewName(): string
    {
        return 'sst::aprendiz.tipos_eventos.Accidentes';
    }

    protected function indexRoute(): string
    {
        return 'SST.aprendiz.tipos_eventos.accidentes.index';
    }

    protected function listViewVar(): string
    {
        return 'accidentes';
    }

    protected function catalogoViewVar(): string
    {
        return 'catalogoAccidentes';
    }

    protected function tipoField(): string
    {
        return 'tipo_accidente';
    }

    protected function defaultTipoLabel(): string
    {
        return 'Accidente Laboral';
    }

    protected function nombrePrefix(): string
    {
        return 'Accidente';
    }

    protected function successLabel(): string
    {
        return 'accidente';
    }

    protected function tipoFieldRules(): array
    {
        return [
            'required',
            'string',
            'max:100',
            Rule::exists('tipos_eventos', 'nombre')->where(function ($query) {
                $query->where('tipo_categoria', 'accidente')->where('estado', 'activo');
            }),
        ];
    }
}
