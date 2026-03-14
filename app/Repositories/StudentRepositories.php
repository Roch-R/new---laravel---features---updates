<?php

namespace App\Repositories;

use App\Models\Students;

class StudentRepositories
{
    public function getStudents()
    {
        return Students::all();
    }

    public function createStudent($data)
    {
        return Students::create($data);
    }

    public function deleteStudent($id)
    {
        $student = Students::findOrFail($id);

        return $student->delete();
    }

    // finish the update feature
}
