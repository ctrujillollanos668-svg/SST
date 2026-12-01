<?php

namespace Modules\SST\Http\Controllers\Admin\ActividadesSST;

class SensibilizacionController extends BaseActividadSSTController
{
    protected function tipoActividad(): string
    {
        return 'Sensibilización';
    }

    protected function viewName(): string
    {
        return 'sst::admin.actividades_sst.Sensibilizacion';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.sensibilizacion.index';
    }

    protected function msgCreated(): string
    {
        return '¡Jornada de sensibilización programada con éxito!';
    }

    protected function msgUpdated(): string
    {
        return '¡Jornada de sensibilización actualizada correctamente!';
    }

    protected function msgDeleted(): string
    {
        return '¡La jornada de sensibilización fue eliminada correctamente!';
    }
}
