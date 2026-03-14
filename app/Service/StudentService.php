<?php

namespace App\Service;

use App\Repositories\StudentRepositories;

class StudentService
{
    public function __construct(
        private StudentRepositories $student
    ) {}

    public function get()
    {
        return $this->student->getStudents();
    }

    public function create($data)
    {
        return $this->student->createStudent($data);
    }

    public function delete($id)
    {
        return $this->student->deleteStudent($id);
    }

    // update feature to be done
}
