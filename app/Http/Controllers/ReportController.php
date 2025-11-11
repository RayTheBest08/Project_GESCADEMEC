<?php

namespace App\Http\Controllers;

use App\Models\{Level, Enrollment};
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Cumul des paiements par niveau
    public function levels()
    {
        $rows = DB::table('levels as l')
            ->join('enrollments as e', 'e.level_id', '=', 'l.id')
            ->leftJoin('payments as p', 'p.enrollment_id', '=', 'e.id')
            ->select('l.id','l.name',
                DB::raw('COALESCE(SUM(p.amount),0) as total_paid'),
                DB::raw('COUNT(DISTINCT e.id) as enrollments_count'))
            ->groupBy('l.id','l.name')
            ->orderBy('l.name')
            ->get();

        return view('reports.levels', compact('rows'));
    }

    // Soldes restants (inscriptions non soldées)
    public function balances()
    {
        $enrollments = Enrollment::with(['student','level','payments'])
            ->get()
            ->filter(fn($e) => $e->remaining() > 0)
            ->sortBy('level.name');

        return view('reports.balances', compact('enrollments'));
    }
}
