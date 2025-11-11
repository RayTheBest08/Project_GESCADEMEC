<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollmentStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'student_id' => ['required','exists:students,id'],
            'level_id'   => ['required','exists:levels,id'],
            'start_date' => ['required','date'],
            'end_date'   => ['required','date','after_or_equal:start_date'],
            // le prix est fixé à l'inscription (peut différer du default_fee)
            'fee_total'  => ['required','numeric','min:0'],
            'notes'      => ['nullable','string'],
            // paiement initial (optionnel)
            'initial_payment' => ['nullable','numeric','min:0'],
            'initial_paid_at' => ['nullable','date'],
            'reference'       => ['nullable','string','max:100'],
        ];
    }
}
