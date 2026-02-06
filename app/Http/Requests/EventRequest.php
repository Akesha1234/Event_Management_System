<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'location' => 'required|string|max:120',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'capacity' => 'nullable|integer|min:1|max:100000',
            'status' => 'required|in:draft,published,cancelled',
        ];
    }

    public function messages()
    {
        return [
            'end_at.after' => 'End date must be after start date.',
        ];
    }
}