<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NeedStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'student_id' => ['required','exists:students,id'],
            'content'    => ['required','string','max:2000'],
        ];
    }
}
