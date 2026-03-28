<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepositories
{
    public function getAll($filters)
    {
        $query = Student::query();

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('first_name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('last_name', 'like', '%' . $filters['search'] . '%');
            });
        }
        if (!empty($filters['course'])) {
            $query->where('course', $filters['course']);
        }
        if (!empty($filters['year_level'])) {
            $query->where('year_level', $filters['year_level']);
        }

        return $query->get();
    }

    public function findById($id)
    {
        return Student::find($id);
    }

    public function create($data)
    {
        return Student::create($data);
    }

    public function update($student, $data)
    {
        $student->update($data);
        return $student;
    }

    public function delete($student)
    {
        $student->delete();
        return true;
    }
}