<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['first_name','last_name','email','phone'];

    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
    public function needs(): HasMany { return $this->hasMany(Need::class); }

    public function getFullNameAttribute(): string {
        return "{$this->first_name} {$this->last_name}";
    }
}
