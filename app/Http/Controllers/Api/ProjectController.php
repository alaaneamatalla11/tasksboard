<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddMemberToProject\AddMemberToProjectRequest;
use App\Http\Requests\Project\ProjectRequest;
use App\Models\Project;
use App\Models\User;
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
        $projects = Project::with('tasks', 'admins', 'staff')->get();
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
        $project = Project::with('tasks', 'admins', 'staff')->find($id);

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


    //project,validatee,users,if exixts , update , add , load , return
    public function addMember(AddMemberToProjectRequest $request, $id)
    {
        $data = $request->validated();
        $project = Project::FindOrFail($id);

        $userId = $request->user_id;
        if ($project->members()->where('user_id', $userId)->exists()) {
            $project->members()->updateExistingPivot($userId, ['role' => $data['role']]);
        } else {
            $project->members()->syncWithoutDetaching([
                $userId => ['role' => $data['role']]
            ]);
        }
        // $project->load('members');

        return $this->successResponse($project, 'New member added successfully');
    }

    public function removeMember($projectId, $userId)
    {
        $project = Project::findOrFail($projectId);

        $project->members()->detach($userId);

        return $this->successResponse(null, 'A member deleted successfully');
    }

    public function getAllMembers ($projectId)
    {
        $project = Project::with('members')->findOrFail($projectId);
        // $project->load('members');

        return $this->successResponse($project->members, 'Members fetched successfully');

    }
}
