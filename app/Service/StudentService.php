<?php

namespace App\Service;

use App\Repositories\StudentRepositories;

class StudentService
{
    protected $studentRepo;

    public function __construct(StudentRepositories $studentRepo)
    {
        $this->studentRepo = $studentRepo;
    }

    public function getAllStudents($request)
    {
        return $this->studentRepo->getAll($request);
    }

    public function createStudent($data)
    {
        return $this->studentRepo->create($data);
    }

    public function getStudentById($id)
    {
        return $this->studentRepo->findById($id);
    }

    public function updateStudent($id, $data)
    {
        return $this->studentRepo->update($id, $data);
    }

    public function deleteStudent($id)
    {
        return $this->studentRepo->delete($id);
    }
}