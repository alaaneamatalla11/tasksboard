
<?php
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;



Route::apiResource('users', UserController::class);
Route::apiResource('activity-logs', ActivityLogController::class);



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
