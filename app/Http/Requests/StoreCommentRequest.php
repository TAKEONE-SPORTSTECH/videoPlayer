<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'author_name' => 'required|string|max:80',
            'link_type'   => 'required|in:video,timestamp,range',
            'time_start'  => 'nullable|integer|min:0',
            'time_end'    => 'nullable|integer|min:0',
            'content'     => 'required|string|max:2000',
            'parent_id'   => 'nullable|exists:comments,id',
        ];
    }
}
