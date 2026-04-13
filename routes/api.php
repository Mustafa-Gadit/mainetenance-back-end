<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\UnitTypeController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\Api\MaintenanceScheduleController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\MaintenanceChargeController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('properties', PropertyController::class);
    Route::apiResource('blocks', BlockController::class);
    Route::apiResource('floors', FloorController::class);
    Route::apiResource('unit-types', UnitTypeController::class);
    Route::post('units/{unit}/assign-user', [UnitController::class, 'assignUser']);
    Route::apiResource('units', UnitController::class);
    Route::apiResource('employee-profiles', EmployeeProfileController::class);
    
    Route::post('facilities/{facility}/attach-to-property', [FacilityController::class, 'attachToProperty']);
    Route::post('facilities/{facility}/detach-from-property', [FacilityController::class, 'detachFromProperty']);
    Route::apiResource('facilities', FacilityController::class);
    
    Route::apiResource('assets', AssetController::class);

    Route::apiResource('ticket-categories', TicketCategoryController::class);
    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign']);
    Route::patch('tickets/{ticket}/status', [TicketController::class, 'updateStatus']);
    Route::apiResource('tickets', TicketController::class);

    Route::post('work-orders/{work_order}/start', [WorkOrderController::class, 'start']);
    Route::post('work-orders/{work_order}/complete', [WorkOrderController::class, 'complete']);
    Route::post('work-orders/{work_order}/logs', [WorkOrderController::class, 'logStatus']);
    Route::apiResource('work-orders', WorkOrderController::class);

    Route::apiResource('maintenance-schedules', MaintenanceScheduleController::class);
    Route::apiResource('expenses', ExpenseController::class);
    Route::apiResource('maintenance-charges', MaintenanceChargeController::class);
    Route::apiResource('payments', PaymentController::class);
});
