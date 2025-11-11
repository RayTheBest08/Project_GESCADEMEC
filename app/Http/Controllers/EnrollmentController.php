<?php

namespace App\Http\Controllers;

use App\Models\{Enrollment, Student, Level, Payment};
use App\Http\Requests\EnrollmentStoreRequest;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function create()
    {
        return view('enrollments.create', [
            'students' => Student::orderBy('last_name')->get(),
            'levels'   => Level::orderBy('name')->get(),
        ]);
    }

    public function store(EnrollmentStoreRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();

            $enrollment = Enrollment::create([
                'student_id' => $data['student_id'],
                'level_id'   => $data['level_id'],
                'start_date' => $data['start_date'],
                'end_date'   => $data['end_date'],
                'fee_total'  => $data['fee_total'],
                'notes'      => $data['notes'] ?? null,
            ]);

            if (!empty($data['initial_payment']) && $data['initial_payment'] > 0) {
                Payment::create([
                    'enrollment_id' => $enrollment->id,
                    'paid_at'       => $data['initial_paid_at'] ?? now()->toDateString(),
                    'amount'        => $data['initial_payment'],
                    'reference'     => $data['reference'] ?? null,
                ]);
            }

            return redirect()->route('enrollments.show', $enrollment)
                ->with('ok', 'Inscription enregistrée.');
        });
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student','level','payments']);
        return view('enrollments.show', compact('enrollment'));
    }

    public function receipt(Enrollment $enrollment)
    {
        $enrollment->load(['student','level','payments']);
        return view('enrollments.receipt', compact('enrollment'));
    }
}
