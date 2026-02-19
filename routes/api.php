<?php

use Illuminate\Support\Facades\Route;
use App\Helpers\ApiResponse;

Route::get('/ping', function () {
    return ApiResponse::success(null, 'API funcionando');
});
