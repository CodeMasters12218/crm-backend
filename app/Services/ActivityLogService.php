<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    /**
     * Obtener toda la actividad del usuario autenticado.
     */
    public function getAllActivity()
    {
        return ActivityLog::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Obtener actividad filtrada por campaña.
     */
    public function getActivityByCampaign(Campaign $campaign)
    {
        return ActivityLog::where('user_id', Auth::id())
            ->where('campaign_id', $campaign->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
