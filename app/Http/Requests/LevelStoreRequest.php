<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LevelStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name'         => ['required','string','max:50','unique:levels,name'],
            'description'  => ['nullable','string'],
            'default_fee'  => ['required','numeric','min:0'],
        ];
    }
}
