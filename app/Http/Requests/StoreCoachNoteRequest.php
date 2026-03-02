<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCoachNoteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'fighter_id' => 'nullable|exists:fighters,id',
            'emoji'      => 'required|string|max:10',
            'time_start' => 'required|integer|min:0',
            'time_end'   => 'nullable|integer|min:0',
            'title'      => 'required|string|max:200',
            'note'       => 'required|string|max:2000',
            'priority'   => 'required|in:high,medium,low',
            'coach_name' => 'required|string|max:80',
        ];
    }
}
