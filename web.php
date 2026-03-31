<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::resource('appointments', AppointmentController::class)->except(['show', 'edit', 'update']);