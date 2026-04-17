<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'status'      => $this->status,
            'start_date'  => $this->start_date,
            'end_date'    => $this->end_date,
            'tasks'       => TaskResource::collection($this->whenLoaded('tasks')),
            'contacts'    => ContactResource::collection($this->whenLoaded('contacts')),
            'activity'    => ActivityLogResource::collection($this->whenLoaded('activityLogs')),
        ];
    }
}
