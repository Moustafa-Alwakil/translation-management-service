<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\TranslationKey\TranslationKeyController;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'throttle:60,1',
    'auth:sanctum',
])->group(function () {
    Route::apiResource('translation-keys', TranslationKeyController::class);
});
