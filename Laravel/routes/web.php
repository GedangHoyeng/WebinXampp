<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

route::get("/", [ProdukController::class, 'index'])->name('index.index');
