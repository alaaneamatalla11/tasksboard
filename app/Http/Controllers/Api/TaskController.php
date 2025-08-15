<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\TaskRequest;
use App\Http\Requests\Task\TaskAssignUserRequest;
use App\Http\Requests\Task\TaskPropriorityRequest;
use App\Http\Requests\Task\TaskStatusRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Traits\ApiResponse;

class TaskController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $tasks = Task::with(['assignedtask', 'project', 'createdby'])->paginate(10);
        return $this->successResponse(
            TaskResource::collection($tasks),
            'Tasks fetched successfully'
        );
    }

    public function store(TaskRequest $request)
    {
        $task = Task::create($request->validated());
        return $this->successResponse(
            new TaskResource($task),
            'Task created successfully'
        );
    }

    public function show(string $id)
    {
        $task = Task::with(['assignedtask', 'project', 'createdby'])->find($id);

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        return $this->successResponse(
            new TaskResource($task),
            'Task details fetched'
        );
    }

    public function update(TaskRequest $request, string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        $task->update($request->validated());
        return $this->successResponse(
            new TaskResource($task),
            'Task updated successfully'
        );
    }

    public function destroy(string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        $task->delete();

        return $this->successResponse(null, 'Task deleted successfully');
    }

    public function assignedTo(TaskAssignUserRequest $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        $data = $request->validated();
        $task->update($data);

        if (isset($data['user_id'])) {
            $task->log('task_assigned', "Task #{$task->id} assigned to user #{$data['user_id']}");
        } else {
            $task->log('task_assigned', "Task #{$task->id} assigned without specific user_id");
        }

        return $this->successResponse(
            new TaskResource($task),
            'Task assigned to member successfully'
        );
    }

    public function taskStatus(TaskStatusRequest $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        $data = $request->validated();
        $task->update($data);

        $task->log('task_status_updated', "Status of Task #{$task->id} updated to {$data['status']}");

        return $this->successResponse(
            new TaskResource($task),
            'Task status updated successfully'
        );
    }

    public function taskPropriority(TaskPropriorityRequest $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found', 404);
        }

        $data = $request->validated();
        $task->update($data);

        $task->log('task_priority_updated', "Priority of Task #{$task->id} updated to {$data['priority']}");

        return $this->successResponse(
            new TaskResource($task),
            'Task priority updated successfully'
        );
    }
}
