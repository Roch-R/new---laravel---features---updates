<?php

namespace App\Http\Controllers;

use App\Service\StudentService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'course', 'year_level']);
        $students = $this->studentService->getAllStudents($filters);
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string',
            'last_name'     => 'required|string',
            'middle_name'   => 'nullable|string',
            'email'         => 'required|email|unique:students,email',
            'phone_number'  => 'required|string',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:Male,Female,Other',
            'course'        => 'required|string',
            'year_level'    => 'required|integer',
            'address'       => 'required|string',
        ]);

        $student = $this->studentService->createStudent($validated);
        return response()->json($student, 201);
    }

    public function show($id)
    {
        $student = $this->studentService->getStudentById($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json($student);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'first_name'    => 'sometimes|string',
            'last_name'     => 'sometimes|string',
            'middle_name'   => 'nullable|string',
            'email'         => 'sometimes|email|unique:students,email,' . $id,
            'phone_number'  => 'sometimes|string',
            'date_of_birth' => 'sometimes|date',
            'gender'        => 'sometimes|in:Male,Female,Other',
            'course'        => 'sometimes|string',
            'year_level'    => 'sometimes|integer',
            'address'       => 'sometimes|string',
        ]);

        $student = $this->studentService->updateStudent($id, $validated);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json($student);
    }

    public function destroy($id)
    {
        $deleted = $this->studentService->deleteStudent($id);
        if (!$deleted) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json(['message' => 'Student deleted successfully']);
    }
}