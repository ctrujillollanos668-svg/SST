<?php

namespace Modules\SST\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\RespuestaEvento;
use Modules\SST\Policies\InspeccionPolicy;
use Modules\SST\Policies\RespuestaEventoPolicy;
use Nwidart\Modules\Support\ModuleServiceProvider;

class SSTServiceProvider extends ModuleServiceProvider
{
    /**
     * The name of the module.
     */
    protected string $name = 'SST';

    /**
     * The lowercase version of the module name.
     */
    protected string $nameLower = 'sst';

    /**
     * Provider classes to register.
     *
     * @var string[]
     */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        parent::boot();

        Gate::policy(InspeccionSST::class, InspeccionPolicy::class);
        Gate::policy(RespuestaEvento::class, RespuestaEventoPolicy::class);

        // Aplicar la vista de paginación SST únicamente al renderizar vistas de este módulo
        // para no alterar la paginación global de otros módulos del ERP.
        View::composer('sst::*', function () {
            Paginator::defaultView('sst::components.pagination');
        });
    }
}
