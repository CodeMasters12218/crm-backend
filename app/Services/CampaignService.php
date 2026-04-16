<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class CampaignService
{
    /**
     * Obtener todas las campañas del usuario autenticado.
     */
    public function getUserCampaigns()
    {
        return Campaign::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Obtener una campaña por ID asegurando propiedad.
     */
    public function getCampaignById($id)
    {
        return Campaign::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }

    /**
     * Crear una campaña.
     */
    public function createCampaign(array $data)
    {
        $campaign = Campaign::create([
            'user_id'     => Auth::id(),
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'] ?? 'planned',
            'start_date'  => $data['start_date'] ?? null,
            'end_date'    => $data['end_date'] ?? null,
        ]);

        $this->logActivity(
            'campaign_created',
            "Campaña '{$campaign->title}' creada",
            $campaign->id
        );

        return $campaign;
    }

    /**
     * Actualizar una campaña.
     */
    public function updateCampaign(Campaign $campaign, array $data)
    {
        $campaign->update([
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => $data['status'],
            'start_date'  => $data['start_date'] ?? null,
            'end_date'    => $data['end_date'] ?? null,
        ]);

        $this->logActivity(
            'campaign_updated',
            "Campaña '{$campaign->title}' actualizada",
            $campaign->id
        );

        return $campaign;
    }

    /**
     * Actualizar solo el estado de la campaña.
     */
    public function updateStatus(Campaign $campaign, string $status)
    {
        $campaign->update(['status' => $status]);

        $this->logActivity(
            'campaign_status_changed',
            "Estado de campaña '{$campaign->title}' cambiado a '{$status}'",
            $campaign->id
        );

        return $campaign;
    }

    /**
     * Eliminar campaña.
     */
    public function deleteCampaign(Campaign $campaign)
    {
        $title = $campaign->title;

        $campaign->delete();

        $this->logActivity(
            'campaign_deleted',
            "Campaña '{$title}' eliminada",
            null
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
