<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id','level_id','start_date','end_date','fee_total','notes'
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'fee_total'  => 'decimal:2',
    ];

    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function level(): BelongsTo { return $this->belongsTo(Level::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }

    public function paid(): float {
        return (float) $this->payments()->sum('amount');
    }
    public function remaining(): float {
        return (float) max(0, $this->fee_total - $this->paid());
    }
    public function daysRemaining(): ?int {
        if (!$this->end_date) return null;
        return now()->startOfDay()->diffInDays($this->end_date, false);
    }
}
