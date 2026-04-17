<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'  => 'required|string|max:150',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'role'  => 'nullable|string|max:100',
        ];
    }
}
