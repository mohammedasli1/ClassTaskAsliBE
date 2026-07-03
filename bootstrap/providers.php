<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    \Modules\EmployeeManagement\app\Providers\EmployeeManagementServiceProvider::class,
];
