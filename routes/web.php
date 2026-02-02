<?php

use App\Http\Controllers\DosenController;

Route::get('/dosen', [DosenController::class, 'index']);