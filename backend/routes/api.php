<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SubmissionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api')->group(function () {
    // Form routes (use id params to avoid implicit Eloquent binding so fallback storage works)
    Route::get('forms', [FormController::class, 'index']);
    Route::post('forms', [FormController::class, 'store']);
    Route::get('forms/{formId}', [FormController::class, 'show']);
    Route::put('forms/{formId}', [FormController::class, 'update']);
    Route::delete('forms/{formId}', [FormController::class, 'destroy']);

    // Submission routes (use id params to avoid implicit Eloquent binding)
    Route::get('forms/{formId}/submissions', [SubmissionController::class, 'index']);
    Route::post('forms/{formId}/submissions', [SubmissionController::class, 'store']);
    Route::get('forms/{formId}/submissions/{submissionId}', [SubmissionController::class, 'show']);
});