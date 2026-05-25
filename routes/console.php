<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('gmc:refresh', function (): int {
    if (app()->environment('production')) {
        $this->error('gmc:refresh está deshabilitado en production (borra toda la base de datos).');

        return 1;
    }

    if (! filter_var(env('GMC_SEED_DEMO_ENABLED', false), FILTER_VALIDATE_BOOL)) {
        $this->error('Activa GMC_SEED_DEMO_ENABLED=true y define GMC_SEED_DEMO_PASSWORD en .env para usar gmc:refresh.');

        return 1;
    }

    $this->info('Migraciones desde cero + datos de demostración (GmcMotorsSeeder)…');
    $this->call('migrate:fresh', [
        '--force' => true,
        '--seed' => true,
        '--no-interaction' => true,
    ]);
    $this->info('Listo. Usuarios demo: admin@gmcmotors.pe / vendor@gmcmotors.pe (contraseña: GMC_SEED_DEMO_PASSWORD).');

    return 0;
})->purpose('Solo desarrollo: migrate:fresh --seed con datos demo (requiere GMC_SEED_DEMO_ENABLED).');
