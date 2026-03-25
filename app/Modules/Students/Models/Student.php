<?php

namespace App\Modules\Students\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
       'school_id',
        'first_name',
        'last_name',
        'admission_number',
        'gender',
        'date_of_birth',
    ];

    protected static function booted()
    {
        static::creating(function ($student) {
            $student->school_id = school_id(); // auto attach
        });

        static::addGlobalScope('school', function ($query) {
            $query->where('school_id', school_id());
        });
    }
}
