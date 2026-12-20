<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:60', Rule::unique('categories')->ignore($this->route('category'))]];
    }

    public function messages(): array
    {
        return ['required' => 'Izpolni to polje.', 'integer' => 'Vnesi celo število.', 'between' => 'Vnesi vrednost med :min in :max.', 'max' => 'Dovoljenih je največ :max znakov.', 'exists' => 'Izberi obstoječo kategorijo.', 'unique' => 'Kategorija s tem imenom že obstaja.', 'string' => 'Vnesi besedilo.'];
    }
}
