<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'nullable|in:draft,published',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'keyword' => 'nullable|string',
            'approach' => 'nullable|in:eloquent,query_builder,hybrid',
        ];
    }
    public function authorize(): bool
    {
        return true;
    }
}
