<?php

use App\Http\Controllers\Api\TicketIntakeController;
use Illuminate\Support\Facades\Route;

Route::post('/tickets/intake', TicketIntakeController::class);
