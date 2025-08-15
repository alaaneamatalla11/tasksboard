
<?php
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;





//Auth
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::put('update', [AuthController::class, 'updateUser']);
        Route::get('get-user', [AuthController::class, 'getUser']);
        Route::post('refresh', [AuthController::class, 'refresh']);

    });
});


Route::middleware('auth:api')->group(function () {
//users
Route::apiResource('users', UserController::class);
Route::get('/users/{id}/tasks', [UserController::class, 'usertasks']);


//activityLogs
Route::apiResource('activity-logs', ActivityLogController::class);

//Dashboard
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
Route::get('/dashboard/recent-activity', [DashboardController::class, 'recentActivity']);


//Projects
Route::apiResource('projects', ProjectController::class);
Route::post('/projects/{id}/add-member', [ProjectController::class, 'addMember']);
Route::delete('/projects/{projectId}/removeMember/{userId}', [ProjectController::class, 'removeMember']);
Route::get('/projects/{projectId}/members', [ProjectController::class, 'getAllMembers']);

//Tasks
Route::apiResource('tasks', TaskController::class);
Route::post('tasks/{id}/assaigned-to', [TaskController::class , 'assaignedTo']);
Route::patch('tasks/{id}/task-status', [TaskController::class , 'taskStatus']);
Route::patch('tasks/{id}/task-propriority', [TaskController::class , 'taskPropriority']);

});


