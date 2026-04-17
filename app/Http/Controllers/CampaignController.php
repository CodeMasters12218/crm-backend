<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Services\CampaignService;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Http\Requests\UpdateCampaignStatusRequest;
use App\Http\Resources\CampaignResource;

class CampaignController extends Controller
{
    protected $service;

    public function __construct(CampaignService $service)
    {
        $this->service = $service;
    }

    /**
     * GET /campaigns
     */
    public function index()
    {
        $campaigns = $this->service->getUserCampaigns();
        return CampaignResource::collection($campaigns);
    }

    /**
     * POST /campaigns
     */
    public function store(StoreCampaignRequest $request)
    {
        $campaign = $this->service->createCampaign($request->validated());
        return new CampaignResource($campaign);
    }

    /**
     * GET /campaigns/{id}
     */
    public function show($id)
    {
        $campaign = $this->service->getCampaignById($id);
        return new CampaignResource($campaign->load(['tasks', 'contacts', 'activityLogs']));
    }

    /**
     * PUT /campaigns/{id}
     */
    public function update(UpdateCampaignRequest $request, Campaign $campaign)
    {
        // Validar propiedad
        $this->service->getCampaignById($campaign->id);

        $updated = $this->service->updateCampaign($campaign, $request->validated());
        return new CampaignResource($updated);
    }

    /**
     * DELETE /campaigns/{id}
     */
    public function destroy(Campaign $campaign)
    {
        // Validar propiedad
        $this->service->getCampaignById($campaign->id);

        $this->service->deleteCampaign($campaign);

        return response()->json([
            'message' => 'Campaign deleted'
        ]);
    }

    /**
     * PATCH /campaigns/{id}/status
     */
    public function updateStatus(UpdateCampaignStatusRequest $request, Campaign $campaign)
    {
        // Validar propiedad
        $this->service->getCampaignById($campaign->id);

        $updated = $this->service->updateStatus($campaign, $request->status);

        return response()->json([
            'message' => 'Status updated',
            'campaign' => new CampaignResource($updated)
        ]);
    }
}
