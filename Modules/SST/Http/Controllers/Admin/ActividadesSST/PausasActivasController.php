<?php

namespace Modules\SST\Http\Controllers\Admin\ActividadesSST;

class PausasActivasController extends BaseActividadSSTController
{
    protected function tipoActividad(): string
    {
        return 'Pausa Activa';
    }

    protected function viewName(): string
    {
        return 'sst::admin.actividades_sst.Pausas_activas';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.pausas_activas.index';
    }

    protected function msgCreated(): string
    {
        return '¡Pausa activa programada exitosamente!';
    }

    protected function msgUpdated(): string
    {
        return '¡Pausa activa actualizada correctamente!';
    }

    protected function msgDeleted(): string
    {
        return '¡Pausa activa eliminada correctamente!';
    }
}
