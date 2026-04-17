<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ActivityController;

/*
|--------------------------------------------------------------------------
| Rutas públicas (sin autenticación)
|--------------------------------------------------------------------------
*/

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Rutas protegidas (requieren token Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |-------------------------
    | Auth
    |-------------------------
    */
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me',      [AuthController::class, 'me']);

    /*
    |-------------------------
    | Campaigns
    |-------------------------
    */
    Route::get('/campaigns',            [CampaignController::class, 'index']);
    Route::post('/campaigns',           [CampaignController::class, 'store']);
    Route::get('/campaigns/{campaign}', [CampaignController::class, 'show']);
    Route::put('/campaigns/{campaign}', [CampaignController::class, 'update']);
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy']);

    // Cambiar estado
    Route::patch('/campaigns/{campaign}/status', [CampaignController::class, 'updateStatus']);

    /*
    |-------------------------
    | Tasks
    |-------------------------
    */
    Route::get('/campaigns/{campaign}/tasks', [TaskController::class, 'indexByCampaign']);
    Route::post('/campaigns/{campaign}/tasks', [TaskController::class, 'store']);

    Route::get('/tasks/{task}',    [TaskController::class, 'show']);
    Route::put('/tasks/{task}',    [TaskController::class, 'update']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

    /*
    |-------------------------
    | Contacts
    |-------------------------
    */
    Route::get('/contacts',          [ContactController::class, 'index']);
    Route::post('/contacts',         [ContactController::class, 'store']);
    Route::get('/contacts/{contact}', [ContactController::class, 'show']);
    Route::put('/contacts/{contact}', [ContactController::class, 'update']);
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy']);

    // Asociar / desasociar contacto a campaña
    Route::post('/campaigns/{campaign}/contacts/{contact}', [ContactController::class, 'link']);
    Route::delete('/campaigns/{campaign}/contacts/{contact}', [ContactController::class, 'unlink']);

    /*
    |-------------------------
    | Activity Log
    |-------------------------
    */
    Route::get('/activity', [ActivityController::class, 'index']);
    Route::get('/campaigns/{campaign}/activity', [ActivityController::class, 'byCampaign']);
});
