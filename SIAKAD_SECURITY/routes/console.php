<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('siakad:info', function () {
    $this->info('SIAKAD SECURITY siap digunakan.');
})->purpose('Menampilkan status aplikasi SIAKAD');
