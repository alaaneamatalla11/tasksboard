<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;



class ProjectController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::with('tasks', 'admin', 'staff')->get();
        return $this->successResponse($projects, 'Projects fetched sucssufully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRequest $request)
    {
        $project = Project::create($request->validated());
        return $this->successResponse($project, 'Projects created sucssufully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $project = Project::with('tasks', 'admin', 'staff')->find($id);

        if (!$project) {
            return $this->errorResponse('Project not found ', 404);
        }
        return $this->successResponse($project, 'Project details fetched');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->errorResponse('Project not found ', 404);
        }

        $project->update($request->validated());
        return $this->successResponse($project, 'Project updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return $this->errorResponse('Project not found ', 404);
        }

        $project->delete();

        return $this->successResponse(null, 'Project deleted successfully');
    }
}
