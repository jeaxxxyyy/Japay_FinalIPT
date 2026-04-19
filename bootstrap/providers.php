<?php

use App\Providers\AppServiceProvider;
use Barryvdh\DomPDF\ServiceProvider as DomPDFServiceProvider;
use Inertia\ServiceProvider as InertiaServiceProvider;

return [
    AppServiceProvider::class,
    DomPDFServiceProvider::class,
    InertiaServiceProvider::class,
];
