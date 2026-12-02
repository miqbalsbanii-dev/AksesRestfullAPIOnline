<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'Kitchen-Synch RESTful API — Modul 11 (Auth & User)',
        'framework' => 'Laravel '.app()->version(),
        'api_base_url' => url('/api'),
        'endpoints' => [
            'GET /api/login?email=...&password=...',
            'GET /api/users',
            'GET /api/users/{id}',
            'POST /api/users',
            'PUT /api/users',
            'DELETE /api/users/{id}',
        ],
        'error' => false,
    ]);
});
