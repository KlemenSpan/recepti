<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['category_id' => 'required|integer|exists:categories,id',
            'title' => 'required|string|max:120', 'minutes' => 'required|integer|between:1,10080',
            'servings' => 'required|integer|between:1,100', 'ingredients' => 'required|string|max:10000', 'instructions' => 'required|string|max:10000'];
    }

    public function messages(): array
    {
        return ['required' => 'Izpolni to polje.', 'integer' => 'Vnesi celo število.', 'between' => 'Vnesi vrednost med :min in :max.', 'max' => 'Dovoljenih je največ :max znakov.', 'exists' => 'Izberi obstoječo kategorijo.', 'unique' => 'Kategorija s tem imenom že obstaja.', 'string' => 'Vnesi besedilo.'];
    }
}
