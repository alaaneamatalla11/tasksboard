<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\TaskRequest;
use App\Http\Requests\Task\TaskAssignUserRequest;
use App\Http\Requests\Task\TaskPropriorityRequest;
use App\Http\Requests\Task\TaskStatusRequest;
use App\Models\Task;
use Illuminate\Http\Request;

use App\Traits\ApiResponse;


class TaskController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('assignedtask', 'project', 'createdby')->get();
        return $this->successResponse($tasks, 'Tasks fetched sucssufully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        $tasks = Task::create($request->validated());
        return $this->successResponse($tasks, 'Tasks created sucssufully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::with('assignedtask', 'project', 'createdby')->get();
        if (!$task) {
            return $this->errorResponse('Task not found ', 404);
        }
        return $this->successResponse($task, 'Task details fetched');
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, string $id)
    {
        $task = task::find($id);

        if (!$task) {
            return $this->errorResponse('Task not found ', 404);
        }

        $task->update($request->validated());
        return $this->successResponse($task, 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findorFail($id)->delete();

        return $this->successResponse(null, 'Task deleted successfully');
    }
    public function assaignedTo(TaskAssignUserRequest $request, $id)
    {
        $data = $request->validated();
        $task = Task::findOrFail($id)->update($data);

        return $this->successResponse($task, 'Task assaigned to member successfully');
    }


    public function taskStatus(TaskStatusRequest $request, $id)
    {
        $data = $request->validated();
        $task = Task::findOrFail($id)->update($data);

        return $this->successResponse($task, 'Task status update successfully');
    }

    public function taskPropriority(TaskPropriorityRequest $request, $id)
    {
        $data = $request->validated();
        $task = Task::findOrFail($id)->update($data);

        return $this->successResponse($task, 'Task propriority update successfully');
    }
}
