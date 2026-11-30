<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'quota' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'integer', 'min:0'],
            'payment_instructions' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
