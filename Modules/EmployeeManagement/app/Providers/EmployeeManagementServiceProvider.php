<?php

namespace Modules\EmployeeManagement\app\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class EmployeeManagementServiceProvider extends ServiceProvider
{
    /**
     * Register the repository binding:
     * Interface → concrete implementation (Repository Pattern / DI).
     */
    public function register()
    {
        $this->app->bind(
            \Modules\EmployeeManagement\app\Repositories\EmployeeRepositoryInterface::class,
            \Modules\EmployeeManagement\app\Repositories\EmployeeRepository::class
        );
    }

    /**
     * Boot the module: register module API routes under the /api prefix.
     */
    public function boot()
    {
        // Load module routes under the built-in 'api' middleware group
        // so all routes resolve as /api/employees/...
        Route::middleware('api')
            ->prefix('api')
            ->group(__DIR__ . '/../../routes/api.php');
    }
}
