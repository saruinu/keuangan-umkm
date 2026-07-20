<?php

use Illuminate\Support\Facades\Route;
use App\Models\Akun;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/recalculate', function () {

    foreach (Akun::all() as $akun) {

        $akun->updateSaldo();

        echo $akun->kode_akun .
            ' = ' .
            $akun->fresh()->saldo .
            '<br>';
    }

});
