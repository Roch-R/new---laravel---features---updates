<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Service\StudentService;

class StudentController extends Controller
{
    protected $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index(Request $request)
    {
        $students = $this->studentService->getAllStudents($request);
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
    'first_name'    => 'required|string',
    'last_name'     => 'required|string',
    'middle_name'   => 'nullable|string',
    'email'         => 'required|email|unique:students,email',
    'phone_number'  => 'nullable|string',
    'date_of_birth' => 'nullable|date',
    'gender'        => 'nullable|in:Male,Female,Other',
    'course'        => 'nullable|string',
    'year_level'    => 'nullable|integer',
    'address'       => 'nullable|string',
    'photo'         => 'nullable|string',
    'password'      => 'nullable|string',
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
    'first_name'    => 'required|string',
    'last_name'     => 'required|string',
    'middle_name'   => 'nullable|string',
    'email'         => 'required|email|unique:students,email,' . $id,
    'phone_number'  => 'nullable|string',
    'date_of_birth' => 'nullable|date',
    'gender'        => 'nullable|in:Male,Female,Other',
    'course'        => 'nullable|string',
    'year_level'    => 'nullable|integer',
    'address'       => 'nullable|string',
    'photo'         => 'nullable|string',
    'password'      => 'nullable|string',
]);
// Remove password from update if blank
if (empty($validated['password'])) {
    unset($validated['password']);
}
        // If photo is empty string → set to null (remove photo)  // ← ADDED
        if (array_key_exists('photo', $validated) && $validated['photo'] === '') {
            $validated['photo'] = null;
        }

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