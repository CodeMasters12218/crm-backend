<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Services\ActivityLogService;
use App\Http\Resources\ActivityLogResource;

class ActivityController extends Controller
{
    protected $service;

    public function __construct(ActivityLogService $service)
    {
        $this->service = $service;
    }

    /**
     * GET /activity
     */
    public function index()
    {
        return ActivityLogResource::collection(
            $this->service->getAllActivity()
        );
    }

    /**
     * GET /campaigns/{campaign}/activity
     */
    public function byCampaign(Campaign $campaign)
    {
        return ActivityLogResource::collection(
            $this->service->getActivityByCampaign($campaign)
        );
    }
}
