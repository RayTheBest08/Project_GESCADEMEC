<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['enrollment_id','paid_at','amount','reference'];
    protected $casts = [
        'paid_at' => 'date',
        'amount'  => 'decimal:2',
    ];

    public function enrollment(): BelongsTo { return $this->belongsTo(Enrollment::class); }
}
