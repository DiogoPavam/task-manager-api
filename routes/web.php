<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; //Importa a classe HomeController para que possamos utilizá-la na rota

Route::get('/', [HomeController::class, 'index']);
