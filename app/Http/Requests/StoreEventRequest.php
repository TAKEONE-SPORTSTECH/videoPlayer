<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'fighter_id'  => 'nullable|exists:fighters,id',
            'round'       => 'required|integer|min:1|max:5',
            'type'        => 'required|in:point,foul',
            'time_start'  => 'required|integer|min:0',
            'time_end'    => 'nullable|integer|min:0',
            'score_delta' => 'required|integer',
            'label'       => 'required|string|max:200',
            'note'        => 'nullable|string|max:500',
        ];
    }
}
