<?php

namespace App\Service;

use App\Repositories\StudentRepositories;

class StudentService
{
    protected $studentRepository;

    public function __construct(StudentRepositories $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }

    public function getAllStudents($filters)
    {
        return $this->studentRepository->getAll($filters);
    }

    public function getStudentById($id)
    {
        return $this->studentRepository->findById($id);
    }

    public function createStudent($data)
    {
        return $this->studentRepository->create($data);
    }

    public function updateStudent($id, $data)
    {
        $student = $this->studentRepository->findById($id);
        if (!$student) return null;
        return $this->studentRepository->update($student, $data);
    }

    public function deleteStudent($id)
    {
        $student = $this->studentRepository->findById($id);
        if (!$student) return false;
        return $this->studentRepository->delete($student);
    }
}