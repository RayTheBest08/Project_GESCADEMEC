<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    protected $fillable = ['name','description','default_fee'];

    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
}
