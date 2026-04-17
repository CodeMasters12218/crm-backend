<?php

namespace App\Services;

use App\Models\Task;
use App\Models\Campaign;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    /**
     * Obtener tareas de una campaña.
     */
    public function getTasksByCampaign(Campaign $campaign)
    {
        return $campaign->tasks()->orderBy('created_at', 'desc')->get();
    }

    /**
     * Crear tarea dentro de una campaña.
     */
    public function createTask(Campaign $campaign, array $data)
    {
        $task = $campaign->tasks()->create([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'] ?? 'pending',
            'priority'    => $data['priority'] ?? 'medium',
            'due_date'    => $data['due_date'] ?? null,
        ]);

        $this->logActivity(
            'task_created',
            "Tarea '{$task->title}' creada en campaña '{$campaign->title}'",
            $campaign->id
        );

        return $task;
    }

    /**
     * Actualizar tarea.
     */
    public function updateTask(Task $task, array $data)
    {
        $task->update([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'],
            'priority'    => $data['priority'],
            'due_date'    => $data['due_date'] ?? null,
        ]);

        $this->logActivity(
            'task_updated',
            "Tarea '{$task->title}' actualizada",
            $task->campaign_id
        );

        return $task;
    }

    /**
     * Eliminar tarea.
     */
    public function deleteTask(Task $task)
    {
        $title = $task->title;
        $campaignId = $task->campaign_id;

        $task->delete();

        $this->logActivity(
            'task_deleted',
            "Tarea '{$title}' eliminada",
            $campaignId
        );

        return true;
    }

    /**
     * Registrar actividad.
     */
    private function logActivity(string $type, string $message, $campaignId = null)
    {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'campaign_id' => $campaignId,
            'type'        => $type,
            'message'     => $message,
        ]);
    }
}
