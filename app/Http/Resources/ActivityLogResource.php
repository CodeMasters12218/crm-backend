<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'type'        => $this->type,
            'message'     => $this->message,
            'campaign_id' => $this->campaign_id,
            'created_at'  => $this->created_at,
        ];
    }
}
