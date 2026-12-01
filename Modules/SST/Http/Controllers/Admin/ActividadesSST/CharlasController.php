<?php

namespace Modules\SST\Http\Controllers\Admin\ActividadesSST;

class CharlasController extends BaseActividadSSTController
{
    protected function tipoActividad(): string
    {
        return 'Charla';
    }

    protected function viewName(): string
    {
        return 'sst::admin.actividades_sst.Charlas';
    }

    protected function indexRoute(): string
    {
        return 'SST.admin.charlas.index';
    }

    protected function msgCreated(): string
    {
        return '¡Charla de seguridad programada exitosamente!';
    }

    protected function msgUpdated(): string
    {
        return '¡Charla de seguridad actualizada correctamente!';
    }

    protected function msgDeleted(): string
    {
        return '¡La charla fue eliminada satisfactoriamente!';
    }
}
