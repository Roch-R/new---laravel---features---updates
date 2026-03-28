<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepositories
{
    public function getAll($request)
{
    $query = Student::query();

    // Search by name
    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%$search%")
              ->orWhere('last_name', 'like', "%$search%")
              ->orWhere('middle_name', 'like', "%$search%");
        });
    }

    // Filter by course
    if ($request->has('course')) {
        $query->where('course', $request->course);
    }

    // Filter by year level
    if ($request->has('year_level')) {
        $query->where('year_level', $request->year_level);
    }

    return $query->orderBy('id', 'asc')->get();
}

    public function create($data)
    {
        return Student::create($data);
    }

    public function findById($id)
    {
        return Student::find($id);
    }

    public function update($id, $data)
    {
        $student = Student::find($id);
        if (!$student) return null;
        $student->update($data);
        return $student;
    }

    public function delete($id)
    {
        $student = Student::find($id);
        if (!$student) return null;
        $student->delete();
        return true;
    }

}

