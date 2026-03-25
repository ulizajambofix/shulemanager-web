<?php

namespace App\Modules\Students\Services;

use App\Modules\Students\Models\Student;

class StudentService
{
    public function all()
    {
        return Student::latest()->get();
    }

    public function create(array $data)
    {
        return Student::create($data);
    }
}