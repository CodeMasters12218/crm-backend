<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:planned,active,paused,completed',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
        ];
    }
}
