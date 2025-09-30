<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Form Builder API',
        'documentation' => '/api',
        'version' => '1.0'
    ]);
});

Route::get('/api', function () {
    return response()->json([
        'version' => '1.0',
        'endpoints' => [
            'GET /api/forms' => 'List all forms',
            'POST /api/forms' => 'Create a new form',
            'GET /api/forms/{id}' => 'Get a specific form',
            'PUT /api/forms/{id}' => 'Update a form',
            'DELETE /api/forms/{id}' => 'Delete a form',
            'GET /api/forms/{form}/submissions' => 'List form submissions',
            'POST /api/forms/{form}/submissions' => 'Create a submission',
            'GET /api/forms/{form}/submissions/{submission}' => 'Get a specific submission'
        ]
    ]);
});