<?php

namespace App\Http\Requests;

use App\Models\Alert;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'        => ['required', Rule::in(Alert::TYPES)],
            'title'       => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'area'        => ['required', 'string', 'max:100'],
        ];
    }
}
