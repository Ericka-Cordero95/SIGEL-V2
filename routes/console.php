
<?php

use App\Events\RevisionPrestamosSolicitada;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Programar la revisión diaria de préstamos vencidos.
Schedule::call(function () {
    RevisionPrestamosSolicitada::dispatch();
})
    ->name('revision-prestamos-vencidos')
    ->dailyAt('08:00')
    ->timezone('America/Costa_Rica');
