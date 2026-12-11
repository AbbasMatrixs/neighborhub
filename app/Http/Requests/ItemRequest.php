<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Server-side validation shared by Item create + update. */
class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is controlled by auth middleware + ItemPolicy
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'condition'   => ['required', Rule::in(Item::CONDITIONS)],
            'area'        => ['required', 'string', 'max:100'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
