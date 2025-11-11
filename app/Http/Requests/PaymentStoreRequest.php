<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'enrollment_id' => ['required','exists:enrollments,id'],
            'paid_at'       => ['required','date'],
            'amount'        => ['required','numeric','min:0.01'],
            'reference'     => ['nullable','string','max:100'],
        ];
    }
}
