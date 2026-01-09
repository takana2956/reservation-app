<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'category_id' => ['required', 'exists:categories,id'],
            
            // ▼▼▼ 編集時は「任意 (nullable)」に変更！ ▼▼▼
            'image' => ['nullable', 'image', 'max:2048'], 
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '施設名',
            'location' => '所在地',
            'capacity' => '収容人数',
            'category_id' => 'カテゴリー',
            'image' => '施設画像',
        ];
    }
}