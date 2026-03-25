<?php

namespace App\Modules\Students\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Students\Services\StudentService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(
        protected StudentService $studentService
    ) {}

    public function index()
    {
        return $this->studentService->all();
    }

    public function store(Request $request)
    {
        return $this->studentService->create($request->all());
    }
}