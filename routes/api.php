<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ContactController;
use Illuminate\Support\Facades\Route;

Route::post('contacts/{id}/process-score', [ContactController::class, 'processScore'])
    ->whereNumber('id');

Route::apiResource('contacts', ContactController::class)
    ->parameters(['contacts' => 'id'])
    ->whereNumber('id');
