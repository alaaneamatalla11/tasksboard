<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityLog\ActivityLogRequest;
use App\Models\Activitylog;
use App\Traits\ApiResponse;

class ActivityLogController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $logs = Activitylog::with('user')->paginate(10);
        return $this->successResponse($logs, 'Activity logs fetched successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ActivityLogRequest $request)
    {
        $log = Activitylog::create($request->validated());
        return $this->successResponse($log, 'Activity log created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $log = Activitylog::with('user')->find($id);

        if (!$log) {
            return $this->errorResponse('Activity log not found', 404);
        }

        return $this->successResponse($log, 'Activity log details fetched');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ActivityLogRequest $request, $id)
    {
        $log = Activitylog::find($id);

        if (!$log) {
            return $this->errorResponse('Activity log not found', 404);
        }

        $log->update($request->validated());

        return $this->successResponse($log, 'Activity log updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $log = Activitylog::find($id);

        if (!$log) {
            return $this->errorResponse('Activity log not found', 404);
        }

        $log->delete();

        return $this->successResponse(null, 'Activity log deleted successfully');
    }
}
