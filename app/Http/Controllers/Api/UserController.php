<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Resources\UserResource;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Models\User;
use App\Traits\ApiResponse;

class UserController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $users = User::with(['projects', 'assignedtasks', 'createdTasks', 'activityLogs'])->paginate(10);
        return $this->successResponse(
            UserResource::collection($users),
            'Users fetched successfully'
        );
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);

        $user = User::create($data);
        return $this->successResponse(
            new UserResource($user),
            'User created successfully'
        );
    }

    public function show($id)
    {
        $user = User::with(['projects', 'assignedtasks', 'createdTasks', 'activityLogs'])->find($id);
        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }
        return $this->successResponse(
            new UserResource($user),
            'User details fetched'
        );
    }

    public function update(UpdateRequest $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }
        $user->update($data);
        return $this->successResponse(
            new UserResource($user),
            'User updated successfully'
        );
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }
        $user->delete();
        return $this->successResponse(null, 'User deleted successfully');
    }

    public function usertasks($id)
    {
        $user = User::find($id);

        if (!$user) {
            return $this->errorResponse("User with ID {$id} not found", 404);
        }

        $tasks = Task::with('project')->where('assigned_to', $user->id)->paginate(10);

        $user->log(
            'fetched_user_tasks',
            "Fetched tasks for user #{$user->id} - {$user->name}"
        );

        return $this->successResponse(
            TaskResource::collection($tasks),
            'User tasks fetched successfully'
        );
    }
}
