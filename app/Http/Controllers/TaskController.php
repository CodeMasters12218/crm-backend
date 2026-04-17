<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Campaign;
use App\Services\TaskService;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    protected $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    /**
     * GET /campaigns/{campaign}/tasks
     */
    public function indexByCampaign(Campaign $campaign)
    {
        return TaskResource::collection(
            $this->service->getTasksByCampaign($campaign)
        );
    }

    /**
     * POST /campaigns/{campaign}/tasks
     */
    public function store(StoreTaskRequest $request, Campaign $campaign)
    {
        $task = $this->service->createTask($campaign, $request->validated());
        return new TaskResource($task);
    }

    /**
     * GET /tasks/{task}
     */
    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    /**
     * PUT /tasks/{task}
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $updated = $this->service->updateTask($task, $request->validated());
        return new TaskResource($updated);
    }

    /**
     * DELETE /tasks/{task}
     */
    public function destroy(Task $task)
    {
        $this->service->deleteTask($task);

        return response()->json([
            'message' => 'Task deleted'
        ]);
    }
}
