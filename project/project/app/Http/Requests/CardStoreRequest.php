<?php

namespace App\Http\Requests;

use App\Services\LocalizedCatalogCopy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CardStoreRequest extends FormRequest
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
        if ($this->method() == 'GET') {
            return [];
        }
        if ($this->routeIs('admin.card.edit') && $this->input('save_scope') === 'localized_copy') {
            return LocalizedCatalogCopy::rules(false);
        }

        return [
            ...LocalizedCatalogCopy::rules(false),
            'category_id' => [
                'required',
                'numeric',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('type', 'card');
                }),
            ],
            'name' => 'required|min:1',
            'name_ar' => 'nullable|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'region' => 'required|min:1',
        ];

    }
}
