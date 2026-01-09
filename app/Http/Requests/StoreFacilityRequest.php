<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'], // 1人以上
            'image' => ['required', 'image', 'max:2048'], // DBに存在するIDか
            'category_id' => ['required', 'exists:categories,id'], // DBに存在するIDか
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '施設名',
            'location' => '所在地',
            'capacity' => '収容人数',
            'image' => '施設画像',
            'category_id' => 'カテゴリー',
        ];
    }
}
